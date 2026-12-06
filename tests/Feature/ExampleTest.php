<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_core_routes_are_registered(): void
    {
        $this->assertTrue(Route::has('login'));
        $this->assertTrue(Route::has('dashboard'));
        $this->assertTrue(Route::has('leads.index'));
        $this->assertTrue(Route::has('invoices.index'));
    }
}