# Sistema de Planilla de Sueldos (PHP, PDO y MySQL)

Aplicación web para la gestión de planillas de pago y consulta de boletas individuales, desarrollada con arquitectura modular, autenticación segura y control de roles.

## Funcionalidades principales
- **Inicio de sesión con roles:** Redirección automática según perfil (Administrador y Trabajador).
- **Gestión CRUD completa:** Registro, edición y eliminación de trabajadores mediante consultas preparadas en PDO.
- **Cálculo automático:** Cálculo de sueldo básico según cargo, aportes, descuentos y neto a pagar.
- **Boleta individual:** Vista exclusiva para que cada trabajador consulte su detalle de pago.

## Tecnologías utilizadas
- PHP 8 (PDO)
- MySQL / MariaDB
- HTML5 y CSS3 modular

## Capturas del sistema
![Login](capturas/login.png)
![Planilla Administrador](capturas/admin.png)
![Boleta Trabajador](capturas/boleta.png)
