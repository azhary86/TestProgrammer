<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Topik extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'topik';
    protected $dates = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_topik'
    ];

    protected $guarded = ['id'];

    public function datasets()
    {
        return $this->hasMany(Datasets::class, 'id_topik');
    }
}
