"""
train.py — Entrenamiento del modelo FrutasIA
=============================================
Dataset esperado:
    fruit_ripeness_dataset/
        train/
            freshapples/  freshbanana/  freshoranges/
            rottenapples/ rottenbanana/ rottenoranges/
            unripe_apple/ unripe_banana/ unripe_orange/
        test/
            (misma estructura)

Salida:
    modelo_frutas.h5        → modelo entrenado listo para api.py
    clase_indices.json      → mapeo {nombre_carpeta: indice} para referencia
    entrenamiento_log.json  → métricas del entrenamiento

Uso:
    python train.py
    python train.py --dataset ./mi_dataset --epochs 20 --batch 16
"""

import os
import sys
import json
import argparse
import numpy as np
from pathlib import Path
from datetime import datetime

# ── Silenciar logs de TensorFlow innecesarios ──────────────────
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '2'

import tensorflow as tf
from tensorflow.keras import layers, models, optimizers, callbacks
from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.preprocessing.image import ImageDataGenerator

# ══════════════════════════════════════════════════════════════════
#  CONFIGURACIÓN
# ══════════════════════════════════════════════════════════════════

IMG_SIZE    = (224, 224)   # Tamaño requerido por MobileNetV2
BATCH_SIZE  = 32
EPOCHS_BASE = 10           # Fase 1: solo capas nuevas (rápido)
EPOCHS_FINE = 10           # Fase 2: fine-tuning de capas superiores
SEED        = 42

# Mapeo de carpetas del dataset a los 3 estados de FrutasIA
# Clave: nombre de carpeta | Valor: estado que representa
MAPEO_ESTADOS = {
    'freshapples':   'Fresca',
    'freshbanana':   'Fresca',
    'freshoranges':  'Fresca',
    'unripe_apple':  'Madura',
    'unripe_banana': 'Madura',
    'unripe_orange': 'Madura',
    'rottenapples':  'Podrida',
    'rottenbanana':  'Podrida',
    'rottenoranges': 'Podrida',
}

# ══════════════════════════════════════════════════════════════════
#  ARGUMENTOS CLI
# ══════════════════════════════════════════════════════════════════

def parse_args():
    parser = argparse.ArgumentParser(description='Entrenamiento FrutasIA')
    parser.add_argument('--dataset', type=str, default='fruit_ripeness_dataset',
                        help='Ruta al dataset (default: fruit_ripeness_dataset/)')
    parser.add_argument('--epochs',  type=int, default=EPOCHS_BASE,
                        help='Épocas de entrenamiento base (default: 10)')
    parser.add_argument('--fine',    type=int, default=EPOCHS_FINE,
                        help='Épocas de fine-tuning (default: 10)')
    parser.add_argument('--batch',   type=int, default=BATCH_SIZE,
                        help='Tamaño del batch (default: 32)')
    parser.add_argument('--output',  type=str, default='modelo_frutas.h5',
                        help='Archivo de salida del modelo (default: modelo_frutas.h5)')
    return parser.parse_args()

# ══════════════════════════════════════════════════════════════════
#  VALIDACIÓN DEL DATASET
# ══════════════════════════════════════════════════════════════════

def validar_dataset(dataset_path: str) -> bool:
    """Verifica que el dataset tenga la estructura esperada."""
    base = Path(dataset_path)

    if not base.exists():
        print(f"\n❌ ERROR: No se encontró el dataset en: {base.resolve()}")
        print("   Asegúrate de tener la carpeta 'fruit_ripeness_dataset/' en el mismo directorio que train.py")
        return False

    train_path = base / 'train'
    test_path  = base / 'test'

    if not train_path.exists():
        print(f"❌ ERROR: No existe la carpeta 'train/' dentro de {dataset_path}")
        return False

    if not test_path.exists():
        print(f"❌ ERROR: No existe la carpeta 'test/' dentro de {dataset_path}")
        return False

    carpetas_train = [d.name for d in train_path.iterdir() if d.is_dir()]
    print(f"\n📂 Carpetas encontradas en train/: {carpetas_train}")

    total_imagenes = 0
    for carpeta in MAPEO_ESTADOS:
        ruta = train_path / carpeta
        if not ruta.exists():
            print(f"⚠️  Carpeta no encontrada: train/{carpeta} (se omitirá)")
            continue
        n = len(list(ruta.glob('*.jpg')) + list(ruta.glob('*.jpeg')) + list(ruta.glob('*.png')))
        print(f"   ✅ train/{carpeta}: {n} imágenes → estado '{MAPEO_ESTADOS[carpeta]}'")
        total_imagenes += n

    print(f"\n📊 Total imágenes de entrenamiento: {total_imagenes}")

    if total_imagenes < 100:
        print("⚠️  Advertencia: pocas imágenes. El modelo puede no generalizar bien.")

    return True

