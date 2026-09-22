@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="value">{{ $productCount }}</div>
            <div class="label">Produk ({{ $activeProductCount }} aktif)</div>
        </div>
        <div class="stat">
            <div class="value">{{ $articleCount }}</div>
            <div class="label">Artikel ({{ $publishedArticleCount }} published)</div>
        </div>
        <div class="stat">
            <div class="value">{{ $chatHistoryCount }}</div>
            <div class="label">Pesan Chat</div>
        </div>
        <div class="stat">
            <div class="value">{{ $chatSessionCount }}</div>
            <div class="label">Sesi Chat</div>
        </div>
    </div>

    <div class="card">
        <h3>Status Ollama</h3>
        @if ($ollama['ollama'])
            <p>Ollama tersedia.</p>
            <p class="ok">Model: {{ $ollama['model'] }}</p>
        @else
            <p>Ollama tidak tersedia atau model <strong>{{ $ollama['model'] }}</strong> tidak ditemukan.</p>
            <p class="no">Pastikan server Ollama berjalan di <span class="mono">http://127.0.0.1:11434</span>.</p>
        @endif
    </div>
@endsection