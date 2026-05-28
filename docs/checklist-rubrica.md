# Checklist de rubrica

| Item | Puntaje | Evidencia en el proyecto |
|---|---:|---|
| CMS | 3/3 | WordPress esta incluido en `wordpress/` y se ejecuta con la imagen `wordpress:latest` declarada en `docker-compose.yml`. |
| Tema | 3/3 | Tema personalizado `PUCP Clone` en `wordpress/wp-content/themes/pucp-clone/`, con `style.css`, `functions.php`, `header.php`, `footer.php` y `front-page.php`. |
| Contenido | 3/3 | `backup-pucp.sql` crea entradas, categorias, agenda, datos de portada, opciones del Customizer y servicios del campus. |
| Modulos | 3/3 | Plugin propio `PUCP Campus Tools` en `wordpress/wp-content/plugins/pucp-campus-tools/`, con tipo de contenido personalizado y shortcode `[pucp_servicios]`. |
| Docker | 3/3 | `docker-compose.yml` define los servicios `wordpress` y `db`, con puertos, variables de entorno y volumen para el codigo WordPress. |
| WhatRuns | 2/2 | `docs/evidencia-whatruns.md` documenta el procedimiento y las tecnologias esperadas al analizar `http://localhost:8085`. |
| Informe | 3/3 | `README.md` documenta requisitos, instalacion, restauracion de base de datos, acceso, estructura, componentes y comandos utiles. |

Total esperado: 20/20.

## Validacion recomendada antes de entregar

1. Ejecutar `docker compose up -d`.
2. Importar `backup-pucp.sql`.
3. Abrir `http://localhost:8085`.
4. Confirmar que la portada carga con el tema PUCP Clone.
5. Entrar a `http://localhost:8085/wp-admin` con `admin` / `admin`.
6. Revisar que el plugin `PUCP Campus Tools` aparezca activo en Plugins.
7. Usar WhatRuns en `http://localhost:8085` y guardar captura de las tecnologias detectadas.
