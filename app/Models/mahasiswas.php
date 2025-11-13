<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class mahasiswas extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
    'npm',
    'nama',
    'tanggal_lahir',
    ];

    protected $casts = [
    'tanggal_lahir' => 'date',
    ];
}