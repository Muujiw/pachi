<x-app-layout>
  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('LA BOUTIQUE PACHI PACHI') }}
        </h2>
        <p class="text-center text-black font-bold text-sm mb-2">
            Ceci est un projet étudiant personnel, aucun achat n'est réellement effectué et je ne dispose aucun droits sur les produits présentés.
        </p>
        <p class="text-center text-black font-bold text-sm mb-2">
            Vous pouvez utiliser la carte de test de Stripe 4242 4242 4242 4242 12/28 123 pour tester les paiements.
        </p>
    </x-slot>
    </div>

    <div class="grid grid-cols-2  lg:grid-cols-2 gap-4 mt-4 pb-4 items-center justify-center">
    @foreach ($plushies as $index => $plushie)
    @if ($index % 2 === 0)
    
@if ($index > 1)
<div id="imageplushie" class="flex flex-col lg:flex-col justify-center items-center">
    @else
    <div class="flex flex-col lg:flex-col justify-center items-center fade-in">
    @endif
    <img src="/storage/{{ $plushie->image }}" alt="image de la peluche" class="w-3/5 lg:w-3/5 rounded border-2 border-gray-950">
</div>

<div class="flex  flex-col lg:flex-col justify-center items-center">
<div class="font-bold text-pink-500 text-2xl">
    {{ $plushie->price / 100 }} €
</div>
<div id="plushiename" class="text-center text-black font-bold text-3xl mb-4">
    {{ $plushie->name }}
</div>
    <p class="text-center text-black font-bold text-base mb-4">
        Il en reste {{ \App\Models\Plushie::where('id', $plushie->id)->first()->stock }} en stock !
    </p>
    <div class="flex flex-col lg:flex-col justify-center items-center">
        <a href="/plushies/{{ $plushie->id }}">
    <button class="bg-pink-500 hover:bg-pink-700 animate-pulse  text-white mt-4 font-bold py-2 px-4 rounded-full" id="checkout-button">Acheter</button>
</a>
</div>
</div>
@else 

<div class="flex flex-col lg:flex-col justify-center items-center">
    <div class="font-bold text-pink-500 text-2xl">
    {{ $plushie->price / 100 }} €
    </div>
    <div id="plushiename" class="text-center text-black font-bold text-3xl mb-4">
    {{ $plushie->name }}
    </div>
    <p class="text-center text-black font-bold text-base mb-4">
      Il en reste {{ \App\Models\Plushie::where('id', $plushie->id)->first()->stock }} en stock !
    </p>
    <div class="flex flex-col lg:flex-col justify-center items-center">
    <a href="/plushies/{{ $plushie->id }}">
    <button class="bg-pink-500 hover:bg-pink-700 animate-pulse  text-white mt-4 font-bold py-2 px-4 rounded-full" id="checkout-button">Acheter</button>
</a>
</div>
    </div>
    
    @if ($index > 2)
<div id="imageplushie" class="flex flex-col lg:flex-col justify-center items-center">
    @else
    <div class="flex flex-col lg:flex-col justify-center items-center fade-in">
    @endif
    <img src="/storage/{{ $plushie->image }}" alt="image de la peluche" class="w-3/5 lg:w-3/5 rounded border-2 border-gray-950">

    </div>
    @endif





    
    @endforeach
    </div>
    <script> 
    const fadeElements = document.querySelectorAll('#imageplushie');

const isElementVisible = (element) => {
  const rect = element.getBoundingClientRect();
  return rect.top < window.innerHeight;
};

const handleScroll = () => {
  fadeElements.forEach((element) => {
    if (isElementVisible(element)) {
      element.classList.add('fade-in');
    }
  });
};

window.addEventListener('scroll', handleScroll);
    </script>
    <style>

.fade-in {
  animation: fadeAnimation 0.5s ease-in-out forwards;
  opacity: 0;
}

@keyframes fade-animation {
  0% {
    opacity: 0;
  }
  100% {
    opacity: 1;
  }
}

.fade-in {
  animation: fadeAnimation 1s ease-in-out forwards;
  opacity: 0;
}

@keyframes fadeAnimation {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}
</style>

    




</x-app-layout>
