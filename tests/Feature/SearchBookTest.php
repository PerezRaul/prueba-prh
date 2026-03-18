<?php

namespace Tests\Feature;

use Tests\TestCase;

class SearchBookTest extends TestCase
{
    /** @test */
    public function it_returns_correct_json_structure()
    {
        $response = $this->getJson('/api/search?text=Quijote');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'books',
                'authors' => [
                    '*' => [
                        'name',
                        'last_books'
                    ]
                ]
            ]);
    }
}
