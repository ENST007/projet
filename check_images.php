<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produit;

$images = Produit::pluck('image');
echo "\nListe des chemins d'images des produits :\n";
foreach ($images as $img) {
    echo $img . "\n";
}
