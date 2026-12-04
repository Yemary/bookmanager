# 📚 BookManager — Sistema de Gestión de Librería

> 
> **Una solución completa para administrar tu librería y vender en línea**

**BookManager** es una aplicación web diseñada para facilitar la gestión del inventario de libros, el control de sucursales y el proceso de ventas de una librería. Construida como proyecto final de la asignatura de Programación Web, combina una interfaz amigable y moderna con una estructura sólida y segura en el backend.

Tabla

|  |  |
| --- | --- |
| 🌐 **Sitio publicado** | https://yemary.42web.io/views/auth/login.php |
| 📦 **Repositorio GitHub** | https://github.com/Yemary/bookmanager.git |
| 🛠️ **Plataforma de alojamiento** | InfinityFree — Hosting gratuito con soporte para PHP y MySQL |

---

## ✨ ¿Qué puede hacer BookManager?

### 📖 Para los clientes

- **Explorar el catálogo:** Navega por todos los libros disponibles organizados como en una estantería real.
- **Búsqueda y filtros:** Encuentra libros por título, autor, género o disponibilidad en segundos.
- **Información detallada:** Cada libro tiene su propia ficha con descripción, editorial, precio, estado y sugerencias de libros relacionados.
- **Carrito de compras:** Agrega, revisa y modifica tus selecciones antes de pagar.
- **Métodos de pago:** Elige entre tarjeta de crédito, transferencia bancaria o pago en efectivo — todo en un entorno de prueba seguro.
- **Historial de pedidos:** Consulta el estado y los detalles de tus compras en cualquier momento.

### 🏪 Para los administradores

- **Gestión de tiendas:** Crea, edita y elimina sucursales, manteniendo organizada tu red de locales.
- **Administración de libros:** Mantén el catálogo al día con un control completo de títulos, editoriales y estados de cada ejemplar.
- **Control de pedidos:** Revisa todas las órdenes recibidas y actualiza su estado a medida que se procesan.
- **Panel de estadísticas:** Visualiza un resumen rápido del inventario, los géneros disponibles y el estado del sistema de un solo vistazo.

### 🔐 Sistema de usuarios y roles

- **Registro sencillo:** Crea tu cuenta con tu correo y una contraseña segura.
- **Roles diferenciados:** La primera persona en registrarse se convierte automáticamente en **administrador**, con acceso completo al sistema. Los usuarios siguientes entran como **clientes**, con acceso solo al catálogo, carrito y sus propios pedidos.

---

## 🧰 Tecnologías que le dan vida

Cada componente fue elegido cuidadosamente para garantizar estabilidad, seguridad y facilidad de uso:

Tabla

| Capa | Tecnología | ¿Por qué se eligió? |
| --- | --- | --- |
| **Lenguaje backend** | PHP 8 con Programación Orientada a Objetos | Lenguaje maduro, ampliamente usado y con excelente soporte para desarrollo web. El enfoque orientado a objetos permite un código más limpio, organizado y fácil de mantener. |
| **Base de datos** | MySQL con PDO y sentencias preparadas | Sistema de gestión de bases de datos relacional más popular del mundo. La extensión PDO ofrece una capa segura y consistente para interactuar con la base de datos, independientemente del motor que se use. |
| **Interfaz visual** | AdminLTE basado en Bootstrap 5 | Plantilla de administración profesional y responsiva que acelera el desarrollo sin sacrificar calidad. Bootstrap 5 garantiza que el sitio se vea bien en cualquier dispositivo. |
| **Iconos y dinamismo** | Bootstrap Icons + JavaScript puro | Iconos claros y expresivos; JavaScript para interacciones fluidas como filtros en tiempo real y vista previa de tarjetas sin necesidad de recargar la página. |
| **Entorno de publicación** | InfinityFree | Plataforma de hosting gratuito que cumple con todos los requisitos del proyecto: soporte para PHP 8, bases de datos MySQL y acceso mediante phpMyAdmin. |

