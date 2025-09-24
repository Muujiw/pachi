<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plushie;

class PlushieController extends Controller
{
    public function show($id)
    {
        $plushie = Plushie::findOrFail($id);
        return view('plushie', compact('plushie'));
    }

    public function index()
    {
        $plushies = Plushie::all();
        return view('welcome', compact('plushies'));
    }
}

