<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_rooms_index_and_rooms_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('rooms.index'));
        $this->get(route('rooms.index'))->assertOk();
    }
}
