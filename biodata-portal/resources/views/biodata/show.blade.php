@extends('layouts.app')

@section('title', 'Detail Biodata')

@section('content')
    <div class="page-head">
        <div>
            <h1>Detail Biodata</h1>
            <p>Informasi lengkap profil mahasiswa.</p>
        </div>
        <a href="{{ route('biodata.index') }}" class="btn btn-light">&larr; Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="detail-grid">
                <div>
                    @if ($biodata->foto)
                        <img src="{{ Storage::url($biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}" class="detail-photo">
                    @else
                        <div class="detail-photo-empty">
                            <span class="avatar">{{ strtoupper(substr($biodata->nama_lengkap, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>

                <div>
                    <div class="detail-list">
                        <div class="detail-item">
                            <div class="label">Nama Lengkap</div>
                            <div class="value">{{ $biodata->nama_lengkap }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">NIM</div>
                            <div class="value">{{ $biodata->nim }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">Program Studi</div>
                            <div class="value"><span class="badge">{{ $biodata->program_studi }}</span></div>
                        </div>
                        <div class="detail-item">
                            <div class="label">Jenis Kelamin</div>
                            <div class="value">{{ $biodata->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">Tanggal Lahir</div>
                            <div class="value">{{ $biodata->tanggal_lahir->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">No. HP</div>
                            <div class="value">{{ $biodata->no_hp }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">Alamat</div>
                            <div class="value">{{ $biodata->alamat }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="label">Akun Pengguna</div>
                            <div class="value">{{ $biodata->user?->email ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="actions" style="margin-top:1.4rem;">
                        <a href="{{ route('biodata.edit', $biodata) }}" class="btn btn-primary">Edit Biodata</a>
                        <form method="POST" action="{{ route('biodata.destroy', $biodata) }}"
                              onsubmit="return confirm('Yakin ingin menghapus biodata {{ $biodata->nama_lengkap }}? Tindakan ini tidak dapat dibatalkan.');"
                              style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Biodata</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
