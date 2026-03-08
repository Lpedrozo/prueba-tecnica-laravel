# Prueba Técnica Laravel

## Pasos para ejecutar el proyecto

1. Clonar el repositorio

git clone <url-del-repositorio>
cd prueba-tecnica-laravel

2. Instalar dependencias

composer install

3. Configurar variables de entorno

cp .env.example .env

4. Generar key de la aplicación

php artisan key:generate

5. Ejecutar migraciones

php artisan migrate

6. (Opcional) Crear un usuario de prueba

php artisan tinker
>>> DB::table('users')->insert([
    'name' => 'Usuario Prueba',
    'email' => 'test@test.com',
    'password' => bcrypt('password'),
    'created_at' => now(),
    'updated_at' => now()
])

7. Iniciar servidor

php artisan serve

## Endpoints disponibles

## Productos

1. GET /api/products - Listar todos los productos

json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Producto de prueba",
      "price": "99.99"
    }
  ]
}


2. POST /api/products - Crear un nuevo producto

json
{
  "name": "Nuevo Producto",
  "price": 149.99
}

## Pedidos

1. POST /api/orders - Crear un nuevo pedido

json
{
  "user_id": 1,
  "products": [
    {
      "product_id": 1,
      "quantity": 3
    }
  ]
}

2. GET /api/orders/{id} - Obtener detalles de un pedido

json
{
  "success": true,
  "data": {
    "id": 1,
    "user": {
      "id": 1,
      "name": "Usuario Prueba",
      "email": "test@test.com"
    },
    "products": [
      {
        "id": 1,
        "name": "Producto de prueba",
        "price": "99.99",
        "quantity": 3
      }
    ],
    "total": "299.97"
  }
}

## Vista Web

1. GET / - Listado simple de productos (Blade)

## Mejoras posibles

Si tuviera más tiempo, implementaría:

Form Request Validation: Crear clases específicas para validar los datos de entrada, separando la lógica de validación de los controladores.

API Resources: Usar Laravel API Resources para tener un control más fino sobre la estructura de las respuestas JSON y facilitar su mantenimiento.

Tests automatizados: Implementar pruebas unitarias y de integración con PHPUnit para garantizar que los endpoints funcionan correctamente y prevenir regresiones.

Manejo de errores mejorado: Personalizar las respuestas de error y crear excepciones específicas para cada caso de negocio.

Optimización de consultas: Implementar eager loading específico en lugar de cargar todas las relaciones, y considerar caché para consultas frecuentes.

Documentación con Swagger/OpenAPI: Generar documentación interactiva de la API para facilitar su uso por parte de otros desarrolladores.

SoftDeletes: Agregar borrado lógico a los modelos para mantener un historial y poder recuperar información eliminada.

Eventos y Listeners: Disparar eventos al crear pedidos para enviar notificaciones o registrar logs sin acoplar el código.

Repository Pattern: Separar la lógica de acceso a datos de los controladores para hacer el código más testeable y mantenible.

Rate Limiting: Implementar límites de peticiones a la API para prevenir abusos y mejorar la seguridad.

Paginación: Agregar paginación a la lista de productos para manejar grandes volúmenes de datos.

Validación más robusta: Agregar reglas de validación personalizadas para casos específicos como evitar que el total supere cierto límite.

## Tecnologías utilizadas

1. Laravel 11

2. MySQL

3. Eloquent ORM

4. Blade Templates

## Requisitos cumplidos

1. Migraciones para todas las tablas

2. Modelos con relaciones Eloquent (User -> Orders, Order -> Products)

3. Tabla pivote order_product con quantity

4. Controladores REST

5. Validaciones de datos (price > 0, quantity > 0, productos requeridos)

6. Cálculo de total en backend

7. Prevención de productos duplicados en el mismo pedido

8. Vista Blade funcional con listado de productos