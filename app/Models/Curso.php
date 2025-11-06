<?php

namespace App\Models;;


use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $connection = 'mysql_cursos';

    protected $table = 'cursos';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'Titulo',
        'Descripcion',
        'Instructor_id',
        'Duracion',
        'Estado',
        'Fecha_creacion',
    ];

    public function instructor()
    {
        return $this->belongsTo(Usuario::class, 'Instructor_id');
    }

    public function modulos()
    {
        return $this->hasMany(Modulo::class, 'Id_curso');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'Curso_id');
    }
}
