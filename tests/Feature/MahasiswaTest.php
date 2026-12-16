<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_be_inserted(): void
    {
        $response = $this->post(route('insertmahasiswa'), [
            'nama' => 'Mahasiswa Uji',
            'nim' => '123456789',
            'prodi' => 'Teknologi Informasi',
            'email' => 'mahasiswa@example.com',
            'no_hp' => '081234567890',
            'foto' => '',
        ]);

        $response->assertRedirect(route('mahasiswa'));
        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '123456789',
            'email' => 'mahasiswa@example.com',
            'no_hp' => '081234567890',
        ]);
    }

    public function test_duplicate_nim_is_rejected(): void
    {
        Mahasiswa::create([
            'nama' => 'Mahasiswa Lama',
            'nim' => '123456789',
            'prodi' => 'Teknologi Informasi',
            'email' => 'lama@example.com',
            'no_hp' => '081111111111',
            'foto' => '',
        ]);

        $response = $this->from(route('tambahmahasiswa'))->post(route('insertmahasiswa'), [
            'nama' => 'Mahasiswa Baru',
            'nim' => '123456789',
            'prodi' => 'Teknologi Informasi',
            'email' => 'baru@example.com',
            'no_hp' => '082222222222',
            'foto' => '',
        ]);

        $response->assertRedirect(route('tambahmahasiswa'));
        $response->assertSessionHasErrors('nim');
    }

    public function test_mahasiswa_can_be_updated(): void
    {
        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa Lama',
            'nim' => '123456789',
            'prodi' => 'Teknologi Informasi',
            'email' => 'lama@example.com',
            'no_hp' => '081111111111',
            'foto' => '',
        ]);

        $response = $this->post(route('editmahasiswa', $mahasiswa->id), [
            'nama' => 'Mahasiswa Diperbarui',
            'nim' => '123456789',
            'prodi' => 'Teknologi Informasi',
            'email' => 'lama@example.com',
            'no_hp' => '081111111111',
            'foto' => 'foto.jpg',
        ]);

        $response->assertRedirect(route('mahasiswa'));
        $this->assertDatabaseHas('mahasiswas', [
            'id' => $mahasiswa->id,
            'nama' => 'Mahasiswa Diperbarui',
            'no_hp' => '081111111111',
            'foto' => 'foto.jpg',
        ]);
    }

    public function test_duplicate_data_is_rejected_when_updating(): void
    {
        Mahasiswa::create([
            'nama' => 'Mahasiswa Pertama',
            'nim' => '111111111',
            'prodi' => 'Teknologi Informasi',
            'email' => 'pertama@example.com',
            'no_hp' => '081111111111',
            'foto' => '',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nama' => 'Mahasiswa Kedua',
            'nim' => '222222222',
            'prodi' => 'Teknologi Informasi',
            'email' => 'kedua@example.com',
            'no_hp' => '082222222222',
            'foto' => '',
        ]);

        $response = $this->from(route('tampildata', $mahasiswa->id))
            ->post(route('editmahasiswa', $mahasiswa->id), [
                'nama' => 'Mahasiswa Kedua',
                'nim' => '111111111',
                'prodi' => 'Teknologi Informasi',
                'email' => 'kedua@example.com',
                'no_hp' => '082222222222',
                'foto' => '',
            ]);

        $response->assertRedirect(route('tampildata', $mahasiswa->id));
        $response->assertSessionHasErrors('nim');
    }
}
