@extends('layouts.posts')
@section('title', "Aggiungi un post")
    @section('content')
        <form action="{{route("posts.store")}}" method="POST">

            {{-- Identifica la richiesta HTTPS a questo server particolare, è un token --}}
            @csrf    

<div class="form-control d-flex">
    <label for="title">Titolo</label>
    <input type="text" name="title" id="title">
</div>

<div class="form-control d-flex">
    <label for="author">Autore</label>
    <input type="text" name="author" id="author">
</div>

<div class="form-control d-flex">
    <label for="category_id">Categoria</label>
 <select name="category_id" id="category_id">
    @foreach ($categories as $category)
        <option value="{{$category->id}}"> {{$category->name}}</option>
    @endforeach
 </select>
</div>

{{-- tags --}}
<div class="form-control d-flex">
@foreach ($tags as $tag)
<input type="checkbox" name="tags[]" value="{{$tag->id}}" id="tag-{{$tag->id}}">
<label for="tag-{{$tag->id}}">{{$tag->name}}</label>
@endforeach
</div>

<div class="form-control d-flex">
    <label for="content">Contenuto</label>
    <textarea name="content" id="content"  rows="5"></textarea>
</div>
<input type="submit" value="Salva">
        </form>

    @endsection
