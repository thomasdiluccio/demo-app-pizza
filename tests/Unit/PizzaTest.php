<?php

use App\Models\Pizza;

it('has fillable attributes', function () {
    $fillable = ['name', 'description', 'ingredients', 'image_url'];

    $pizza = new Pizza();

    expect($pizza->getFillable())->toBe($fillable);
});

it('casts ingredients attribute to array', function () {
    $pizza = new Pizza();

    expect($pizza->getCasts())->toHaveKey('ingredients');
    expect($pizza->getCasts()['ingredients'])->toBe('array');
});

it('is an instance of eloquent model', function () {
    $pizza = new Pizza();

    expect($pizza)->toBeInstanceOf(\Illuminate\Database\Eloquent\Model::class);
});
