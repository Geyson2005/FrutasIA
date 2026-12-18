# FrutasIA

FrutasIA analiza fotografías de frutas mediante visión artificial y *machine learning*. Un microservicio Python con FastAPI utiliza MobileNetV2 para clasificar cada fruta como **fresca**, **madura** o **podrida**. Laravel registra los resultados por lote en MySQL para consultar el historial y generar reportes de calidad.

## Tecnologías

- PHP 8.2 o superior y Laravel 12
- Python 3.12, FastAPI y TensorFlow 2.16
- MySQL con migraciones de Laravel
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

Instala MySQL Server, PHP con la extensión `pdo_mysql`, Composer, Node.js con npm, Python 3.12 y Git. Si el dataset está almacenado con Git LFS, instala también Git LFS y ejecuta `git lfs install` antes de clonar el repositorio.

## Configurar MySQL y Laravel

**1. Crea la base de datos.** Inicia el servidor MySQL y ejecuta esta consulta en MySQL Workbench, phpMyAdmin o el cliente de MySQL.

```sql
CREATE DATABASE IF NOT EXISTS frutas_ai
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**2. Prepara Laravel.** Desde la raíz del proyecto, instala las dependencias en PowerShell. El último comando crea `.env` si aún no existe.

```powershell
composer install
npm install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

**3. Configura la conexión.** En `.env`, sustituye el bloque de base de datos de la plantilla por el siguiente. Usa las credenciales de una cuenta MySQL con permisos para crear y modificar tablas en `frutas_ai`.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=frutas_ai
DB_USERNAME=tu_usuario
DB_PASSWORD="tu_contraseña"
```

**4. Crea las tablas y carga los datos iniciales.** Para una instalación nueva, ejecuta los siguientes comandos desde la raíz del proyecto.

```powershell
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan migrate:status
```

Las [migraciones](database/migrations) definen las tablas y relaciones para usuarios, catálogo de frutas, lotes, turnos e historial de análisis. Los [seeders](database/seeders) cargan el catálogo inicial, la configuración del sistema y las cuentas de demostración. Comprueba que las migraciones aparezcan como `Ran` en la salida de `migrate:status`. Para actualizar una instalación existente, ejecuta `php artisan migrate`.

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