# ══════════════════════════════════════════════════════════════════
#  PREPARAR GENERADORES DE DATOS
# ══════════════════════════════════════════════════════════════════

def preparar_datos(dataset_path: str, batch_size: int):
    """
    Crea un dataset unificado con 3 clases (Fresca, Madura, Podrida)
    reorganizando las 9 carpetas del dataset original.
    
    Estrategia: usamos un CustomDataGenerator que lee de las 9 carpetas
    pero asigna las etiquetas según MAPEO_ESTADOS.
    """
    train_path = Path(dataset_path) / 'train'
    test_path  = Path(dataset_path) / 'test'

    # Clases finales (orden fijo para consistencia con api.py)
    CLASES = ['Fresca', 'Madura', 'Podrida']
    clase_a_idx = {c: i for i, c in enumerate(CLASES)}

    def cargar_imagenes_y_etiquetas(base_path):
        """Lee imágenes de todas las carpetas y asigna etiqueta según MAPEO_ESTADOS."""
        rutas, etiquetas = [], []

        for carpeta, estado in MAPEO_ESTADOS.items():
            ruta_carpeta = base_path / carpeta
            if not ruta_carpeta.exists():
                continue

            imagenes = (
                list(ruta_carpeta.glob('*.jpg')) +
                list(ruta_carpeta.glob('*.jpeg')) +
                list(ruta_carpeta.glob('*.png'))
            )

            for img_path in imagenes:
                rutas.append(str(img_path))
                etiquetas.append(clase_a_idx[estado])

        return rutas, etiquetas

    print("\n🔄 Cargando rutas del dataset...")
    train_rutas, train_etiquetas = cargar_imagenes_y_etiquetas(train_path)
    test_rutas,  test_etiquetas  = cargar_imagenes_y_etiquetas(test_path)

    print(f"   Train: {len(train_rutas)} imágenes")
    print(f"   Test:  {len(test_rutas)} imágenes")

    # Distribución por clase
    for clase in CLASES:
        idx    = clase_a_idx[clase]
        n_train = train_etiquetas.count(idx)
        n_test  = test_etiquetas.count(idx)
        print(f"   {clase}: {n_train} train / {n_test} test")

    def preprocesar_imagen(ruta, etiqueta):
        """Lee y preprocesa una imagen para MobileNetV2."""
        img = tf.io.read_file(ruta)
        img = tf.image.decode_jpeg(img, channels=3)
        img = tf.image.resize(img, IMG_SIZE)
        img = tf.keras.applications.mobilenet_v2.preprocess_input(img)
        return img, tf.one_hot(etiqueta, len(CLASES))

    def augmentar_imagen(imagen, etiqueta):
        """Aumentación de datos para el conjunto de entrenamiento."""
        imagen = tf.image.random_flip_left_right(imagen)
        imagen = tf.image.random_flip_up_down(imagen)
        imagen = tf.image.random_brightness(imagen, max_delta=0.2)
        imagen = tf.image.random_contrast(imagen, lower=0.8, upper=1.2)
        imagen = tf.image.random_saturation(imagen, lower=0.8, upper=1.2)
        return imagen, etiqueta

    # Dataset de entrenamiento con aumentación
    train_ds = tf.data.Dataset.from_tensor_slices(
        (train_rutas, train_etiquetas)
    )
    train_ds = (train_ds
                .shuffle(len(train_rutas), seed=SEED)
                .map(preprocesar_imagen, num_parallel_calls=tf.data.AUTOTUNE)
                .map(augmentar_imagen,   num_parallel_calls=tf.data.AUTOTUNE)
                .batch(batch_size)
                .prefetch(tf.data.AUTOTUNE))

    # Dataset de validación/test (sin aumentación)
    val_ds = tf.data.Dataset.from_tensor_slices(
        (test_rutas, test_etiquetas)
    )
    val_ds = (val_ds
              .map(preprocesar_imagen, num_parallel_calls=tf.data.AUTOTUNE)
              .batch(batch_size)
              .prefetch(tf.data.AUTOTUNE))

    return train_ds, val_ds, CLASES, len(train_rutas)

