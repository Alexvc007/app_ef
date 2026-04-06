Sistema de Gestión de Servicios IoT - UPDS 🚀

Este proyecto es una plataforma web desarrollada para la gestión de dispositivos y servicios de Internet de las Cosas (IoT), con un enfoque en la internacionalización (multilingüe) y la gestión de usuarios. Desarrollado como parte de la asignatura Tecnología Web II en la Universidad Privada Domingo Savio.
🛠️ Tecnologías Utilizadas

    SO: MiniOS (Linux Distribution)

    Framework: CakePHP 5.3.3 (Patrón MVC)

    Base de Datos: MariaDB (Base de datos: db_ef)

    Contenedores: Docker / Podman (vía podman-compose)

    Lenguaje: PHP 8.4

    Servidor Web: Apache integrado en CakePHP Server

📌 Características Principales

    Módulo de Usuarios: Registro, inicio de sesión y gestión completa (CRUD) de cuentas.

    Módulo IoT: Administración completa (CRUD) de dispositivos conectados.

    Internacionalización (i18n): Interfaz adaptativa según el idioma preferido del usuario.

    Personalización Visual: Botón conmutador de Modo Día / Modo Noche.

    Infraestructura como Código: Despliegue mediante contenedores para asegurar portabilidad.

📂 Estructura de la Base de Datos

El sistema utiliza MariaDB con una base de datos denominada db_ef, que contiene las siguientes tablas principales:

    users: Almacena credenciales, perfiles e idioma de preferencia.

    dispositivosiot: Almacena el inventario, estado y descripciones de los equipos IoT.

🚀 Instalación y Despliegue

Sigue estos pasos para levantar el entorno en tu máquina local:
1. Clonar el repositorio
Bash

git clone https://github.com/tu-usuario/app_ef.git
cd app_ef

2. Configuración del Contenedor
El proyecto incluye un archivo Dockerfile que contiene las configuraciones para crear la imagen del contenedor.
Debes crear un archivo Dockerfile en el mismo nivel que el proyecto, debe tener el siguiente codigo:
FROM php:8.4-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/webroot

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
      libzip-dev libonig-dev libpng-dev libicu-dev zlib1g-dev libxml2-dev ca-certificates git unzip curl; \
    docker-php-ext-install pdo pdo_mysql mysqli mbstring zip intl opcache xml; \
    a2enmod rewrite headers; \
    rm -rf /var/lib/apt/lists/*

RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri -e "s!<Directory /var/www/html>!<Directory ${APACHE_DOCUMENT_ROOT}>!g" /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY app_ef/ /var/www/html

RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && chmod -R u+w /var/www/html/tmp /var/www/html/logs || true

EXPOSE 80

CMD ["apache2-foreground"]

Para crear la imagen se debe ejecutar el comando: podman build -t app_ef .

El proyecto incluye un archivo compose.yml configurado para instalar las extensiones necesarias (intl, mbstring, pdo_mysql) automáticamente al iniciar.
el archivo compose.yml debe tener el siguiente codigo:
services:
  php-app:
    image: app_ef
    container_name: app_ef
    ports:
      - "8080:80"
    restart: unless-stopped


Para levantar el servicio, ejecuta:
Bash

podman-compose up

(O docker-compose up si no estás usando podman).
3. Acceso al Sistema

Una vez que el contenedor esté corriendo y las migraciones de base de datos aplicadas, abre tu navegador e ingresa a la siguiente dirección IP (configurada en tu entorno MiniOS):

    URL: http://172.25.0.230:8765

4. Gestión de Base de Datos

Puedes administrar la base de datos db_ef accediendo a phpMyAdmin instalado en tu entorno local para verificar las tablas y registros.
🤖 Uso de Inteligencia Artificial

En este proyecto se aplicó la metodología de "Vibe Coding", utilizando asistentes de IA como Gemini, Claude y ChatGPT para:

    Optimización de la configuración del archivo docker.yml.

    Generación de plantillas para la internacionalización (i18n).

    Refactorización del patrón MVC en CakePHP 5.3.3.

👤 Autor

    Estudiante: [Ruben Alex Vedia C.]

    Carrera: Ingeniería de Sistemas - UPDS