# Evidencia WhatRuns

## Objetivo

Comprobar con WhatRuns las tecnologias usadas por el sitio WordPress del laboratorio.

## Procedimiento

1. Levantar el proyecto con Docker:

```bash
docker compose up -d
docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql
```

2. Abrir el sitio en el navegador:

```text
http://localhost:8085
```

3. Ejecutar la extension WhatRuns sobre la pagina.

4. Guardar una captura de pantalla donde se vea la deteccion de tecnologias.

## Tecnologias que debe detectar WhatRuns

| Tecnologia | Motivo |
|---|---|
| WordPress | CMS principal del proyecto. |
| PHP | Lenguaje usado por WordPress y el tema personalizado. |
| MariaDB / MySQL | Base de datos usada por el servicio `wordpress_db`. |
| Apache / HTTP Server | Servidor web incluido en la imagen oficial de WordPress. |
| jQuery | Encolado desde WordPress en `functions.php`. |
| Bootstrap | Encolado por el tema `PUCP Clone`. |
| Google Font API | El tema carga Montserrat y Roboto desde Google Fonts. |

## Evidencia del codigo

- `docker-compose.yml` declara WordPress y MariaDB.
- `wordpress/wp-content/themes/pucp-clone/functions.php` encola Bootstrap, jQuery, Google Fonts y estilos del tema.
- `wordpress/wp-content/plugins/pucp-campus-tools/pucp-campus-tools.php` agrega un modulo/plugin propio al CMS.

## Nota para la entrega

Si la rubrica exige una captura visual, agregar la imagen tomada con WhatRuns a esta carpeta `docs/` antes de subir el trabajo final.
