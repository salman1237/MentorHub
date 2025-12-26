<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    public function index()
    {
        $contents = PageContent::all();
        return view('admin.page-contents.index', compact('contents'));
    }

    public function create()
    {
        return view('admin.page-contents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_key' => 'required|string|unique:page_contents,section_key|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        PageContent::create($validated);

        return redirect()->route('admin.page-contents.index')->with('success', 'Page content created successfully!');
    }

    public function edit(PageContent $pageContent)
    {
        return view('admin.page-contents.edit', compact('pageContent'));
    }

    public function update(Request $request, PageContent $pageContent)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $pageContent->update($validated);

        return redirect()->route('admin.page-contents.index')->with('success', 'Page content updated successfully!');
    }

    public function destroy(PageContent $pageContent)
    {
        $pageContent->delete();

        return redirect()->route('admin.page-contents.index')->with('success', 'Page content deleted successfully!');
    }
}
