
<x-app-layout>

  <div class="bg-pink-500">
<x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Souscrire') }}
        </h2>
    </x-slot>
    </div>
    <div class="bg-white w-full pb-4">
    <p class="text-center text-black font-bold text-3xl mb-4">
    Souscrire à un abonnement Pachi 
    </p>
    <p class="text-center text-black font-bold text-base mb-4">
      Cette page sert juste de démonstration.
    </p>
    @if ($isSubscribed)
    <p class="text-center text-black font-bold text-xl mb-4">
    Vous êtes déjà abonné ! Merci de votre confiance !
    </p>
    <p class="text-center text-black font-bold text-xl mb-4">
      <div class="flex flex-col lg:flex-col justify-center items-center">
      <form action="{{ route('sub.cancel') }}" method="POST" id="cancel-sub">
      @csrf
      <button class="bg-red-500 hover:bg-red-700 animate-pulse text-white mt-4 font-bold py-2 px-4 rounded-full" id="cancel">Résilier</button>
      </form>
      </div>
    </p>
    @endif
    
    <div class="flex flex-col lg:flex-col justify-center items-center">
    <button class="bg-pink-500 hover:bg-pink-700 animate-pulse text-white mt-4 font-bold py-2 px-4 rounded-full" id="checkout-button">Souscrire</button>
</div>
  
    
    </div>
    </div>
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('pk_test_51NW0QtFfAGcfh91IMQJwK8ZMgSki5R2qKSMEzIPTYG5l10qyvOQdAtUeVo38yCJBQYbaZhf66wGEQzzWl1jZGngB00EVXeOt82');

        const checkoutButton = document.getElementById('checkout-button');
  const csrfToken = document.querySelector('input[name="_token"]').value;
  checkoutButton.addEventListener('click', async () => {
    checkoutButton.innerText = "Vous allez être redirigé..";
    checkoutButton.disabled = true;
    checkoutButton.classList.add('opacity-50', 'cursor-not-allowed', 'animate-pulse');
  const response = await fetch('/create-subscription', {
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
    </div>
    

</x-app-layout>
