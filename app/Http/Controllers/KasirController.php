<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->get()
            ->map(function (Product $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'image' => $product->image,
                    'base_price' => (int) $product->base_price,
                    'category_slug' => $product->category?->slug ? strtolower($product->category->slug) : 'other',
                    'category_name' => $product->category?->name ?? 'Other',
                    'is_available' => true,
                    'stock_text' => 'Ready',
                ];
            });

        return view('kasir.kasir', [
            'products' => $products,
            'categories' => Category::all(),
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'payment_method' => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = collect($request->cart)->sum(fn ($item) => $item['base_price'] * $item['qty']);
            $totalAmount = $subtotal;

            $order = Order::create([
                'order_number' => 'ORD-' . date('YmdHis'),
                'user_id' => auth()->id(),
                'shift_id' => 1,
                'subtotal' => $subtotal,
                'customer_name' => $request->customer_name ?? 'Guest',
                'order_type' => $request->order_type ?? 'dine-in',
                'payment_method' => $request->payment_method,
                'total_amount' => $totalAmount,
                'status' => 'completed',
            ]);

            foreach ($request->cart as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price_at_transaction' => $item['base_price'],
                    'total_price' => $item['base_price'] * $item['qty'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Cash Transaction Saved Successfully!',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Transaction Failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}