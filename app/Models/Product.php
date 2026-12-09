<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Produit du catalogue InfoTools (logiciel, licence ou matériel).
 * La table est partagée avec le CRM, qui gère les stocks et la facturation.
 */
class Product extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price_cents', 'stock', 'is_featured'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'stock' => 'integer', 'price_cents' => 'integer'];
    }

    /**
     * Prix au format français, par exemple « 1 490,00 € ».
     */
    public function formattedPrice(): string
    {
        return number_format($this->price_cents / 100, 2, ',', ' ').' €';
    }

    /**
     * Disponibilité affichée au visiteur, d’après le stock géré dans le CRM.
     */
    public function availabilityLabel(): string
    {
        return match (true) {
            $this->stock === 0 => 'Sur commande',
            $this->stock <= 10 => 'Dernières licences',
            default => 'Disponible',
        };
    }

    /**
     * Adresse de l’illustration, choisie d’après le nom du produit.
     * Pour une vraie capture d’écran, déposez public/images/products/{slug}.jpg : elle sera utilisée en priorité.
     */
    public function imageUrl(): string
    {
        if (file_exists(public_path("images/products/{$this->slug}.jpg"))) {
            return asset("images/products/{$this->slug}.jpg");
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
            'infrastructure' => 'serveur',
        ])->first(fn (string $file, string $keyword) => $name->contains($keyword), 'generique');
    }
}
