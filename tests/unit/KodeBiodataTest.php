<?php

use App\Libraries\KodeBiodata;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Tes validasi nomor identitas (App\Libraries\KodeBiodata).
 *
 * @internal
 */
final class KodeBiodataTest extends CIUnitTestCase
{
    public function testNomor16Sah(): void
    {
        $this->assertTrue(KodeBiodata::nomor16Sah('3201234567890123'));
        $this->assertTrue(KodeBiodata::nomor16Sah('0000000000000000'));
    }

    public function testNomor16TidakSah(): void
    {
        $this->assertFalse(KodeBiodata::nomor16Sah('320123456789012'));   // 15 digit
        $this->assertFalse(KodeBiodata::nomor16Sah('32012345678901234')); // 17 digit
        $this->assertFalse(KodeBiodata::nomor16Sah('320123456789012a'));  // ada huruf
        $this->assertFalse(KodeBiodata::nomor16Sah('3201 2345 6789 0123')); // ada spasi
        $this->assertFalse(KodeBiodata::nomor16Sah(''));
        $this->assertFalse(KodeBiodata::nomor16Sah(null));
    }

    public function testAwalanDigitSah(): void
    {
        $this->assertTrue(KodeBiodata::awalanDigitSah('123456'));
        $this->assertTrue(KodeBiodata::awalanDigitSah('3201234567890123'));
    }

    public function testAwalanDigitTidakSah(): void
    {
        $this->assertFalse(KodeBiodata::awalanDigitSah('12345')); // kurang dari 6
        $this->assertFalse(KodeBiodata::awalanDigitSah('12345a'));
        $this->assertFalse(KodeBiodata::awalanDigitSah('abcdef'));
        $this->assertFalse(KodeBiodata::awalanDigitSah(''));
    }
}
