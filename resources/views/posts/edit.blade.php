@extends('layouts.posts')
@section('title', "Modifica il post")
    @section('content')

        <form action="{{route("posts.update", $post)}}" method="POST">

            {{-- Identifica la richiesta HTTPS a questo server particolare, è un token --}}
            @csrf       
            @method("PUT")                       
<div class="form-control d-flex">
    <label for="title">Titolo</label>
    <input type="text" name="title" id="title" value="{{$post->title}}">
</div>

<div class="form-control d-flex">
    <label for="author">Autore</label>
    <input type="text" name="author" id="author"value="{{$post->author}}">
</div>

<div class="form-control d-flex">
    <label for="category_id">Categoria</label>
 <select name="category_id" id="category_id">
    @foreach ($categories as $category)
        <option value="{{$category->id}}" {{ $post->category_id == $category->id ?'selected': ''}}> {{$category->name}}</option>
    @endforeach
 </select>
</div>

{{-- tags --}}
<div class="form-control d-flex">
@foreach ($tags as $tag)
<input type="checkbox" name="tags[]" value="{{$tag->id}}" id="tag-{{$tag->id}}" {{$post->tags->contains($tag->id) ? 'checked' : ''}}>
<label for="tag-{{$tag->id}}">{{$tag->name}}</label>
@endforeach
</div>

<div class="form-control d-flex">
    <label for="content">Contenuto</label>
    <textarea name="content" id="content"  rows="5">{{$post->content}}</textarea>
</div>
<input type="submit" value="Salva">
        </form>

    @endsection
