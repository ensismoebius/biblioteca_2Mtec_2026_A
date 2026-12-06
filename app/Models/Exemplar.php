<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa um exemplar físico de um livro no acervo.
 */
class Exemplar extends Model
{
    protected $table = 'EXEMPLARES';

    protected $primaryKey = 'EXMCODIGO';

    public $timestamps = false;

    protected $fillable = [
        'EXMLIVRO',
        'EXMDTAQUISICAO',
        'EXMDISPONIVEL',
    ];

    /**
     * Retorna o livro ao qual este exemplar pertence.
     */
    public function livro(): BelongsTo
    {
        return $this->belongsTo(
            Livro::class,
            'EXMLIVRO',
            'LVRCODIGO'
        );
    }
}
