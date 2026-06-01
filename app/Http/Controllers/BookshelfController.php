<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookshelfController extends Controller
{
    public function index()
    {
        $data['bookshelves'] = Bookshelf::get();
        return view('bookshelves.index')->with($data);
    }

    public function create()
    {
        return view('bookshelves.create');
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'code' => 'required|max:10',
            'name' => 'required'
        ]);
        Bookshelf::create($val);
        return redirect('bookshelves')->with('success', 'Data rak berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['bookshelf'] = Bookshelf::findOrFail($id);
        return view('bookshelves.edit')->with($data);
    }

    public function update(Request $request, string $id)
    {
        Bookshelf::findOrFail($id);
        $val = $request->validate([
            'code' => 'required|max:10',
            'name' => 'required'
        ]);
        Bookshelf::where('id', $id)->update($val);
        return redirect('bookshelves')->with('success', 'Data berhasil diedit');
    }

    public function destroy(string $id)
    {
        $bs = Bookshelf::findOrFail($id);
        $bs->delete();
        return redirect('bookshelves')->with('success', 'Data berhasil dihapus');
    }
}
