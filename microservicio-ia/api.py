"""
api.py — Microservicio de IA para FrutasIA
==========================================
Expone un endpoint POST /predict que:
  1. Recibe una imagen en base64 desde Laravel
  2. La preprocesa para MobileNetV2 (224x224, normalización)
  3. La pasa por el modelo entrenado (modelo_frutas.h5)
  4. Retorna el estado predicho, confianza y fruta_id

Uso:
    python api.py
    uvicorn api:app --host 0.0.0.0 --port 8001 --reload

Requiere:
    modelo_frutas.h5     (generado por train.py)
    clase_indices.json   (generado por train.py)
"""

import os
import json
import base64
import logging
from pathlib import Path
from io import BytesIO

import numpy as np
from PIL import Image

os.environ['TF_CPP_MIN_LOG_LEVEL'] = '2'
import tensorflow as tf

from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel

# ══════════════════════════════════════════════════════════════════
#  CONFIGURACIÓN
# ══════════════════════════════════════════════════════════════════

MODEL_PATH  = os.getenv('MODEL_PATH',  'modelo_frutas.h5')
CLASES_PATH = os.getenv('CLASES_PATH', 'clase_indices.json')
HOST        = os.getenv('HOST', '0.0.0.0')
PORT        = int(os.getenv('PORT', 8001))
IMG_SIZE    = (224, 224)

logging.basicConfig(level=logging.INFO, format='%(asctime)s  %(levelname)s  %(message)s')
log = logging.getLogger('FrutasIA')

# ══════════════════════════════════════════════════════════════════
#  CARGAR MODELO AL INICIAR
# ══════════════════════════════════════════════════════════════════

modelo    = None
CLASES    = []
META      = {}

def cargar_modelo():
    """Carga el modelo .h5 y los metadatos de clases una sola vez al arrancar."""
    global modelo, CLASES, META

    # Verificar archivos
    if not Path(MODEL_PATH).exists():
        log.error(f"❌ No se encontró el modelo en: {MODEL_PATH}")
        log.error("   Ejecuta primero: python train.py")
        raise FileNotFoundError(f"Modelo no encontrado: {MODEL_PATH}")

    if not Path(CLASES_PATH).exists():
        log.error(f"❌ No se encontró clase_indices.json en: {CLASES_PATH}")
        raise FileNotFoundError(f"Metadatos no encontrados: {CLASES_PATH}")

    # Cargar metadatos
    with open(CLASES_PATH, 'r', encoding='utf-8') as f:
        META = json.load(f)

    CLASES = META['clases']  # ['Fresca', 'Madura', 'Podrida']

    log.info(f"🔄 Cargando modelo desde: {MODEL_PATH}")
    modelo = tf.keras.models.load_model(MODEL_PATH)
    log.info(f"✅ Modelo cargado. Clases: {CLASES}")
    log.info(f"   Input shape: {modelo.input_shape}")

# ══════════════════════════════════════════════════════════════════
#  APLICACIÓN FASTAPI
# ══════════════════════════════════════════════════════════════════

app = FastAPI(
    title='FrutasIA — Microservicio de Clasificación',
    description='Clasifica frutas en Fresca, Madura o Podrida usando MobileNetV2',
    version='1.0.0',
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=['http://localhost', 'http://localhost:8000', 'http://127.0.0.1:8000'],
    allow_methods=['POST', 'GET'],
    allow_headers=['*'],
)

@app.on_event('startup')
async def startup_event():
    cargar_modelo()

# ══════════════════════════════════════════════════════════════════
#  SCHEMAS
# ══════════════════════════════════════════════════════════════════

class PredictRequest(BaseModel):
    imagen_base64: str   # Imagen en base64 (con o sin prefijo data:image/...)
    fruta_id: int        # ID del catálogo de frutas en Laravel (para contexto económico)

