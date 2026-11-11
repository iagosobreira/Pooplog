<?php

namespace App\Models;

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deposicion extends Model
{
    use HasFactory;

    protected $table = 'deposiciones';

    protected $fillable = [
        'id_usuario',
        'dia',
        'hora',
        'nivel_urgencia',
        'forma',
        'color',
        'descripcion',
    ];

    // Casteo automático a los Enums
    protected $casts = [
        'forma' => FormaDeposicion::class,
        'color' => ColorDeposicion::class,
        'dia' => 'date',
    ];

    protected function casts(): array
    {
        return [
            'forma' => FormaDeposicion::class,
        ];
    }

    // public function usuario(): BelongsTo
    // {
    //    return $table->belongsTo(User::class, 'id_usuario');
    // }
}
