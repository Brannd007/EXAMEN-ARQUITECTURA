<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $connection = 'mysql_matriculas';

    protected $table = 'matriculas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'Usuario_id',
        'Curso_id',
        'Fecha_inscripcion',
        'Progreso',
        'Estado',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'Usuario_id');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'Curso_id');
    }
}
