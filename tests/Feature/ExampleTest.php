<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_without_data(): void
    {
        SiteSetting::create(['key' => 'hero_title', 'label' => 'Hero', 'value' => 'Judul Hero', 'type' => 'text']);

        $this->get('/')->assertOk()->assertSee('Judul Hero');
    }
}
