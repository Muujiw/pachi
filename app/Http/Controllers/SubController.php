<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Subscription;

class SubController extends Controller
{
    public function view()
    {
        $desiredPriceId = env('STRIPE_DESIRED_PRICE_ID');

        $customerId = auth()->user()->stripe_id;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $subscriptions = \Stripe\Subscription::all(['customer' => $customerId]);

        if (count($subscriptions->data) > 0) {
            $isSubscribed = true;
        } else {
            $isSubscribed = false;
        }

        return view('sub', compact('isSubscribed'));
        

    }



    public function createSubscription(Request $request)
    {
        $user = auth()->user();
        
        // Set your Stripe API secret key
        Stripe::setApiKey(env('STRIPE_SECRET'));

        if ($user->stripe_id == NULL) {
            $options = [
                'name' => $user->name,
                'email' => $user->email,
            ];

            $stripeCustomer = $user->createAsStripeCustomer($options);
            $user->stripe_id = $stripeCustomer->id;
            $user->save();
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer' => auth()->user()->stripe_id,
            'line_items' => [
                [
                    'price' => 'price_1NX47UFfAGcfh91IZMRH3gFC', 
                    'quantity' => 1,
                ],
            ],
            'mode' => 'subscription',
            'metadata' => [
                'user_id' => $user->id,
            ],
            'success_url' => env('APP_URL').'/sub',
            'cancel_url' =>  env('APP_URL').'/sub',
        ]);

        return response()->json(['url' => $session->url]);
    }

    public function cancelSubscription() {

        $customerId = auth()->user()->stripe_id;

        Stripe::setApiKey(env('STRIPE_SECRET'));
        $user = auth()->user();

        $subid = User::where('id', $user->id)->pluck('subscription_id')->first();
        

        
        
            $subscription = \Stripe\Subscription::retrieve($subid);
            $subscription->cancel();
        
        

        // Subscription canceled successfully
        return redirect()->back()->with('success', 'Votre abonnement a bien été annulé !');
    }
    }



