<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Barryvdh\DomPDF\Facade\Pdf;

class FoodReportController extends Controller
{
    public function index()
    {
        $foods = Food::latest()->get();

        $pdf = Pdf::loadView('admin.food.pdf', compact('foods'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-food.pdf');
    }
}
