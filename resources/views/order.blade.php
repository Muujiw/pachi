
<x-app-layout>

  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-2xl text-gray-800 leading-tight text-center">
            {{ __('Ta commande') }}
        </h2>
    </x-slot>
    </div>

    <div class="w-full mx-auto bg-white pb-4">
    <div class="flex flex-col lg:flex-col justify-center items-center">
      <p class="text-center text-black font-bold text-xl mb-4">
        {{$order->id}}
        </p>
    <p class="text-center text-black font-bold text-xl mb-4">
        Commandé {{$order->created_at->diffForHumans()}}
        </p>
        @foreach ($order->names as $index => $name)
            
            <div class="text-center">     {{ $name }} </div>
            <div class="font-bold">    - Prix: {{ intval($order->prices[$index]) / 100 }}€
                - Quantité: {{ $order->quantities[$index] }} </div>
            
        @endforeach
        <p class="text-center text-black font-bold text-xl mb-2">
        Adresse de livraison: {{ $adress['line1'] }}, {{ $adress['city'] }}, {{ $adress['postal_code'] }}, {{ $adress['country'] }}

        </p>


        @if ($order->payment_intent_status == 0)
    <p style="color: FireBrick;">En attente d'expédition</p>
    @elseif ($order->payment_intent_status == 1)
    <p style="color: green;">Expédié !</p>
    <p class="text-center text-black  text-xl mb-4">
        
        Suivi de commande: <b><br>{{ $order->tracking_id }}</b>
        </p>
    <div class="flex flex-col lg:flex-col justify-center items-center">
        <a href="{{$order->tracking_site}}">
    <button class="bg-pink-500 hover:bg-pink-700 text-white mt-4 font-bold py-1 px-3 rounded-full mb-4" id="remove-button">Suivre la commande sur le site du transporteur</button>
    </a>
    </div>
    @endif

    <p class="text-center text-black font-bold text-xl mb-4">
        Total: <b>{{ $order->total / 100 }}€</b>
        </p>

    



</x-app-layout>