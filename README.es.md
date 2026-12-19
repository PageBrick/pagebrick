<p align="center"><picture><source media="(prefers-color-scheme: dark)" srcset="docs/brand/svg/pagebrick-logo-horizontal-negativo.svg"><img src="docs/brand/svg/pagebrick-logo-horizontal.svg" alt="PageBrick" width="320"></picture></p>

<p align="center"><a href="README.md">English</a> · <a href="README.pt-BR.md">Português</a> · <b>Español</b></p>

<p align="center">
<a href="https://github.com/PageBrick/pagebrick/releases/latest"><img src="https://img.shields.io/github/v/release/PageBrick/pagebrick?label=versión&color=D24E2B" alt="versión"></a>
<a href="https://github.com/PageBrick/pagebrick/actions/workflows/tests.yml"><img src="https://img.shields.io/github/actions/workflow/status/PageBrick/pagebrick/tests.yml?branch=main&label=pruebas" alt="pruebas"></a>
<a href="LICENSE"><img src="https://img.shields.io/github/license/PageBrick/pagebrick?label=licencia" alt="licencia"></a>
<img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4" alt="PHP 8.2+">
</p>

<p align="center"><img src="docs/media/editing.gif" alt="Editando la página de inicio en el panel de PageBrick: la página cambia junto al formulario mientras se escribe el título, se arrastra una sección a otro lugar y Publicar lo pone en el sitio" width="860"></p>

Un CMS sencillo y de código abierto para cualquier tipo de sitio: una página personal, un proyecto, un club, una tienda o una empresa. Cualquier persona lo instala, sin conocimientos técnicos, y publica su sitio con un diseño listo; quien desarrolla crea sus propios temas sobre una estructura ordenada, con total libertad en el front-end y la garantía de que las actualizaciones no romperán los sitios entregados.

## Cinco pilares: actualizaciones que no rompen el sitio

Hacer clic en **Actualizar** nunca debe romper un sitio que alguien construyó. Cada promesa se comprueba con pruebas automáticas en cada versión ([cómo se garantiza](docs/es/compatibilidad.md)).

<p align="center"><img src="docs/media/five-pillars.es.svg" alt="Los cinco pilares de las actualizaciones de PageBrick: API congelada, sitio congelado, revisado antes, revisado después, tus archivos intactos." width="860"></p>

| | Pilar | La promesa |
|---|---|---|
| 1 | **Una API congelada** | Todo lo que usan los temas y plugins está listado y versionado. Dentro de una versión, nada se quita ni cambia. |
| 2 | **Un sitio congelado** | Un sitio real hecho con la 1.0 debe entregar el mismo HTML, byte por byte, en cada versión nueva. |
| 3 | **Revisado antes** | Si un plugin activo o el tema no está listo para la versión nueva, el panel dice cuál y espera. |
| 4 | **Revisado después** | La primera visita tras la actualización abre todas las páginas. Si una falla, la versión anterior vuelve sola. |
| 5 | **Tus archivos intactos** | La actualización reemplaza el núcleo y el tema estándar del propio PageBrick. Tus temas, plugins, fotos y configuración quedan tal como están. |

## Qué hace

