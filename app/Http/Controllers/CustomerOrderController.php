public function cancel(Request $request, Order $order)
{
    abort_unless($order->user_id === $request->user()->id, 403);

    if ($order->status === 'cancelled') {
        return response()->json(['message' => 'Order already cancelled'], 409);
    }

    $order->update([
        'status' => 'cancelled',
    ]);

    return response()->json([
        'message' => 'Order cancelled',
        'data' => $order->fresh(),
    ], 200);
} 