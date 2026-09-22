@extends('admin.layout')

@section('title', 'Detail Riwayat Chat')

@section('content')
    <div class="toolbar">
        <a href="{{ route('admin.chat-histories.index') }}" class="btn">&larr; Kembali</a>
        <form method="post" action="{{ route('admin.chat-histories.destroy', $session) }}"
              onsubmit="return confirm('Hapus seluruh riwayat sesi ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn danger">Hapus Sesi Ini</button>
        </form>
    </div>

    <div class="card">
        <p class="muted">Session: <span class="mono">{{ $session }}</span></p>

        @foreach ($histories as $index => $history)
            <div class="card" style="background:#fbfbfc;">
                <div class="muted" style="margin-bottom:8px;">
                    <strong>#{{ $index + 1 }}</strong> &middot; {{ $history->created_at }}
                    &middot; Model: {{ $history->model ?? '-' }}
                    &middot; Response time: {{ $history->response_time_ms ?? '-' }} ms
                </div>

                <div class="form-group">
                    <label>User</label>
                    <div>{{ $history->user_message }}</div>
                </div>

                <div class="form-group">
                    <label>Assistant</label>
                    <div style="white-space:pre-wrap;">{{ $history->assistant_message }}</div>
                </div>

                @if ($history->context)
                    <details class="collapsible">
                        <summary>Context (konteks yang dikirim ke AI)</summary>
                        <pre>{{ $history->context }}</pre>
                    </details>
                @endif
            </div>
        @endforeach
    </div>
@endsection