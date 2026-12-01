<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        $provinsi = $response->json();
        $totalProvinsi = count($provinsi);

        return view('wilayah.index', compact('provinsi', 'totalProvinsi'));
    }
}