- Instalador por pasos (idioma, comprobación del servidor, base de datos, sitio) que crea un sitio de ejemplo terminado: Inicio, Nosotros, Servicios, Contacto y Política de privacidad, con fotos. En portugués, inglés, español o italiano.
- Páginas con campos, secciones que quien edita puede ocultar, historial con "restaurar", borradores y vista previa.
- Logo, color y estilo de fuente en **Configuración → Apariencia** (administradores); WhatsApp, datos de contacto y redes sociales en **Contacto**.
- Temas que puedes cambiar sin perder contenido, con vista previa privada antes de activarlos.
- Formulario de contacto (mensajes en el panel y por correo electrónico, protección contra spam sin captcha) y un blog con categorías, como plugins oficiales.
- Tienda de plugins y temas con paquetes firmados, subida de .zip, actualizaciones con copia de seguridad, "volver a una versión anterior" y deshacer automático si una versión nueva falla.
- Cortacircuitos (protección automática): un plugin o tema roto se desactiva solo y el sitio sigue en línea. Modo seguro con enlace de rescate.
- Actualizaciones de PageBrick en un clic, que después revisan todo el sitio y vuelven atrás solas si algo se rompió.
- Sitios en más de un idioma: el principal en la raíz y los demás en /pt-br, /es-es, /en-us o /it-it, con páginas, menús y textos traducidos.
- Una barra discreta en el sitio para quien ha iniciado sesión en el panel: el camino de vuelta, acciones rápidas y una vista en vivo que recarga la página cuando se guarda algo.
- Panel limpio, con menú lateral, claro, oscuro o el del sistema (el predeterminado), que cada persona elige en el menú de su cuenta.
- API de contenido (JSON) para front-ends hechos con Next.js, Astro o cualquier otro framework.
- Interruptores de "En construcción" y "En mantenimiento": los visitantes ven un aviso, quien inició sesión ve el sitio.
- SEO básico (título y descripción por página, direcciones amigables, sitemap.xml, robots.txt), imágenes redimensionadas a WebP, sin cookies para los visitantes (salvo que el dueño active Google Analytics o el píxel de Meta, y entonces solo después de que el visitante acepte).
- Dos roles: Administrador (instala, temas, plugins y ajustes) y Editor (escribe el contenido).

## Requisitos

PHP 8.2+ con `pdo_mysql` y `gd`, MySQL 5.7+ o MariaDB 10.4+, y Apache con `mod_rewrite`: cualquier alojamiento (hosting) con cPanel.

## Instalación

1. Descarga `pagebrick-x.y.z.zip` desde [Releases](https://github.com/pagebrick/pagebrick/releases) y sube el contenido de su carpeta `pagebrick/` a tu alojamiento.
2. Crea una base de datos MySQL (en cPanel: "MySQL Databases").
3. Abre la dirección del sitio y completa el instalador.

## Para desarrolladores

- [Crear un tema](docs/es/temas.md): el front-end es todo tuyo.
- [Crear un plugin](docs/es/plugins.md)
- [API de contenido (headless)](docs/es/headless.md): el contenido en JSON, para front-ends hechos fuera de PageBrick.
- [La promesa de compatibilidad](docs/es/compatibilidad.md): por qué las actualizaciones no rompen tus sitios.
- [Publicación: catálogo, firmas y versiones](docs/es/publicacion.md)

### Desarrollo local

```bash
docker compose up -d --build
docker compose exec app composer install
```

Abre http://localhost:8080. En el instalador usa el servidor `db`, la base de datos `pagebrick`, el usuario `pagebrick` y la contraseña `pagebrick`.

Cuentas de prueba para el desarrollo local: `admin@pagebrick.test` (administrador) y `editor@pagebrick.test` (editor), ambas con la contraseña `pagebrick-local`.

Mailpit captura los correos que envía el sitio local en http://localhost:8025. Para usarlo, configura el servidor `mailpit`, el puerto `1025` y la seguridad "Ninguna" en **Configuración → Correo electrónico**.

Pruebas:

```bash
docker compose exec app vendor/bin/phpunit
```

Para empezar de cero: borra `config.php` y ejecuta `docker compose down -v`.

## Licencia

[MIT](LICENSE). Creado por [Alcateia Digital](https://alcateia.digital). Incluye el editor [TipTap](https://tiptap.dev) y [ProseMirror](https://prosemirror.net) (MIT), [PHPMailer](https://github.com/PHPMailer/PHPMailer) (LGPL 2.1), las fuentes Public Sans, Fraunces y Nunito (OFL) y fotos de ejemplo de dominio público (CC0).
