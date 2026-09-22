@extends('admin.layout')

@section('title', 'Tambah Artikel')

@section('content')
    <div class="card">
        <form method="post" action="{{ route('admin.articles.store') }}">
            @csrf

            @include('admin.articles._form', [
                'article' => null,
                'buttonLabel' => 'Simpan Artikel',
                'cancelRoute' => route('admin.articles.index'),
            ])
        </form>
    </div>
@endsection