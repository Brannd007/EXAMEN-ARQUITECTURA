<?php

namespace App\Models\Services\Matriculas\Models;

use App\Models\Services\Cursos\Models\Curso;
use App\Models\Services\Usuarios\Models\Usuario;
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
