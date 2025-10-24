¡Perfecto! Aquí tienes el **README COMPLETO DE LA RAÍZ**, listo para copiar, pegar y entregar ✅

---

# 📌 Prueba Técnica – CRUD de Contratos

Este repositorio contiene la solución completa al ejercicio técnico solicitado:

✅ **Mini-API REST con Laravel 11 + MySQL**
✅ **Frontend con Vue 3 + Vite + TypeScript**
✅ **CRUD de Contratos con filtros, validaciones y paginación**
✅ **Soft Delete**
✅ **Docker** (opcional, pero altamente valorado ✅)
✅ **Documentación completa**
✅ **Declaración del uso de IA** (requerido por la prueba)

---

## 🗂 Estructura del Repositorio

```
.
├── backend/   → API REST Laravel 11
├── frontend/  → UI Vue 3 + TS
└── README.md  → Este archivo
```

📌 Cada carpeta incluye su propio `README.md`
con pasos específicos para ejecutar cada proyecto en local.

---

## ✅ Requisitos para ejecutar localmente

| Componente      | Versión recomendada              |
| --------------- | -------------------------------- |
| PHP             | 8.1 o superior                   |
| Composer        | 2.x                              |
| Node.js         | 20.x                             |
| NPM             | 10.x                             |
| MySQL / MariaDB | Cualquier versión compatible     |
| Git             | Última estable                   |
| Windows         | Proyecto probado en Windows 11 ✅ |

---

## ▶️ Cómo ejecutar el proyecto en local

### 🛠 1️⃣ Backend

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

API disponible en:
➡ [http://127.0.0.1:8000/api/contracts](http://127.0.0.1:8000/api/contracts)

---

### 🖥 2️⃣ Frontend

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

UI disponible en:
➡ [http://localhost:5173/](http://localhost:5173/)

⚠ Es necesario que el backend esté en ejecución antes del frontend

---

# 🐳 Ejecución con Docker 

📌 Desde la **raíz del repositorio**:

```bash
docker-compose up -d --build
```

Servicios desplegados:

| Servicio    | URL                                                                        | Puerto |
| ----------- | -------------------------------------------------------------------------- | ------ |
| Frontend    | [http://localhost:5173](http://localhost:5173)                             | 5173   |
| API Laravel | [http://localhost:8000/api/contracts](http://localhost:8000/api/contracts) | 8000   |
| MySQL       | localhost                                                                  | 3307   |

📌 Archivo `docker-compose.yml` configurado para:

* Crear BD `contracts_db`
* Ejecutar migraciones automáticamente

🔹 Para detener:

```bash
docker-compose down -v
```

`-v` elimina volúmenes (datos de BD dentro de Docker)

---

## 🧪 Endpoints del Backend

| Método | Ruta            | Descripción                   |
| ------ | --------------- | ----------------------------- |
| POST   | /contracts      | Crear contrato                |
| GET    | /contracts      | Listar + filtros + paginación |
| GET    | /contracts/{id} | Obtener un contrato           |
| PUT    | /contracts/{id} | Editar contrato               |
| DELETE | /contracts/{id} | Soft delete                   |

📌 Filtros incluidos:

* `q` → búsqueda por título o contratista
* `status`
* `date_from` / `date_to`
* Paginación → `page`, `per_page`

---

## ✅ Uso de IA (requisito obligatorio de la prueba)

Se utilizó **ChatGPT** como apoyo en las siguientes tareas:

* Generación de estructuras iniciales (controladores, servicios, componentes)
* Asistencia en la depuración de errores
* Optimización de filtros y paginación
* Implementación de Docker
* Redacción del presente README y documentación técnica

📌 Todo el código fue:

✅ Comprendido
✅ Adaptado manualmente
✅ Probado antes de entregar

Cumpliendo con los lineamientos éticos y académicos de la prueba.

---

## 📌 Cumplimiento de Requisitos

| Requisito                                | Estado |
| ---------------------------------------- | ------ |
| API Laravel + DB                         | ✅      |
| Validación + errores HTTP                | ✅      |
| Filtros + búsqueda + paginación          | ✅      |
| CRUD completo                            | ✅      |
| Soft Delete                              | ✅      |
| Frontend Vue + modal de creación/edición | ✅      |
| Responsive + UX correcta                 | ✅      |
| Docker funcional                         | ✅      |
| README completos                         | ✅      |
| Declaración de IA                        | ✅      |

Todo lo solicitado está implementado

---

## Autora

**Mariana Millán Meneses**
