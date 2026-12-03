<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use Illuminate\Http\Request;

class ProblemController extends Controller
{
    public function index()
    {
        $problems = Problem::latest()->get();
        return view('problems.index', compact('problems'));
    }

    public function create()
    {
        return view('problems.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Problem::create($validated);

        return redirect()->route('problems.index')->with('success', 'Problem created successfully!');
    }

    public function show(Problem $problem)
    {
        return view('problems.show', compact('problem'));
    }

    public function edit(Problem $problem)
    {
        return view('problems.edit', compact('problem'));
    }

    public function update(Request $request, Problem $problem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $problem->update($validated);

        return redirect()->route('problems.index')->with('success', 'Problem updated successfully!');
    }

    public function destroy(Problem $problem)
    {
        $problem->delete();
        return redirect()->route('problems.index')->with('success', 'Problem deleted successfully!');
    }
}