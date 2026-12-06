<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exemplar extends Model
{
    protected $table = 'EXEMPLARES';

    protected $primaryKey = 'EXMCODIGO';

    public $timestamps = false;

    protected $fillable = ['EXMLIVRO', 'EXMDTAQUISICAO', 'EXMDISPONIVEL'];

    protected $casts = [
        'EXMDISPONIVEL' => 'boolean',
        'EXMDTAQUISICAO' => 'date',
    ];

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class, 'EXMLIVRO', 'LVRCODIGO');
    }

    /**
    * Filtra apenas os exemplares disponíveis para empréstimo.
    */
    public function scopeDisponiveis(Builder $query)
    {
        return $query->where('EXMDISPONIVEL', true);
    }

    /**
    * Filtra apenas os exemplares que estão emprestados.
    */
    public function scopeEmprestados(Builder $query)
    {
        return $query->where('EXMDISPONIVEL', false);
    }
}
