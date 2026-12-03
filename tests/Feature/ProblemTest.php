<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProblemTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_problem_can_be_created(): void
    {
        $response = $this->post('/problems', [
            'title' => 'Losing customers',
            'description' => 'Walk-in traffic has dropped.',
        ]);

        $response->assertRedirect('/problems');
        $this->assertDatabaseHas('problems', [
            'title' => 'Losing customers',
        ]);
    }
}