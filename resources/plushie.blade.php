<x-app-layout>
<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Plushie') }}
        </h2>
    </x-slot>
    <h1>{{ $plushie->name }}</h1>
    <p>{{ $plushie->description }}</p>
    <p>Prix : {{ $plushie->price / 100 }} €</p>

   <!-- Inclure Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>

<!-- Votre formulaire d'achat ou de paiement -->
<form id="payment-form" action="/purchase" method="POST">
    @csrf
  <!-- Les champs du formulaire pour les détails de la carte -->
  <div>
    <label>
      Numéro de carte
      <div id="card-element"></div>
    </label>
  </div>

  <button type="submit">Payer</button>
  <input type="hidden" name="plushie_id" value="{{ $plushie->id }}">
</form>


<script>
  // Configurez votre clé publique Stripe ici
  const stripe = Stripe('pk_test_51NW0QtFfAGcfh91IMQJwK8ZMgSki5R2qKSMEzIPTYG5l10qyvOQdAtUeVo38yCJBQYbaZhf66wGEQzzWl1jZGngB00EVXeOt82');

  // Créez un élément de carte pour collecter les détails de la carte
  const elements = stripe.elements();
  const cardElement = elements.create('card');

  // Montrez l'élément de carte dans votre formulaire
  cardElement.mount('#card-element');

  const form = document.getElementById('payment-form');

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    // Obtenez les détails de la carte depuis l'élément de carte
    const { token, error } = await stripe.createToken(cardElement);

    if (error) {
      // Gestion des erreurs, par exemple afficher un message d'erreur à l'utilisateur
      console.error(error.message);
    } else {
      // Utilisez le token de carte pour effectuer le paiement ou d'autres opérations
      console.log(token.id);

      // Ajoutez le token de carte à un champ caché du formulaire pour l'envoyer au serveur
      const hiddenInput = document.createElement('input');
      hiddenInput.setAttribute('type', 'hidden');
      hiddenInput.setAttribute('name', 'stripeToken');
      hiddenInput.setAttribute('value', token.id);
      form.appendChild(hiddenInput);

      // Soumettez ensuite le formulaire à votre serveur pour effectuer le paiement
      form.submit();
    }
  });
</script>
</x-app-layout>