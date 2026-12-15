# 🚘 SMART PEAJE IoT

## Sistema inteligente de control vehicular mediante RFID

**Universidad Nacional de Educación Enrique Guzmán y Valle - La Cantuta**

**Especialidad:** Telecomunicaciones e Informática  
**Año:** 2026

---

## 📌 Descripción del proyecto

Smart Peaje IoT es un prototipo de control vehicular
automatizado mediante tecnología RFID, comunicación
inalámbrica Wi-Fi y una plataforma web conectada
a una base de datos MySQL.

El sistema permite identificar usuarios mediante
tarjetas RFID, verificar sus permisos y controlar
automáticamente la apertura y cierre de una barrera.

---

## 🎯 Objetivo general

Implementar un sistema inteligente de control de
acceso vehicular utilizando tecnologías IoT,
identificación RFID y una plataforma web de gestión.

## Objetivos específicos

- Identificar usuarios mediante tarjetas RFID.
- Automatizar la apertura y cierre de la barrera.
- Gestionar los permisos desde una plataforma web.
- Registrar los intentos de acceso en una base de datos.
- Monitorear los accesos de manera automática.

---

## 🔧 Componentes electrónicos

| Componente | Función |
|---|---|
| ESP32 | Procesamiento y comunicación Wi-Fi |
| RFID RC522 | Lectura de tarjetas RFID |
| Tarjetas RFID | Identificación de usuarios |
| Servomotor | Apertura y cierre de la barrera |
| Protoboard | Conexión de componentes |
| Cables Dupont | Conexiones eléctricas |
| Fuente de alimentación | Alimentación del circuito |

---

## 💻 Tecnologías utilizadas

- ESP32
- Arduino IDE
- Tecnología RFID
- Internet de las cosas (IoT)
- Comunicación Wi-Fi
- Protocolo HTTP
- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP
- Visual Studio Code
- GitHub

---

## ⚙️ Funcionamiento del sistema

1. El usuario acerca su tarjeta al lector RFID.
2. El lector obtiene el identificador UID.
3. El ESP32 envía el UID al servidor mediante Wi-Fi.
4. El servidor PHP consulta la base de datos MySQL.
5. El sistema verifica los permisos del usuario.
6. Si está autorizado, la barrera se abre y posteriormente se cierra.
7. Si no está autorizado, la barrera permanece cerrada.
8. El intento de acceso se registra en la base de datos.
9. La plataforma web actualiza la información.

---

## 🌐 Arquitectura del sistema

Tarjeta RFID
→ Lector RC522
→ ESP32
→ Comunicación Wi-Fi
→ Servidor PHP
→ Base de datos MySQL
→ Validación de acceso
→ ESP32
→ Servomotor

---

## 📊 Funciones de la plataforma web

### Panel de control

- Total de usuarios registrados.
- Total de intentos de acceso.
- Accesos permitidos.
- Accesos denegados.
- Monitoreo automático.

### Gestión de usuarios

- Registro de nuevos usuarios.
- Registro de tarjetas RFID.
- Autorización de usuarios.
- Desautorización de usuarios.
- Modificación de permisos sin reprogramar el ESP32.

### Historial de accesos

- Nombre del usuario.
- Identificador UID.
- Estado del acceso.
- Fecha y hora del registro.

---

## 📂 Estructura del repositorio

| Archivo | Descripción |
|---|---|
| index.php | Panel principal |
| usuarios.php | Administración de usuarios |
| historial.php | Historial de accesos |
| validar.php | Validación de tarjetas RFID |
| conexion.php | Conexión con MySQL |
| estilos.css | Diseño de la plataforma |
| script.js | Funciones de actualización |
| smart_peaje.sql | Base de datos |
| SmartPeajeFinal.ino | Programa del ESP32 |
| README.md | Documentación del proyecto |

---

## 🚀 Instalación y ejecución

1. Descargar los archivos del repositorio.
2. Instalar XAMPP.
3. Copiar los archivos web en la carpeta htdocs/smart_peaje.
4. Iniciar Apache y MySQL.
5. Crear la base de datos smart_peaje.
6. Importar el archivo smart_peaje.sql.
7. Configurar las credenciales de conexión MySQL.
8. Abrir SmartPeajeFinal.ino en Arduino IDE.
9. Instalar las librerías necesarias.
10. Configurar la red Wi-Fi y la IP del servidor.
11. Cargar el programa al ESP32.
12. Acceder desde el navegador a:

http://localhost/smart_peaje/

---

## 🧪 Resultados de las pruebas

| Prueba | Resultado |
|---|---|
| Lectura de tarjetas RFID | Exitosa |
| Comunicación Wi-Fi | Exitosa |
| Comunicación ESP32 y servidor PHP | Exitosa |
| Conexión con MySQL | Exitosa |
| Apertura automática de barrera | Exitosa |
| Denegación de acceso | Exitosa |
| Registro de nuevos usuarios | Exitosa |
| Cambio de permisos desde la web | Exitosa |
| Actualización automática del historial | Exitosa |

---

## 📚 Aplicación académica

El proyecto integra conocimientos de:

- Telecomunicaciones.
- Redes informáticas.
- Electrónica.
- Programación.
- Bases de datos.
- Desarrollo web.
- Sistemas embebidos.
- Internet de las cosas.
- Automatización.

---

## 🔮 Mejoras futuras

- Implementación de pagos electrónicos.
- Incorporación de sensores vehiculares.
- Autenticación de administradores.
- Alojamiento de la plataforma en Internet.
- Implementación de múltiples estaciones de peaje.
- Generación de reportes estadísticos.

---

## 🏫 Institución

Universidad Nacional de Educación
Enrique Guzmán y Valle - La Cantuta.

Especialidad de Telecomunicaciones e Informática.

Proyecto académico - 2026.

---

**SMART PEAJE IoT - Tecnología, conectividad y automatización.**
