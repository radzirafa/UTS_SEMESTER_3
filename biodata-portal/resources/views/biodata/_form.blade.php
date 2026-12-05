@php($biodata = $biodata ?? null)

<div class="form-grid">
    <div class="field">
        <label for="nim">NIM <span class="req">*</span></label>
        <input id="nim" type="text" name="nim" value="{{ old('nim', $biodata->nim ?? '') }}" placeholder="Contoh: 21300001">
        @error('nim') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
        <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? '') }}" placeholder="Nama lengkap mahasiswa">
        @error('nama_lengkap') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="program_studi">Program Studi <span class="req">*</span></label>
        <select id="program_studi" name="program_studi">
            <option value="">— Pilih Program Studi —</option>
            @foreach ($programStudi as $prodi)
                <option value="{{ $prodi }}" @selected(old('program_studi', $biodata->program_studi ?? '') === $prodi)>{{ $prodi }}</option>
            @endforeach
        </select>
        @error('program_studi') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label>Jenis Kelamin <span class="req">*</span></label>
        <div class="radio-row">
            <label>
                <input type="radio" name="jenis_kelamin" value="L"
                    @checked(old('jenis_kelamin', $biodata->jenis_kelamin ?? '') === 'L')>
                Laki-laki
            </label>
            <label>
                <input type="radio" name="jenis_kelamin" value="P"
                    @checked(old('jenis_kelamin', $biodata->jenis_kelamin ?? '') === 'P')>
                Perempuan
            </label>
        </div>
        @error('jenis_kelamin') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
        <input id="tanggal_lahir" type="date" name="tanggal_lahir"
               value="{{ old('tanggal_lahir', isset($biodata) && $biodata->tanggal_lahir ? $biodata->tanggal_lahir->format('Y-m-d') : '') }}">
        @error('tanggal_lahir') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="no_hp">No. HP <span class="req">*</span></label>
        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $biodata->no_hp ?? '') }}" placeholder="Contoh: 081234567890">
        <span class="hint">Hanya angka, 10–15 digit.</span>
        @error('no_hp') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="alamat">Alamat <span class="req">*</span></label>
        <textarea id="alamat" name="alamat" placeholder="Alamat domisili lengkap">{{ old('alamat', $biodata->alamat ?? '') }}</textarea>
        @error('alamat') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="foto">Foto Profil</label>
        <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <span class="hint">Format jpg, jpeg, atau png. Ukuran maksimal 2 MB.</span>
        @error('foto') <span class="error-text">{{ $message }}</span> @enderror

        @if (! empty($biodata?->foto))
            <div>
                <img src="{{ Storage::url($biodata->foto) }}" alt="Foto saat ini" class="photo-preview">
                <div class="hint">Foto saat ini. Unggah file baru untuk menggantinya.</div>
            </div>
        @endif
    </div>
</div>
