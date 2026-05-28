# Clon de la PUCP en WordPress con Docker

Proyecto de laboratorio con WordPress como CMS, tema personalizado `PUCP Clone`, plugin propio `PUCP Campus Tools`, contenido precargado y ejecucion en Docker.

## Requisitos

- Docker Desktop instalado y en ejecucion.
- Navegador web.
- Extension WhatRuns para validar tecnologias.

## Instalacion paso a paso

### 1. Clonar el repositorio

```bash
git clone https://github.com/userly03/wordpress-webpucp.git
cd wordpress-webpucp
```

### 2. Levantar WordPress con Docker

```bash
docker compose up -d
```

La primera vez, MariaDB importa automaticamente `backup-pucp.sql`.

Si ya habias levantado el proyecto antes y ves la pagina por defecto de WordPress, reinicia el volumen de base de datos:

```bash
docker compose down -v
docker compose up -d
```

Tambien puedes importar manualmente:

```bash
docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql
```

### 3. Abrir en el navegador

```text
http://localhost:8085
```

## Acceso al sitio

- URL admin: `http://localhost:8085/wp-admin`
- Usuario: `admin`
- Contrasena: `admin`

## Estructura del proyecto

```text
wordpress-webpucp/
|-- docker-compose.yml
|-- backup-pucp.sql
|-- README.md
|-- docs/
|-- wordpress/
|   `-- wp-content/
|       |-- plugins/
|       |   `-- pucp-campus-tools/
|       `-- themes/
|           `-- pucp-clone/
```

## Evidencia para la rubrica

- CMS: WordPress.
- Tema: `wordpress/wp-content/themes/pucp-clone`.
- Contenido: `backup-pucp.sql`.
- Modulo: `wordpress/wp-content/plugins/pucp-campus-tools`.
- Docker: `docker-compose.yml`.
- WhatRuns: documentado en `docs/evidencia-whatruns.md`.
- Informe: este README y `docs/checklist-rubrica.md`.

## Solucion de problemas

Si aparece "Hola mundo" o "Bienvenido a WordPress", significa que estas viendo una base de datos limpia. Ejecuta:

```bash
docker compose down -v
docker compose up -d
```

Luego abre `http://localhost:8085`.
