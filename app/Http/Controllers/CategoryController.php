<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    protected function ensureAdmin()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function index()
    {
        $this->ensureAdmin();
        $categories = Category::orderBy('name')->paginate(20);
        return view('categories.index', compact('categories'));
    }

    public function create() { $this->ensureAdmin(); return view('categories.create'); }

    public function store(Request $r)
    {
        $this->ensureAdmin();
        $data = $r->validate(['name'=>'required|max:100']);
        $data['slug'] = Str::slug($data['name']);
        Category::create($data);
        return redirect()->route('categories.index')->with('success','Kategori dibuat.');
    }

    public function edit(Category $category) { $this->ensureAdmin(); return view('categories.edit', compact('category')); }

    public function update(Request $r, Category $category)
    {
        $this->ensureAdmin();
        $data = $r->validate(['name'=>'required|max:100']);
        $category->update(['name'=>$data['name'],'slug'=>Str::slug($data['name'])]);
        return back()->with('success','Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $this->ensureAdmin();
        $category->delete();
        return back()->with('success','Kategori dihapus.');
    }
}

