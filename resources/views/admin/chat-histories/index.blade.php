@extends('admin.layout')

@section('title', 'Riwayat Chat')

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('admin.chat-histories.index') }}">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari session_id / pesan...">
            <button type="submit" class="btn">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.chat-histories.index') }}" class="btn">Reset</a>
            @endif
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Session ID</th>
                    <th>Pesan Terakhir</th>
                    <th>Jumlah Pesan</th>
                    <th>Waktu Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sessions as $session)
                    <tr>
                        <td class="mono">{{ $session->session_id }}</td>
                        <td class="muted">{{ \Illuminate\Support\Str::limit($lastMessages->get($session->last_id)?->user_message, 70) }}</td>
                        <td>{{ $session->message_count }}</td>
                        <td class="muted">{{ $session->last_message_at }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.chat-histories.show', $session->session_id) }}" class="btn small">Lihat</a>
                                <form method="post" action="{{ route('admin.chat-histories.destroy', $session->session_id) }}"
                                      onsubmit="return confirm('Hapus seluruh riwayat sesi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Belum ada riwayat chat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @include('partials.pagination', ['paginator' => $sessions])
    </div>
@endsection