<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view("posts.index", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()  //questo ci lancia il form in pagina
    {
        //prendo le categorie
        $categories = Category::all();
        return view("posts.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $newPost = new Post();

        $newPost->title = $data['title'];
        $newPost->author = $data['author'];
        $newPost->category_id = $data['category_id'];

        $newPost->content = $data['content'];

        $newPost -> save();

        return redirect()->route("posts.show", $newPost->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //prendiamo il posto con quell'id specifico nel database
        // $post= Post::find($id);  //un metodo è questo
        // $post = Post::where("id", $id)->get();  altro metodo
        return view("posts.show", compact("post"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view("posts.edit", compact("post", 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->all();

        //modifichiamo le informazioni contenute nel post
        $post->title = $data['title'];
        $post->author  = $data['author'];
        $post->category_id = $data['category_id'];
        $post->content = $data['content'];

        $post->update();
        return redirect()->route("posts.show", $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route("posts.index");

    }
}
