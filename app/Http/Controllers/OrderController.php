<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN ORDERS LIST
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $orders = Order::latest()->get();

        return view('admin.orders', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW SINGLE ORDER DETAIL
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $order = Order::findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICE PAGE
    |--------------------------------------------------------------------------
    */
    public function invoice($id)
    {
        $order = Order::findOrFail($id);

        return view('admin.orders.invoice', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ORDER STATUS
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $order = Order::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE ORDER (OPTIONAL)
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()->back()->with('success', 'Order deleted successfully');
    }
}