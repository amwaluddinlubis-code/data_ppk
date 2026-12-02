<?php

use App\Libraries\WilayahMaster;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Tes format tampilan nama wilayah (App\Libraries\WilayahMaster::tampil).
 * Hanya metode statis yang diuji — tanpa basis data.
 *
 * @internal
 */
final class WilayahMasterTest extends CIUnitTestCase
{
    public function testTampilHurufAwalKataBesar(): void
    {
        $this->assertSame('Panyabungan', WilayahMaster::tampil('PANYABUNGAN'));
        $this->assertSame('Panyabungan', WilayahMaster::tampil('panyabungan'));
        $this->assertSame('Mandailing Natal', WilayahMaster::tampil('MANDAILING NATAL'));
        $this->assertSame('Aek Baru Jae', WilayahMaster::tampil('AEK BARU JAE'));
    }

    public function testTampilMemangkasSpasiTepi(): void
    {
        $this->assertSame('Panyabungan', WilayahMaster::tampil('  PANYABUNGAN '));
    }

    public function testTampilKosongDanNull(): void
    {
        $this->assertSame('', WilayahMaster::tampil(''));
        $this->assertSame('', WilayahMaster::tampil(null));
    }
}
