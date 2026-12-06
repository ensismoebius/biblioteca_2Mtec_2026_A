<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa um exemplar físico de um livro cadastrado na biblioteca.
 *
 * Permite consultar a disponibilidade dos exemplares e acessar
 * o livro ao qual cada exemplar pertence.
 */
class Exemplar extends Model
{
    /**
     * Define o nome da tabela utilizada por este Model no banco de dados.
     */
    protected $table = 'EXEMPLARES';

    /**
     * Define a chave primária da tabela EXEMPLARES.
     */
    protected $primaryKey = 'EXMCODIGO';

    /**
     * Desativa os timestamps automáticos do Laravel.
     *
     * A tabela EXEMPLARES não possui as colunas created_at e updated_at.
     */
    public $timestamps = false;

    /**
     * Define os campos que podem ser preenchidos em massa.
     *
     * Isso permite atribuir valores a essas colunas utilizando métodos
     * como create() e fill().
     */
    protected $fillable = ['EXMLIVRO', 'EXMDTAQUISICAO', 'EXMDISPONIVEL'];

    /**
     * Define a conversão automática dos tipos de dados das colunas.
     *
     * EXMDISPONIVEL será tratado como booleano.
     * EXMDTAQUISICAO será tratado como uma data.
     */
    protected $casts = [
        'EXMDISPONIVEL' => 'boolean',
        'EXMDTAQUISICAO' => 'date',
    ];

    /**
     * Define o relacionamento entre Exemplar e Livro.
     *
     * Cada exemplar pertence a um único livro, utilizando EXMLIVRO
     * como chave estrangeira e LVRCODIGO como chave do Model Livro.
     */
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
