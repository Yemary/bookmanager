# 📚 BookManager — Sistema de Gestión de Librería

Aplicación web para administrar el inventario de libros y la red de tiendas de una librería, y para que los clientes compren libros. Proyecto final de Programación Web.

| | |
|---|---|
| 🌐 **Sitio publicado** | https://TU-SITIO.rf.gd |
| 📦 **Repositorio** | https://github.com/Yemary/bookmanager.git |
| 🛠️ **Hosting** | InfinityFree — [enlace de tu panel] |

## ✨ Funcionalidades

- **CRUD de Tiendas** (solo administrador).
- **CRUD de Títulos** con la editorial elegida desde un `<select>` cargado de la tabla `publicadores`.
- **Estado del libro:** Disponible, No disponible o Caducado. Si no está disponible, el botón lleva a la ficha del libro, que explica el motivo y bloquea la compra.
- **Catálogo tipo estantería** con buscador y filtros por género y estado, y vista de tabla.
- **Ficha de cada libro** con libros relacionados.
- **Registro e inicio de sesión** con roles: administrador y cliente.
- **Carrito de compras** y **pago simulado**: tarjeta, transferencia bancaria y efectivo.
- **Pedidos:** "Mis pedidos" para el cliente y gestión de pedidos para el administrador.
- **Panel de inicio** con estadísticas y géneros.

## 🧰 Tecnologías

- PHP 8 con Programación Orientada a Objetos y PDO
- MySQL (base de datos `dblibreria`)
- AdminLTE (Bootstrap 5) y Bootstrap Icons
- JavaScript puro para filtros y vista previa de la tarjeta
- Hosting: InfinityFree

## 🏗️ Arquitectura POO

```
bookmanager/
├── assets/            CSS, JS e imágenes de la plantilla
├── config/
│   ├── config.php     Configuración general (BASE_URL)
│   └── database.php   Clase Database: conexión PDO
├── models/            Una clase por entidad, con la lógica de negocio
│   ├── Tienda.php
│   ├── Titulo.php
│   ├── Usuario.php
│   ├── Carrito.php
│   ├── Pago.php
│   └── Pedido.php
├── views/             Páginas que usan los modelos
│   ├── auth/          login, registro, logout
│   ├── tiendas/       CRUD de tiendas
│   ├── titulos/       catálogo, ficha y CRUD de títulos
│   ├── carrito/       carrito y pago
│   └── pedidos/       pedidos del cliente y del administrador
├── includes/          header, footer, autenticación y funciones de apoyo
├── database/
│   └── dblibreria.sql Estructura y datos de la base
└── index.php          Inicio del dashboard
```

Cada modelo tiene **propiedades privadas**, un **constructor** que recibe la conexión PDO y **métodos** para crear, leer, actualizar, eliminar y validar. Las vistas no escriben SQL: instancian el modelo y le piden los datos.

## 🔐 Seguridad

- Consultas con **sentencias preparadas (PDO)**, sin concatenar variables en el SQL.
- Contraseñas cifradas con `password_hash()`.
- Protección **CSRF** en los formularios de compra y pedidos.
- Salida escapada con `htmlspecialchars()`.
- Permisos por rol: las secciones de administración están protegidas en el servidor.
- De la tarjeta **solo se guarda la marca y los últimos 4 dígitos**. El número completo y el CVV nunca se guardan.

## 🚀 Instalación local (XAMPP)

1. Instala **XAMPP** con PHP 8 o superior.
2. Copia el proyecto en `C:\xampp\htdocs\bookmanager`.
3. En el panel de XAMPP enciende **Apache** y **MySQL**.
4. En http://localhost/phpmyadmin crea la base `dblibreria` e importa `database/dblibreria.sql` (juego de caracteres: utf-8).
5. Revisa `config/database.php`: por defecto usa `localhost`, usuario `root` y contraseña vacía.
6. Abre http://localhost/bookmanager

## 👥 Usuarios y roles

El **primer usuario que se registra queda como administrador**. Los siguientes son clientes.

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | yemarydelacruzsoto@gmail.com | 21222324 |
| Cliente | josetorres06@gmail.com | 123456789 |

> Son cuentas creadas solo para evaluar el proyecto. No se usan contraseñas personales.

## 💳 Tarjetas de prueba

El pago es una **simulación**: no se cobra nada.

| Marca | Número | Vencimiento | CVV |
|---|---|---|---|
| Visa | 4242 4242 4242 4242 | 12/30 | 123 |
| Mastercard | 5555 5555 5555 4444 | 12/30 | 123 |

## 🌐 Despliegue en InfinityFree

1. Crear la cuenta de hosting y elegir el subdominio.
2. Elegir PHP 8 en el panel.
3. Crear la base de datos MySQL e importar `database/dblibreria.sql` desde phpMyAdmin.
4. Actualizar `config/database.php` con host, base, usuario y contraseña del hosting (no se publican).
5. Subir los archivos a `htdocs` por FTP.
6. Registrar la primera cuenta, que será la del administrador.

## 🗄️ Base de datos

Tablas del proyecto: `tiendas`, `titulos`, `publicadores`, `usuarios`, `pedidos` y `pedido_items`. El resto (`autores`, `titulo_autor`, `ventas`, `detalle_venta`, `descuento`, `derechos`, `biografias`, `fotografias`) viene del esquema original de la librería.

## 🔮 Mejoras futuras

- Reclamaciones de clientes enviadas por correo.
- Recuperación de contraseña.
- Pasarela de pago real.

## 👤 Autor

Yemary De La Cruz Soto 2025-1244 — Proyecto final de Programación Web