# ══════════════════════════════════════════════════════════════════
#  CONSTRUCCIÓN DEL MODELO
# ══════════════════════════════════════════════════════════════════

def construir_modelo(num_clases: int) -> tf.keras.Model:
    """
    Transfer Learning con MobileNetV2.
    
    MobileNetV2 ya sabe detectar bordes, texturas, colores y formas
    (fue preentrenado con 1.2M imágenes de ImageNet).
    Solo entrenamos las capas superiores que aprenden "esto es una
    fruta podrida" a partir de esas características base.
    """
    print("\n🏗️  Construyendo modelo con MobileNetV2...")

    # Base preentrenada — congelada en la primera fase
    base_model = MobileNetV2(
        input_shape=(*IMG_SIZE, 3),
        include_top=False,          # Sin la capa de clasificación original
        weights='imagenet',         # Pesos preentrenados
    )
    base_model.trainable = False    # Congela todas las capas base

    # Cabeza de clasificación personalizada
    inputs  = tf.keras.Input(shape=(*IMG_SIZE, 3))
    x       = base_model(inputs, training=False)
    x       = layers.GlobalAveragePooling2D()(x)
    x       = layers.Dense(256, activation='relu')(x)
    x       = layers.Dropout(0.4)(x)
    x       = layers.Dense(128, activation='relu')(x)
    x       = layers.Dropout(0.3)(x)
    outputs = layers.Dense(num_clases, activation='softmax')(x)

    modelo = tf.keras.Model(inputs, outputs, name='FrutasIA_MobileNetV2')

    print(f"   Parámetros totales:     {modelo.count_params():,}")
    print(f"   Parámetros entrenables: {sum(v.numpy().size for v in modelo.trainable_variables):,}")

    return modelo, base_model

# ══════════════════════════════════════════════════════════════════
#  ENTRENAMIENTO
# ══════════════════════════════════════════════════════════════════

