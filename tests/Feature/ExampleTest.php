<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Halaman awal "/" diarahkan ke daftar tiket (sejak pertemuan 1).
     */
    public function test_home_redirects_to_ticket_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('tickets.index'));
    }
}
