# Clon de la PUCP en WordPress con Docker

Proyecto de laboratorio que implementa una replica academica del sitio principal de la PUCP usando WordPress como CMS, un tema personalizado, un modulo/plugin propio, contenido cargado por base de datos y ejecucion en contenedores Docker.

## Requisitos

- Docker Desktop instalado y en ejecucion.
- Navegador web.
- Extension WhatRuns instalada en el navegador para validar tecnologias.

## Puesta en marcha

1. Clonar el repositorio.

```bash
git clone https://github.com/userly03/wordpress-webpucp.git
cd wordpress-webpucp
```

2. Levantar los contenedores.

```bash
docker compose up -d
```

3. Restaurar la base de datos con el tema, modulo y contenido de ejemplo.

```bash
docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql
```

4. Abrir el sitio.

```text
http://localhost:8085
```

## Acceso administrativo

- URL: `http://localhost:8085/wp-admin`
- Usuario: `admin`
- Contrasena: `admin`

> Luego de ingresar por primera vez, se recomienda cambiar la contrasena desde Usuarios -> Perfil.

## Estructura del proyecto

```text
wordpress-webpucp/
|-- docker-compose.yml
|-- backup-pucp.sql
|-- README.md
|-- docs/
|   |-- checklist-rubrica.md
|   `-- evidencia-whatruns.md
`-- wordpress/
    `-- wp-content/
        |-- plugins/
        |   `-- pucp-campus-tools/
        |       `-- pucp-campus-tools.php
        `-- themes/
            `-- pucp-clone/
                |-- header.php
                |-- footer.php
                |-- front-page.php
                |-- functions.php
                `-- style.css
```

## Componentes implementados

### CMS

El proyecto usa WordPress como CMS. El contenedor `wordpress_app` ejecuta WordPress y se conecta a MariaDB mediante el servicio `db` definido en `docker-compose.yml`.

### Tema

El tema personalizado se llama `PUCP Clone` y esta en:

```text
wordpress/wp-content/themes/pucp-clone/
```

Incluye plantillas para cabecera, portada, pie de pagina, estilos propios y uso del Customizer para editar la seccion "PUCP en Cifras".

### Contenido

El archivo `backup-pucp.sql` crea contenido inicial:

- Noticias de portada.
- Entradas de agenda.
- Categorias como Actualidad, Campus y comunidad, Institucional, Agenda y Admision.
- Datos configurables de "PUCP en Cifras".
- Servicios del campus usados por el modulo propio.

### Modulo / Plugin

El plugin propio `PUCP Campus Tools` esta en:

```text
wordpress/wp-content/plugins/pucp-campus-tools/pucp-campus-tools.php
```

Funcionalidades:

- Registra el tipo de contenido `pucp_servicio`.
- Expone el shortcode `[pucp_servicios]`.
- Agrega estilos propios para mostrar servicios academicos.
- Queda activado desde `backup-pucp.sql`.

### Docker

`docker-compose.yml` levanta dos servicios:

- `wordpress_app`: WordPress en `http://localhost:8085`.
- `wordpress_db`: MariaDB 10.11 en el puerto local `3307`.

### WhatRuns

La evidencia y pasos de validacion estan documentados en:

```text
docs/evidencia-whatruns.md
```

## Comandos utiles

Ver contenedores activos:

```bash
docker compose ps
```

Detener el proyecto:

```bash
docker compose down
```

Reiniciar desde cero, incluyendo la base de datos:

```bash
docker compose down -v
docker compose up -d
docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql
```

## Checklist de calificacion

El detalle punto por punto esta en:

```text
docs/checklist-rubrica.md
```
