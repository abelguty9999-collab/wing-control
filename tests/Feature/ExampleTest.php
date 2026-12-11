<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_inicio_requires_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
