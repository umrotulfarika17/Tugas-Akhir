<?php
// ════════════════════════════════════════════════════════════════
// app/Models/Solusi.php
//
// KEGUNAAN: Model untuk tabel tbl_solusi.
// Menyimpan solusi penanganan dan pencegahan untuk setiap
// penyakit. Ditampilkan di halaman hasil diagnosa user.
// ════════════════════════════════════════════════════════════════

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solusi extends Model
{
    protected $table    = 'tbl_solusi';
    protected $fillable = ['id_penyakit', 'solusi', 'pencegahan'];

    // Solusi ini milik penyakit mana
    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit');
    }
}
