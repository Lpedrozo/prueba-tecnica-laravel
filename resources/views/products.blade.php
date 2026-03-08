<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos - Prueba Técnica</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #f4f4f4;
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .product-price {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Listado de Productos</h1>
    
    @if($products->isEmpty())
        <p>No hay productos disponibles.</p>
    @else
        <ul>
            @foreach($products as $product)
                <li>
                    <span class="product-name">{{ $product->name }}</span><br>
                    <span class="product-price">${{ number_format($product->price, 2) }}</span>
                </li>
            @endforeach
        </ul>
    @endif
    
    <p><small>Total de productos: {{ $products->count() }}</small></p>
</body>
</html>