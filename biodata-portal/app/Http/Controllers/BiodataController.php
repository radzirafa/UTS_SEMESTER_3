<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BiodataController extends Controller
{
    /**
     * Pilihan program studi Diploma III.
     */
    public const PROGRAM_STUDI = [
        'D3 Teknik Informatika',
        'D3 Sistem Informasi',
        'D3 Manajemen Informatika',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $biodatas = Biodata::with('user')->latest()->paginate(8);

        return view('biodata.index', compact('biodatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $programStudi = self::PROGRAM_STUDI;

        return view('biodata.create', compact('programStudi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        Biodata::create($data);

        return redirect()->route('biodata.index')
            ->with('success', 'Data biodata berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Biodata $biodata): View
    {
        $biodata->load('user');

        return view('biodata.show', compact('biodata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Biodata $biodata): View
    {
        $programStudi = self::PROGRAM_STUDI;

        return view('biodata.edit', compact('biodata', 'programStudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Biodata $biodata): RedirectResponse
    {
        $data = $request->validate($this->rules($biodata->id), $this->messages());

        if ($request->hasFile('foto')) {
            if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
                Storage::disk('public')->delete($biodata->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($data);

        return redirect()->route('biodata.index')
            ->with('success', 'Data biodata berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Biodata $biodata): RedirectResponse
    {
        if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
            Storage::disk('public')->delete($biodata->foto);
        }

        $biodata->delete();

        return redirect()->route('biodata.index')
            ->with('success', 'Data biodata berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk operasi simpan dan ubah data.
     *
     * @return array<string, array<int, string>>
     */
    private function rules(?int $ignoreId = null): array
    {
        return [
            'nim' => ['required', 'string', 'max:20', 'unique:biodatas,nim'.($ignoreId ? ','.$ignoreId : '')],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'in:'.implode(',', self::PROGRAM_STUDI)],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'no_hp' => ['required', 'numeric', 'digits_between:10,15'],
            'alamat' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * Pesan validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM tersebut sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'program_studi.required' => 'Program studi wajib dipilih.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 sampai 15 digit.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
