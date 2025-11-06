<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $connection = 'mysql_usuarios';

    protected $table = 'usuarios';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Email',
        'Password',
        'Rol',
        'Estado',
        'Fecha_registro',
    ];

    protected $hidden = [
        'Password'
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'Usuario_id');
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'Instructor_id');
    }
}


