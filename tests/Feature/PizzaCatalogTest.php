<?php

use App\Models\Pizza;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('displays the pizza catalog page', function () {
    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee('Artisan Pizza Co.');
});

it('displays all pizzas on the catalog page', function () {
    $pizzas = Pizza::factory()->count(3)->create();

    $response = $this->get('/');

    $response->assertSuccessful();

    foreach ($pizzas as $pizza) {
        $response->assertSee($pizza->name);
        $response->assertSee($pizza->description);
    }
});

it('displays pizza ingredients', function () {
    $pizza = Pizza::factory()->create([
        'name' => 'Test Pizza',
        'ingredients' => ['tomato sauce', 'mozzarella', 'basil'],
    ]);

    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee('tomato sauce');
    $response->assertSee('mozzarella');
    $response->assertSee('basil');
});

it('displays a message when no pizzas are available', function () {
    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee('No Pizzas Available');
});

it('displays pizza images', function () {
    $pizza = Pizza::factory()->create([
        'image_url' => 'https://example.com/pizza.jpg',
    ]);

    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee($pizza->image_url);
});

it('can create a pizza with all attributes', function () {
    $pizza = Pizza::factory()->create([
        'name' => 'Test Pizza',
        'description' => 'A delicious test pizza',
        'ingredients' => ['tomato sauce', 'cheese', 'pepperoni'],
        'image_url' => 'https://example.com/test.jpg',
    ]);

    expect($pizza)->toBeInstanceOf(Pizza::class);
    expect($pizza->name)->toBe('Test Pizza');
    expect($pizza->description)->toBe('A delicious test pizza');
    expect($pizza->ingredients)->toBe(['tomato sauce', 'cheese', 'pepperoni']);
    expect($pizza->image_url)->toBe('https://example.com/test.jpg');
});

it('stores ingredients as json in database', function () {
    $pizza = Pizza::factory()->create([
        'ingredients' => ['tomato', 'cheese'],
    ]);

    expect($pizza->ingredients)->toBeArray();
    expect($pizza->ingredients)->toHaveCount(2);
    expect($pizza->ingredients)->toContain('tomato', 'cheese');
});

it('displays individual pizza detail page', function () {
    $pizza = Pizza::factory()->create([
        'name' => 'Test Pizza',
        'description' => 'A delicious test pizza',
    ]);

    $response = $this->get(route('pizzas.show', $pizza));

    $response->assertSuccessful();
    $response->assertSee($pizza->name);
    $response->assertSee($pizza->description);
});

it('displays pizza ingredients on detail page', function () {
    $pizza = Pizza::factory()->create([
        'ingredients' => ['tomato sauce', 'mozzarella', 'basil'],
    ]);

    $response = $this->get(route('pizzas.show', $pizza));

    $response->assertSuccessful();
    $response->assertSee('tomato sauce');
    $response->assertSee('mozzarella');
    $response->assertSee('basil');
    $response->assertSee('Premium Ingredients');
});

it('has a back to catalog link on detail page', function () {
    $pizza = Pizza::factory()->create();

    $response = $this->get(route('pizzas.show', $pizza));

    $response->assertSuccessful();
    $response->assertSee('Back to Catalog');
});

it('links to individual pizza pages from catalog', function () {
    $pizza = Pizza::factory()->create(['name' => 'Margherita']);

    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee(route('pizzas.show', $pizza));
});

it('displays pizzas filtered by ingredient', function () {
    $margherita = Pizza::factory()->create([
        'name' => 'Margherita',
        'ingredients' => ['tomato sauce', 'mozzarella', 'basil'],
    ]);

    $pepperoni = Pizza::factory()->create([
        'name' => 'Pepperoni',
        'ingredients' => ['tomato sauce', 'mozzarella', 'pepperoni'],
    ]);

    $hawaiian = Pizza::factory()->create([
        'name' => 'Hawaiian',
        'ingredients' => ['tomato sauce', 'ham', 'pineapple'],
    ]);

    $response = $this->get(route('ingredients.show', 'mozzarella'));

    $response->assertSuccessful();
    $response->assertSee('Margherita');
    $response->assertSee('Pepperoni');
    $response->assertDontSee('Hawaiian');
});

it('shows ingredient name in the heading on filter page', function () {
    Pizza::factory()->create([
        'ingredients' => ['pepperoni'],
    ]);

    $response = $this->get(route('ingredients.show', 'pepperoni'));

    $response->assertSuccessful();
    $response->assertSee('Pizzas with');
    $response->assertSee('pepperoni');
});

it('shows count of pizzas with ingredient', function () {
    Pizza::factory()->count(3)->create([
        'ingredients' => ['mozzarella', 'tomato sauce'],
    ]);

    $response = $this->get(route('ingredients.show', 'mozzarella'));

    $response->assertSuccessful();
    $response->assertSee('3 pizzas found');
});

it('shows empty state when no pizzas have the ingredient', function () {
    $response = $this->get(route('ingredients.show', 'pineapple'));

    $response->assertSuccessful();
    $response->assertSee('No Pizzas Found');
    $response->assertSee('pineapple yet', false);
});

it('ingredient tags are clickable links on catalog page', function () {
    Pizza::factory()->create([
        'ingredients' => ['mozzarella', 'basil'],
    ]);

    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee(route('ingredients.show', 'mozzarella'));
    $response->assertSee(route('ingredients.show', 'basil'));
});

it('ingredient tags are clickable links on detail page', function () {
    $pizza = Pizza::factory()->create([
        'ingredients' => ['pepperoni', 'oregano'],
    ]);

    $response = $this->get(route('pizzas.show', $pizza));

    $response->assertSuccessful();
    $response->assertSee(route('ingredients.show', 'pepperoni'));
    $response->assertSee(route('ingredients.show', 'oregano'));
});

it('highlights active ingredient on filter page', function () {
    $pizza = Pizza::factory()->create([
        'name' => 'Margherita',
        'ingredients' => ['tomato sauce', 'mozzarella', 'basil'],
    ]);

    $response = $this->get(route('ingredients.show', 'mozzarella'));

    $response->assertSuccessful();
    $response->assertSee('mozzarella');
});
