<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Problem;
use App\Models\Solution;

class ProblemSeeder extends Seeder
{
    public function run(): void
    {
        $problem1 = Problem::create([
            'title' => 'Losing Customers',
            'description' => 'Walk-in traffic has dropped by 30% in the last 3 months.'
        ]);
        Solution::create([
            'problem_id' => $problem1->id,
            'title' => 'Implement Loyalty Program',
            'description' => 'Introduce a points-based rewards system to encourage repeat visits.'
        ]);
        $problem2 = Problem::create([
            'title' => 'High Staff Turnover',
            'description' => 'Kitchen staff are leaving within 6 months of being hired.'
        ]);

        Solution::create([
            'problem_id' => $problem2->id,
            'title' => 'Better Training & Incentives',
            'description' => 'Implement a structured training program and offer performance bonuses.'
        ]);
    }
}