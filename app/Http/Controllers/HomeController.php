<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Page d’accueil : produits phares lus dans la table products du CRM,
     * dans l’ordre choisi dans config/vitrine.php.
     */
    public function __invoke(): View
    {
        $order = array_flip(config('vitrine.featured_skus'));

        return view('home', [
            'products' => Product::query()->featured()->get()->sortBy(fn (Product $product) => $order[$product->sku])->values(),
        ]);
    }
}
