@extends('layouts.app')
@section('title','Galería')
@section('content')<section class="page-title"><p class="eyebrow">COMUNIDAD EN IMÁGENES</p><h1>Galería</h1><p>Momentos de la vida universitaria.</p></section><div class="gallery-grid">@forelse($posts as $post)<a class="gallery-item" href="{{ route('posts.show',$post) }}"><img src="{{ Storage::url($post->image_path) }}" alt="Imagen de {{ $post->title }}"><span>{{ $post->title }}</span></a>@empty<p>Aún no hay imágenes publicadas.</p>@endforelse</div><div class="pagination">{{ $posts->links() }}</div>@endsection
