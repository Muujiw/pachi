<x-app-layout>
  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Plushie') }}
        </h2>
    </x-slot>
    </div>

  
  <div class="flex flex-col lg:flex-row mx-auto justify-center items-center mt-4">
  <div class="flex flex-col lg:flex-col justify-center items-center">
  <div class="font-bold text-pink-500 text-2xl">
  {{ $plushie->price / 100 }} €
  </div>
  <div id="plushiename" class="text-center mx-auto text-black font-bold text-3xl mb-4">
  {{ $plushie->name }}
</div>
  <p class="text-center text-black font-bold text-base mb-4">
    Il en reste {{ \App\Models\Plushie::where('id', $plushie->id)->first()->stock }} en stock !
  </div>
    <div class="flex  flex-col lg:flex-col justify-center items-center">
  <img src="/storage/{{ $plushie->image }}" alt="image de la peluche" class="w-2/5 lg:w-3/5 mx-12 rounded border-2 border-gray-950">
  <p class="text-center mt-4 w-3/5 mb-4 lg:w-4/5 text-lg pt-2 pb-2 lg:m-2 sm:m-8 duration-500 transform translate-y-2 transition-all border-solid border-2 border-pink-500 bg-black rounded-lg text-pink-400">{{ $plushie->description }}</p>
  </div>
  
  <div class="flex-col justify-center items-center">
  <div class="flex lg:flex-col justify-center items-center">
  
    
  </div>
   


<script src="https://js.stripe.com/v3/"></script>
<div class="flex flex-col lg:flex-col justify-center items-center">

<button class="bg-pink-500 hover:bg-pink-700 animate-pulse text-white mt-4 font-bold py-2 px-4 rounded-full" id="checkout-button">Acheter En 2 Clics</button>

<form action="{{ route('cart.add', ['plushie' => $plushie->id]) }}" method="POST" id="addcart">
@csrf
<button class="bg-black hover:bg-black text-white mt-4 font-bold py-2 px-4 rounded-full" id="checkout-button">Ajouter au panier</button>
</form>
</div>

@if(session('error'))
<div id="alert" style="opacity: 0;" class="flex flex-col lg:flex-col justify-center items-center mt-4"><div class="bg-red-500 text-white font-bold rounded-t px-4 py-2">Rupture de stock !</div></div>
@endif
<div id="alert" style="opacity: 0;" class="flex flex-col lg:flex-col justify-center items-center mt-4"></div>
</div>


<script>
  var plushiename = '{{ $plushie->name }}';
  document.getElementById('plushiename').innerHTML = plushiename.replace(/(.{17})/g, "$1<br>");
  
  const stripe = Stripe('pk_test_51NW0QtFfAGcfh91IMQJwK8ZMgSki5R2qKSMEzIPTYG5l10qyvOQdAtUeVo38yCJBQYbaZhf66wGEQzzWl1jZGngB00EVXeOt82');

  const checkoutButton = document.getElementById('checkout-button');
  const csrfToken = document.querySelector('input[name="_token"]').value;
  checkoutButton.addEventListener('click', async () => {
    checkoutButton.innerText = "Vous allez être redirigé..";
    checkoutButton.disabled = true;
    checkoutButton.classList.add('opacity-50', 'cursor-not-allowed', 'animate-pulse');
  const response = await fetch('/create-checkout-session', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
    },
    body: JSON.stringify({
      plushie_id: '{{ $plushie->id }}', 
    }),
  });

  const session = await response.json();

  window.location.href = session.url;
});

const addToCartButton = document.getElementById('add-to-cart-button');
const form = document.getElementById('addcart');

document.getElementById('addcart').addEventListener('submit', (e) => {
  @if (Auth::check())
    e.preventDefault(); // Empêcher le comportement par défaut du formulaire
    document.getElementById('alert').style.opacity = 0;

    // Récupérez les données du formulaire
    const formData = new FormData(e.target);

    // Envoyez la requête avec les données du formulaire
    fetch(e.target.action, {
      method: 'POST',
      body: formData,
    })
    .then((response) => response.json())
    .then((data) => {
        document.getElementById('alert').classList.remove('hidden');
        if (data.message === 'Out of stock') {
            document.getElementById('alert').innerHTML = '<div class="bg-red-500 text-white font-bold rounded-t px-4 py-2">Article en rupture de stock !</div>';
            document.getElementById('alert').style.opacity = 1;
          } else if (data.message === 'Item added') {
            document.getElementById('alert').innerHTML = '<div class="text-center bg-green-500 text-white font-bold rounded-t px-4 py-2 w-40 h-14">Article ajouté !<a href="/cart" class="text-center text-pink-700"><br> Voir le panier </a></div>';
            document.getElementById('alert').style.opacity = 1;
        } else if (data.message === 'Tout les items sont dans le panier') {
            document.getElementById('alert').innerHTML = '<div class="bg-pink-500 text-white font-bold rounded-t px-4 py-2"><a href="/cart" class="text-center text-pink-700"> Voir le panier </a></div>';
            document.getElementById('alert').style.opacity = 1;
          } else {
            document.getElementById('alert').innerHTML = '<div class="bg-red-500 text-white font-bold rounded-t px-4 py-2">Une erreur s\'est produite !</div>';
            document.getElementById('alert').style.opacity = 1;
          }

    })

  @else
    return redirect('/login');
  @endif
      });


  
</script>
</x-app-layout>