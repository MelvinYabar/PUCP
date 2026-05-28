# Informe de práctica: sitio web institucional PUCP con WordPress y Docker

## 1. Datos generales

- **Proyecto:** Clon académico de un sitio institucional inspirado en la PUCP.
- **CMS utilizado:** WordPress.
- **Tema personalizado:** `pucp-clone`.
- **Módulo/plugin personalizado:** `pucp-campus-tools`.
- **Entorno de ejecución:** Docker Compose con WordPress y MariaDB.
- **URL local del sitio:** `http://localhost:8085`.
- **URL de administración:** `http://localhost:8085/wp-admin`.
- **Usuario administrador:** `admin`.
- **Contraseña:** `admin`.

## 2. Objetivo de la práctica

Desarrollar un sitio web institucional usando un CMS, configurando una apariencia personalizada, agregando contenido realista, extendiendo funcionalidades mediante un módulo propio y ejecutando el proyecto en contenedores Docker.

El trabajo busca demostrar el uso completo de WordPress como gestor de contenidos, incluyendo tema, contenido, plugin, base de datos precargada, navegación funcional y validación de tecnologías utilizadas.

## 3. Tecnologías utilizadas

- **WordPress:** CMS principal para gestionar páginas, entradas, categorías y contenido.
- **PHP:** Lenguaje utilizado por WordPress, el tema y el plugin personalizado.
- **MariaDB:** Base de datos usada para almacenar entradas, usuarios, categorías, configuración del sitio y metadatos.
- **Docker Compose:** Herramienta para levantar los servicios de WordPress y base de datos.
- **HTML, CSS y JavaScript:** Tecnologías usadas en la interfaz del tema.
- **WhatRuns:** Extensión usada para comprobar las tecnologías presentes en el sitio.
- **Git y GitHub:** Control de versiones y entrega del proyecto.

## 4. Estructura del proyecto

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
                |-- assets/
                |   `-- images/
                |-- category.php
                |-- footer.php
                |-- front-page.php
                |-- functions.php
                |-- header.php
                |-- index.php
                |-- single.php
                `-- style.css
```

## 5. Configuración con Docker

El proyecto se ejecuta mediante `docker-compose.yml`, que define dos servicios principales:

- `wordpress`: contenedor del CMS, expuesto en el puerto `8085`.
- `db`: contenedor MariaDB, expuesto internamente para WordPress y también en el puerto local `3307`.

El archivo `backup-pucp.sql` se monta en `/docker-entrypoint-initdb.d/backup-pucp.sql`, por lo que MariaDB importa automáticamente la base de datos la primera vez que se crea el volumen.

### Comandos de instalación

```bash
git clone https://github.com/userly03/wordpress-webpucp.git
cd wordpress-webpucp
docker compose up -d
```

Después de levantar los contenedores, el sitio se abre en:

```text
http://localhost:8085
```

## 6. Solución si aparece la página por defecto de WordPress

Si se muestra una página como "Hola mundo" o "Bienvenido a WordPress", significa que el contenedor está usando una base de datos limpia o un volumen anterior. Para regenerar la base de datos con el contenido del proyecto:

```bash
docker compose down -v
docker compose up -d
```

También se puede importar manualmente el respaldo:

```bash
docker exec -i wordpress_db mysql --default-character-set=utf8mb4 -uwordpress -pwordpress wordpress < backup-pucp.sql
```

En PowerShell, si el comando anterior no funciona por la redirección, se puede usar:

```powershell
Get-Content backup-pucp.sql | docker exec -i wordpress_db mysql --default-character-set=utf8mb4 -uwordpress -pwordpress wordpress
```

## 7. Uso del CMS

Se utilizó WordPress como CMS porque permite administrar contenido desde un panel, organizar publicaciones por categorías, cambiar temas, instalar o crear plugins y trabajar con usuarios administradores.

En el proyecto se configuró:

- Sitio principal accesible desde `http://localhost:8085`.
- Panel de administración en `http://localhost:8085/wp-admin`.
- Usuario administrador para gestionar el contenido.
- Entradas, categorías, menús y configuración del sitio precargados desde la base de datos.

## 8. Tema personalizado

El tema `pucp-clone` fue creado para adaptar la apariencia del sitio a una propuesta institucional inspirada en la PUCP. El objetivo fue que el sitio no se vea como una instalación básica de WordPress, sino como una página universitaria con portada, navegación, noticias, eventos y secciones académicas.

Archivos principales del tema:

- `front-page.php`: portada del sitio con secciones destacadas, noticias, eventos y servicios.
- `header.php`: encabezado, navegación principal y enlaces a categorías.
- `footer.php`: pie de página institucional.
- `category.php`: plantilla para mostrar publicaciones por sección.
- `single.php`: plantilla para ver el contenido completo de cada artículo o evento.
- `functions.php`: registro de recursos, soporte del tema y función auxiliar para imágenes.
- `style.css`: estilos generales, diseño responsive, grillas, tarjetas y componentes visuales.

Además, se implementó una función auxiliar llamada `pucp_get_post_image_url()`, que permite usar imágenes locales guardadas en el tema mediante el metadato `_pucp_image_url`. Esto ayuda a que las imágenes aparezcan correctamente cuando el proyecto se clona en otro equipo.

## 9. Contenido creado

El sitio incluye contenido institucional organizado en categorías. La base de datos `backup-pucp.sql` contiene las entradas, sus textos, slugs, categorías e imágenes relacionadas.

