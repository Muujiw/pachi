<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Orders;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function orders(Request $request)
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'desc')->get();

        foreach ($orders as $order) {
            $order->names = explode(', ', $order->plushie);
            $order->prices = explode(', ', $order->prices);
            $order->quantities = explode(', ', $order->quantities);

        }
        
        

        return view('orders', compact('orders'));
    }

    public function order(Orders $order) {
        if (auth()->user()->id !== $order->user_id) {
            abort(403);
        }

        $order->names = explode(', ', $order->plushie);
            $order->prices = explode(', ', $order->prices);
            $order->quantities = explode(', ', $order->quantities);

            $adress = json_decode($order->address, true);
        return view('order', compact('order', 'adress'));
    }
}
