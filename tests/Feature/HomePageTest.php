<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_project_detail_render(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Elis')->assertSee('Peruri');
        $this->get('/karya/skripsi-graphcodebert')->assertOk()->assertSee('GraphCodeBERT');
        $this->get('/karya/tidak-ada')->assertNotFound();
    }
}