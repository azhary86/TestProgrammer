<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Datasets extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'topik';
    protected $dates = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_topik',
        'nama_dataset',
        'files',
        'meta_data_info',
    ];

    protected $guarded = ['id'];

    public function topik(){
        return $this->belongsTo(Topik::class, 'id_topik');
    }
}
