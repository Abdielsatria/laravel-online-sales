<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('items')
            ->latest('ordered_at')
            ->paginate(10);

        return OrderResource::collection($orders);
    }

    public function show(Request $request, Order $order): OrderResource
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return new OrderResource($order->load('items'));
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        try {
            abort_unless($order->user_id === $request->user()->id, 404, 'Pesanan tidak ditemukan.');

            $cancelled = DB::transaction(function () use ($request, $order) {
                $locked = Order::query()
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->with('items')
                    ->first();

                if ($locked->status !== 'pending') {
                    return null;
                }

                foreach ($locked->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }

                    $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                    if (! $product) {
                        continue;
                    }

                    $product->increment('stock', $item->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $request->user()->id,
                        'type' => 'IN',
                        'quantity' => $item->quantity,
                        'reference' => 'CANCEL-'.$locked->code,
                        'note' => 'Pengembalian stok karena pesanan dibatalkan oleh pelanggan melalui REST API',
                        'movement_at' => now(),
                    ]);
                }

                $locked->update(['status' => 'cancelled']);

                return $locked;
            });

            if ($cancelled === null) {
                return response()->json([
                    'message' => 'Hanya pesanan berstatus pending yang dapat dibatalkan oleh pelanggan.',
                ], 409);
            }

            return response()->json([
                'message' => 'Pesanan berhasil dibatalkan dan stok dikembalikan.',
                'data' => new OrderResource($cancelled->fresh()->load('items')),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => basename($e->getFile()).':'.$e->getLine(),
            ], 500);
        }
    }
}