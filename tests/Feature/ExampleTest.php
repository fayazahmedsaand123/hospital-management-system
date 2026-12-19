<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_root_url_shows_the_public_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Your Partner in')
            ->assertSee('Book an Appointment');
    }
}
