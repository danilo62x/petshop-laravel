<?php

namespace App\Http\Controllers;

use App\Support\PsData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function shop(): View
    {
        return view('pages.shop', ['pageTitle' => 'Loja']);
    }

    public function product(string $slug): View
    {
        $product = PsData::productBySlug($slug);

        return view('pages.product', [
            'pageTitle' => $product['name'] ?? 'Produto',
            'product' => $product,
        ]);
    }

    public function services(): View
    {
        return view('pages.services', ['pageTitle' => 'Serviços']);
    }

    public function booking(): View
    {
        return view('pages.booking', ['pageTitle' => 'Agendar']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