class PredictResponse(BaseModel):
    fruta_id:   int
    estado:     str      # 'Fresca' | 'Madura' | 'Podrida'
    confianza:  float    # 0.0 - 100.0
    detalle:    dict     # Probabilidades de cada clase

# ══════════════════════════════════════════════════════════════════
#  PREPROCESAMIENTO
# ══════════════════════════════════════════════════════════════════

def preprocesar_imagen(imagen_base64: str) -> np.ndarray:
    """
    Convierte base64 → imagen PIL → array numpy preprocesado para MobileNetV2.
    MobileNetV2 espera píxeles en rango [-1, 1].
    """
    # Quitar prefijo data:image/... si viene del canvas JS
    if ',' in imagen_base64:
        imagen_base64 = imagen_base64.split(',')[1]

    try:
        img_bytes = base64.b64decode(imagen_base64)
        img       = Image.open(BytesIO(img_bytes)).convert('RGB')
        img       = img.resize(IMG_SIZE, Image.LANCZOS)
        arr       = np.array(img, dtype=np.float32)
        arr       = tf.keras.applications.mobilenet_v2.preprocess_input(arr)
        arr       = np.expand_dims(arr, axis=0)  # (1, 224, 224, 3)
        return arr
    except Exception as e:
        raise HTTPException(status_code=400, detail=f'Error al procesar imagen: {str(e)}')

# ══════════════════════════════════════════════════════════════════
#  ENDPOINTS
# ══════════════════════════════════════════════════════════════════

@app.get('/')
def root():
    return {
        'servicio': 'FrutasIA Microservicio IA',
        'estado':   'activo',
        'modelo':   MODEL_PATH if Path(MODEL_PATH).exists() else 'no cargado',
        'clases':   CLASES,
        'version':  '1.0.0',
    }

@app.get('/health')
def health():
    """Endpoint de salud para que Laravel verifique si el microservicio está activo."""
    return {
        'ok':     True,
        'modelo': modelo is not None,
        'clases': CLASES,
    }

@app.post('/predict', response_model=PredictResponse)
async def predict(request: PredictRequest):
    """
    Endpoint principal de predicción.
    
    Recibe:
        imagen_base64 (str): Imagen capturada por la webcam en base64
        fruta_id (int):      ID del catálogo de frutas en Laravel
    
    Retorna:
        fruta_id (int):   El mismo fruta_id recibido
        estado (str):     'Fresca', 'Madura' o 'Podrida'
        confianza (float): Porcentaje de certeza (0.0 - 100.0)
        detalle (dict):   Probabilidades individuales de cada clase
    """
    if modelo is None:
        raise HTTPException(status_code=503, detail='Modelo no disponible. Verifica que train.py fue ejecutado.')

    # Preprocesar
    imagen = preprocesar_imagen(request.imagen_base64)

    # Predecir
    predicciones = modelo.predict(imagen, verbose=0)[0]  # Array de probabilidades

    # Clase con mayor probabilidad
    idx_clase  = int(np.argmax(predicciones))
    estado     = CLASES[idx_clase]
    confianza  = float(predicciones[idx_clase]) * 100

    # Detalle de todas las probabilidades
    detalle = {
        clase: round(float(prob) * 100, 2)
        for clase, prob in zip(CLASES, predicciones)
    }

    log.info(f"Predicción: fruta_id={request.fruta_id} → {estado} ({confianza:.1f}%) | {detalle}")

    return PredictResponse(
        fruta_id  = request.fruta_id,
        estado    = estado,
        confianza = round(confianza, 2),
        detalle   = detalle,
    )

# ══════════════════════════════════════════════════════════════════
#  PUNTO DE ENTRADA
# ══════════════════════════════════════════════════════════════════

if __name__ == '__main__':
    import uvicorn
    log.info(f"🚀 Iniciando FrutasIA Microservicio en http://{HOST}:{PORT}")
    uvicorn.run('api:app', host=HOST, port=PORT, reload=False)
