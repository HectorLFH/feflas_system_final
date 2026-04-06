FEFLAS System Final - DOM Cloud Ready

1) Subir este proyecto al repositorio Git o subir el ZIP descomprimido.
2) En DOM Cloud usar public/ como document root.
3) Crear base de datos MySQL y actualizar .env con:
   - DB_HOST
   - DB_PORT
   - DB_NAME
   - DB_USER
   - DB_PASS
4) En producción dejar:
   - APP_ENV=production
   - APP_DEBUG=false
   - APP_URL=https://tu-dominio.com
   - APP_BASE_PATH=
5) Importar database/schema.sql.
6) Ejecutar composer install si el servidor no trae vendor.

Cambios incluidos:
- bootstrap central
- compatibilidad con rutas antiguas .php
- stubs públicos y admin dentro de public/
- deploy.yml para DOM Cloud
- .htaccess funcional
- carga de .env
- conexión MySQL por variables de entorno
- base path configurable para localhost y producción
- docs expuestos en public/docs
