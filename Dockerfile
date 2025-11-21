# 1. Usar una imagen oficial de PHP con Apache
FROM php:8.2-apache

# 2. INSTALAR DRIVERS DE BASE DE DATOS (¡Esto faltaba en tu guía!)
# Sin esto, PHP no sabrá cómo hablar con TiDB/MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 3. Copiar los archivos de la carpeta 'api' al directorio público del servidor
# NOTA: Esto hará que tus archivos queden en la raíz del servidor.
# Tu URL pasará de ser ".../api/index.php" a ".../index.php"
COPY api/ /var/www/html/

# 4. Habilitar mod_rewrite (útil para URLs amigables si las usas en el futuro)
RUN a2enmod rewrite

# 5. Le decimos a Render que este contenedor escucha en el puerto 80
EXPOSE 80