<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::orderBy('display_order')->get();
        return view('admin.mentors.index', compact('mentors'));
    }

    public function create()
    {
        return view('admin.mentors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('mentors', 'public');
        }

        Mentor::create($validated);

        return redirect()->route('admin.mentors.index')->with('success', 'Mentor created successfully!');
    }

    public function show(Mentor $mentor)
    {
        return view('admin.mentors.show', compact('mentor'));
    }

    public function edit(Mentor $mentor)
    {
        return view('admin.mentors.edit', compact('mentor'));
    }

    public function update(Request $request, Mentor $mentor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($mentor->image_path) {
                Storage::disk('public')->delete($mentor->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('mentors', 'public');
        }

        $mentor->update($validated);

        return redirect()->route('admin.mentors.index')->with('success', 'Mentor updated successfully!');
    }

    public function destroy(Mentor $mentor)
    {
        // Delete image
        if ($mentor->image_path) {
            Storage::disk('public')->delete($mentor->image_path);
        }

        $mentor->delete();

        return redirect()->route('admin.mentors.index')->with('success', 'Mentor deleted successfully!');
    }
}
