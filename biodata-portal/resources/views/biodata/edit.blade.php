@extends('layouts.app')

@section('title', 'Edit Biodata')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Biodata Mahasiswa</h1>
            <p>Perbarui data biodata {{ $biodata->nama_lengkap }}.</p>
        </div>
        <a href="{{ route('biodata.index') }}" class="btn btn-light">&larr; Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('biodata.update', $biodata) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('biodata._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Perbarui Biodata</button>
                    <a href="{{ route('biodata.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
