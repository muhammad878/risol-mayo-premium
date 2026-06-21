<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RisolMenuSeeder extends Seeder
{
    /**
     * Menu risol per varian rasa
     */
    public function run(): void
    {
        $organizer = User::where('email', 'eo@example.com')->first();
        $organizerId = $organizer?->id ?? 2;

        $categories = Category::all()->keyBy('slug');

        $menus = [
            [
                'title' => 'Risol Mayo Original — Paket 10 pcs',
                'slug' => 'risol-mayo-original-10',
                'category_slug' => 'risol-mayo',
                'description' => 'Risol mayo premium original dengan isian mayo homemade yang gurih. Cocok untuk camilan harian atau acara keluarga.',
                'ticket_price' => 35000,
                'ticket_quantity' => 500,
            ],
            [
                'title' => 'Risol Mayo Keju — Paket 10 pcs',
                'slug' => 'risol-mayo-keju-10',
                'category_slug' => 'risol-mayo',
                'description' => 'Varian risol mayo dengan taburan keju melimpah. Extra creamy dan gurih!',
                'ticket_price' => 40000,
                'ticket_quantity' => 400,
            ],
            [
                'title' => 'Risol Spicy Level 1 — Paket 10 pcs',
                'slug' => 'risol-spicy-level-1-10',
                'category_slug' => 'risol-spicy',
                'description' => 'Risol pedas level ringan — cocok untuk yang suka sensasi spicy tanpa terlalu panas.',
                'ticket_price' => 38000,
                'ticket_quantity' => 400,
            ],
            [
                'title' => 'Risol Spicy Level 2 — Paket 10 pcs',
                'slug' => 'risol-spicy-level-2-10',
                'category_slug' => 'risol-spicy',
                'description' => 'Risol pedas level sedang — bumbu spicy khas yang bikin nagih.',
                'ticket_price' => 40000,
                'ticket_quantity' => 350,
            ],
            [
                'title' => 'Risol Mentai Premium — Paket 10 pcs',
                'slug' => 'risol-mentai-premium-10',
                'category_slug' => 'mentai',
                'description' => 'Risol dengan topping saus mentai creamy. Rasa seafood yang kaya dan premium.',
                'ticket_price' => 45000,
                'ticket_quantity' => 300,
            ],
            [
                'title' => 'Risol Mentai Spicy — Paket 10 pcs',
                'slug' => 'risol-mentai-spicy-10',
                'category_slug' => 'mentai',
                'description' => 'Kombinasi mentai creamy dengan sentuhan pedas — favorit pecinta rasa bold.',
                'ticket_price' => 48000,
                'ticket_quantity' => 280,
            ],
            [
                'title' => 'Risol Rumput Laut Original — Paket 10 pcs',
                'slug' => 'risol-rumput-laut-original-10',
                'category_slug' => 'risol-rumput-laut',
                'description' => 'Risol isian rumput laut & nori — gurih, renyah, dengan aroma laut yang khas.',
                'ticket_price' => 42000,
                'ticket_quantity' => 350,
            ],
            [
                'title' => 'Risol Rumput Laut Mayo — Paket 10 pcs',
                'slug' => 'risol-rumput-laut-mayo-10',
                'category_slug' => 'risol-rumput-laut',
                'description' => 'Perpaduan rumput laut dengan saus mayo premium — tekstur renyah dan rasa balance.',
                'ticket_price' => 44000,
                'ticket_quantity' => 320,
            ],
        ];

        foreach ($menus as $menu) {
            $category = $categories->get($menu['category_slug']);
            if (!$category) {
                $this->command->warn('Kategori tidak ditemukan: ' . $menu['category_slug']);
                continue;
            }

            $event = Event::updateOrCreate(
                ['slug' => $menu['slug']],
                [
                    'user_id' => $organizerId,
                    'title' => $menu['title'],
                    'description' => $menu['description'],
                    'category' => $category->slug,
                    'category_id' => $category->id,
                    'date' => Carbon::now()->addDays(rand(1, 30))->setHour(10)->setMinute(0),
                    'location' => 'Risol Mayo Premium — Dapur Utama',
                    'status' => 'active',
                    'ticket_price' => $menu['ticket_price'],
                    'ticket_quantity' => $menu['ticket_quantity'],
                    'poster_path' => 'images/events/placeholder.jpg',
                ]
            );

            if ($event->tickets()->count() === 0) {
                Ticket::create([
                    'event_id' => $event->id,
                    'ticket_type' => 'Paket',
                    'price' => $menu['ticket_price'],
                    'quota' => $menu['ticket_quantity'],
                    'sold' => 0,
                    'ticket_code' => 'PKT-' . strtoupper(Str::random(6)) . '-' . $event->id,
                    'sale_start_date' => now(),
                    'sale_end_date' => Carbon::now()->addMonths(3),
                ]);
            }

            $this->command->info('Menu: ' . $menu['title']);
        }
    }
}
