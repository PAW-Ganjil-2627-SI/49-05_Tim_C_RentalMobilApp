<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KursController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.frankfurter.dev/v1/latest', [
            'base' => 'USD',
            'symbols' => 'IDR',
        ]);

        $json = $response->json();

        $base = $json['base'];
        $tanggal = $json['date'];
        $rates = $json['rates'];

        return view('kurs.index', compact('base', 'tanggal', 'rates'));
    }

}