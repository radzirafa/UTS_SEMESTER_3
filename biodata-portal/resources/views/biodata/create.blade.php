@extends('layouts.app')

@section('title', 'Tambah Biodata')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Biodata Mahasiswa</h1>
            <p>Lengkapi seluruh kolom bertanda <span class="req">*</span>.</p>
        </div>
        <a href="{{ route('biodata.index') }}" class="btn btn-light">&larr; Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('biodata.store') }}" enctype="multipart/form-data">
                @csrf
                @include('biodata._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Biodata</button>
                    <a href="{{ route('biodata.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
