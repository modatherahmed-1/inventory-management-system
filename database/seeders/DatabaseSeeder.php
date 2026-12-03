<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@warehouse.com'],
            [
                'name' => 'مدير المخزن',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );
        $admin->forceFill([
             'role' => 'admin',
               ])->save();

        $data = json_decode(file_get_contents(database_path('data/warehouse_data.json')), true);

        foreach ($data['categories'] as $categoryData) {
            Category::firstOrCreate([
                'name' => $categoryData['name'],
            ]);
        }

        foreach ($data['suppliers'] as $supplierData) {
            Supplier::firstOrCreate(
                ['phone' => $supplierData['phone']],
                [
                    'name' => $supplierData['name'],
                    'email' => $supplierData['email'],
                    'address' => $supplierData['address'],
                ]
            );
        }

        foreach ($data['customers'] as $customerData) {
            Customer::firstOrCreate(
                ['phone' => $customerData['phone']],
                [
                    'name' => $customerData['name'],
                    'email' => $customerData['email'],
                    'address' => $customerData['address'],
                ]
            );
        }

        foreach ($data['products'] as $productData) {
            $category = Category::where('name', $productData['category'])->firstOrFail();

            Product::firstOrCreate(
                ['sku' => $productData['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'purchase_price' => $productData['purchase_price'],
                    'selling_price' => $productData['selling_price'],
                    'current_stock' => $productData['current_stock'],
                    'minimum_stock' => $productData['minimum_stock'],
                    'description' => $productData['description'] ?? null,
                ]
            );
        }

        foreach ($data['stock_movements'] as $movementData) {
            $product = Product::where('sku', $movementData['product_sku'])->firstOrFail();

            StockMovement::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'type' => $movementData['type'],
                    'quantity' => $movementData['quantity'],
                    'notes' => $movementData['notes'],
                ],
                [
                    'user_id' => $admin->id,
                ]
            );
        }
    }
}