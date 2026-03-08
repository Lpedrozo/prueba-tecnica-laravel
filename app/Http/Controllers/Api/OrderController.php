<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * POST /api/orders
     * Crear un nuevo pedido
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Validar que no hay productos duplicados
        $productIds = collect($request->products)->pluck('product_id')->toArray();
        if (count($productIds) !== count(array_unique($productIds))) {
            return response()->json([
                'success' => false,
                'message' => 'No se permiten productos duplicados en el mismo pedido'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Calcular total del pedido
            $total = 0;
            $productsData = [];

            foreach ($request->products as $item) {
                $product = Product::find($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;
                
                $productsData[$item['product_id']] = [
                    'quantity' => $item['quantity'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Crear el pedido
            $order = Order::create([
                'user_id' => $request->user_id,
                'total' => $total,
            ]);

            // Adjuntar productos con cantidades
            $order->products()->attach($productsData);

            DB::commit();

            // Cargar relaciones para la respuesta
            $order->load('user', 'products');

            return response()->json([
                'success' => true,
                'message' => 'Pedido creado exitosamente',
                'data' => [
                    'id' => $order->id,
                    'user' => [
                        'id' => $order->user->id,
                        'name' => $order->user->name,
                        'email' => $order->user->email,
                    ],
                    'products' => $order->products->map(function($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => $product->price,
                            'quantity' => $product->pivot->quantity,
                        ];
                    }),
                    'total' => $order->total,
                    'created_at' => $order->created_at,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el pedido',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/orders/{id}
     * Obtener detalles de un pedido específico
     */
    public function show(int $id): JsonResponse
    {
        try {
            $order = Order::with(['user', 'products'])->find($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $order->id,
                    'user' => [
                        'id' => $order->user->id,
                        'name' => $order->user->name,
                        'email' => $order->user->email,
                    ],
                    'products' => $order->products->map(function($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => $product->price,
                            'quantity' => $product->pivot->quantity,
                        ];
                    }),
                    'total' => $order->total,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el pedido',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}