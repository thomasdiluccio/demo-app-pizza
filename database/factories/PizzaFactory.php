<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pizza>
 */
class PizzaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pizzaNames = [
            'Margherita',
            'Pepperoni',
            'Hawaiian',
            'BBQ Chicken',
            'Vegetarian',
            'Meat Lovers',
            'Four Cheese',
            'Buffalo Chicken',
            'Mediterranean',
            'Supreme',
        ];

        $baseIngredients = ['tomato sauce', 'mozzarella cheese'];
        $toppings = [
            ['pepperoni', 'oregano'],
            ['ham', 'pineapple'],
            ['grilled chicken', 'BBQ sauce', 'red onion'],
            ['bell peppers', 'mushrooms', 'olives', 'onions'],
            ['pepperoni', 'sausage', 'bacon', 'ham'],
            ['parmesan', 'gorgonzola', 'provolone'],
            ['buffalo sauce', 'chicken', 'ranch drizzle'],
            ['feta cheese', 'olives', 'sun-dried tomatoes', 'spinach'],
            ['pepperoni', 'sausage', 'mushrooms', 'olives', 'bell peppers'],
        ];

        $selectedToppings = fake()->randomElement($toppings);

        $images = [
            '/images/pizzas/margherita.jpg',
            '/images/pizzas/pepperoni.jpg',
            '/images/pizzas/bbq-chicken.jpg',
            '/images/pizzas/vegetarian-supreme.jpg',
            '/images/pizzas/meat-lovers.jpg',
            '/images/pizzas/four-cheese.jpg',
        ];

        return [
            'name' => fake()->randomElement($pizzaNames),
            'description' => fake()->sentence(12),
            'ingredients' => array_merge($baseIngredients, $selectedToppings),
            'image_url' => fake()->randomElement($images),
        ];
    }
}