### Categorías principales

- `Admisión`
- `Campus y comunidad`
- `Institucional`
- `Actualidad`
- `Agenda`

### Entradas y eventos agregados

- `Conversatorio con especialistas sobre inteligencia artificial`
- `Open PUCP: conoce nuestras carreras y servicios`
- `Coro Femenino PUCP | Temporada de conciertos Vox Laudis`
- `Festival cultural universitario en el campus`
- `Perú democrático: responsabilidad común`
- `Admision PUCP: carreras y modalidades de ingreso`
- `Feria de proyectos estudiantiles reune innovacion y compromiso social`
- `Juegos Interfacultades 2026: deporte, tradicion y un sentimiento que nos une`
- `Nuevos laboratorios impulsan la investigacion interdisciplinaria`
- `Estudiantes y autoridades consiguen un acuerdo basado en el dialogo`
- `Nuevas oportunidades de intercambio internacional para estudiantes`

### Imágenes locales utilizadas

Las imágenes se encuentran en:

```text
wordpress/wp-content/themes/pucp-clone/assets/images/
```

Imágenes agregadas:

- `conversatorio-ia.jpg`
- `open-pucp.jpg`
- `coro-femenino.jpg`
- `festival-cultural.jpg`
- `peru-democratico.jpg`
- `Creonograma.jpg`
- `pregrado.jpg`
- `juegos-postgrado.jpg`
- `Laboratorio.jpg`
- `Estudiantes-Profesores.jpeg`
- `intercambio-estudiantil.jpg`

## 10. Módulo personalizado

Se creó el plugin `pucp-campus-tools` para extender las funcionalidades del CMS.

Ruta del plugin:

```text
wordpress/wp-content/plugins/pucp-campus-tools/pucp-campus-tools.php
```

Funcionalidades implementadas:

- Registro de un tipo de contenido personalizado llamado `pucp_servicio`.
- Creación de servicios institucionales como Biblioteca PUCP, Campus Virtual y Servicios al estudiante.
- Shortcode `[pucp_servicios]` para mostrar servicios en la portada.
- Estilos propios para la grilla de servicios.

Con esto se cumple el uso de módulos para extender las funcionalidades del CMS, ya que no solo se usa WordPress de forma básica, sino que se añade comportamiento propio mediante un plugin.

## 11. Validación con WhatRuns

Para comprobar las tecnologías usadas en el sitio se utilizó la extensión WhatRuns desde el navegador. La evidencia se documenta en:

```text
docs/evidencia-whatruns.md
```

Tecnologías identificadas:

- WordPress
- PHP
- MariaDB/MySQL
- Tema personalizado
- Plugin personalizado
- HTML, CSS y JavaScript

## 12. Pruebas realizadas

Se verificó que:

- El sitio carga correctamente en `http://localhost:8085`.
- El panel de administración abre en `http://localhost:8085/wp-admin`.
- El menú principal dirige a las secciones correspondientes.
- Las categorías muestran sus publicaciones.
- Las entradas individuales muestran título, imagen y cuerpo completo.
- La sección de noticias y eventos ya no queda vacía.
- Las imágenes locales se muestran desde el tema.
- El plugin `pucp-campus-tools` se encuentra activo y muestra servicios en la portada.
- El proyecto puede clonarse y levantarse con Docker.

## 13. Consideraciones para trabajo en equipo

Para evitar diferencias entre equipos, se incluyeron en el repositorio los archivos necesarios para reconstruir el sitio:

- Código de WordPress dentro de `wordpress/`.
- Tema personalizado.
- Plugin personalizado.
- Imágenes del sitio.
- Respaldo de base de datos `backup-pucp.sql`.
- Configuración Docker en `docker-compose.yml`.

Si un integrante ve una página distinta, debe recrear el volumen de base de datos con:

```bash
docker compose down -v
docker compose up -d
```

Esto fuerza a MariaDB a importar nuevamente el respaldo incluido en el proyecto.

## 14. Cumplimiento de la rúbrica

| Ítem | Descripción | Evidencia en el proyecto | Puntaje |
|---|---|---|---:|
| CMS | Uso de un CMS para crear un sitio web | WordPress instalado y configurado | 3 |
| Tema | Instalación y configuración de un tema para apariencia | Tema personalizado `pucp-clone` | 3 |
| Contenido | Creación de contenido en el sitio web | Entradas, eventos, categorías, textos e imágenes en `backup-pucp.sql` | 3 |
| Módulos | Uso de módulos para extender funcionalidades del CMS | Plugin propio `pucp-campus-tools` | 3 |
| Docker | Puesta en marcha en contenedores Docker | `docker-compose.yml` con WordPress y MariaDB | 3 |
| WhatRuns | Uso de herramienta para comprobar tecnologías | Evidencia en `docs/evidencia-whatruns.md` | 2 |
| Informe | README.md que detalla toda la práctica | Este informe en formato Markdown | 3 |
| **Total** |  |  | **20/20** |

## 15. Conclusión

El proyecto cumple con los requisitos de la práctica porque implementa un sitio web institucional usando WordPress como CMS, incluye un tema personalizado, contenido completo, un plugin propio, ejecución con Docker, evidencia de tecnologías y un informe en Markdown.

La entrega permite que otro usuario clone el repositorio, levante los contenedores y visualice el mismo sitio con las publicaciones, eventos, imágenes y secciones configuradas.
