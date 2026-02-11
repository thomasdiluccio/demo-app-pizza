<?php

namespace Database\Seeders;

use App\Models\Pizza;
use Illuminate\Database\Seeder;

class PizzaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pizzas = [
            [
                'name' => 'Margherita',
                'description' => 'A classic Italian pizza with fresh tomatoes, mozzarella cheese, basil, and a drizzle of olive oil on a crispy thin crust.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'fresh basil', 'olive oil', 'garlic'],
                'image_url' => '/images/pizzas/margherita.png',
            ],
            [
                'name' => 'Pepperoni',
                'description' => 'America\'s favorite pizza loaded with generous portions of spicy pepperoni slices and melted mozzarella cheese.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'pepperoni', 'oregano', 'parmesan'],
                'image_url' => '/images/pizzas/pepperoni.png',
            ],
            [
                'name' => 'Pesto Verde & Goat Cheese',
                'description' => 'A sophisticated blend of vibrant pesto verde, creamy goat cheese, pine nuts, and fresh arugula on a crispy artisan crust.',
                'ingredients' => ['pesto verde', 'mozzarella cheese', 'goat cheese', 'pine nuts', 'arugula', 'cherry tomatoes', 'garlic'],
                'image_url' => '/images/pizzas/pesto-goat-cheese.png',
            ],
            [
                'name' => 'BBQ Chicken',
                'description' => 'Tender grilled chicken breast with tangy BBQ sauce, red onions, cilantro, and a blend of cheeses on a crispy crust.',
                'ingredients' => ['BBQ sauce', 'mozzarella cheese', 'grilled chicken', 'red onion', 'cilantro', 'bacon'],
                'image_url' => '/images/pizzas/bbq-chicken.png',
            ],
            [
                'name' => 'Vegetarian Supreme',
                'description' => 'A garden-fresh medley of colorful bell peppers, mushrooms, black olives, red onions, and Roma tomatoes.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'bell peppers', 'mushrooms', 'olives', 'onions', 'tomatoes'],
                'image_url' => '/images/pizzas/vegetarian.png',
            ],
            [
                'name' => 'Meat Lovers',
                'description' => 'A carnivore\'s dream with pepperoni, Italian sausage, crispy bacon, and savory ham piled high on a thick crust.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'pepperoni', 'sausage', 'bacon', 'ham', 'ground beef'],
                'image_url' => '/images/pizzas/meat-lovers.png',
            ],
            [
                'name' => 'Four Cheese',
                'description' => 'A cheese lover\'s paradise featuring mozzarella, parmesan, gorgonzola, and provolone melted to perfection.',
                'ingredients' => ['white sauce', 'mozzarella cheese', 'parmesan', 'gorgonzola', 'provolone', 'basil'],
                'image_url' => '/images/pizzas/four-cheese.png',
            ],
            [
                'name' => 'Buffalo Chicken',
                'description' => 'Spicy buffalo sauce, tender chicken pieces, and a cooling ranch drizzle create this bold and flavorful pizza.',
                'ingredients' => ['buffalo sauce', 'mozzarella cheese', 'chicken', 'ranch drizzle', 'celery', 'blue cheese'],
                'image_url' => '/images/pizzas/buffalo-chicken.png',
            ],
            [
                'name' => 'Mediterranean',
                'description' => 'Transport your taste buds to the Mediterranean with feta cheese, kalamata olives, sun-dried tomatoes, and fresh spinach.',
                'ingredients' => ['olive oil base', 'mozzarella cheese', 'feta cheese', 'olives', 'sun-dried tomatoes', 'spinach', 'artichokes'],
                'image_url' => '/images/pizzas/mediterranean.png',
            ],
            [
                'name' => 'Supreme',
                'description' => 'The ultimate pizza experience with pepperoni, sausage, bell peppers, mushrooms, onions, and black olives.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'pepperoni', 'sausage', 'mushrooms', 'olives', 'bell peppers', 'onions'],
                'image_url' => '/images/pizzas/supreme.png',
            ],
            [
                'name' => 'Truffle Mushroom',
                'description' => 'An elegant combination of mixed mushrooms, truffle oil, arugula, and parmesan on a white sauce base.',
                'ingredients' => ['white sauce', 'mozzarella cheese', 'mixed mushrooms', 'truffle oil', 'arugula', 'parmesan'],
                'image_url' => '/images/pizzas/truffle-mushroom.png',
            ],
            [
                'name' => 'Prosciutto & Arugula',
                'description' => 'Delicate prosciutto, fresh arugula, cherry tomatoes, and shaved parmesan on a thin crispy crust with balsamic glaze.',
                'ingredients' => ['tomato sauce', 'mozzarella cheese', 'prosciutto', 'arugula', 'cherry tomatoes', 'parmesan', 'balsamic glaze'],
                'image_url' => '/images/pizzas/prosciutto-arugula.png',
            ],
        ];

        foreach ($pizzas as $pizza) {
            Pizza::create($pizza);
        }
    }
}
