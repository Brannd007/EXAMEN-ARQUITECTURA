<?php

namespace App\Models\Services\Cursos\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $connection = 'mysql_cursos';

    protected $table = 'modulos';

    protected $primaryKey = 'id';

    protected $fillable = [
        'Id_curso',
        'Titulo',
        'Descripcion',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'Id_curso');
    }
}
