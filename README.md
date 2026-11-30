# Sendero Digital — Panel de administración académica

**Sendero Digital** es una aplicación web para administrar un centro de capacitación. Desde un único panel, el administrador gestiona a los **estudiantes**, los **pagos** de matrícula, la oferta de **cursos** y la emisión de **certificados**. También consulta indicadores en un **dashboard** y en una sección de **analíticas**, y exporta reportes en Excel (CSV) y PDF.

El sistema está hecho con PHP 8 sin frameworks y MySQL. Separa vistas, controladores y modelos, y pone énfasis en la integridad de los datos y la seguridad.

---

## Tabla de contenidos

1. [Funcionalidades](#1-funcionalidades)
2. [Tecnologías](#2-tecnologías)
3. [Arquitectura](#3-arquitectura)
4. [Estructura del proyecto](#4-estructura-del-proyecto)
5. [Base de datos](#5-base-de-datos)
6. [Seguridad](#6-seguridad)
7. [Instalación y ejecución](#7-instalación-y-ejecución)
8. [Reglas de negocio](#8-reglas-de-negocio)
9. [Diseño y documentación](#9-diseño-y-documentación)
10. [Convenciones de código](#10-convenciones-de-código)
11. [Limitaciones conocidas y trabajo pendiente](#11-limitaciones-conocidas-y-trabajo-pendiente)
12. [Autor](#12-autor)

---

## 1. Funcionalidades

### Acceso al sistema
- **Inicio de sesión** del administrador con correo y contraseña (`index.php`).
- La opción "Recordarme", el aviso de Bloq Mayús y el botón para mostrar u ocultar la contraseña.
- **Cierre de sesión** desde el menú lateral o desde el menú del usuario.
- Pantalla de **recuperación de contraseña** (`src/pages/recuperar.php`). Ver la sección [11](#11-limitaciones-conocidas-y-trabajo-pendiente).

### Dashboard (`overview.php`)
- Indicadores del periodo: estudiantes registrados, pagos validados (con su monto), cursos activos y certificados emitidos.
- Filtro por periodo: este mes, hoy, semana o año.
- Tabla de **pagos por validar**, **actividad reciente**, **estado de los cursos** (inscritos por curso) y **accesos rápidos**.

### Estudiantes (`clientes.php`)
- CRUD completo: registrar, listar, editar y dar de baja.
- Campos: nombres completos, DNI (8 dígitos), correo, celular (9 dígitos, empieza con 9) y estado (*matriculado*, *pendiente* o *inactivo*).
- Búsqueda por nombre, DNI o correo; filtros por estado y por rango de fechas de registro; paginación.
- Conteo por estado en la cabecera.
- Al dar de baja, el estudiante se elimina solo si no tiene historial. Si ya tiene matrículas, pagos o certificados, pasa a estado **inactivo**.

### Pagos (`pagos.php`)
- Registro de pagos: estudiante, curso, monto, fecha, método (transferencia, Yape, Plin, tarjeta o efectivo) y **comprobante adjunto** (PDF, JPG o PNG de hasta 5 MB).
- Cada pago recibe automáticamente una referencia `REF-0001`, `REF-0002`, …
- Flujo de estados: **pendiente → validado** o **anulado**.
- Al **validar** un pago, el estudiante queda matriculado en el curso y, si estaba *pendiente*, pasa a *matriculado*. Todo ocurre en una sola transacción.
- **Anular**: el pago no se borra porque es un registro contable; solo cambia su estado.
- Filtros por estado, método, curso y fechas; búsqueda por cliente, DNI o referencia.
- Muestra el total validado del mes y el conteo por estado.
- Los comprobantes se consultan con un enlace protegido que exige sesión iniciada.

### Cursos (`cursos.php`)
- CRUD de cursos: nombre, descripción, modalidad (presencial, virtual o híbrido), duración en semanas, costo, cupo y estado activo o inactivo.
- Muestra los inscritos frente al cupo de cada curso.
- **Desactivar o eliminar**: un curso con historial solo se desactiva; uno sin historial puede eliminarse.

### Certificación (`certificados.php`)
- **Emisión** de certificados con un código único `SD-AAAA-NNNN`.
- Antes de emitir se comprueban los requisitos: un **pago validado** y el **curso aprobado** para ese estudiante.
- Desde esta misma sección se puede **marcar como aprobado** el curso de un estudiante matriculado.
- **Regenerar**: conserva el código, el estudiante y el curso, actualiza la fecha y cambia el estado a *regenerado*.
- **Anular**: el certificado pasa a estado *anulado* y no se borra.
- **Vista imprimible** de cada certificado en A4 horizontal, con opción de guardarla como PDF (`certificado.php`).

### Analíticas (`analiticas.php`)
- Indicadores clave: ingresos validados, tasa de aprobación, tasa de certificación y ocupación de cupos.
- Gráfico de **ingresos validados por mes**, dibujado con Canvas.
- Distribución por **método de pago**, **embudo académico** (registrados → matriculados → aprobados → certificados), distribución de estudiantes por estado y de cursos por modalidad.
- Tabla de **rendimiento por curso**.
- Periodos: últimos 3 meses, últimos 6 meses, este año o histórico. La vista se puede imprimir o guardar como PDF.

### Reportes y exportación
- Cada módulo tiene un menú **Exportar** con dos opciones:
  - **Excel**: CSV en UTF-8 con BOM, compatible con Excel (`controllers/list/exportar.php`).
  - **PDF**: reporte imprimible en A4 horizontal con los filtros aplicados (`pages/reporte.php`).

### Interfaz
- Diseño **responsivo**:
  - En escritorio, menú lateral fijo que se puede contraer para dejar solo los íconos. El estado se recuerda.
  - En móvil, el menú es deslizable.
- Formularios laterales que pasan de "nuevo" a "editar" sin recargar la página. Si hay un error de validación, se conserva lo escrito.
- Diálogos de confirmación para las acciones destructivas.
- Mensajes de éxito o error después de cada operación.
- Fondo animado ("aurora") que respeta `prefers-reduced-motion`.

---

## 2. Tecnologías

| Capa | Tecnología |
|---|---|
| Lenguaje del servidor | PHP 8.x, sin frameworks ni dependencias de Composer |
| Base de datos | MySQL 5.7+ / MariaDB, con el motor InnoDB y `utf8mb4` |
| Acceso a datos | PDO con consultas preparadas nativas |
| Estilos | Tailwind CSS v4 con clases propias en `assets/css/` |
| Interacción | JavaScript nativo (*vanilla*) en `assets/js/` |
| Íconos | Flaticon UIcons (Regular Rounded) |
| Entorno local | MAMP (Apache + PHP + MySQL, puerto 8889) |
| Contenedor | Docker (`php:8.3-apache`) |
| Diseño | Excalidraw (mockups) y yEd/GraphML (modelo conceptual) |

---

## 3. Arquitectura

El proyecto aplica una separación en capas al estilo **MVC**, sin framework:

```
Navegador ──GET──▶  src/pages/X.php            (Vista)
                         │ require
                         ▼
                    src/controllers/list/X.php  (lee filtros) ──▶ src/models/list/X.php ──▶ MySQL
                         
Formulario ──POST──▶ src/controllers/{add|update|delete}/X.php
                         │ 1. exigir_login()          → sesión válida
                         │ 2. exigir_post()           → método POST + token CSRF
                         │ 3. validate/X.php          → limpia y valida los datos
                         │ 4. models/{add|update|delete}/X.php → SQL
                         │ 5. flash()                 → mensaje de éxito o error
                         ▼ 6. volver()                → redirección 303 a la página
```

- **Vistas** (`src/pages/`): generan el HTML. No contienen SQL.
- **Controladores** (`src/controllers/`): reciben la petición, validan y deciden la respuesta. Se agrupan por operación: `list`, `add`, `update`, `delete` y `validate`.
- **Modelos** (`src/models/`): funciones que reciben la conexión `PDO` y ejecutan las consultas.
- **Módulos** (`src/modules/`): piezas de interfaz reutilizables, como `head`, el menú lateral, la barra superior, la paginación y el menú de exportación.
- **Configuración** (`src/config.php/`): la sesión, el CSRF, los mensajes *flash*, las redirecciones y el control de acceso.

Se usa el patrón **Post/Redirect/Get**: después de cada POST se redirige con el código 303, de modo que al recargar la página no se reenvía el formulario.

---

## 4. Estructura del proyecto

```
.
├── index.php                  # Inicio de sesión
├── database.sql               # Script de creación de la base de datos
├── dockerfile                 # Imagen php:8.3-apache
├── package.json               # Scripts para compilar Tailwind (opcional)
├── assets/
│   ├── css/                   # Estilos por página (app, layout, crud, pagos, cursos, ...)
│   ├── js/                    # Comportamiento por página (login, sidebar, pagos, ...)
│   └── favicon/
├── scripts/
│   └── crear-admin.php        # Crea un administrador desde la terminal (no accesible por web)
├── src/
│   ├── config.php/
│   │   ├── app.php            # Sesión, CSRF, flash, volver(), exigir_post()
│   │   └── auth.php           # usuario_actual(), exigir_login()
│   ├── connection/
│   │   └── connection.php     # db(): conexión PDO única
│   ├── controllers/
│   │   ├── AuthController.php # Login / logout
│   │   ├── add/               # Altas
│   │   ├── update/            # Ediciones, validación de pagos, aprobación de matrículas
│   │   ├── delete/            # Bajas, anulaciones, desactivaciones
│   │   ├── list/              # Datos de páginas, exportación, comprobantes, reportes
│   │   └── validate/          # Reglas de validación compartidas
│   ├── models/
│   │   ├── add/  update/  delete/  list/
│   ├── modules/               # Componentes de interfaz reutilizables
│   └── pages/                 # overview, clientes, pagos, cursos, certificados,
│                              # analiticas, certificado, reporte, recuperar
├── storage/
│   └── comprobantes/          # Comprobantes de pago subidos (fuera del alcance web)
└── extras/
    ├── mockups/               # Mockups de cada pantalla (.excalidraw)
    ├── diagramas/             # Modelo conceptual y diagrama de la BD (.graphml)
    └── docs/                  # Documentación auxiliar (AGENTS.md, CLAUDE.md, observaciones.md)
```

---

## 5. Base de datos

El script `database.sql` crea la base `sendero_digital` (`utf8mb4_unicode_ci`) con seis tablas:

| Tabla | Descripción | Restricciones principales |
|---|---|---|
| `usuarios` | Cuentas que acceden al panel (rol `administrador`) | `correo` único; contraseña guardada como hash; token de recuperación (SHA-256) con expiración |
| `estudiantes` | Datos personales y estado de matrícula | `dni` y `correo` únicos; `estado` ∈ {matriculado, pendiente, inactivo} |
| `cursos` | Oferta académica | `nombre` único; `modalidad` ∈ {presencial, virtual, hibrido}; costo, cupo, semanas y activo |
| `matriculas` | Relación estudiante–curso | par (`estudiante_id`, `curso_id`) único; indicador `aprobado` |
| `pagos` | Pagos de matrícula | `ref` única; `metodo` ∈ {transferencia, yape, plin, tarjeta, efectivo}; `estado` ∈ {pendiente, validado, anulado} |
| `certificados` | Certificados emitidos | `codigo` único; `estado` ∈ {vigente, regenerado, anulado} |

### Relaciones

```
estudiantes 1 ──< matriculas >── 1 cursos
estudiantes 1 ──< pagos      >── 1 cursos
estudiantes 1 ──< certificados >─ 1 cursos
```

Todas las llaves foráneas usan `ON DELETE RESTRICT ON UPDATE CASCADE`. Así no se puede borrar un estudiante o un curso que tenga matrículas, pagos o certificados asociados. Para retirarlos se usan los estados *inactivo*, *anulado* o *desactivado*, y el historial se conserva.

---

## 6. Seguridad

| Medida | Implementación |
|---|---|
| Contraseñas | Se guardan con `password_hash` (bcrypt, costo 12). Se vuelven a cifrar automáticamente si cambia el algoritmo |
| Inicio de sesión de tiempo constante | Si el correo no existe, se verifica contra un hash ficticio del mismo costo, para no revelar qué correos están registrados |
| Mensajes de error | Son genéricos: "Correo o contraseña incorrectos" |
| Sesión | `session_regenerate_id()` al iniciar sesión; todas las páginas y controladores pasan por `exigir_login()` |
| CSRF | Cada formulario POST lleva un token de sesión que se comprueba en `exigir_post()` |
| Inyección SQL | Consultas preparadas nativas de PDO (`ATTR_EMULATE_PREPARES = false`) |
| XSS | Toda salida dinámica pasa por `htmlspecialchars()` |
| Subida de archivos | Límite de 5 MB y lista blanca de tipos MIME detectados con `finfo` (no por la extensión). Los archivos se renombran |
| Comprobantes | Se guardan en `storage/`, que `.htaccess` bloquea, y se sirven solo con sesión iniciada |
| Scripts de mantenimiento | `scripts/` está bloqueado para la web con `.htaccess` (`Require all denied`) y solo se ejecuta por CLI |
| Errores de base de datos | Se registran en el log del servidor; el usuario ve un mensaje genérico (HTTP 500) |

---

## 7. Instalación y ejecución

### Requisitos
- PHP 8.1 o superior con la extensión `pdo_mysql`.
- MySQL 5.7+ o MariaDB.
- Un servidor web (Apache con MAMP/XAMPP) o el servidor integrado de PHP.
- Conexión a internet, porque Tailwind y los íconos se cargan desde un CDN.

### Opción A: MAMP (recomendada)

1. Copia el proyecto en la carpeta `htdocs` de MAMP, o configura el *Document Root* para que apunte a la carpeta del proyecto.
2. Inicia MAMP (MySQL en el puerto **8889**, usuario `root`, contraseña `root`).
3. Crea la base de datos importando el script, ya sea desde phpMyAdmin o desde la terminal:
   ```bash
   mysql -u root -proot -h 127.0.0.1 -P 8889 < database.sql
   ```
4. Crea el primer administrador:
   ```bash
   php scripts/crear-admin.php "Nombre Apellido" admin@correo.com "ContraseñaSegura"
   ```
5. Abre `http://localhost:8888/` (o el puerto que use tu Apache) e inicia sesión.

### Opción B: servidor integrado de PHP

```bash
php -S localhost:8000
```

Luego abre `http://localhost:8000/`. La base de datos se configura igual que en la opción A.

### Opción C: Docker

```bash
docker build -t sendero-digital -f dockerfile .
docker run -p 8080:80 \
  -e DB_HOST=host.docker.internal -e DB_PORT=8889 \
  -e DB_NAME=sendero_digital -e DB_USER=root -e DB_PASS=root \
  sendero-digital
```

> La imagen no incluye un servidor MySQL; se conecta a uno externo. Antes de usarla, revisa las notas de Docker en la sección 11.

### Variables de entorno

`src/connection/connection.php` lee estas variables. Si no están definidas, usa los valores de MAMP:

| Variable | Valor por defecto |
|---|---|
| `DB_HOST` | `127.0.0.1` |
| `DB_PORT` | `8889` |
| `DB_NAME` | `sendero_digital` |
| `DB_USER` | `root` |
| `DB_PASS` | `root` |

### Compilar el CSS (opcional)

Para dejar de depender del CDN de Tailwind:

```bash
npm install
npm run build:css     # genera assets/css/app.build.css
```

Después, en `src/modules/head.php`, reemplaza las dos líneas de Tailwind por `<link rel="stylesheet" href="/assets/css/app.build.css">`. El mismo archivo `head.php` explica este cambio en un comentario.

---

## 8. Reglas de negocio

1. Un estudiante se registra con estado **pendiente**, salvo que se indique otro.
2. Todo pago nace como **pendiente**. Al **validarlo**, se crea la matrícula del estudiante en el curso y su estado pasa de *pendiente* a *matriculado*.
3. Los pagos y certificados **no se eliminan**; se anulan para conservar la trazabilidad.
4. Un curso con historial solo puede **desactivarse**, y un estudiante con historial pasa a **inactivo**.
5. Para emitir un certificado, el estudiante necesita un **pago validado** y la **matrícula aprobada** en ese curso.
6. Un certificado regenerado **conserva su código**.
7. El DNI, el correo del estudiante, el nombre del curso, la referencia del pago y el código del certificado son **únicos**.

---

## 9. Diseño y documentación

- **Mockups** (`extras/mockups/`): diseño de las pantallas de dashboard, estudiantes, pagos, cursos y certificación, hecho en [Excalidraw](https://excalidraw.com).
- **Diagramas** (`extras/diagramas/`): modelo conceptual y diagrama de la base de datos en formato GraphML (se abren con yEd).
- **Documentación auxiliar** (`extras/docs/`):
  - `AGENTS.md`: convenciones de código del proyecto.
  - `observaciones.md`: revisión de UX/UI de las pantallas de acceso.

---

## 10. Convenciones de código

- Todo el **CSS** va en `assets/css/` y todo el **JavaScript** en `assets/js/`. No se escribe CSS ni JS en línea en los `.php`.
- Cada página carga solo las hojas de estilo que necesita (`$styles` en `head.php`) y su propio script.
- Los nombres de funciones, variables y mensajes están en español y siguen el formato `modulo_accion()`, por ejemplo `pagos_validar()` o `estudiantes_listar()`.
- Las validaciones se comparten entre las altas y las ediciones, en `controllers/validate/`.
- Los filtros de la URL solo aceptan texto, de modo que parámetros manipulados no rompen la página.

---

## 11. Limitaciones conocidas y trabajo pendiente

- **Recuperación de contraseña:** la pantalla y la tabla (`reset_token_hash`, `reset_expira`) ya existen, pero el sistema **todavía no envía el correo**. Falta conectar un servicio de envío.
- **Tailwind desde CDN:** los estilos se compilan en el navegador, así que requieren internet y dependen de un `<style>` en línea dentro de `head.php`. Es la única excepción a la convención de la sección 10. Se resuelve compilando el CSS (ver la sección 7).
- **Docker:**
  - La imagen `php:8.3-apache` no trae la extensión `pdo_mysql`; hay que añadir `RUN docker-php-ext-install pdo_mysql` al `dockerfile`.
  - Apache tiene `AllowOverride None` por defecto, así que se ignoran los `.htaccess` que protegen `storage/` y `scripts/`. Hay que habilitarlo o mover esas carpetas fuera del *document root*.
- **Un solo rol:** solo existe el rol de *administrador*. Los módulos "Reportes", "Mensajes", "Ayuda" y "Ajustes" del menú están reservados para versiones futuras.

---

## 12. Autor

**Kevin Medina** — Proyecto final del curso de Desarrollo de Software.
