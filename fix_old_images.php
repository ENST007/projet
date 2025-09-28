<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produit;

$produits = Produit::all();
$count = 0;
foreach ($produits as $produit) {
    if ($produit->image && (str_starts_with($produit->image, 'C:') || str_starts_with($produit->image, '/'))) {
        $filename = basename($produit->image);
        $produit->image = 'produits/' . $filename;
        $produit->save();
        $count++;
        echo "Corrigé : {$produit->id} -> {$produit->image}\n";
    }
}
echo "\n$total corrections : $count\n";