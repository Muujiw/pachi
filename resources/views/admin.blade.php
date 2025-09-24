<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Commandes du site') }}
        </h2>
    </x-slot>

    <div class="w-full mx-auto bg-white pb-4">
        
            <div class=" col-span-1">
                <div class="flex flex-col lg:flex-col justify-center items-center">
                    <div class="font-bold text-pink-500 text-2xl">
                        {{ $orders->count() }}
                    </div>
                    <div class="text-center text-black font-bold text-xl mb-4">
                        Commandes au total
                    </div>
                    <div class="font-bold text-pink-500 text-2xl">
                        {{ $orders->where('payment_intent_status', 2)->count() }}
                    </div>
                    <div class="text-center text-black font-bold text-xl mb-4">
                        Commandes Terminées
                    </div>
                    <div class="font-bold text-red-500 text-2xl">
                        {{ $orders->where('payment_intent_status', 0)->count() }}
                        </div>
                        
                        <div class="text-center text-red-500 font-bold text-xl mb-4">
                            Commandes en attente
                        </div>
                        <div class="font-bold text-green-500 text-2xl">
                            {{ $orders->where('payment_intent_status', 1)->count() }}
                            </div>
                            <div class="text-center text-green-500 font-bold text-xl mb-4">
                                Commandes expédiées
                            </div>
                            </div>
                            </div>
                            </div>
                           
                            
                    
                    <div class="bg-white w-full text-center text-red-400 font-bold text-xl mt-4 mb-4">
                        Commandes en attente
                    </div>
  <div class="flex w-full flex-row gap-4 p-4 overflow-x-auto h-96">
    @foreach ($orders->where('payment_intent_status', 0) as $order)
      @php 
      $adress = json_decode($order->address, true);
      @endphp
      <div id="{{$order->id}}" class="bg-red-500 w-80 h-auto shrink-0">
        
        <p class="text-center text-black text-lg mb-4">
          {{ $order->id }}
        </p>
        <p class="text-center text-black text-lg mb-4">
          Commandé {{ $order->created_at->diffForHumans() }}
        </p>
        <p class="text-center text-black text-base">Adresse: <b>{{$order->name}}</b> {{ $adress['line1'] }}, {{ $adress['city'] }}, {{ $adress['postal_code'] }}, {{ $adress['country'] }}</p>
        @foreach ($order->names as $key => $name)
          <p class="text-center text-black text-base">{{ $name }} x {{ $order->quantities[$key] }}</p>
        @endforeach
        <p class="text-center text-black text-base">Total: {{ $order->total / 100 }}€</p>
        <div class="flex flex-col justify-center">
        
        <form class="text-center justify-center w-full" action="/admin/orders/{{ $order->id }}/shipped" method="POST" id="makeshipped-{{$order->id}}" onsubmit="event.preventDefault();">
    @csrf
    <input type="text" name="track_id" class="text-center text-black text-base" placeholder="Saisir le numéro de suivi" id="track_id_{{ $order->id }}">
    <input type="text" name="tracking_site" class="text-center mt-1 text-black text-base" placeholder="Saisir le site de suivi" id="tracking_site_{{ $order->id }}"> <br>
    <button class="bg-green-500 text-white text-base font-bold mt-1 p-2 rounded hover:bg-green-700" onclick="document.getElementById('makeshipped-{{$order->id}}').submit();">Expédié</button>
  </form>
    </div>
    </div>

    @endforeach
  </div>
  <div class="bg-white w-full text-center text-yellow-400 font-bold text-xl mt-4 mb-4">
                        Commandes expédiées
                    </div>
  <div class="flex w-full flex-row gap-4 p-4 overflow-x-scroll h-96">
    @foreach ($orders->where('payment_intent_status', 1) as $order)
      @php 
      $adress = json_decode($order->address, true);
      @endphp
      <div class="bg-yellow-500 w-80 shrink-0">
        
        <p class="text-center text-black text-lg mb-4">
          {{ $order->id }}
        </p>
        <p class="text-center text-black text-lg mb-4">
          Commandé {{ $order->created_at->diffForHumans() }}
        </p>
        <p class="text-center text-black text-base">Adresse: <b>{{$order->name}}</b> {{ $adress['line1'] }}, {{ $adress['city'] }}, {{ $adress['postal_code'] }}, {{ $adress['country'] }}</p>
        @foreach ($order->names as $key => $name)
          <p class="text-center text-black text-base">{{ $name }} x {{ $order->quantities[$key] }}</p>
        @endforeach
        <p class="text-center text-black text-base">Total: {{ $order->total / 100 }}€</p>
        <div class="flex flex-col justify-center">
            <p class="text-center text-black text-base">Numéro de suivi: {{ $order->track_id }} <br>
                Site de suivi: {{ $order->tracking_site }}</p>
        <a href="{{ $order->tracking_site }}" target="_blank" class="bg-black text-white text-center text-base font-bold mt-1 p-2 rounded hover:bg-green-700">Voir l'état</a>
        <form class="text-center w-full" action="/admin/orders/{{ $order->id }}/delivered" method="POST" id="delivered-{{$order->id}}" onsubmit="event.preventDefault();">
        @csrf
        <button class="bg-green-500 text-white text-base font-bold mt-1 p-2 rounded hover:bg-green-700" onclick="document.getElementById('delivered-{{$order->id}}').submit();">Livré</button>
        </form>
    </div>
    </div>

    @endforeach
  </div>
  <div class="bg-white w-full text-center text-green-400 font-bold text-xl mt-4 mb-4">
                        Commandes terminées
                    </div>
  <div class="flex w-full flex-row gap-4 p-4 overflow-x-scroll h-96">
    @foreach ($orders->where('payment_intent_status', 2) as $order)
      @php 
      $adress = json_decode($order->address, true);
      @endphp
      <div class="bg-green-500 w-80 shrink-0">
        
        <p class="text-center text-black text-lg mb-4">
          {{ $order->id }}
        </p>
        <p class="text-center text-black text-lg mb-4">
          Commandé {{ $order->created_at->diffForHumans() }}
        </p>
        <p class="text-center text-black text-base">Adresse: <b>{{$order->name}}</b> {{ $adress['line1'] }}, {{ $adress['city'] }}, {{ $adress['postal_code'] }}, {{ $adress['country'] }}</p>
        @foreach ($order->names as $key => $name)
          <p class="text-center text-black text-base">{{ $name }} x {{ $order->quantities[$key] }}</p>
        @endforeach
        <p class="text-center text-black text-base">Total: {{ $order->total / 100 }}€</p>
        <div class="flex flex-col justify-center">
            <p class="text-center text-black text-base">Numéro de suivi: {{ $order->track_id }} <br>
                Site de suivi: {{ $order->tracking_site }}</p>
                <br>
                <p class="text-center text-black text-base">
                Marqué comme livré {{ $order->updated_at->diffForHumans() }}
                </p>
    </div>
    </div>

    @endforeach
  </div>
            



                        
                                         
                        

                </div>
            </div>
</x-app-layout>
