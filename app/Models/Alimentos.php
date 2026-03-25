<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $alimento_id
 * @property string $nomeAlimento
 * @property string|null $tipoAlimento
 * @property int $quantidade
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereAlimentoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereNomeAlimento($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereQuantidade($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereTipoAlimento($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Alimentos whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Alimentos extends Model
{
    protected $table = 'tbl_alimentos';

    protected $primaryKey = 'alimento_id';

    protected $fillable = [
        "nomeAlimento",
        "tipoAlimento",
        "quantidade"
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];
}
