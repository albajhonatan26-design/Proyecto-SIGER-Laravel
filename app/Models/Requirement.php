<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requirement extends Model
{
    use HasFactory;

    protected $table = 'Requerimiento';
    protected $primaryKey = 'IdRequerimiento';

    public $timestamps = false;
    const CREATED_AT = 'FechaCreacion';

    protected $fillable = [
        'Idusers',
        'Descripcion',
        'empresaDependencia',
        'ArchivoAdjunto',
        'Prioridad',
        'FechaCreacion',
        'MedioRecepcion', // WhatsApp | Correo | Telefono
        'developer_id',
        'Estado',
        'gmail_cliente',
        'telefono_cliente',
    ];

    // Relación con el usuario interno (ej. auxiliar_operativo) que registró el requerimiento
    public function auxiliarOperativo()
    {
        return $this->belongsTo(User::class, 'Idusers', 'id');
    }

    // Alias para mantener compatibilidad con llamadas anteriores
    public function gestorApoyo()
    {
        return $this->auxiliarOperativo();
    }

    public function client()
    {
        return $this->auxiliarOperativo();
    }

    // Alias para la relación del usuario solicitante/registrador ($requerimiento->usuario)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'Idusers', 'id');
    }

    // Relación con el desarrollador asignado
    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id', 'id');
    }

    // Relación con la tabla de desarrollo del requerimiento
    public function desarrollo()
    {
        return $this->hasOne(DesarrolloRequerimiento::class, 'IdRequerimiento', 'IdRequerimiento');
    }
}