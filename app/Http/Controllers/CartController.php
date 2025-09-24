<?php

namespace App\Http\Controllers;

use App\Models\Plushie;
use Illuminate\Http\Request;
use App\Models\carts;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\commande;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Stripe\Invoice;
use Stripe\InvoiceItem;
use Stripe\StripeObject;
use Stripe\StripeObjectInterface;
// url generator
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
// checkout
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

class CartController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }
     public function view() {
        $items = carts::where('user_id', auth()->user()->id)->get();
        $total = 0;
        foreach ($items as $item) {
            $plushieprice = $item->plushie->price;
            $plushieamount = $item->amount;

            $itemTotal = $plushieprice * $plushieamount;
            $total += $itemTotal;
        }
        foreach ($items as $item) {
            $plushieamount = $item->amount;
            $plushieid = $item->plushie->id;

            $itemstock = Plushie::where('id', $plushieid)->pluck('stock')->first();
            if ($plushieamount > $itemstock && $itemstock != 0) {
                $item->amount = $itemstock;
                $item->save();
            } else if ($itemstock == 0) {
                $item->delete();
            }
            
        }
        return view('cart', compact('items', 'total'));
    
}

public function addItem(Plushie $plushie) {
    $item = carts::where('user_id', auth()->user()->id)->where('plushie_id', $plushie->id)->first();
    $itemincartcount = carts::where('user_id', auth()->user()->id)->where('plushie_id', $plushie->id)->pluck('amount')->first();
    $itemcheck = Plushie::where('id', $plushie->id)->where('stock', 0)->first();
    $itemcheckcount = Plushie::where('id', $plushie->id)->pluck('stock')->first();
    if ($itemcheck) {
        return response()->json([
            'message' => 'Out of stock',
        ], 400
    );
    }
    if ($itemincartcount >= $itemcheckcount) {
        return response()->json([
            'message' => 'Tout les items sont dans le panier',
        ], 400
    );
    }
    if ($item) {
        $item->amount++;
        $item->save();
        $itemss = carts::where('user_id', auth()->user()->id)->get();
        $total = 0;
        foreach ($itemss as $cartItem) {
            $plushieprice = $cartItem->plushie->price;
            $plushieamount = $cartItem->amount;

            $itemTotal = $plushieprice * $plushieamount;
            $total += $itemTotal;
        }

        return response()->json([
            'message' => 'Item added', 'newprice' => $item->amount * $plushie->price / 100, 'newamount' => $item->amount, 'total' => $total / 100,
        ], 200
    );
    } else {
        carts::create([
            'user_id' => auth()->user()->id,
            'plushie_id' => $plushie->id,
            'amount' => 1,
        ]);
        return response()->json([
            'message' => 'Item added',
        ], 200
    );
    }
}

public function removeItem(Plushie $plushie) {
    $item = carts::where('user_id', auth()->user()->id)->where('plushie_id', $plushie->id)->first();
    if ($item) {
        if ($item->amount > 1) {
            $item->amount--;
            $item->save();
            $itemss = carts::where('user_id', auth()->user()->id)->get();
            $total = 0;
            foreach ($itemss as $cartItem) {
                $plushieprice = $cartItem->plushie->price;
                $plushieamount = $cartItem->amount;
    
                $itemTotal = $plushieprice * $plushieamount;
                $total += $itemTotal;
            }
            return response()->json([
                'message' => 'Item removed', 'newprice' => $item->amount * $plushie->price / 100, 'newamount' => $item->amount, 'total' => $total / 100,
            ], 200
        );
        } else {
            $item->delete();
            $itemss = carts::where('user_id', auth()->user()->id)->get();
        $total = 0;
        foreach ($itemss as $cartItem) {
            $plushieprice = $cartItem->plushie->price;
            $plushieamount = $cartItem->amount;

            $itemTotal = $plushieprice * $plushieamount;
            $total += $itemTotal;
        }
            return response()->json([
                'message' => 'Item removed Completely', 'total' => $total / 100,
            ], 200
        );
        }
    } else {
        return response()->json([
            'message' => 'Item not found',
        ], 400
    );
}}

    public function checkout() {

        function generateOrderId() {
            // Choisir les caractères disponibles pour l'ID de commande
            $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        
            // Définir la longueur souhaitée de l'ID de commande
            $length = 6;
        
            // Initialiser une variable pour stocker l'ID de commande généré
            $orderId = '';
        
            // Générer l'ID de commande en sélectionnant de manière aléatoire des caractères à partir de $characters
            for ($i = 0; $i < $length; $i++) {
                $orderId .= $characters[rand(0, strlen($characters) - 1)];
                
                // Ajouter un tiret (-) après chaque deux caractères pour obtenir le style souhaité
                if ($i % 2 == 1 && $i < $length - 1) {
                    $orderId .= '-';
                }
            }
        
            return $orderId;
        }
        Stripe::setApiKey(env('STRIPE_SECRET'));
    
        
        
        if (auth()->check() && auth()->user()->stripe_id == NULL) {    
            $options = [
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ];
            $user = auth()->user();
    
            $stripeCustomer = $user->createAsStripeCustomer($options);
            $user->stripe_id = $stripeCustomer->id;
            $user->save();
                
        } 
    
        $order_id = generateOrderId();

        $items = carts::where('user_id', auth()->user()->id)->get();
        
        foreach ($items as $item) {
            $plushieamount = $item->amount;
            $plushieid = $item->plushie->id;

            $itemstock = Plushie::where('id', $plushieid)->pluck('stock')->first();

            if ($plushieamount > $itemstock) {
                $item->amount = $itemstock;
                $item->save();
            }
            
        }
        
        foreach ($items as $item) {
            $plushie = $item->plushie;

            $line_items[] = [ 
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => $plushie->price,
                    'product_data' => [
                        'name' => $plushie->name,
                        'description' => $plushie->description,
                    ],
                ],
                'quantity' => $item->amount,
            ];
        }  
        $metadata = [];
        foreach ($items as $item) {
            $plushie = $item->plushie;
            
            // Append the metadata for each item to the $metadata array
            $names[] = $plushie->name;
            $prices[] = $plushie->price;
            $quantities[] = $item->amount;
            $description[] = $plushie->description;
        }

        if (Auth::check()) {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'customer' => auth()->user()->stripe_id,
                'line_items' => $line_items,
            
                
                'shipping_address_collection' => [
                    'allowed_countries' => ['FR', 'US', 'CA'], 
                ],
                'mode' => 'payment',
                'success_url' => URL::to('/').'/orders',
                'cancel_url' => URL::to('/').'/cart',
                'metadata' => [
                    'names' => implode(', ', $names),
                    'prices' => implode(', ', $prices),
                    'quantities' => implode(', ', $quantities),
                    'order_id' => $order_id,
                    'quantity' => implode(', ', $quantities),
                    'description' => implode(', ', $description),
                ],
                ]
            );
            

       
    
    
            return redirect()->to($session->url);
    }

}

} 
