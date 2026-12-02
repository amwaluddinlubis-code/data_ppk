<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Tes pembantu tampilan tabel (app/Helpers/tabel_helper.php).
 *
 * @internal
 */
final class TabelHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('tabel');
    }

    public function testKelompokAngkaNik(): void
    {
        $this->assertSame('3201 2345 6789 0123', kelompokAngka('3201234567890123'));
        $this->assertSame('3201 2345 6789 012', kelompokAngka('320123456789012'));
        $this->assertSame('1234 5', kelompokAngka('12345'));
    }

    public function testKelompokAngkaPendekDanKosong(): void
    {
        $this->assertSame('1234', kelompokAngka('1234'));
        $this->assertSame('', kelompokAngka(''));
        $this->assertSame('', kelompokAngka(null));
    }

    public function testKelompokAngkaTersamarkanTidakDiubah(): void
    {
        // Nilai tersamarkan (peran Pemeriksa) bukan digit murni:
        // harus tampil apa adanya agar penyamaran tidak rusak.
        $this->assertSame('3201********0123', kelompokAngka('3201********0123'));
        $this->assertSame('3201 2345', kelompokAngka('3201 2345'));
    }

    public function testHalamanRingkas(): void
    {
        $this->assertSame('1', halamanRingkas(1));
        $this->assertSame('999', halamanRingkas(999));
        $this->assertSame('1,0 rb', halamanRingkas(1000));
        $this->assertSame('13,6 rb', halamanRingkas(13632));
    }
}
