<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $data['categories'] = Category::get();
        return view('categories.index')->with($data);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'category' => 'required|max:50'
        ]);
        Category::create($val);

        return redirect('categories')->with('success', 'Berhasil menambahkan kategori!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['category'] = Category::findOrFail($id);
        return view('categories.edit')->with($data);
    }

    public function update(Request $request, string $id)
    {
        $val = $request->validate([
            'category' => 'required|max:50'
        ]);
        Category::where('id', $id)->update($val);
        return redirect()->route('categories.index')->with('success', 'Data berhasil diedit');
    }

    public function destroy(string $id)
    {
        $category =Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Data berhasil dihapus');
    }
}
