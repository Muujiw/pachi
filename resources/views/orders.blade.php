
<x-app-layout>

  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vos commandes') }}
        </h2>
    </x-slot>
    </div>

    <div class="w-full mx-auto bg-white pb-4">
    <div class="flex flex-col lg:flex-col justify-center items-center">
      @if ($orders->count() == 0)
    <p class="text-center text-black font-bold text-3xl mb-4">
    Tu n'as commandé aucune peluche !
    </p>
    @else
    
    @foreach ($orders as $order)
    <h3>Ordre ID: {{ $order->id }}</h3>
    @php 
    $adress = json_decode($order->address, true);
    @endphp
    
    
    <ul>
        @foreach ($order->names as $index => $name)
            <li>
            <div class="text-center">     {{ $name }} </div>
            <div class="font-bold">    - Prix: {{ intval($order->prices[$index]) / 100 }}€
                - Quantité: {{ $order->quantities[$index] }} </div>
            </li>
        @endforeach
    </ul>
    <p>Commandé {{ $order->created_at->diffForHumans() }}</p>

    <p>Adresse de livraison: {{ $adress['line1'] }}, {{ $adress['city'] }}, {{ $adress['postal_code'] }}, {{ $adress['country'] }}</p>
    <p>Total: <b>{{ $order->total / 100 }}€</b></p>
    <p> Actuellement : </p>
    @if ($order->payment_intent_status == 0)
    <p style="color: FireBrick;">En attente d'expédition</p>
    @elseif ($order->payment_intent_status == 1)
    <p style="color: green;">Expédié !</p>
    @endif

    <hr>
    <div class="flex flex-col lg:flex-col justify-center items-center">
        <a href="{{ route('order', $order->id) }}">
    <button class="bg-pink-500 hover:bg-pink-700 text-white mt-4 font-bold py-1 px-3 rounded-full mb-4" id="remove-button">Suivre la commande</button>
    </a>

    
    </div>
    @endforeach
    @endif
    </div>



</x-app-layout>