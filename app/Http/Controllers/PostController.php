<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
   public function __construct()
    {
        // middleware hanya dipanggil di constructor
        $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('role:admin')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $q = Post::with(['user','category'])
            ->when(!auth()->check() || auth()->user()->role==='guest', fn($qq) => $qq->published())
            ->latest();

        if ($request->filled('category')) {
            $q->whereHas('category', fn($w)=>$w->where('slug',$request->category));
        }

        $posts = $q->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $this->authorize('create', Post::class);
        $categories = Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'body' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);
        $data['excerpt'] = Str::limit(strip_tags($data['body']), 160);
        if ($data['status']==='published') $data['published_at']=now();

        Post::create($data);
        return redirect()->route('posts.index')->with('success','Post dibuat.');
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $categories = Category::orderBy('name')->get();
        return view('posts.edit', compact('post','categories'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'body' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        if ($post->title !== $data['title']) {
            $post->slug = Str::slug($data['title']).'-'.Str::random(6);
        }

        $post->fill($data);
        $post->excerpt = Str::limit(strip_tags($post->body), 160);
        $post->published_at = $post->status==='published' ? ($post->published_at ?? now()) : null;
        $post->save();

        return redirect()->route('posts.index')->with('success','Post diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success','Post dihapus.');
    }
}
