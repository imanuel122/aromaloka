<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function success(Order $order)
    {
        $order->load('items');

        return view('orders.success', compact('order'));
    }
}
