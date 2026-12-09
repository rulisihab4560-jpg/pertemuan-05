# Diagram Hierarki Pertemuan 5

```text
            +----------------------+
            |       Pegawai        |
            +----------------------+
            | - nama: string       |
            | - gajiPokok: float   |
            +----------------------+
            | + hitungGaji(): float|
            | + final info(): str  |
            +----------------------+
               ^       ^       ^
               |       |       |
       +-------+       |       +-------+
       |               |               |
+------------+  +------------+  +------------+
|    Guru    |  |    Staf    |  |  Honorer   |
+------------+  +------------+  +------------+
| - jamAjr   |  | - tunjangan|  | - gajiJam  |
|            |  |            |  | - jamKerja |
+------------+  +------------+  +------------+

Komposisi:
[Sekolah] o----* [Pegawai]   (Sekolah memiliki/mengelola daftar Pegawai)
