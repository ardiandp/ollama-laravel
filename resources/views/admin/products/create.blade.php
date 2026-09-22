@extends('admin.layout')

@section('title', 'Tambah Produk')

@section('content')
    <div class="card">
        <form method="post" action="{{ route('admin.products.store') }}">
            @csrf

            @include('admin.products._form', [
                'product' => null,
                'buttonLabel' => 'Simpan Produk',
                'cancelRoute' => route('admin.products.index'),
            ])
        </form>
    </div>
@endsection