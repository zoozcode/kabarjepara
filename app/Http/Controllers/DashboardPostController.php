<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



class DashboardPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post=Post::all();
        return view('dashboard.posts.index', ['posts'=>$post]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.posts.create', ['kategories'=>Kategori::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        

        $request->validate([
            'title'=>'required|max:255',
            'slug'=>'required|unique:posts',
            'kategori_id'=>'required',
            'image'=>'image|file|max:1024',
            'body'=>'required',
        ]);

       Post::create([
        'title' => $request->title,
        'slug' => $request->slug,
        'kategori_id' => $request->kategori_id,
        'body' => $request->body,
        'excert' => Str::limit(strip_tags($request->body), 150),
        'user_id' => auth()->id(),
        'image'=>$request->file('image')->store('post-images', 'public'),

    ]);

    return redirect('/dashboard/posts')->with('success', 'Post berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post=Post::find($id);
        return view('dashboard.posts.show', ['post'=>$post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
{
    return view('dashboard.posts.edit', [
        'post' => $post,
        'kategories' => Kategori::all()
    ]);
}


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Post $post)
{
    $data = $request->validate([
        'title' => 'required|max:255',
        'slug' => 'required|unique:posts,slug,' . $post->id,
        'kategori_id' => 'required',
        'body' => 'required',
        'image' => 'nullable|image|max:1024',
    ]);

    if ($request->hasFile('image')) {

        // hapus image lama (jika ada)
        if ($post->image) {
            Storage::delete('public/' . $post->image);
        }
        // if($request->oldImage){
        //     Storage::delete('public/' . $post->image);
        // }

        // simpan image baru
        $data['image'] = $request->file('image')->store('post-images', 'public');
    }

    $post->update($data);

    return redirect('/dashboard/posts')->with('success', 'Post berhasil diupdate');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
       $post->delete();

    return redirect('/dashboard/posts')
        ->with('success', 'Post berhasil dihapus');
}
}