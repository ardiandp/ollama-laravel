@extends('admin.layout')

@section('title', 'Produk')

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('admin.products.index') }}">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama / kategori...">
            <button type="submit" class="btn">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.products.index') }}" class="btn">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn primary">+ Tambah Produk</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category ?? '-' }}</td>
                        <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if ($product->is_active)
                                <span class="badge active">Aktif</span>
                            @else
                                <span class="badge inactive">Non-aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn small">Edit</a>
                                <form method="post" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Tidak ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection