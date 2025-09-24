<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;
use App\Models\Plushie;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\PaymentMethod;
use Stripe\StripeClient;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use App\Mail\commande;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Notifications\PaymentReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Stripe\Invoice;
use Stripe\InvoiceItem;
use Stripe\StripeObject;
use Stripe\StripeObjectInterface;
// url generator
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [\App\Http\Controllers\PlushieController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/webhook/payment', [StripeWebhookController::class, 'handleWebhook'])->name('webhook.payment');

Route::get('/plushies/{id}', function ($id, Request $request) {
    $plushie = Plushie::findOrFail($id);

    return view('plushie', compact('plushie'));
})->name('plushie.show');


Route::post('/purchase', function (Request $request) {
    Stripe::setApiKey(env('STRIPE_SECRET'));
    $plushie = Plushie::findOrFail($request->plushie_id);

    $paymentMethodToken = $request->stripeToken;

    $paymentMethod = PaymentMethod::create([
        'type' => 'card',
        'card' => [
            'token' => $paymentMethodToken,
        ],
    ]);

    if (Auth::check()) {
    $paymentIntent = PaymentIntent::create([
        'amount' => 1999, // Montant en cents (par exemple, 19.99 €)
        'currency' => 'eur', // Devise du montant
        'payment_method' => $paymentMethod->id, // Utilisez l'ID du PaymentMethod créé précédemment
        'confirmation_method' => 'manual',
        'customer' => auth()->user()->stripe_id,
        'confirm' => true,
    ]);
} else {
    $paymentIntent = PaymentIntent::create([
        'amount' => 1999, // Montant en cents (par exemple, 19.99 €)
        'currency' => 'eur', // Devise du montant
        'payment_method' => $paymentMethod->id, // Utilisez l'ID du PaymentMethod créé précédemment
        'confirmation_method' => 'manual',
        'confirm' => true,
    ]);
}

    // Traitez la confirmation de paiement
    if ($paymentIntent->status === 'succeeded') {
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

        echo 'Paiement réussi !';
    } else {

        echo 'Paiement échoué !';
    }
})->name('purchase');

Route::post('/create-checkout-session', [\App\Http\Controllers\StripeController::class, 'createSession'])->name('checkout.session');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'view'])->name('cart.index');

Route::post('/cart/{plushie}', [\App\Http\Controllers\CartController::class, 'addItem'])->name('cart.add');

Route::post('/cart/{plushie}/remove', [\App\Http\Controllers\CartController::class, 'removeItem'])->name('cart.remove');

Route::post('/cartcheckout', [\App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');

Route::get('/orders', [ProfileController::class, 'orders'])->name('orders');

Route::get('/sub', [\App\Http\Controllers\SubController::class, 'view'])->name('subscribe');

Route::post('/create-subscription', [\App\Http\Controllers\SubController::class, 'createSubscription'])->name('create.subscription');

Route::get('/orders/{order}', [ProfileController::class, 'order'])->name('order');

Route::post('/cancel-subscription', [\App\Http\Controllers\SubController::class, 'cancelSubscription'])->name('sub.cancel');

Route::get('/admin/orders', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.orders');

Route::post('/admin/orders/{order}/shipped', [\App\Http\Controllers\AdminController::class, 'markAsShipped'])->name('admin.orders.shipped');

Route::post('/admin/orders/{order}/delivered', [\App\Http\Controllers\AdminController::class, 'markAsDelivered'])->name('admin.orders.delivered');
require __DIR__.'/auth.php';
