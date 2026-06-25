<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function show(Request $request)
    {
        if ($request->has('number') && $request->has('phone')) {
            $order = Order::where('order_number', $request->number)
                ->where('customer_phone', $request->phone)
                ->first();

            if ($order) {
                return redirect()->route('track-order')
                    ->with('tracked', true)
                    ->with('trackOrder', [
                        'number'         => $order->order_number,
                        'phone'          => $order->customer_phone,
                        'status'         => $order->status,
                        'timeline'       => $order->timeline,
                        'items'          => $order->items,
                        'subtotal'       => $order->subtotal,
                        'shipping'       => $order->shipping,
                        'total'          => $order->total,
                        'count'          => $order->count,
                        'customer_name'  => $order->customer_name,
                        'customer_phone' => $order->customer_phone,
                        'customer_address' => $order->customer_address,
                        'payment_method' => $order->payment_method,
                        'payment_ref'    => $order->payment_ref,
                        'created_at'     => $order->created_at->format('M d, Y'),
                    ]);
            }
        }

        return view('pages.track-order');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'phone'        => 'required|string',
        ]);

        $orderNumber = strtoupper(trim($request->order_number, '# '));
        $phone       = trim($request->phone);

        $order = Order::where('order_number', $orderNumber)
            ->where('customer_phone', $phone)
            ->first();

        if (! $order) {
            return redirect()->route('track-order')
                ->withInput()
                ->with('error', 'No order found with that number and phone combination.');
        }

        $timeline = $order->timeline;

        return redirect()->route('track-order')
            ->with('tracked', true)
            ->with('trackOrder', [
                'number'         => $order->order_number,
                'phone'          => $order->customer_phone,
                'status'         => $order->status,
                'timeline'       => $timeline,
                'items'          => $order->items,
                'subtotal'       => $order->subtotal,
                'shipping'       => $order->shipping,
                'total'          => $order->total,
                'count'          => $order->count,
                'customer_name'  => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'customer_address' => $order->customer_address,
                'payment_method' => $order->payment_method,
                'payment_ref'    => $order->payment_ref,
                'created_at'     => $order->created_at->format('M d, Y'),
            ]);
    }

    public function history()
    {
        return view('pages.order-history');
    }

    public function lookupHistory(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $phone  = trim($request->phone);
        $orders = Order::where('customer_phone', $phone)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->route('order.history')
                ->withInput()
                ->with('error', 'No orders found for that phone number.');
        }

        return redirect()->route('order.history')
            ->with('lookedUp', true)
            ->with('customerPhone', $phone)
            ->with('customerOrders', $orders->toArray());
    }
}
