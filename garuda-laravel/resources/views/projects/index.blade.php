@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
<section class="panel-cari" aria-labelledby="judul-daftar">
    <h1 id="judul-daftar">Daftar Proyek</h1>

    {{-- Form pencarian pakai GET supaya kata kunci muncul di URL (?q=...) --}}
    <form class="form-cari" method="GET" action="{{ route('projects.index') }}" role="search">
        <label for="q">Cari judul proyek</label>
        <input type="search" id="q" name="q" maxlength="100" value="{{ $cari }}" placeholder="contoh: website">
        <button type="submit">Cari</button>
    </form>
</section>

<section aria-label="Tabel proyek">
    <table class="tabel-proyek">
        <caption>
            @if ($cari !== '')
                Hasil pencarian "{{ $cari }}": {{ $projects->count() }} proyek
            @else
                Semua proyek ({{ $projects->count() }})
            @endif
        </caption>
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Judul</th>
                <th scope="col">Kategori</th>
                <th scope="col">Klien</th>
                <th scope="col">Budget (Rp)</th>
                <th scope="col">Deadline</th>
                <th scope="col">Bid</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- Semua data ditampilkan pakai {{ }} supaya di-escape otomatis (aman dari XSS) --}}
            @forelse ($projects as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('projects.show', $p) }}">{{ $p->title }}</a></td>
                    <td>{{ $p->category->name }}</td>
                    <td>{{ $p->client->name }}</td>
                    <td>{{ number_format($p->budget_min, 0, ',', '.') }} – {{ number_format($p->budget_max, 0, ',', '.') }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($p->deadline)->format('d M Y') }}</td>
                    <td>{{ $p->bids_count }}</td>
                    <td>
                        <span class="status status-{{ $p->status }}">
                            {{ $p->status === 'open' ? 'Buka' : ($p->status === 'awarded' ? 'Ada pemenang' : 'Tutup') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="kosong">Belum ada proyek.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
