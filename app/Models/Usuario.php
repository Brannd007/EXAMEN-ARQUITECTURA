<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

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
        'Password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'Usuario_id');
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'Instructor_id');
    }
}


