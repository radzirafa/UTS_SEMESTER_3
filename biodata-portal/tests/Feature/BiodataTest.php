<?php

namespace Tests\Feature;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BiodataTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'nim' => '21300010',
            'nama_lengkap' => 'Mahasiswa Uji',
            'program_studi' => 'D3 Teknik Informatika',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2003-03-03',
            'no_hp' => '081200000010',
            'alamat' => 'Jl. Uji No. 10',
        ], $overrides);
    }

    public function test_guest_cannot_access_biodata(): void
    {
        $this->get(route('biodata.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_login_with_email_and_nim(): void
    {
        $user = User::factory()->create(['email' => 'uji@example.com']);
        Biodata::create($this->validData(['user_id' => $user->id]));

        $this->post(route('login.attempt'), [
            'login' => 'uji@example.com',
            'password' => 'password',
        ])->assertRedirect(route('biodata.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'login' => '21300010',
            'password' => 'password',
        ])->assertRedirect(route('biodata.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_create_biodata_with_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('biodata.store'), $this->validData([
            'foto' => UploadedFile::fake()->image('profil.jpg', 200, 200),
        ]));

        $response->assertRedirect(route('biodata.index'));

        $biodata = Biodata::where('nim', '21300010')->firstOrFail();
        $this->assertSame($user->id, $biodata->user_id);
        $this->assertNotNull($biodata->foto);
        Storage::disk('public')->assertExists($biodata->foto);
    }

    public function test_biodata_validation_rejects_invalid_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('biodata.store'), [
            'nim' => '',
            'nama_lengkap' => '',
            'program_studi' => 'S1 Ilmu Komputer',
            'jenis_kelamin' => 'X',
            'tanggal_lahir' => '2999-01-01',
            'no_hp' => 'abc',
            'alamat' => '',
        ])->assertSessionHasErrors(['nim', 'nama_lengkap', 'program_studi', 'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'alamat']);
    }

    public function test_user_can_update_biodata_and_replace_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Storage::disk('public')->put('foto-biodata/lama.jpg', 'lama');

        $biodata = Biodata::create($this->validData([
            'user_id' => $user->id,
            'foto' => 'foto-biodata/lama.jpg',
        ]));

        $response = $this->actingAs($user)->put(route('biodata.update', $biodata), $this->validData([
            'nama_lengkap' => 'Nama Diperbarui',
            'foto' => UploadedFile::fake()->image('baru.png', 150, 150),
        ]));

        $response->assertRedirect(route('biodata.index'));

        $biodata->refresh();
        $this->assertSame('Nama Diperbarui', $biodata->nama_lengkap);
        Storage::disk('public')->assertMissing('foto-biodata/lama.jpg');
        Storage::disk('public')->assertExists($biodata->foto);
    }

    public function test_user_can_delete_biodata_and_its_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Storage::disk('public')->put('foto-biodata/hapus.jpg', 'foto');

        $biodata = Biodata::create($this->validData([
            'user_id' => $user->id,
            'foto' => 'foto-biodata/hapus.jpg',
        ]));

        $this->actingAs($user)->delete(route('biodata.destroy', $biodata))
            ->assertRedirect(route('biodata.index'));

        $this->assertDatabaseMissing('biodatas', ['id' => $biodata->id]);
        Storage::disk('public')->assertMissing('foto-biodata/hapus.jpg');
    }
}
