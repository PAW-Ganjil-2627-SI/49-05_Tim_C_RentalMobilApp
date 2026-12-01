<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $response = Http::timeout(30)->retry(2, 1000)->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005',
        ]);

        $json = $response->json();

        $lokasi    = $json['data'][0]['lokasi'];
        $prakiraan = $json['data'][0]['cuaca'][0];

        return view('cuaca.index', compact('lokasi', 'prakiraan'));
    }
}