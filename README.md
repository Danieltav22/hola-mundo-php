# Hola mundo con PHP, Docker y Docker Hub

## Objetivo
Crear una aplicación web Hola mundo, empaquetarla en una imagen Docker, probarla localmente y publicar la imagen en un repositorio público de Docker Hub.

## Archivos
- `src/index.php`: aplicación PHP que muestra Hola mundo.
- `Dockerfile`: usa PHP 8.4 con Apache y copia la aplicación dentro de la imagen.
- `.dockerignore`: limita los archivos enviados durante la construcción.
- `README.md`: instrucciones.

## 1. Preparar el proyecto
Abrir Docker Desktop y esperar a que el motor esté funcionando. Extraer el ZIP y entrar en `hola-mundo-dockerhub`, donde se encuentra el Dockerfile. Escribir `cmd` en la barra de direcciones del Explorador y presionar Enter. Los comandos también funcionan desde Ubuntu en WSL si Docker está integrado.

No es necesario instalar PHP en Windows: la imagen ya lo incluye.

## 2. Crear la imagen
Desde la carpeta que contiene Dockerfile, ejecutar:

```bash
docker build -t hola-mundo-php:1.0 .
```

El punto final indica que se utiliza esta carpeta como contexto de construcción. La primera ejecución requiere internet para descargar la imagen base.

## 3. Ejecutar y probar

```bash
docker run -d --name hola-mundo-hub -p 127.0.0.1:8085:80 hola-mundo-php:1.0
docker ps
```

Abrir http://localhost:8085. Debe aparecer Hola mundo.

Si 8085 está ocupado, elegir otro puerto local disponible (por ejemplo 8086) y usarlo en el comando y en el navegador. Si el nombre del contenedor ya existe, revisar su estado con `docker ps -a`; si es el de esta práctica, iniciarlo con `docker start hola-mundo-hub`.

## 4. Crear el repositorio en Docker Hub
1. Acceder a https://hub.docker.com y crear una cuenta si no se tiene.
2. Iniciar sesión y abrir Repositories > Create repository.
3. Elegir el espacio personal (Namespace) correspondiente al usuario de Docker Hub.
4. Nombre del repositorio: `hola-mundo-php`.
5. Seleccionar visibilidad Public y crear el repositorio.

En los comandos siguientes, reemplazar **TU_USUARIO** por el usuario real de Docker Hub, escrito en minúsculas. No asumir que es igual al usuario de GitHub.

## 5. Iniciar sesión desde la terminal

```bash
docker login
```

Seguir las instrucciones que Docker muestre en el navegador. Al finalizar debe indicar Login Succeeded. No compartir contraseñas, códigos de acceso ni tokens en el foro o en el chat.

## 6. Etiquetar y subir la imagen
Después de sustituir TU_USUARIO:

```bash
docker tag hola-mundo-php:1.0 TU_USUARIO/hola-mundo-php:1.0
docker push TU_USUARIO/hola-mundo-php:1.0
```

Esperar a que termine la subida. Docker mostrará el digest de la imagen cuando se complete.

## 7. Comprobar y entregar
Abrir el repositorio en Docker Hub y entrar a Tags. Debe aparecer la etiqueta `1.0`.

La URL de entrega tendrá esta forma, reemplazando TU_USUARIO por el usuario real:

```text
https://hub.docker.com/r/TU_USUARIO/hola-mundo-php
```

Ese enlace es el del repositorio de la imagen. `localhost:8085` sirve para probar la aplicación en el PC; no es el enlace de entrega. La tarea solicita Docker Hub; subir solo el código a GitHub no publica la imagen.

## Ejecutar la imagen publicada
Cualquier persona con Docker puede usar esta orden después de reemplazar TU_USUARIO:

```bash
docker run --rm -p 127.0.0.1:8086:80 TU_USUARIO/hola-mundo-php:1.0
```

Abrir http://localhost:8086. En esta ejecución en primer plano, presionar Ctrl+C para detenerla.

## Detener la prueba local

```bash
docker stop hola-mundo-hub
```

## Explicación del Dockerfile
- `FROM php:8.4-apache`: imagen base con PHP y Apache.
- `COPY src/ /var/www/html/`: incorpora el código a la imagen, por lo que se distribuye junto con ella.
- `EXPOSE 80`: documenta el puerto del servidor. La publicación al PC se realiza con `-p` al ejecutar el contenedor.

Si se modifica el código, se debe construir y publicar una nueva versión de la imagen para distribuir el cambio.

## Referencias
- https://hub.docker.com/_/php
- https://docs.docker.com/reference/cli/docker/login/
- https://docs.docker.com/reference/cli/docker/image/push/

La construcción, la prueba local y la publicación se deben completar en el equipo con Docker y la cuenta de Docker Hub.
