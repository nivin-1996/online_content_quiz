<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::latest()->paginate(10);
        return view('contents.index', compact('contents'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.contents.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        Content::create($request->only(['title', 'body']));

        return redirect()->route('contents.index')->with('success', 'Content created!');
    }

    public function showEncrypted($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId); // decrypt ID
        $content = Content::with('category')->findOrFail($id);
        return view('contents.show', compact('content'));
    }

    public function show($id)
    {
        $content = Content::with('category')->findOrFail($id);
        return view('contents.show', compact('content'));
    }

    public function edit(Content $content)
    {
        return view('admin.contents.edit', compact('content'));
    }

    public function update(Request $request, Content $content)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        $content->update($request->all());

        return redirect()->route('contents.index')->with('success', 'Content updated!');
    }

    public function destroy(Content $content)
    {
        $content->delete();
        return redirect()->route('contents.index')->with('success', 'Content deleted!');
    }
}
