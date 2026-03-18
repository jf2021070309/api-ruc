# API Consulta RUC

Sistema para consultar la información del RUC en tiempo real usando PHP y un Frontend moderno en HTML, JS, y CSS Vainilla.

## Archivos del Proyecto

El proyecto está compuesto por los siguientes 4 archivos principales:

- **`index.php`**: Archivo de interfaz gráfica (Frontend) escrito en HTML5. Incluye todo el código Javascript incrustado y maneja las llamadas asíncronas para proveer fluidez en la consulta.
- **`style.css`**: Hoja de estilos con diseño estético "Glassmorphism" simplificado, fuentes modernas (Inter), transiciones suaves e insignias de estado condicionales.
- **`api.php`**: El motor backend. Recibe el RUC y se comunica con apis.net.pe para evadir adecuadamente los bloqueos automáticos implementados en la página web oficial de SUNAT. Devuelve y formatea de forma segura un objeto JSON con toda la información necesaria (Estado, Condición, Domicilio, etc).
- **`README.md`**: Este archivo con la documentación del sistema.

## Limitaciones

Esta API consulta información por medio de un proveedor público ya que e-consultaruc.sunat.gob.pe incorpora activamente bloqueos y requerimientos de sesiones por cookies mutables que hacen ineficiente conectar de forma directa usando requests nativos sin una solución de resolución de Captchas externa.

## Estructura de Uso

Asegurese de abrir su carpeta de proyecto (`c:\xampp\htdocs\api-ruc`) en un entorno de desarrollo web como XAMPP.
Al entrar desde su navegador a HTTP en Localhost (Ejm: `http://localhost/api-ruc/`), `index.php` renderizará la web con entrada para validación de RUC. El funcionamiento del aplicativo es asíncrono y en tiempo real.
