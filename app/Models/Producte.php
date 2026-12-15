<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producte extends Model
{
    protected $table = 'productes';
    protected $fillable = ['sku', 'nom', 'plataforma', 'preu_venda'];
    protected function casts(): array
    {
        return ['plataforma' => Plataforma::class];
    }
    public function categoria(): BelongsTo { return $this->belongsTo(Categoria::class); }
}
