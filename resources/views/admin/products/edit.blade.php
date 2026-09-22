@extends('admin.layout')

@section('title', 'Edit Produk')

@section('content')
    <div class="card">
        <form method="post" action="{{ route('admin.products.update', $product) }}">
            @csrf
            @method('PUT')

            @include('admin.products._form', [
                'product' => $product,
                'buttonLabel' => 'Simpan Perubahan',
                'cancelRoute' => route('admin.products.index'),
            ])
        </form>
    </div>
@endsection