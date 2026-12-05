@extends('layouts.app')

@section('title', 'Daftar Biodata')

@section('content')
    <div class="page-head">
        <div>
            <h1>Daftar Biodata Mahasiswa</h1>
            <p>Kelola data profil dan biodata mahasiswa Diploma III.</p>
        </div>
        <a href="{{ route('biodata.create') }}" class="btn btn-primary">+ Tambah Biodata</a>
    </div>

    @if ($biodatas->count() === 0)
        <div class="card">
            <div class="empty">
                <h3>Belum ada data biodata</h3>
                <p>Silakan tambahkan data biodata mahasiswa terlebih dahulu.</p>
                <a href="{{ route('biodata.create') }}" class="btn btn-primary" style="margin-top:1rem;">Tambah Biodata</a>
            </div>
        </div>
    @else
        <div class="grid">
            @foreach ($biodatas as $biodata)
                <article class="card biodata-card">
                    <div class="photo">
                        @if ($biodata->foto)
                            <img src="{{ Storage::url($biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}">
                        @else
                            <span class="avatar">{{ strtoupper(substr($biodata->nama_lengkap, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="content">
                        <h3>{{ $biodata->nama_lengkap }}</h3>
                        <div class="meta">NIM {{ $biodata->nim }}</div>
                        <div>
                            <span class="badge">{{ $biodata->program_studi }}</span>
                        </div>
                        <div class="meta" style="margin-top:0.55rem;">
                            {{ $biodata->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            &middot; {{ $biodata->no_hp }}
                        </div>
                        <div class="actions">
                            <a href="{{ route('biodata.show', $biodata) }}" class="btn btn-light btn-sm">Detail</a>
                            <a href="{{ route('biodata.edit', $biodata) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('biodata.destroy', $biodata) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus biodata {{ $biodata->nama_lengkap }}? Tindakan ini tidak dapat dibatalkan.');"
                                  style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $biodatas->links() }}
        </div>
    @endif
@endsection
