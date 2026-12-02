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
}
