# FrutasIA

Sistema web para analizar frutas mediante visión artificial. Laravel gestiona usuarios, capturas, lotes, historial y reportes. Un microservicio Python con FastAPI utiliza un modelo MobileNetV2 para clasificar imágenes como **Fresca**, **Madura** o **Podrida**.

## Tecnologías

- PHP 8.2 o superior y Laravel 12
- Python 3.12, FastAPI y TensorFlow 2.16
- SQLite por defecto
- Vite y Tailwind CSS

## Estructura

```text
frutas-ia/
├── app/                        # Lógica de Laravel
├── database/                   # Migraciones y datos iniciales
├── resources/                  # Vistas y recursos web
├── routes/                     # Rutas web
└── microservicio-ia/           # API y entrenamiento en Python
    ├── api.py
    ├── train.py
    ├── requirements.txt
    ├── modelo_frutas.h5
    ├── clase_indices.json
    └── fruit_ripeness_dataset/
        ├── train/
        └── test/
```

Si `microservicio-ia` aún está fuera de esta carpeta, cópiala dentro de `frutas-ia` antes de publicar el proyecto como un solo repositorio. No copies `venv`, `.venv`, `__pycache__` ni archivos `.env` privados.

## Requisitos

Instala PHP, Composer, Node.js con npm, Python 3.12 y Git. Si el dataset está almacenado con Git LFS, instala también Git LFS y ejecuta `git lfs install` antes de clonar el repositorio.

## Instalar Laravel

En PowerShell, desde la raíz del proyecto:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File -Path database/database.sqlite }
php artisan migrate --seed
php artisan storage:link
```

Si `database/database.sqlite` ya existe, conserva ese archivo. El proyecto usa SQLite por defecto; para otra base de datos, configura las variables `DB_*` en `.env` antes de migrar.

Laravel utiliza `http://localhost:8001` como URL predeterminada de la API Python. Si esta corre en otro host o puerto, agrega a `.env`:

```dotenv
PYTHON_AI_URL=http://localhost:8001
```

No publiques el archivo `.env`.

## Instalar el microservicio

En otra terminal:

```powershell
cd microservicio-ia
python -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r requirements.txt
.\.venv\Scripts\python.exe api.py
```

Para iniciar la API necesitas `modelo_frutas.h5` y `clase_indices.json` en esta carpeta. Comprueba el servicio en <http://localhost:8001/health> y su documentación en <http://localhost:8001/docs>.

## Ejecutar la aplicación

Con la API Python funcionando, abre dos terminales adicionales desde la raíz de `frutas-ia`:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Abre <http://localhost:8000>. Si la API Python no está disponible, el controlador de capturas puede usar una simulación; verifica que `/health` responda para trabajar con el modelo real.

## Entrenar el modelo

El dataset debe estar en `microservicio-ia/fruit_ripeness_dataset/`, con carpetas `train/` y `test/` que contienen las imágenes organizadas por clase. Desde `microservicio-ia`:

```powershell
.\.venv\Scripts\python.exe train.py
```

El entrenamiento genera `modelo_frutas.h5`, `clase_indices.json` y `entrenamiento_log.json`. Para ver las opciones disponibles:

```powershell
.\.venv\Scripts\python.exe train.py --help
```

Reinicia la API después de entrenar para que cargue el nuevo modelo. Hay más detalles en [la documentación del microservicio](microservicio-ia/README.md).

## Publicar en GitHub

El dataset contiene miles de imágenes y ocupa alrededor de 1,84 GB. Usa Git LFS para el dataset y el modelo antes de `git add`:

```powershell
git lfs install
git lfs track "microservicio-ia/fruit_ripeness_dataset/**"
git lfs track "microservicio-ia/modelo_frutas.h5"
git add .
git lfs ls-files
git status --short
```

Comprueba que `git lfs ls-files` incluya las imágenes y que `git status` no incluya `.env`, entornos virtuales ni `vendor`. Verifica la licencia y los permisos de redistribución de las imágenes antes de hacer público el repositorio. Git LFS tiene límites de almacenamiento y transferencia según la cuenta de GitHub.

## Datos iniciales

`php artisan migrate --seed` crea datos de demostración, incluido un administrador y un operador. Las contraseñas de ejemplo están definidas en `database/seeders/DatabaseSeeder.php`; cámbialas antes de exponer la aplicación a otras personas.
