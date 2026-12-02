<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Optimasi dua view daftar pemilih (audit performance 2 Des 2026).
 * Nama dan kolom kedua view tidak berubah — hanya definisinya.
 *
 * 1. `pemilih_active`: saringan `KET NOT IN ('1'..'8')` diganti
 *    `KET IN ('0','U','B')` agar sejalan dengan view `ms` dan
 *    definisi MS di App\Libraries\Keterangan, serta lebih ramah
 *    indeks. Baris berkode di luar daftar MS/TMS (bila ada) tidak
 *    lagi tampil di daftar Pemilih Aktif — sama seperti hitungan
 *    MS di dasbor yang memang hanya menghitung daftar MS.
 *
 * 2. `pemilihbaru2`: dua subquery berkorelasi per baris (OLD_NAMA
 *    dan OLD_DESA dari `tersaring`) diganti satu LEFT JOIN ke baris
 *    tersaring pertama per NIK (MIN(ID) — sama dengan
 *    ORDER BY ID LIMIT 1 sebelumnya).
 */
class OptimasiViewPemilih extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
        CREATE OR REPLACE VIEW `pemilih_active` AS SELECT `a`.`ID` AS `ID`, `a`.`NKK` AS `NKK`, CONCAT(LEFT(`a`.`NKK`,4),'******',RIGHT(`a`.`NKK`,6)) AS `NKKENCODE`, `a`.`NIK` AS `NIK`, `a`.`NAMA` AS `NAMA`, `kecamatan`.`nama` AS `KEC`, `kelurahan`.`nama` AS `DESA`, `a`.`TPS` AS `TPS`, `a`.`KET` AS `KET`, `a`.`JENIS_KELAMIN` AS `JK`, `a`.`STATUS` AS `STATUS`, `a`.`TGLLHR` AS `TGLLHR`, CONCAT(RIGHT(`a`.`TGLLHR`,4),'-',SUBSTR(`a`.`TGLLHR`,4,2),'-',LEFT(`a`.`TGLLHR`,2)) AS `BDATE`, TIMESTAMPDIFF(YEAR, CONCAT(RIGHT(`a`.`TGLLHR`,4),'-',SUBSTR(`a`.`TGLLHR`,4,2),'-',LEFT(`a`.`TGLLHR`,2)), '2024-02-14') AS `UMUR` FROM (`mhc` `a` JOIN `kelurahan` ON `kelurahan`.`id` = `a`.`kelurahan_id` JOIN `kecamatan` ON `kecamatan`.`id` = `kelurahan`.`kecamatan_id`) WHERE `a`.`KET` IN ('0','U','B')
        SQL);

        $this->db->query(<<<'SQL'
        CREATE OR REPLACE VIEW `pemilihbaru2` AS SELECT `a`.*, `b`.`NAMA` AS `OLD_NAMA`, `b`.`DESA` AS `OLD_DESA` FROM `pemilihbaru` `a` LEFT JOIN `tersaring` `b` ON `b`.`ID` = (SELECT MIN(`b2`.`ID`) FROM `tersaring` `b2` WHERE `b2`.`NIK` = `a`.`NIK`)
        SQL);
    }

    public function down()
    {
        $this->db->query(<<<'SQL'
        CREATE OR REPLACE VIEW `pemilih_active` AS SELECT `a`.`ID` AS `ID`, `a`.`NKK` AS `NKK`, CONCAT(LEFT(`a`.`NKK`,4),'******',RIGHT(`a`.`NKK`,6)) AS `NKKENCODE`, `a`.`NIK` AS `NIK`, `a`.`NAMA` AS `NAMA`, `kecamatan`.`nama` AS `KEC`, `kelurahan`.`nama` AS `DESA`, `a`.`TPS` AS `TPS`, `a`.`KET` AS `KET`, `a`.`JENIS_KELAMIN` AS `JK`, `a`.`STATUS` AS `STATUS`, `a`.`TGLLHR` AS `TGLLHR`, CONCAT(RIGHT(`a`.`TGLLHR`,4),'-',SUBSTR(`a`.`TGLLHR`,4,2),'-',LEFT(`a`.`TGLLHR`,2)) AS `BDATE`, TIMESTAMPDIFF(YEAR, CONCAT(RIGHT(`a`.`TGLLHR`,4),'-',SUBSTR(`a`.`TGLLHR`,4,2),'-',LEFT(`a`.`TGLLHR`,2)), '2024-02-14') AS `UMUR` FROM (`mhc` `a` JOIN `kelurahan` ON `kelurahan`.`id` = `a`.`kelurahan_id` JOIN `kecamatan` ON `kecamatan`.`id` = `kelurahan`.`kecamatan_id`) WHERE `a`.`KET` NOT IN ('1','2','3','4','5','6','7','8')
        SQL);

        $this->db->query(<<<'SQL'
        CREATE OR REPLACE VIEW `pemilihbaru2` AS SELECT `a`.*, (SELECT `b`.`NAMA` FROM `tersaring` `b` WHERE `b`.`NIK` = `a`.`NIK` ORDER BY `b`.`ID` LIMIT 1) AS `OLD_NAMA`, (SELECT `b`.`DESA` FROM `tersaring` `b` WHERE `b`.`NIK` = `a`.`NIK` ORDER BY `b`.`ID` LIMIT 1) AS `OLD_DESA` FROM `pemilihbaru` `a`
        SQL);
    }
}
