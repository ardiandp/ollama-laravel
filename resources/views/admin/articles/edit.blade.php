@extends('admin.layout')

@section('title', 'Edit Artikel')

@section('content')
    <div class="card">
        <form method="post" action="{{ route('admin.articles.update', $article) }}">
            @csrf
            @method('PUT')

            @include('admin.articles._form', [
                'article' => $article,
                'buttonLabel' => 'Simpan Perubahan',
                'cancelRoute' => route('admin.articles.index'),
            ])
        </form>
    </div>
@endsection