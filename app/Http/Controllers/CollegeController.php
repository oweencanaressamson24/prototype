<?php

namespace App\Http\Controllers;

use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CollegeController extends Controller
{
    public function index(): View
    {
        $colleges = College::all();
        return view('college.index', compact('colleges'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'college' => ['required', 'string', 'max:255', 'unique:colleges,college'],
            'description' => ['required', 'string'],
        ]);

        College::create($validated);

        return redirect()->route('college.index')->with('status', 'College added successfully!');
    }
}
