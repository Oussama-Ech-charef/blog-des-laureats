<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_page_displays_php_and_laravel_versions(): void
    {
        config(['app.key' => str_repeat('a', 32)]);
        $this->withoutVite();

        $response = $this->get('/hello');

        $response->assertOk();
        $response->assertSee('PHP '.PHP_VERSION);
        $response->assertSee('Laravel '.app()->version());
    }
}
