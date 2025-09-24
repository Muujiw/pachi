<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plushie;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeController extends Controller
{
    public function createSession(Request $request) {

        $stock = Plushie::where('id', $request->plushie_id)->pluck('stock')->first();
        if ($stock == 0) {
            return redirect()->back()->with('error', 'Ce produit est en rupture de stock !');
        }

        
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $createorderid = $request->plushie_id;
    
        $plushie = Plushie::findOrFail($request->plushie_id);
        
        if (auth()->check() && auth()->user()->stripe_id == NULL) {
            $stripeCustomerId = auth()->user()->stripe_id;
    
            $options = [
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ];
            $user = auth()->user();
    
            $stripeCustomer = $user->createAsStripeCustomer($options);
            $user->stripe_id = $stripeCustomer->id;
            $user->save();
                
        } 
    
        
        if (Auth::check()) {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'customer' => auth()->user()->stripe_id,
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'eur',
                            'unit_amount' => $plushie->price,
                            'product_data' => [
                                'name' => $plushie->name,
                                'description' => $plushie->description,
                            ],
                        ],
                        'quantity' => 1,
                    ],
                ],
                'metadata' => [
                    
                    'name' => $plushie->name,
                ],
                'mode' => 'payment',
                'success_url' => env('APP_URL') . '/orders', // Remplacez par l'URL de la page de succès sur votre site
                'cancel_url' => env('APP_URL') . '/plushie/' . $plushie->id, // Remplacez par l'URL de la page d'annulation sur votre site
                'shipping_address_collection' => [
                    'allowed_countries' => ['FR', 'US', 'CA'], // Liste des pays autorisés pour l'adresse de livraison
                ],
            ]);
    } else {
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'unit_amount' => $plushie->price,
                        'product_data' => [
                            'name' => $plushie->name,
                            'description' => $plushie->description,
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],
            'metadata' => [
                
                'name' => $plushie->name,
                'quantity' => '1',
                'price' => $plushie->price,
            ],
            'mode' => 'payment',
            'success_url' => env('APP_URL') . '/orders', // Remplacez par l'URL de la page de succès sur votre site
            'cancel_url' => env('APP_URL') . '/plushie/' . $plushie->id, // Remplacez par l'URL de la page d'annulation sur votre site
            'shipping_address_collection' => [
                'allowed_countries' => ['FR', 'US', 'CA'], // Liste des pays autorisés pour l'adresse de livraison
            ],
        ]);
    }
    
        return response()->json(['url' => $session->url]);
    }
}
