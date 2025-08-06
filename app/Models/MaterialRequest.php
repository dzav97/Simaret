<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal_pengajuan',
        'user_id', 
        'project_id',
        'keterangan',
        'status', 
        'catatan'
    ];

    // Relasi ke user yang mengajukan
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke proyek
    public function project() {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke banyak detail material
    public function details() {
        return $this->hasMany(MaterialRequestDetail::class, 'material_request_id');
    }
}
