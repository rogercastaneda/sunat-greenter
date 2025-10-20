# Laravel SUNAT Greenter Integration

Proyecto Laravel 12 integrado con [Greenter](https://github.com/thegreenter/greenter) para la emisión de comprobantes electrónicos SUNAT.

## Requisitos

- PHP 8.4+
- Extensiones PHP: `soap`, `openssl`
- SQLite
- Certificado digital (.pem) para SUNAT

## Instalación

1. Clonar el repositorio e instalar dependencias:
```bash
composer install
```

2. Configurar el archivo `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

3. Crear la base de datos SQLite (si no existe):
```bash
touch database/database.sqlite
```

4. Ejecutar migraciones:
```bash
php artisan migrate
```

5. Ejecutar seeder para crear la empresa:
```bash
php artisan db:seed --class=CompanySeeder
```

## Configuración del Certificado

### Obtener certificado de prueba SUNAT

1. Descarga el certificado digital de prueba desde:
   - [https://llama.pe/certificado-digital-de-prueba-sunat](https://llama.pe/certificado-digital-de-prueba-sunat)
   - El archivo se descargará en formato `.pfx`

2. Convierte el archivo `.pfx` a formato `.pem`:
   - Accede a [https://www.leaderssl.com/tools/ssl_converter](https://www.leaderssl.com/tools/ssl_converter)
   - Sube tu archivo `.pfx`
   - Selecciona la opción **"Standard PEM"**
   - Descarga el archivo convertido

### Instalar el certificado

Coloca tu archivo de certificado digital convertido (.pem) en la siguiente ruta:

```
storage/app/certificates/company.pem
```

Asegúrate de que el directorio exista:
```bash
mkdir -p storage/app/certificates
```

## Uso

1. Iniciar el servidor de desarrollo:
```bash
php artisan serve
```

2. Probar el endpoint de emisión de comprobantes:
```
http://localhost:8000/api/sunat
```

Este endpoint generará una factura de prueba y la enviará a SUNAT Beta.

## Estructura del Proyecto

- **`app/Models/Company.php`** - Modelo de empresa con datos de emisor
- **`app/Services/SunatService.php`** - Servicio para interactuar con SUNAT
- **`app/Http/Controllers/Api/CompanyController.php`** - Controlador API
- **`database/seeders/CompanySeeder.php`** - Seeder con datos de prueba
- **`storage/app/certificates/`** - Directorio para certificados digitales

## Recursos

- [Documentación de Greenter](https://github.com/thegreenter/greenter)
- [Documentación de Laravel](https://laravel.com/docs)
- [SUNAT - Facturación Electrónica](https://www.sunat.gob.pe)
