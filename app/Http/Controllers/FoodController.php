<?php

namespace App\Http\Controllers;

use App\Models\Food;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::latest()->paginate(6);

        return view('food', compact('foods'));
    }

    public function show($id)
    {
        $food = Food::findOrFail($id);

        return view('food-detail', compact('food'));
    }
}