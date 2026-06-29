<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW CHECKOUT PAGE
    |--------------------------------------------------------------------------
    */
    public function index($id)
    {
        $product = Product::findOrFail($id);

        return view('checkout', compact('product'));
    }

    /*
    |--------------------------------------------------------------------------
    | PLACE ORDER (COD + STRIPE)
    |--------------------------------------------------------------------------
    */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'product_id' => 'required',
            'quantity' => 'required|numeric|min:1',
            'payment_method' => 'required',
        ]);

        $product = Product::findOrFail($request->product_id);

        $total = $product->price * $request->quantity;

        /*
        |--------------------------------------------------------------------------
        | CREATE ORDER FIRST
        |--------------------------------------------------------------------------
        */
        $order = Order::create([
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,

            'phone' => $request->phone,
            'address' => $request->address,

            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_image' => $product->image,

            'price' => $product->price,
            'quantity' => $request->quantity,
            'total' => $total,

            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | COD FLOW
        |--------------------------------------------------------------------------
        */
        if ($request->payment_method === 'cod') {

            $order->update([
                'status' => 'processing',
                'payment_status' => 'pending',
            ]);

            return redirect('/dashboard')
                ->with('success', 'Order placed successfully (COD)');
        }

        /*
        |--------------------------------------------------------------------------
        | STRIPE FLOW
        |--------------------------------------------------------------------------
        */
        if ($request->payment_method === 'stripe') {

            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $product->name,
                        ],
                        'unit_amount' => $total * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',

                'success_url' => url('/checkout/success/' . $order->id),
                'cancel_url' => url('/checkout/cancel'),
            ]);

            return redirect()->away($session->url);
        }

        return back()->with('error', 'Invalid payment method selected');
    }

    /*
    |--------------------------------------------------------------------------
    | STRIPE SUCCESS CALLBACK
    |--------------------------------------------------------------------------
    */
    public function success($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        return redirect('/dashboard')
            ->with('success', 'Payment successful! Order confirmed.');
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL PAYMENT
    |--------------------------------------------------------------------------
    */
    public function cancel()
    {
        return redirect('/dashboard')
            ->with('error', 'Payment cancelled by user.');
    }
}