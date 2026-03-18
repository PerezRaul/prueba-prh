# 📚 Book Searcher API - Challenge Laravel

Este proyecto se utilizará para la búsqueda de libros y autores (junto con sus dos últimos libros ordenados por fecha
descendiente), construida sobre **Laravel 11**.

---

## 🚀 Tecnologías y principios aplicados

* **Framework:** Laravel 11 + PHP 8.2
* **Arquitectura:** Clean Architecture (Separación por capas).
* **Principios:** SOLID y DRY.
* **Frontend:** Blade + Tailwind CSS + JS Asíncrono (Fetch API).
* **Calidad:** Testing automatizado con PHPUnit.

---

## 🛠️ Instalación y puesta en Marcha

Clonar el repositorio en el directorio que queramos y luego seguir estos pasos para ejecutar el proyecto en tu entorno local:

1. **Instalar dependencias:**
   ```bash
   composer install
   ```

2. **Configurar el entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Habilitar la API (Requerido en Laravel 11):**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Ejecutar el servidor:**
   ```bash
   php artisan serve
   ```
   > Accede a `http://localhost:8000` para la interfaz visual.

5. **Ejecutar Tests:**
   ```bash
   php artisan test
   ```

---

## 📂 Estructura de Archivos Generados

Se ha implementado una estructura desacoplada del framework para cumplir con la **Arquitectura Limpia**:

```text
app/
├── Actions/
│   └── SearchBooksAndAuthorsAction.php   # Lógica de negocio (Caso de Uso)
├── Domain/
│   └── Repositories/
│       └── BookRepositoryInterface.php   # Abstracción de datos (Contrato)
├── Http/
│   ├── Controllers/
│   │   └── SearchController.php          # Orquestador de la petición
│   └── Requests/
│       └── SearchRequest.php             # Validación de entrada (Input)
├── Infrastructure/
│   └── Repositories/
│       ├── JsonBookRepository.php        # Implementación de acceso al JSON
│       └── dataset.json                  # Fuente de datos (Dataset)
└── Providers/
    └── RepositoryServiceProvider.php     # Registro de Inyección de Dependencias
```

---

## 🧠 Decisiones Técnicas Destacadas

### 1. Búsqueda con Similitud

A diferencia de una búsqueda exacta, hemos implementado un algoritmo de similitud. Si el usuario busca "Harry Poter" (
con una sola 't'), el sistema detecta la coincidencia gracias a similar_text y un umbral de coincidencia del 70%,
mejorando la experiencia de usuario (UX).

### 2. Inversión de Dependencias (SOLID)

El sistema no depende de un archivo JSON directamente. La lógica de negocio (Action) depende de una Interface. Esto
permite que, si en el futuro los datos se mueven a una base de datos, solo sea necesario crear una nueva implementación
del Repositorio sin tocar ni una línea de la lógica de búsqueda.

### 3. Ampliación de Autores

Para cumplir con el requerimiento de los "2 últimos libros", se utiliza la potencia de las Laravel Collections y la
librería Carbon para parsear las fechas, asegurando una ordenación cronológica descendente real.

### 4. Interfaz Visual

Se ha incluido una vista en Blade que consume la API de forma asíncrona, mostrando las portadas de los libros y tarjetas
dinámicas.

---

## 🧪 Pruebas Automatizadas

Se han incluido un test de integración en tests/Feature/SearchBookTest.php para validar:

✅ Estructura JSON esperada (arrays separados).
