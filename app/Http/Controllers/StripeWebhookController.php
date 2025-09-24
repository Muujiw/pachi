<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
use Illuminate\Support\Facades\Password;
use Stripe\StripeObjectInterface;


class StripeWebhookController extends Controller
{
    public function handleWebhook() {
require base_path('vendor/autoload.php');
// The library needs to be configured with your account's secret key.
// Ensure the key is kept out of any version control system you might be using.
$stripe = new StripeClient(env('STRIPE_SECRET'));

// This is your Stripe CLI webhook secret for testing your endpoint locally.
$endpoint_secret = env('STRIPE_ENDPOINT_SECRET');

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$event = null;

try {
  $event = \Stripe\Webhook::constructEvent(
    $payload, $sig_header, $endpoint_secret
  );
} catch(\UnexpectedValueException $e) {
  // Invalid payload
  http_response_code(400);
  exit();
} catch(\Stripe\Exception\SignatureVerificationException $e) {
  // Invalid signature
  http_response_code(400);
  exit();
}

// Handle the event
switch ($event->type) {
  case 'checkout.session.completed':
      sleep(5);
    Stripe::setApiKey(env('STRIPE_SECRET'));
    $session = $event->data->object;
    $paymentIntentId = $session->payment_intent;
    if ($session->customer == null) {

    $customerId = User::where('email', $session->customer_details->email)->first()->stripe_id;
    }
    if ($session->customer != null) {
    $customerId = $session->customer;
  }
    $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
      $items = $session->display_items;

      $metadata = $session->metadata;
      $invoiceItems = [];

      $quantities = explode(', ', $metadata->quantity);
$prices = explode(', ', $metadata->prices);
$names = explode(', ', $metadata->names);
$currency = $paymentIntent->currency;



$invoice = Invoice::create([
  'customer' => $customerId,

]);
if ($metadata->names != null) {

foreach ($quantities as $index => $quantity) {
  $name = $names[$index];
  $price = $prices[$index];
  $quantity = $quantities[$index];

  $invoiceItem = InvoiceItem::create([
      'customer' => $customerId,
      'quantity' => $quantity,
      'unit_amount' => $price,
      'currency' => $currency,
      'description' => $name,
      'invoice' => $invoice->id,
  ]);

  $deletefromstock = \App\Models\Plushie::where('name', $name)->first()->decrement('stock', $quantity);
}
$order = Orders::where('payment_intent_id', $paymentIntentId)->first()->update([
  'quantities' => $metadata->quantity,
  'prices' => $metadata->prices,
  'plushie' => $metadata->names,
  'total' => $session->amount_total,
  
]);

Log::info('Quantities: ' . $metadata->quantity);
Log::info('Prices: ' . $metadata->prices);
$order_id = Orders::where('payment_intent_id', $paymentIntentId)->pluck('id')->first();
      } else {
        $name = $metadata->name;
        $price = $session->amount_total;
        $quantity = $metadata->quantity;
        
         $invoiceItem = InvoiceItem::create([
        'customer' => $customerId,
        'quantity' => $quantity,
        'unit_amount' => $price,
        'currency' => $currency,
        'description' => $name,
        'invoice' => $invoice->id,
    ]);
  
    $deletefromstock = \App\Models\Plushie::where('name', $name)->first()->decrement('stock', 1);
   $order = Orders::where('payment_intent_id', $paymentIntentId)->first()->update([
      'plushie' => $name,
      'quantities' => 1,
      'prices' => $price,
    ]);
    if (!$order) {
      Log::info('Order not found');
    } else
    {
      Log::info('Order found');
    }
    $order_id = Orders::where('payment_intent_id', $paymentIntentId)->pluck('id')->first();
        Log::info('payment intent id: ' . $paymentIntentId);

    
  }
    $invoice->pay([
      'paid_out_of_band' => true,
    ]);

    $user = User::where('stripe_id', $customerId)->first();
    $usercart = $user->carts;
    $usercart->each->delete();
    $invoiceUrl = $invoice->invoice_pdf;


Log::info('Invoice URL: ' . $invoiceUrl);
$user = User::where('stripe_id', $customerId)->first();
        
                    
    $user->notify(new PaymentReceived($session, $invoiceUrl, $order_id));
    
    break;

  case 'charge.succeeded':
    Stripe::setApiKey(env('STRIPE_SECRET'));

    $session = $event->data->object;
    $checkifuserexists = User::where('email', $session->billing_details->email)->first();
    if ($session->customer == null && !$checkifuserexists) {
      $newuser = true;
      function randomPassword() {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }
      
      $user = User::create([
        $randompassword = randomPassword(),
        'name' => $session->billing_details->name,
        'email' => $session->billing_details->email,
        'password' => Hash::make($randompassword),
    ]);
    $user->save();
    $stripeCustomer = \Stripe\Customer::create([
      'email' => $session->billing_details->email,
      'name' => $session->billing_details->name,
      'preferred_locales' => ['fr'],
    ]);
    $user->stripe_id = $stripeCustomer->id;
    $user->save();

    $customerId = $user->stripe_id;
    }
    $charge = \Stripe\Charge::retrieve($session->id);
    $email = $charge->billing_details->email;
    $invoiceUrl = $session->receipt_url;
    Log::info('Email: ' . $email);
        $user = User::where('email', $email)->first();
        $paymentIntentId = $session->payment_intent;
        $adress = $session->shipping->address;
        $name = $session->shipping->name;


        $order = Orders::create([
          'user_id' => $user->id,
          'payment_intent_status' => 0,
          'payment_intent_id' => $paymentIntentId,
          'total' => $session->amount,
          'address' => json_encode($adress),
          'name' => $name,
          'email' => $email,
        ]);
        $order->save();
        Log::info('paymentIntentId: ' . $order->payment_intent_id);

        $order_id = Orders::where('payment_intent_id', $paymentIntentId)->pluck('id')->first();
    Log::info('Order ID: ' . $order_id);
    Log::info('Invoice URL: ' . $invoiceUrl);
    Log::info('Session: ' . $session);

    $user->notify(new PaymentReceived($session, $invoiceUrl, $order_id));

    $useradmin = User::where('Admin', 1)->first();
    $useradmin->notify(new \App\Notifications\NewOrder($order));
    if (isset($newuser) && $newuser) {
      $user->notify(new \App\Notifications\NewUser($randompassword));
    }
    break;
    case 'customer.subscription.created':

      $subscription = $event->data->object;
      $subscriptionid = $subscription->id;
      
      Log::info('Subscription ID: ' . $subscriptionid);



      User::where('stripe_id', $subscription->customer)->first()->update([
        'subscription_id' => $subscriptionid,
      ]);

      break;


      
    
  default:
    echo 'Received unknown event type ' . $event->type;
}

http_response_code(200);
        
    }
}
