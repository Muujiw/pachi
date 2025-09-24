<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orders;

class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        if (auth()->user()->Admin != 1) {
            return redirect()->back();
        }
        $orders = Orders::all()->sortBy('created_at');


        foreach ($orders as $order) {
            $order->names = explode(', ', $order->plushie);
            $order->prices = explode(', ', $order->prices);
            $order->quantities = explode(', ', $order->quantities);

        }
        return view('admin', compact('orders'));
    }

    public function markAsShipped(Orders $order, Request $request)
    {
        if (auth()->user()->Admin != 1) {
            return redirect()->back();
        }
        $request->validate([
            'track_id' => 'required',
            'tracking_site' => 'required',
        ]);
        $order = Orders::findOrFail($order->id);
        Orders::where('id', $order->id)->update(['payment_intent_status' => '1', 'track_id' => $request->track_id, 'tracking_site' => $request->tracking_site]);
        $order->save();

        return redirect()->back();
    }

    public function markAsDelivered(Orders $order)
    {
        if (auth()->user()->Admin != 1) {
            return redirect()->back();
        }
        $order = Orders::findOrFail($order->id);
        Orders::where('id', $order->id)->update(['payment_intent_status' => '2']);
        $order->save();

        return redirect()->back();
    }
}
