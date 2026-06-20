<?php
// ════════════════════════════════════════════════════════════════
// app/Models/Gejala.php
//
// KEGUNAAN: Model untuk tabel tbl_gejala.
// Menyimpan 60 gejala yang ditampilkan sebagai checklist
// di halaman konsultasi user.
// ════════════════════════════════════════════════════════════════

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    protected $table    = 'tbl_gejala';
    protected $fillable = ['kode', 'nama', 'deskripsi', 'bagian'];

    // Satu gejala bisa dipakai di banyak rule
    public function rules()
    {
        return $this->hasMany(Rule::class, 'id_gejala');
    }
}
