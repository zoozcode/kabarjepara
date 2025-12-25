<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index(){

        $title = '';
        if(request('kategori')){
            $kategori=Kategori::firstWhere('slug', request('kategori'));
            $title = ' in ' . $kategori->name;
        }

        if(request('author')){
            $author = User::firstWhere('name', request('author'));
            $title = ' by ' . $author->name;
        }

        return view('posts', [
            "title"=>"All posts" . $title,
            "active"=>'posts',
            
            "posts"=>Post::latest()->filter(request(['search', 'kategori', 'author']))->paginate(7)->withQueryString()
        ]);
    }

    public function show(Post $post){
        return view('post', [
            "active"=>'posts',
            "title"=>"single post",
            "post"=>$post
        ]);
    }
}
