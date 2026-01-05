<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        // Création de 2 fournisseurs factices [cite: 45]
        $supplier1 = Supplier::create([
            'name' => 'Tech Solutions',
            'email' => 'contact@tech.com',
            'phone' => '0600000001',
            'address' => '123 Rue de l\'Innovation'
        ]);

        $supplier2 = Supplier::create([
            'name' => 'Office Supply Co',
            'email' => 'sales@office.com',
            'phone' => '0600000002',
            'address' => '456 Avenue du Bureau'
        ]);

        // Création de quelques produits factices liés aux fournisseurs [cite: 58, 59]
        Product::create([
            'name' => 'Ordinateur Portable Dell',
            'description' => '16Go RAM, 512Go SSD',
            'unit_price' => 1200.00,
            'supplier_id' => $supplier1->id
        ]);

        Product::create([
            'name' => 'Écran 24 pouces',
            'description' => 'Dalle IPS Full HD',
            'unit_price' => 150.00,
            'supplier_id' => $supplier1->id
        ]);

        Product::create([
            'name' => 'Chaise de bureau',
            'description' => 'Ergonomique avec accoudoirs',
            'unit_price' => 85.50,
            'supplier_id' => $supplier2->id
        ]);
    }
}
