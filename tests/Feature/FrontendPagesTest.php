<?php

declare(strict_types=1);

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed basic settings
    Setting::set('site_name', 'Test Site', 'text', 'general');
    Setting::set('tagline', 'Test Tagline', 'text', 'general');
});

test('home page loads successfully', function () {
    $response = $this->get(route('home'));

    $response->assertSuccessful();
    $response->assertSee('Test Site');
});

test('services page loads successfully', function () {
    $response = $this->get(route('services'));

    $response->assertSuccessful();
});

test('portfolio page loads successfully', function () {
    $response = $this->get(route('portfolio'));

    $response->assertSuccessful();
});

test('about page loads successfully', function () {
    $response = $this->get(route('about'));

    $response->assertSuccessful();
});

test('contact page loads successfully', function () {
    $response = $this->get(route('contact'));

    $response->assertSuccessful();
});
