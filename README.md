# Clon de la PUCP en WordPress con Docker

Proyecto de laboratorio que usa WordPress como CMS, Docker para la puesta en marcha, un tema personalizado `PUCP Clone`, contenido importable y un plugin propio llamado `PUCP Campus Tools`.

## Ejecucion

```bash
docker compose up -d
docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql
```

Abrir:

```text
http://localhost:8085
```

Panel de administracion:

```text
http://localhost:8085/wp-admin
```

Usuario: `admin`
Contrasena: `admin`

## Evidencia de rubrica

- CMS: WordPress.
- Tema: `wordpress/wp-content/themes/pucp-clone`.
- Contenido: `backup-pucp.sql` crea noticias, agenda, categorias y servicios.
- Modulo: `wordpress/wp-content/plugins/pucp-campus-tools`.
- Docker: `docker-compose.yml` levanta WordPress y MariaDB.
- WhatRuns: validar `http://localhost:8085` y guardar captura.
- Informe: este README mas `docs/checklist-rubrica.md`.
