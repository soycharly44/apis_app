# APIS APP - Sistema de Inventario Altacargo

[![Status](https://img.shields.io/badge/status-active-success.svg)](#)
[![PHP Version](https://img.shields.io/badge/php-%5E7.0-blue.svg)](#)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](#)

Esta es la API core del **Sistema de Inventario Altacargo**, desarrollada bajo un patrón de diseño Modelo-Vista-Controlador (MVC) en PHP puro. El sistema proporciona un backend robusto y estructurado para la gestión centralizada de almacenes, inventarios, stock en tiempo real, control de usuarios con autenticación JWT, recepciones de mercancía y entregas.

Diseñada con un enfoque de alto rendimiento y modularidad, la arquitectura desacopla completamente el enrutamiento de peticiones del procesamiento de lógica de negocio, lo que permite su integración fluida con aplicaciones móviles u otros clientes front-end. Además, incorpora servicios externos como notificaciones vía Twilio y tokens de seguridad JWT para un control de acceso riguroso.

---

## Características principales

- **Control de Inventario y Stock en Tiempo Real:** Seguimiento detallado de existencias, variaciones de mercancías y localización por almacenes.
- **Gestión de Entregas y Recepciones:** Flujo completo de recepción y entrega de paquetes con registro detallado y control de estados.
- **Estructura Modular MVC:** Código limpio y desacoplado que separa las responsabilidades de enrutamiento (Core/Router), lógica de controladores (Controllers) y acceso a base de datos (Models).
- **Seguridad mediante JWT:** Autenticación de usuarios mediante JSON Web Tokens (`firebase/php-jwt`) para asegurar todos los endpoints expuestos.
- **Notificaciones Twilio Integradas:** Integración nativa con la API de Twilio para notificaciones automatizadas por SMS/WhatsApp sobre el estado de paquetes y entregas.
- **Compatibilidad Multi-Servidor:** Configuración lista para desplegarse de manera óptima en servidores IIS (`web.config`), Nginx o Apache (`.htaccess`).

---

## Requisitos previos

Antes de configurar e iniciar el proyecto, asegúrese de tener instalados los siguientes componentes en su entorno de desarrollo:

- **PHP:** Versión `7.0` o superior (se recomienda PHP 8.x para compatibilidad y rendimiento óptimo) con extensiones habilitadas: `pdo_mysql`, `openssl`, `json`, `mbstring`.
- **MySQL / MariaDB:** Versión `5.7` o superior.
- **Composer:** Gestor de dependencias de PHP para la instalación de librerías externas.
- **Servidor Web:** Apache (por ejemplo, mediante WampServer / XAMPP), Nginx o IIS (Internet Information Services).

---

## Instrucciones de instalación

Siga este procedimiento paso a paso para desplegar el backend del sistema de inventario en su entorno local:

### 1. Clonar el repositorio
Descargue el código fuente del proyecto a su servidor web local:
```bash
git clone https://github.com/usuario/altacargo-apis.git
cd altacargo-apis
```

### 2. Instalar dependencias con Composer
Ejecute el comando de Composer para descargar e instalar las dependencias requeridas (Twig, PHP-JWT, Twilio SDK) definidas en `composer.json`:
```bash
composer install
```

### 3. Configurar la Base de Datos
1. Inicie su servidor MySQL (por ejemplo, a través de WampServer o phpMyAdmin).
2. Cree una base de datos vacía llamada `altacargo`.
3. Importe el esquema de la base de datos (si posee un archivo `.sql`) o cree las tablas requeridas para almacenes, entregas, inventario, recepciones, stock, sucursales y usuarios.

### 4. Configurar Variables de Entorno y Conexión
Edite el archivo de configuración global ubicado en [App/Config.php](file:///c:/wamp64/www/altacargo_ok/apis/App/Config.php) con los detalles de su base de datos local y credenciales de servicios:
```php
class Config
{
    const DB_HOST = 'localhost';
    const DB_NAME = 'altacargo';
    const DB_USER = 'altacargo'; // Usuario de su DB
    const DB_PASSWORD = 'Alt@c@rg0'; // Contraseña de su DB
    
    const HOST = 'http://localhost/altacargo_ok/apis/'; // Su URL local
    const DIRECTORY = 'endpoint/';
    
    
}
```

---

## Guía de inicio rápido / Uso

El punto de entrada público de la aplicación se encuentra en el directorio `/endpoint`. Las peticiones HTTP deben apuntar a esta ruta.

### Flujo de Enrutamiento
El enrutador mapea la URL al formato `http://{host}/{controlador}/{accion}`. Por ejemplo, una petición a `/usuarios/autenticar` invocará al método `autenticarAction` en `App\Controllers\Usuarios`.

### Ejemplo: Autenticar un Usuario (Obtención de Token JWT)
Para consumir los endpoints de la API, primero debe iniciar sesión y recibir un token de autenticación.

**Petición HTTP (POST):**
```bash
curl -X POST http://localhost/altacargo_ok/apis/endpoint/usuarios/autenticar \
     -H "Content-Type: application/x-www-form-urlencoded" \
     -d "usuario=admin@altacargo.com" \
     -d "password=mi_contraseña_segura"
```

**Respuesta JSON esperada (Éxito):**
```json
{
  "status": "success",
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "usuario": {
    "id": "1",
    "nombre": "Administrador",
    "email": "admin@altacargo.com",
    "foto": "https://altacargo.gesdes.com/apis/endpoint/photos/1/avatar.png"
  }
}
```

---

## Estructura de archivos

A continuación se detalla la estructura organizativa del proyecto:

```text
altacargo-apis/
├── App/                      # Capa de la aplicación (MVC)
│   ├── Config.php            # Configuración de base de datos y servicios
│   ├── Controllers/          # Controladores (Almacenes, Entregas, Inventario, etc.)
│   ├── Models/               # Modelos de datos y consultas SQL
│   └── Views/                # Vistas y plantillas del sistema
├── Core/                     # Núcleo del framework MVC personalizado
│   ├── Controller.php        # Controlador base con filtros de ciclo de vida
│   ├── Error.php             # Manejo global de excepciones y errores
│   ├── Model.php             # Conexión base PDO a la base de datos
│   ├── Router.php            # Enrutador y despachador de URLs amigables
│   └── View.php              # Renderizador de vistas integrado con Twig
├── endpoint/                 # Punto de entrada público (Front Controller)
│   ├── .htaccess             # Reglas de reescritura para Apache
│   ├── index.php             # Script de inicio del front controller
│   ├── css/                  # Hojas de estilo estáticas
│   ├── js/                   # Scripts JavaScript del cliente
│   ├── images/               # Imágenes y recursos estáticos
│   └── fonts/                # Fuentes utilizadas en la interfaz
├── vendor/                   # Dependencias instaladas por Composer (no trackeado)
├── composer.json             # Declaración de dependencias del proyecto
├── nginx-configuration.txt   # Reglas de reescritura sugeridas para Nginx
├── web.config                # Reglas de reescritura y caché para IIS
├── LICENSE                   # Licencia del proyecto
└── README.md                 # Documentación técnica (este archivo)
```

---

## Contribución

1. Realice un Fork del repositorio.
2. Cree una rama para su característica o corrección de error:
   ```bash
   git checkout -b feature/nueva-funcionalidad
   ```
3. Confirme sus cambios con un mensaje claro y técnico:
   ```bash
   git commit -m "feat: implementar endpoint para control de lotes"
   ```
4. Suba su rama al repositorio remoto:
   ```bash
   git push origin feature/nueva-funcionalidad
   ```
5. Abra un **Pull Request** detallando los cambios introducidos.

---

## Licencia

Este proyecto está bajo la Licencia **MIT**. Consulte el archivo [LICENSE](file:///c:/wamp64/www/altacargo_ok/apis/LICENSE) para obtener más detalles.
