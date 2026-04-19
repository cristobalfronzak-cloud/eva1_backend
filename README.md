# Evaluación Backend - CRUD PHP

## Descripción

El presente proyecto corresponde al desarrollo de una API REST básica utilizando PHP, que permite realizar operaciones CRUD (Crear, Leer, Actualizar y Eliminar) sobre una base de datos en MySQL.

El sistema fue implementado utilizando XAMPP como entorno local, PHP nativo para la lógica del backend y PDO para la conexión con la base de datos. Se utilizó una estructura organizada en controladores y modelos para separar responsabilidades.

---

## Tecnologías utilizadas

* PHP
* MySQL
* XAMPP
* PDO
* Git y GitHub

---

## Estructura del proyecto

eva1_backend/

controllers/

* UserController.php

models/

* Database.php
* UserModel.php

index.php
usuarios.json
README.md

---

## Base de datos

Base de datos utilizada:
crud_db

Tabla utilizada:
clients

Estructura de la tabla:

* client_id (INT, AUTO_INCREMENT, PRIMARY KEY)
* first_name (VARCHAR)
* last_name (VARCHAR)
* email (VARCHAR)
* phone_number (VARCHAR)
* date_of_birth (DATE)
* created_at (TIMESTAMP)
* updated_at (TIMESTAMP)

---

## Endpoints disponibles

Obtener todos los usuarios:

GET /index.php/usuarios

---

Crear usuario:

POST /index.php/usuarios

Body JSON:

{
"first_name": "Cristobal",
"last_name": "Roldan",
"email": "[cristobal@test.com](mailto:cristobal@test.com)"
}

---

Actualizar usuario:

PUT /index.php/usuarios/{id}

Body JSON:

{
"first_name": "Nuevo",
"last_name": "Nombre",
"email": "[nuevo@test.com](mailto:nuevo@test.com)"
}

---

Eliminar usuario:

DELETE /index.php/usuarios/{id}

---

## Ejecución del proyecto

1. Clonar o descargar el repositorio

2. Copiar la carpeta en:
   C:\xampp\htdocs\

3. Iniciar Apache y MySQL desde XAMPP

4. Acceder desde el navegador a:

http://localhost/eva1_backend/index.php/usuarios

---

## Funcionamiento

El archivo index.php actúa como enrutador principal, interpretando la URL y el método HTTP para dirigir la solicitud al controlador correspondiente.

El controlador UserController gestiona la lógica de negocio y se comunica con el modelo UserModel, el cual realiza las consultas a la base de datos utilizando PDO.

---

## Problemas encontrados

Durante el desarrollo del proyecto se presentaron distintos problemas, entre ellos:

* Errores en las rutas del servidor (Ruta no encontrada)
* Duplicación de carpetas dentro del proyecto
* Problemas de configuración de Git en el sistema
* Error de conexión con la base de datos y nombres de tablas

Todos estos problemas fueron identificados y solucionados, logrando el correcto funcionamiento del sistema.

---

## Conclusión

Se logró desarrollar un sistema CRUD funcional en PHP, comprendiendo el manejo de rutas, controladores, modelos y conexión a base de datos.

Además, se integró el uso de GitHub como herramienta de control de versiones y entrega del proyecto, cumpliendo con los requerimientos de la evaluación.

Este proyecto permitió reforzar conceptos clave del desarrollo backend y la estructuración de aplicaciones web.