---

## 🏗️ ¿Cómo está organizado por dentro? — Arquitectura

BookManager sigue una **arquitectura por capas**, inspirada en el patrón MVC, donde cada parte del sistema tiene una responsabilidad bien definida. Esta separación hace que el código sea ordenado, comprensible y fácil de ampliar en el futuro.

```
bookmanager/
│
├── assets/                # Recursos visuales: estilos CSS, fuentes, imágenes y scripts
│   ├── css/               # Estilos de la plantilla y personalizados
│   ├── fonts/             # Tipografías usadas en el sistema
│   ├── img/               # Imágenes generales y portadas de libros
│   └── js/                # Funciones interactivas del lado del cliente
│
├── config/                # Configuración del sistema
│   ├── config.php         # Constantes generales como la URL base del proyecto
│   └── database.php       # Clase Database: gestiona la conexión con MySQL mediante PDO
│
├── models/                # 🧠 Lógica de negocio — El corazón del sistema
│   ├── Tienda.php         # Gestiona toda la información de las sucursales
│   ├── Titulo.php         # Administra los libros: catálogo, estados y validaciones
│   ├── Usuario.php        # Registro, inicio de sesión y control de permisos
│   ├── Carrito.php        # Agregar, modificar y eliminar productos del carrito
│   ├── Pago.php           # Validación segura de tarjetas sin almacenar datos sensibles
│   └── Pedido.php         # Creación, listado y seguimiento de órdenes de compra
│
├── views/                 # 🖥️ Lo que ve el usuario — Interfaz y presentación
│   ├── auth/              # Inicio de sesión, registro y cierre de sesión
│   ├── tiendas/           # Listado, creación, edición y eliminación de sucursales
│   ├── titulos/           # Catálogo público, ficha de cada libro y gestión administrativa
│   ├── carrito/           # Visualización del carrito y formulario de pago
│   └── pedidos/           # Historial del cliente y gestión completa del administrador
│
├── includes/              # 📦 Elementos compartidos en todas las páginas
│   ├── header.php         # Encabezado común con el título y logotipo del sistema
│   ├── footer.php         # Pie de página con información del proyecto
│   ├── auth_header.php    # Verificación de sesión y rol al inicio de cada página protegida
│   ├── auth_footer.php    # Scripts comunes al final de cada página
│   ├── helpers.php       # Funciones de utilidad reutilizables en todo el sistema
│   └── helpers_tienda.php # Funciones específicas para la gestión de sucursales
│
├── database/              # 🗄️ Estructura de datos
│   └── dblibreria.sql     # Archivo con todas las tablas, relaciones y datos iniciales
│
├── index.php              # 🏠 Página de inicio — Panel principal con estadísticas
├── .gitignore             # Archivos que no se suben al repositorio
└── README.md              # Esta guía
```

## 🔐 Seguridad: cuidando cada paso

La seguridad no es algo que se agrega al final; está integrada en cada parte del sistema:

- ✅ **Consultas preparadas con PDO:** Todas las instrucciones que llegan a la base de datos pasan por este mecanismo, que evita que alguien pueda introducir código malicioso mediante inyección SQL.
- ✅ **Contraseñas protegidas:** Las claves de los usuarios nunca se guardan en texto plano. Se cifran usando la función `password_hash()` de PHP con algoritmos estándar.
- ✅ **Protección contra CSRF:** Todos los formularios que modifican información llevan un token de verificación que asegura que la petición proviene realmente del usuario y no de un sitio externo.
- ✅ **Salida segura:** Cualquier texto que el usuario escriba y se muestre en pantalla se limpia con `htmlspecialchars()`, previniendo ataques de scripts entre sitios (XSS).
- ✅ **Control de acceso por rol:** Las páginas de administración verifican en el servidor que quien intenta entrar tenga realmente permisos de administrador, no solo en el navegador.
- ✅ **Datos sensibles protegidos:** Al procesar un pago, solo se guardan la marca de la tarjeta y sus últimos cuatro dígitos. El número completo, fecha de vencimiento y código de seguridad nunca se almacenan en el sistema.

