# 🐾 API RESTful - Clínica Veterinaria

Este proyecto expone un conjunto de endpoints siguiendo la arquitectura REST para la gestión de pacientes (mascotas). La API está protegida con **Laravel Sanctum**.

## 🔐 Autenticación
Para consumir los endpoints protegidos, primero debes obtener un Token de acceso.

### Login (Obtener Token)
* **Ruta:** `POST /api/login`
* **Body (JSON):**
    ```json
    {
      "email": "cliente@clinica.com",
      "password": "password"
    }
    ```
* **Respuesta Exitosa (200 OK):** Devuelve el `token` que debe usarse en las siguientes peticiones enviándolo en el Header `Authorization: Bearer {token}`.
* **Error (401 Unauthorized):** Si las credenciales son inválidas.
* **Error (422 Unprocessable Entity):** Si el correo o password van vacíos.

---

##  Endpoints de Recursos (Mascotas)

Todas las siguientes rutas requieren el Header: `Authorization: Bearer {tu_token}`.

### 1. Listar Mascotas (Index)
Obtiene todas las mascotas vinculadas al dueño autenticado.
* **Ruta:** `GET /api/mascotas`
* **Código de Respuesta:** `200 OK`

### 2. Detalle de Mascota (Show)
Obtiene la información de una mascota específica, incluyendo sus historiales clínicos y citas.
* **Ruta:** `GET /api/mascotas/{id}`
* **Código de Respuesta Exitosa:** `200 OK`
* **Error (404 Not Found):** Si el ID no existe o la mascota no pertenece al usuario autenticado.

### 3. Registrar Mascota (Store)
Da de alta una nueva mascota en el sistema para el dueño autenticado.
* **Ruta:** `POST /api/mascotas`
* **Body (JSON):**
    ```json
    {
      "nombre": "Firulais",
      "especie": "Perro",
      "raza": "Pug"
    }
    ```
* **Código de Respuesta Exitosa:** `201 Created`
* **Error (422 Unprocessable Entity):** Si falta el "nombre" o la "especie", ya que son campos obligatorios.