<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    public function test_skenario_normal_halaman_proyek_dapat_diakses(): void
    {
        $response = $this->get('/proyek-mandiri');

        $response->assertStatus(200);
        $response->assertSee('Modul Proyek Mandiri QA');
    }

    public function test_skenario_penanganan_error_input_ekstrem_atau_kosong(): void
    {
        $response = $this->get('/proyek-mandiri/hitung/BRG02');

        $response->assertStatus(200);
        $response->assertSee('Jumlah atau stok tidak valid');
    }

    public function test_skenario_data_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->get('/proyek-mandiri/hitung/TIDAK-ADA-999');

        $response->assertStatus(404);
    }
}