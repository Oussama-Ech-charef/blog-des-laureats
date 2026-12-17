<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_world_page_loads_successfully(): void
    {
        config(['app.key' => str_repeat('a', 32)]);
        $this->withoutVite();

        $response = $this->get('/hello');

        $response->assertStatus(200);
        $response->assertSee('Blog des Lauréats — Hello World');
        $response->assertSee('PHP '.PHP_VERSION);
        $response->assertSee('Laravel '.app()->version());
    }
}