def entrenar(args):
    print("=" * 60)
    print("  🍋 FrutasIA — Entrenamiento del Modelo")
    print("=" * 60)

    # 1. Validar dataset
    if not validar_dataset(args.dataset):
        sys.exit(1)

    # 2. Preparar datos
    train_ds, val_ds, clases, n_train = preparar_datos(args.dataset, args.batch)

    # 3. Construir modelo
    modelo, base_model = construir_modelo(len(clases))

    # ── FASE 1: Entrenar solo la cabeza nueva ─────────────────────
    print(f"\n{'─'*60}")
    print(f"  📚 FASE 1 — Entrenando cabeza clasificadora ({args.epochs} épocas)")
    print(f"{'─'*60}")

    modelo.compile(
        optimizer=optimizers.Adam(learning_rate=1e-3),
        loss='categorical_crossentropy',
        metrics=['accuracy'],
    )

    callbacks_fase1 = [
        callbacks.EarlyStopping(
            monitor='val_accuracy', patience=4,
            restore_best_weights=True, verbose=1
        ),
        callbacks.ReduceLROnPlateau(
            monitor='val_loss', factor=0.5,
            patience=2, verbose=1
        ),
    ]

    history1 = modelo.fit(
        train_ds,
        validation_data=val_ds,
        epochs=args.epochs,
        callbacks=callbacks_fase1,
        verbose=1,
    )

    val_acc_fase1 = max(history1.history['val_accuracy'])
    print(f"\n✅ Fase 1 completada — Mejor val_accuracy: {val_acc_fase1:.4f} ({val_acc_fase1*100:.1f}%)")

    # ── FASE 2: Fine-tuning de capas superiores ───────────────────
    print(f"\n{'─'*60}")
    print(f"  🔧 FASE 2 — Fine-tuning capas superiores ({args.fine} épocas)")
    print(f"{'─'*60}")

    # Descongelar las últimas 30 capas de MobileNetV2
    base_model.trainable = True
    for layer in base_model.layers[:-30]:
        layer.trainable = False

    n_entrenables = sum(1 for l in base_model.layers if l.trainable)
    print(f"   Capas de MobileNetV2 descongeladas: {n_entrenables}")

    # Learning rate más bajo para no destruir los pesos preentrenados
    modelo.compile(
        optimizer=optimizers.Adam(learning_rate=1e-5),
        loss='categorical_crossentropy',
        metrics=['accuracy'],
    )

    callbacks_fase2 = [
        callbacks.EarlyStopping(
            monitor='val_accuracy', patience=5,
            restore_best_weights=True, verbose=1
        ),
        callbacks.ModelCheckpoint(
            filepath=args.output,
            monitor='val_accuracy',
            save_best_only=True,
            verbose=1,
        ),
        callbacks.ReduceLROnPlateau(
            monitor='val_loss', factor=0.3,
            patience=3, verbose=1
        ),
    ]

    history2 = modelo.fit(
        train_ds,
        validation_data=val_ds,
        epochs=args.fine,
        callbacks=callbacks_fase2,
        verbose=1,
    )

    val_acc_fase2 = max(history2.history['val_accuracy'])
    print(f"\n✅ Fase 2 completada — Mejor val_accuracy: {val_acc_fase2:.4f} ({val_acc_fase2*100:.1f}%)")

    # ── GUARDAR MODELO FINAL (si ModelCheckpoint no lo hizo ya) ───
    if not Path(args.output).exists():
        modelo.save(args.output)
        print(f"\n💾 Modelo guardado en: {args.output}")

    # ── GUARDAR METADATOS ──────────────────────────────────────────
    # clase_indices.json: necesario para que api.py sepa a qué clase
    # corresponde cada índice de salida del modelo
    clase_indices = {nombre: idx for idx, nombre in enumerate(clases)}
    with open('clase_indices.json', 'w', encoding='utf-8') as f:
        json.dump({
            'clases':        clases,           # ['Fresca', 'Madura', 'Podrida']
            'clase_indices': clase_indices,    # {'Fresca': 0, 'Madura': 1, 'Podrida': 2}
            'img_size':      list(IMG_SIZE),   # [224, 224]
            'mapeo_dataset': MAPEO_ESTADOS,    # qué carpeta → qué estado
        }, f, ensure_ascii=False, indent=2)

    print("💾 Metadatos guardados en: clase_indices.json")

    # ── LOG DE ENTRENAMIENTO ───────────────────────────────────────
    log = {
        'fecha':              datetime.now().isoformat(),
        'dataset':            args.dataset,
        'clases':             clases,
        'total_imagenes_train': n_train,
        'epochs_fase1':       len(history1.history['accuracy']),
        'epochs_fase2':       len(history2.history['accuracy']),
        'val_accuracy_fase1': float(val_acc_fase1),
        'val_accuracy_fase2': float(val_acc_fase2),
        'mejor_val_accuracy': float(max(val_acc_fase1, val_acc_fase2)),
        'modelo_output':      args.output,
    }

    with open('entrenamiento_log.json', 'w', encoding='utf-8') as f:
        json.dump(log, f, ensure_ascii=False, indent=2)

    # ── RESUMEN FINAL ──────────────────────────────────────────────
    print(f"\n{'='*60}")
    print(f"  🎉 ENTRENAMIENTO COMPLETADO")
    print(f"{'='*60}")
    print(f"  Clases entrenadas:    {clases}")
    print(f"  Precisión alcanzada:  {max(val_acc_fase1, val_acc_fase2)*100:.1f}%")
    print(f"  Modelo guardado en:   {args.output}")
    print(f"  Siguiente paso:       python api.py")
    print(f"{'='*60}\n")

# ══════════════════════════════════════════════════════════════════
#  PUNTO DE ENTRADA
# ══════════════════════════════════════════════════════════════════

if __name__ == '__main__':
    args = parse_args()
    entrenar(args)
