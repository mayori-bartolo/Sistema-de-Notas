# 🎓 SAM – Sistema de Notas Académicas

Sistema web de gestión de notas académicas desarrollado en PHP y MySQL para administrar estudiantes, docentes, cursos, calificaciones y asistencia.

## 📌 Información del proyecto

- **Nombre:** Sistema de Notas Académicas (SAM)
- **Tipo:** Aplicación web
- **Lenguaje:** PHP 8.2
- **Base de datos:** MySQL 8.0
- **Servidor web:** Apache
- **Contenedores:** Docker y Docker Compose
- **Administración de BD:** phpMyAdmin

## 🚀 Funcionalidades

- Inicio de sesión por roles.
- Panel de administración.
- Gestión de estudiantes.
- Gestión de docentes.
- Gestión de cursos.
- Registro y consulta de notas.
- Control de asistencia.
- Historial académico.
- Importación de notas mediante CSV.
- Reportes académicos.
- Configuración del sistema.
- Consulta de información académica.

## 👥 Roles del sistema

| Rol | Funcionalidad |
|---|---|
| Administrador | Gestiona usuarios y configuración. |
| Docente | Gestiona notas y asistencia. |
| Estudiante | Consulta su información académica. |

## 🛠️ Tecnologías utilizadas

- PHP 8.2
- MySQL 8.0
- HTML5
- CSS3
- JavaScript
- Docker Desktop
- Docker Compose
- phpMyAdmin
- Apache

## 🐳 Instalación con Docker

### 1. Clonar el repositorio

```bash
git clone https://github.com/mayori-bartolo/Sistema-de-Notas.git
```

### 2. Ingresar a la carpeta

```bash
cd Sistema-de-Notas
```

### 3. Crear el archivo .env

```env
MYSQL_ROOT_PASSWORD=CAMBIAR_ESTA_CONTRASENA
```

### 4. Construir e iniciar los contenedores

```bash
docker compose up -d --build
```

### 5. Comprobar los contenedores

```bash
docker compose ps
```

## 🌐 Acceso al sistema

Una vez iniciados los contenedores, ingresar a:

| Servicio | Dirección |
|---|---|
| Sistema SAM | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| MySQL | localhost:3307 |

## 🗄️ Base de datos

- Nombre: `sam`
- Motor: MySQL 8.0
- Usuario: `root`
- Contraseña: La definida en el archivo `.env`.

La base de datos se inicializa automáticamente desde:

```text
sql/sam.sql
```

**Nota:** La importación automática se realiza cuando MySQL inicializa por primera vez su volumen de datos.

## 🔐 Usuarios de demostración

| Usuario | Contraseña | Rol |
|---|---|---|
| admin | 123456 | Administrador |
| cmendoza | 123456 | Docente |
| atorres | 123456 | Estudiante |

Los usuarios son datos de demostración. Cambiar las contraseñas antes de utilizar el sistema en producción.

## 📁 Estructura del proyecto

```text
sam/
│
├── assets/
│   ├── plantilla_notas.csv
│   └── style.css
│
├── includes/
│   └── boot.php
│
├── pages/
│   ├── asistencia.php
│   ├── config.php
│   ├── crud.php
│   ├── historial.php
│   ├── importar.php
│   ├── inicio_admin.php
│   ├── inicio_doc.php
│   ├── inicio_est.php
│   ├── notas.php
│   ├── notas_reg.php
│   ├── perfil.php
│   └── reportes.php
│
├── sql/
│   └── sam.sql
│
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .env
├── index.php
├── app.php
├── logout.php
└── README.md
```

## ⚙️ Comandos Docker

Iniciar:

```bash
docker compose up -d
```

Detener:

```bash
docker compose stop
```

Reiniciar:

```bash
docker compose restart
```

Ver contenedores:

```bash
docker compose ps
```

Ver registros:

```bash
docker compose logs
```

Detener contenedores:

```bash
docker compose down
```

**Importante:** No utilizar `docker compose down -v` si deseas conservar los datos de MySQL.

## 📦 Publicación en Docker Hub

Construir la imagen:

```bash
docker compose build web
```

Iniciar sesión:

```bash
docker login
```

Etiquetar la imagen:

```bash
docker tag sam-web:latest TU_USUARIO/sam-notas:1.0
```

Publicar:

```bash
docker push TU_USUARIO/sam-notas:1.0
```

Reemplazar `TU_USUARIO` por el nombre de usuario de Docker Hub.

## 👩‍💻 Desarrolladora

**Mayori Iveth Bartolo Huaman**

Programa de Estudios: Diseño y Programación Web

Institución: IESTP Santiago Antúnez de Mayolo

Año: 2026

---

*SAM – Sistema de Notas Académicas. Proyecto desarrollado con fines académicos y de aprendizaje.*