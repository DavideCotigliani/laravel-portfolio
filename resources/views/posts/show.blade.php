@extends('layouts.posts')
@section('title',$post->title)
@section('content')

{{-- Per la funziona destroy --}}
<div class="container">
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Elimina
    </button>

</div>

<h2>
    {{$post->author}}
</h2>
    <small>
        Categoria: {{$post->category->name}} <br>
    </small>

    <small>
      {{-- Mostriamo nella show, nel dettaglio, anche i tag --}}
      Tags: 
      @forelse ($post->tags as $tag)
          
      <span class="badge" style= "background-color:{{$tag->color}}">{{$tag->name}}</span>
      @empty
      Nessuno
      @endforelse
    </small>
    
    <section>
        {{$post->content}}
    </section>
    
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Elimina il post</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      Vuoi eliminare il post?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annulla</button>
       
<form action="{{route("posts.destroy", $post)}}" method="POST">
    @csrf
    @method("DELETE")
    <input type="submit" value="Elimina definitivamente">
</form>
      </div>
    </div>
  </div>
</div>
@endsection
