<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::latest()->get();
        return view('solutions.index', compact('solutions'));
    }

    public function create()
    {
        return view('solutions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'problem_id' => 'required|exists:problems,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Solution::create($validated);

        return redirect()->route('solutions.index')->with('success', 'Solution created successfully!');
    }

    public function show(Solution $solution)
    {
        return view('solutions.show', compact('solution'));
    }

    public function edit(Solution $solution)
    {
        return view('solutions.edit', compact('solution'));
    }

    public function update(Request $request, Solution $solution)
    {
        $validated = $request->validate([
            'problem_id' => 'required|exists:problems,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $solution->update($validated);

        return redirect()->route('solutions.index')->with('success', 'Solution updated successfully!');
    }

    public function destroy(Solution $solution)
    {
        $solution->delete();
        return redirect()->route('solutions.index')->with('success', 'Solution deleted successfully!');
    }
}