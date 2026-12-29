# miApp - API REST con Docker Compose

API REST orientada a servicios para gestion de usuarios sobre MariaDB y PHP/Apache, orquestada con un unico docker-compose.yml.

## Estructura del proyecto

- backend/src/db.php: conexion PDO mediante variables de entorno (DB_HOST, DB_NAME, DB_USER, DB_PASS).
- backend/src/UsuarioService.php: logica de negocio y CRUD sobre bd_ventas.usuarios.
- backend/src/usuarios.php: controlador REST en JSON.
- backend/Dockerfile: imagen PHP/Apache.
- init.sql: inicializacion de bd_ventas y tabla usuarios.
- docker-compose.yml: orquestacion de contenedores sin conflicto con servicios nativos.
- .gitignore y README.md.

## Alcance y excepciones acordadas

- Frontend (React): omitido, validado via servicios REST en Postman.
- Automatizacion Bash: no utilice scripts de automatizacion Bash; el despliegue y las verificaciones en MariaDB se ejecutaron de forma manual y controlada.

## Despliegue y pruebas

1. Levantar servicios: docker compose up -d --build
2. Probar en Postman (http://<IP_SERVIDOR>:8080/usuarios.php): GET, POST, PUT y DELETE.
