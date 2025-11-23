<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class OrdersController extends Controller
{
    // A jogosultság ellenőrzése a konstruktorban:
    public function __construct()
    {
        // Csak bejelentkezett felhasználók használhatják
        $this->middleware('auth');

        // Ellenőrizzük, hogy a felhasználó admin-e (role_id=1)
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role_id != 1) { // FELTÉTELEZÉS: role_id=1 az Admin
                return redirect('/')->with('error', 'Nincs jogosultságod a Rendelések kezelésére.');
            }
            return $next($request);
        });
    }

    /**
     * Összes rendelés listázása
     */
    public function index()
    {
        $orders = Order::with('user')->orderBy('order_date', 'desc')->paginate(15);
        
        // A nézetet közvetlenül a "views/orders" mappába tesszük.
        return view('orders.index', compact('orders'));
    }

    /**
     * Egy adott rendelés részleteinek megjelenítése
     */
    public function show(Order $order)
    {
        $order->load('user.address', 'orderItems.product');
        return view('orders.show', compact('order'));
    }

    /**
     * Rendelés állapotának frissítése
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:Új,Feldolgozás alatt,Elküldve,Teljesítve,Törölve',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('orders.show', $order->order_id)
                         ->with('success', 'Rendelés állapota sikeresen frissítve!');
    }
}