---

## 👥 Cuentas de prueba

Estas credenciales están disponibles únicamente para evaluar el funcionamiento del sistema en el entorno publicado:

Tabla

| Rol | Correo electrónico | Contraseña |
| --- | --- | --- |
| 🔑 Administrador | yemarydelacruzsoto@gmail.com | 21222324 |
| 📖 Cliente | josetorres06@gmail.com | 123456789 |

> 
> ⚠️ Por favor, no uses contraseñas personales al probar el sistema. Estas cuentas son de demostración y pueden ser restablecidas en cualquier momento.

---

## 💳 Tarjetas de prueba para el módulo de pagos

El sistema de pago es una **simulación educativa**: no se realiza ningún cobro real ni se envían datos a entidades financieras. Puedes usar estos números para probar el flujo completo de compra:

Tabla

| Marca | Número de tarjeta | Fecha de vencimiento | Código de seguridad (CVV) |
| --- | --- | --- | --- |
| 💳 Visa | 4242 4242 4242 4242 | 12/30 | 123 |
| 💳 Mastercard | 5555 5555 5555 4444 | 12/30 | 123 |

Cualquier otra tarjeta que no cumpla con el algoritmo de validación será rechazada, tal como ocurre en sistemas reales.

---

## 🗄️ Conociendo la base de datos

La base de datos `dblibreria` está compuesta por **14 tablas** organizadas de manera lógica:

Tabla

| Tablas principales | Propósito |
| --- | --- |
| `tiendas` | Almacena la información de cada sucursal de la librería |
| `titulos` | Contiene el catálogo de libros con su precio, stock y estado |
| `publicadores` | Editoriales que publican los libros, usadas para generar listas desplegables dinámicamente |
| `usuarios` | Cuentas de acceso al sistema con sus correos, contraseñas cifradas y roles |
| `pedidos` | Registro de cada orden de compra realizada por los clientes |
| `pedido_items` | Detalle de qué libros y en qué cantidades incluye cada pedido |

Las tablas restantes — como `autores`, `titulo_autor`, `ventas`, `descuento`, `biografias` y otras — forman parte de un esquema más amplio de gestión de librerías que puede ser integrado y aprovechado en versiones futuras del proyecto, dejando el sistema preparado para crecer.

---

## 🔮 Mirando hacia adelante

BookManager es una base sólida que puede seguir creciendo. Algunas ideas que quedan como propuestas para ampliar el proyecto:

- 📧 **Notificaciones por correo:** Enviar automáticamente un mensaje de confirmación cuando se realiza un pedido o cuando cambia su estado.
- 🔑 **Recuperación de contraseña:** Permitir a los usuarios restablecer su acceso sin ayuda del administrador.
- 💳 **Integración con pasarelas reales:** Conectar el sistema con servicios de pago en línea para procesar transacciones reales de manera segura.
- 📊 **Reportes y estadísticas avanzadas:** Generar gráficos de ventas por período, libros más vendidos y rendimiento por sucursal.
- ⭐ **Valoraciones y comentarios:** Permitir que los clientes opinen sobre los libros que han comprado.
- 📱 **Interfaz mejorada para dispositivos móviles:** Una experiencia aún más fluida desde teléfonos inteligentes.

---

## 👤 Sobre el proyecto y su autora

**BookManager — Sistema de Gestión de Librería**

Desarrollado por: **Yemary De La Cruz Soto**
Matrícula: **2025-1244**
Materia: **Programación Web**
Fecha de finalización: **Diciembre de 2026**

> 
> Este proyecto representa no solo la aplicación de conocimientos técnicos, sino el esfuerzo por crear algo útil, ordenado y bien pensado. El camino de aprender a programar es también aprender a resolver problemas con paciencia, lógica y creatividad. ✨
