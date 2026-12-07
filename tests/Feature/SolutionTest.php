<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Problem;

class SolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_solution_can_be_created(): void
    {
        $problem = Problem::create(['title' => 'Test Problem', 'description' => 'Test Desc']);

        $response = $this->post('/solutions', [
            'problem_id' => $problem->id,
            'title' => 'Loyalty Program',
            'description' => 'Points system',
        ]);

        $response->assertRedirect('/solutions');
        $this->assertDatabaseHas('solutions', [
            'title' => 'Loyalty Program',
        ]);
    }
}