<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Varian rasa Risol Mayo Premium
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Risol Mayo',
                'slug' => 'risol-mayo',
                'description' => 'Risol mayo premium klasik — isian mayo gurih, kulit renyah, favorit semua orang.',
                'image' => 'images/categories/placeholder.jpg',
            ],
            [
                'name' => 'Risol Spicy',
                'slug' => 'risol-spicy',
                'description' => 'Risol pedas level mantap — bumbu spicy yang nagih di setiap gigitan.',
                'image' => 'images/categories/placeholder.jpg',
            ],
            [
                'name' => 'Mentai',
                'slug' => 'mentai',
                'description' => 'Risol mentai premium — topping saus mentai creamy dengan cita rasa seafood.',
                'image' => 'images/categories/placeholder.jpg',
            ],
            [
                'name' => 'Risol Rumput Laut',
                'slug' => 'risol-rumput-laut',
                'description' => 'Risol rumput laut — kombinasi nori & isian gurih, tekstur renyah khas.',
                'image' => 'images/categories/placeholder.jpg',
            ],
        ];

        // Hapus hanya kategori tambahan (classical, festival, dll.)
        $extraSlugs = ['classical', 'festival', 'rock', 'jazz', 'electronic'];
        $removeIds = Category::whereIn('slug', $extraSlugs)->pluck('id');
        if ($removeIds->isNotEmpty()) {
            DB::table('events')->whereIn('category_id', $removeIds)->update(['category_id' => null]);
            Category::whereIn('id', $removeIds)->forceDelete();
        }

        // Ubah 4 kategori pertama menjadi varian risol
        $existing = Category::orderBy('id')->take(4)->get();
        foreach ($categories as $index => $data) {
            if (isset($existing[$index])) {
                $existing[$index]->update($data);
                $this->command->info('Diperbarui: ' . $data['name']);
            } else {
                Category::create($data);
                $this->command->info('Ditambahkan: ' . $data['name']);
            }
        }
    }
}
