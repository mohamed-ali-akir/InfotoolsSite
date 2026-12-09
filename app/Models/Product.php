<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Produit du catalogue InfoTools : table products du CRM (base commune).
 * Colonnes : name, sku (référence unique), description, price (euros HT, 2 décimales), stock.
 * Le site ne fait que lire cette table ; le CRM gère le catalogue, les stocks et la facturation.
 * Les fiches sont adressées par la référence : /produits/IT-CRM-PRO (route {product:sku}).
 */
class Product extends Model
{
    protected $fillable = ['name', 'sku', 'description', 'price', 'stock'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'stock' => 'integer'];
    }

    /**
     * Produits phares : ceux dont la référence figure dans config('vitrine.featured_skus').
     *
     * @param  Builder<Product>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $skus = config('vitrine.featured_skus');

        $query->whereIn('sku', $skus);
    }

    /**
     * Prix au format français, par exemple « 1 490,00 € ».
     */
    public function formattedPrice(): string
    {
        return number_format((float) $this->price, 2, ',', ' ').' €';
    }

    /**
     * Disponibilité affichée au visiteur, d’après le stock géré dans le CRM.
     */
    public function availabilityLabel(): string
    {
        return match (true) {
            $this->stock === 0 => 'Sur commande',
            $this->stock <= 10 => 'Stock limité',
            default => 'Disponible',
        };
    }

    /**
     * Adresse de l’illustration, choisie d’après le nom du produit.
     * Pour une vraie photo, déposez public/images/products/{sku en minuscules}.jpg : elle sera utilisée en priorité.
     */
    public function imageUrl(): string
    {
        $photo = 'images/products/'.str($this->sku)->lower().'.jpg';

        if (file_exists(public_path($photo))) {
            return asset($photo);
        }

        return asset('images/products/'.self::illustrationFor($this->name).'.svg');
    }

    /**
     * Nom du fichier SVG correspondant au premier mot-clé trouvé dans le nom du produit.
     */
    public static function illustrationFor(string $productName): string
    {
        $name = str($productName)->lower()->ascii();

        return collect([
            'crm' => 'crm',
            'factur' => 'facturation',
            'stock' => 'stock',
            'mobile' => 'mobile',
            'extranet' => 'extranet',
            'serveur' => 'serveur',
            'nas' => 'serveur',
            'switch' => 'serveur',
            'infrastructure' => 'serveur',
        ])->first(fn (string $file, string $keyword) => $name->contains($keyword), 'generique');
    }
}
