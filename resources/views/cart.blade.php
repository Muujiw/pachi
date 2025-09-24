
<x-app-layout>

  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Votre Panier') }}
        </h2>
    </x-slot>
    </div>

    <div class="w-full mx-auto bg-white">
    <div class="flex flex-col lg:flex-col justify-center items-center">
      @if ($items->count() == 0)
    <p class="text-center text-black font-bold text-3xl mb-4">
    Votre panier est vide !
    </p>
    @else
    
    @foreach ($items as $item)
    <div class="flex flex-col lg:flex-col justify-center items-center">
    <div id="plushie-{{$item->plushie->id}}" class="flex flex-col lg:flex-col justify-center items-center pb-4">
    <div class="flex flex-row lg:flex-row justify-center items-center">
    <img src="/storage/{{ $item->plushie->image }}" alt="image de la peluche" class="w-3/12 lg:w-1/5 mx-12 rounded border-2 border-gray-950">
    
    
    <div class="flex flex-col lg:flex-col justify-center items-center">
    <p id="itemprice-{{$item->plushie->id}}" class="text-center text-black font-bold ">
    {{ $item->plushie->price * $item->amount / 100 }} €
    </p>
    <div class="flex flex-row justify-center items-center ml-4">
    <a href="{{ route('plushie.show', ['id' => $item->plushie->id]) }}">
    <p class="text-center text-black font-bold text-base mb-4">
    {{ Str::limit($item->plushie->name, 14, '...') }}
      </p>
    </a>
    
    </div>
    

    <p id="amount-{{$item->plushie->id}}" class="text-center text-black font-bold text-xl ">
      x {{ $item->amount }}
    </p>
    <div id="alert-{{$item->plushie->id}}" class="hidden"></div>
    
    <div class="ml-2 mt-4 flex flex-row gap-1">
    <form action="{{ route('cart.remove', ['plushie' => $item->plushie->id]) }}" method="POST" id="removecart-{{$item->plushie->id}}">
    @csrf
    <button class="bg-black hover:bg-black text-white mt-4 font-bold py-1 px-3 rounded-full" id="remove-button">-</button>
    </form>
    <form action="{{ route('cart.add', ['plushie' => $item->plushie->id]) }}" method="POST" id="addcart-{{$item->plushie->id}}">
    @csrf
    <button class="bg-black hover:bg-black text-white mt-4 font-bold py-1 px-3 rounded-full" id="add-button">+</button>
    </form>
    </div>
    </div>
    
    </div>
    
    </div>
    

    <script>

document.addEventListener('DOMContentLoaded', function () {

      const total = document.getElementById('total').innerHTML;

});

      

      

      var csrfToken = document.querySelector('input[name="_token"]').value;

      document.getElementById('removecart-{{$item->plushie->id}}').addEventListener('submit', (e) => {
        document.getElementById('alert-{{$item->plushie->id}}').classList.add('hidden');
    e.preventDefault(); // Empêcher le comportement par défaut du formulaire

    // Récupérez les données du formulaire
    var formData = new FormData(e.target);

    // Envoyez la requête avec les données du formulaire
    fetch(e.target.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': csrfToken,
      },
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.message === 'Item removed') {
          document.getElementById('itemprice-{{$item->plushie->id}}').innerHTML = (data.newprice) + " €";
          total.innerHTML = (data.total) + " €";
          document.getElementById('amount-{{$item->plushie->id}}').innerHTML = "x " + (data.newamount);
        } else if (data.message === 'Item removed Completely') {

          document.getElementById('plushie-{{$item->plushie->id}}').remove();
          total.innerHTML = (data.total) + " €";


        } else {
          document.getElementById('alert-{{$item->plushie->id}}').innerHTML = "Une erreur s'est produite !";


        }
    })

          
      });

      document.getElementById('addcart-{{$item->plushie->id}}').addEventListener('submit', (e) => {
        document.getElementById('alert-{{$item->plushie->id}}').classList.add('hidden');

    e.preventDefault(); // Empêcher le comportement par défaut du formulaire

    // Récupérez les données du formulaire

    var formData = new FormData(e.target);

    // Envoyez la requête avec les données du formulaire
    fetch(e.target.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': csrfToken,
      },
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.message === 'Item added') {
          document.getElementById('itemprice-{{$item->plushie->id}}').innerHTML = (data.newprice) + " €";
          total.innerHTML = (data.total) + " €";
          document.getElementById('amount-{{$item->plushie->id}}').innerHTML = "x " + (data.newamount);
        } else if (data.message === 'Tout les items sont dans le panier') {
          // remove hidden
          document.getElementById('alert-{{$item->plushie->id}}').classList.remove('hidden');
          document.getElementById('alert-{{$item->plushie->id}}').innerHTML = "Max. Atteint";
        } else if (data.message === 'Out of stock') {
          document.getElementById('alert-{{$item->plushie->id}}').innerHTML = "Out of stock !";
        } else {
          document.getElementById('alert-{{$item->plushie->id}}').innerHTML = "Une erreur s'est produite !";
        } {
          console.log(data);
        }
    })
    .catch((error) => {

        console.error('Une erreur s\'est produite :', error);
    });
      })

      

        </script>

      


      
    @endforeach
    </div>
    <div class="text-center text-black font-bold text-3xl mb-4">
    Total :<div id="total" class="text-center text-black font-bold text-3xl"> {{ $total / 100 }}  € </div>
    </div>
    <div class="flex flex-col justify-center items-center">
        <form action="{{ route('cart.checkout') }}" method="POST">
        @csrf
    <button id="checkout-button" class="bg-black hover:bg-black text-white font-bold py-2 px-4 rounded-full mb-4">
    Commander
    </button>
    </form>
    </div>
    @endif

    <script>
  const stripe = Stripe('pk_test_51NW0QtFfAGcfh91IMQJwK8ZMgSki5R2qKSMEzIPTYG5l10qyvOQdAtUeVo38yCJBQYbaZhf66wGEQzzWl1jZGngB00EVXeOt82');

  const checkoutButton = document.getElementById('checkout-button');
  const csrfToken = document.querySelector('input[name="_token"]').value;
  checkoutButton.addEventListener('click', async () => {
    checkoutButton.innerText = "Vous allez être redirigé..";
    checkoutButton.disabled = true;
    checkoutButton.classList.add('opacity-50', 'cursor-not-allowed', 'animate-pulse');
  const response = await fetch('{{ route('cart.checkout') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
    },
    
  });

  const session = await response.json();

  window.location.href = session.url;
});
</script>


  

@csrf



</x-app-layout>