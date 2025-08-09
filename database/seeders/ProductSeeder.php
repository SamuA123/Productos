<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Productos;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'El iPhone más avanzado con chip A17 Pro y cámara de 48MP',
                'price' => 999.99,
                'stock' => 50,
                'category' => 'Smartphones',
                
                'image_url' => 'https://example.com/iphone15pro.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Smartphone Android premium con S Pen y cámara de 200MP',
                'price' => 1199.99,
                'stock' => 30,
                'category' => 'Smartphones',
                
                'image_url' => 'https://example.com/galaxys24ultra.jpg',
                'is_active' => true
            ],
            [
                'name' => 'MacBook Air M3',
                'description' => 'Laptop ultradelgada con chip M3 y pantalla Liquid Retina',
                'price' => 1299.99,
                'stock' => 25,
                'category' => 'Laptops',
                
                'image_url' => 'https://example.com/macbookairm3.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Dell XPS 13',
                'description' => 'Laptop premium con procesador Intel Core i7 y pantalla InfinityEdge',
                'price' => 1099.99,
                'stock' => 15,
                'category' => 'Laptops',
                
                'image_url' => 'https://example.com/dellxps13.jpg',
                'is_active' => true
            ],
            [
                'name' => 'AirPods Pro 2',
                'description' => 'Auriculares inalámbricos con cancelación activa de ruido',
                'price' => 249.99,
                'stock' => 100,
                'category' => 'Audio',
                
                'image_url' => 'https://example.com/airpodspro2.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Auriculares over-ear con la mejor cancelación de ruido del mercado',
                'price' => 399.99,
                'stock' => 40,
                'category' => 'Audio',
                
                'image_url' => 'https://example.com/sonywh1000xm5.jpg',
                'is_active' => true
            ],
            [
                'name' => 'iPad Pro 12.9"',
                'description' => 'Tablet profesional con chip M2 y pantalla Liquid Retina XDR',
                'price' => 1099.99,
                'stock' => 20,
                'category' => 'Tablets',
                
                'image_url' => 'https://example.com/ipadpro129.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'description' => 'Consola de videojuegos híbrida con pantalla OLED vibrante',
                'price' => 349.99,
                'stock' => 60,
                'category' => 'Gaming',
                
                'image_url' => 'https://example.com/nintendoswitcholed.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Canon EOS R6 Mark II',
                'description' => 'Cámara mirrorless profesional con sensor full-frame de 24.2MP',
                'price' => 2499.99,
                'stock' => 8,
                'category' => 'Fotografía',
                
                'image_url' => 'https://example.com/canoneosrs6markii.jpg',
                'is_active' => true
            ],
            [
                'name' => 'Apple Watch Series 9',
                'description' => 'Smartwatch avanzado con chip S9 y pantalla Always-On Retina',
                'price' => 399.99,
                'stock' => 75,
                'category' => 'Wearables',
                
                'image_url' => 'https://example.com/applewatchseries9.jpg',
                'is_active' => true
            ]
        ];

        foreach ($products as $product) {
            Productos::create($product);
        }
    }
}
