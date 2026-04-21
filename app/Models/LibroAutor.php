<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibroAutor extends Model
{
    protected $table = 'libro_autor';
    protected $fillable = ['id_libro', 'id_autor'];

    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro');
    }

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'id_autor');
    }
}