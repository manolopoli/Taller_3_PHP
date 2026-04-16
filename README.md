# 📖 Libro de Visitas

![PHP Version](https://img.shields.io/badge/PHP-8.0-blue)
![JSON](https://img.shields.io/badge/Data-JSON-yellow)
![License](https://img.shields.io/badge/License-MIT-green)

<p style="font-family:Arial; font-size:16px; color:#2c3e50;">
Este proyecto implementa un sencillo <b>Libro de Visitas</b> en PHP.  
El usuario ingresa su nombre y un mensaje en un formulario web, y el backend guarda la información en un archivo <code>.json</code> sin sobrescribir los datos anteriores.
</p>

---

## 📑 Tabla de Contenidos
- [Objetivo](#-objetivo)
- [Estructura de Archivos](#-estructura-de-archivos)
- [Instalación](#️-instalación)
- [Uso](#️-uso)
- [Ejemplo de Código](#-ejemplo-de-código)
- [Licencia](#-licencia)
- [Autor](#-autor)

---

## 🎯 Objetivo
Crear una aplicación web donde el usuario pueda:
- Ingresar su **nombre** y un **mensaje**.  
- Al hacer clic en **Enviar**, el backend en **PHP** guardará la información en un archivo `datos.json`.  
- Los registros se acumulan, sin borrar los anteriores, formando un historial de mensajes.

---

## 📂 Estructura de Archivos
```
libro-de-visitas/
│── index.html   # Formulario principal
│── style.css    # Estilos de la interfaz
│── script.js    # Lógica del lado del cliente
│── save.php     # Backend que guarda en JSON
│── datos.json   # Archivo donde se almacenan los mensajes

```

