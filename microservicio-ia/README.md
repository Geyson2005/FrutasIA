# FrutasIA — Microservicio de Inteligencia Artificial

## Estructura de archivos

```
microservicio-ia/
├── train.py              ← Entrenamiento del modelo
├── api.py                ← Microservicio FastAPI
├── requirements.txt      ← Dependencias Python
├── .env.example          ← Variables de entorno
├── modelo_frutas.h5      ← (se genera al entrenar)
└── clase_indices.json    ← (se genera al entrenar)
```

---

## PASO 1 — Preparar el entorno Python

```bash
# Desde la carpeta microservicio-ia/
cd microservicio-ia

# Crear entorno virtual (recomendado)
python -m venv venv

# Activar entorno virtual
# Windows:
venv\Scripts\activate
# Linux / Mac:
source venv/bin/activate

# Instalar dependencias
pip install -r requirements.txt
```

---

## PASO 2 — Ubicar el dataset

El dataset debe estar en la misma carpeta que `train.py`:

```
microservicio-ia/
└── fruit_ripeness_dataset/
    ├── train/
    │   ├── freshapples/
    │   ├── freshbanana/
    │   ├── freshoranges/
    │   ├── rottenapples/
    │   ├── rottenbanana/
    │   ├── rottenoranges/
    │   ├── unripe_apple/
    │   ├── unripe_banana/
    │   └── unripe_orange/
    └── test/
        └── (misma estructura)
```

### Mapeo de carpetas a estados de FrutasIA

| Carpeta del dataset | Estado en FrutasIA |
|---|---|
| `freshapples`, `freshbanana`, `freshoranges` | **Fresca** |
| `unripe_apple`, `unripe_banana`, `unripe_orange` | **Madura** |
| `rottenapples`, `rottenbanana`, `rottenoranges` | **Podrida** |

---

## PASO 3 — Entrenar el modelo

```bash
# Entrenamiento con configuración por defecto
python train.py

# Con parámetros personalizados
python train.py --dataset ./fruit_ripeness_dataset --epochs 15 --fine 10 --batch 32

# Opciones disponibles:
#   --dataset   Ruta al dataset       (default: fruit_ripeness_dataset)
#   --epochs    Épocas fase base      (default: 10)
#   --fine      Épocas fine-tuning    (default: 10)
#   --batch     Tamaño del batch      (default: 32)
#   --output    Archivo de salida     (default: modelo_frutas.h5)
```

El entrenamiento tiene **2 fases**:
1. **Fase base** — Solo entrena la cabeza clasificadora (rápido, ~5-10 min)
2. **Fine-tuning** — Desbloquea las últimas 30 capas de MobileNetV2 para mayor precisión

Al terminar se generan:
- `modelo_frutas.h5` — el modelo listo para producción
- `clase_indices.json` — metadatos de clases para el microservicio
- `entrenamiento_log.json` — métricas y configuración del entrenamiento

---

## PASO 4 — Iniciar el microservicio

```bash
# Con el entorno virtual activo:
python api.py

# O con uvicorn directamente (recomendado en producción):
uvicorn api:app --host 0.0.0.0 --port 8001 --reload
```

Verificar que está activo:
```
http://localhost:8001/health
```

Respuesta esperada:
```json
{
  "ok": true,
  "modelo": true,
  "clases": ["Fresca", "Madura", "Podrida"]
}
```

---

## PASO 5 — Configurar Laravel

Agregar al archivo `.env` de Laravel:
```
PYTHON_AI_URL=http://localhost:8001
```

El `CapturaController` ya está configurado para:
1. Intentar llamar al microservicio Python
2. Si no está disponible → usar la simulación como fallback automáticamente
3. Registrar en logs cuál fuente se usó (`fuente_ia: 'microservicio'` o `'simulacion'`)

---

## Ejecutar ambos servicios en simultáneo

Abre **dos terminales**:

**Terminal 1 — Laravel:**
```bash
php artisan serve
# Corre en: http://localhost:8000
```

**Terminal 2 — Python:**
```bash
cd microservicio-ia
source venv/bin/activate  # o venv\Scripts\activate en Windows
python api.py
# Corre en: http://localhost:8001
```

---

## Agregar una fruta nueva al sistema

1. **Registrar en el catálogo** (admin → Catálogo de Frutas → Agregar)
2. **Recolectar imágenes** — mínimo 100 por estado (fresca/madura/podrida)
3. **Crear las carpetas** en el dataset con el mismo esquema de nombres
4. **Actualizar `MAPEO_ESTADOS`** en `train.py` con las nuevas carpetas
5. **Reentrenar**: `python train.py`
6. **Reiniciar** el microservicio: `python api.py`

El modelo reconocerá la nueva fruta sin cambiar nada en Laravel.

---

## Documentación interactiva de la API

Con el microservicio corriendo, disponible en:
```
http://localhost:8001/docs
```
