<?php

namespace App\Models;

use App\Enums\EstadoCita;
use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['servicio_id', 'nombre', 'correo', 'telefono', 'inicio', 'fin', 'estado'])]
class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    protected $attributes = [
        'estado' => EstadoCita::Pendiente->value,
    ];

    protected static function booted(): void
    {
        // El enlace público usa este código en vez del id, que es adivinable.
        static::creating(fn (Cita $cita) => $cita->codigo ??= (string) Str::uuid());
    }

    protected function casts(): array
    {
        return [
            'inicio' => 'immutable_datetime',
            'fin' => 'immutable_datetime',
            'estado' => EstadoCita::class,
        ];
    }

    /** @return BelongsTo<Servicio, $this> */
    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    /** Citas que ocupan un lugar en la agenda. */
    public function scopeVigentes(Builder $consulta): void
    {
        $consulta->where('estado', '!=', EstadoCita::Cancelada);
    }

    public function puedeCancelarse(): bool
    {
        return $this->estado->puedeCambiarA(EstadoCita::Cancelada) && $this->inicio->isFuture();
    }
}
