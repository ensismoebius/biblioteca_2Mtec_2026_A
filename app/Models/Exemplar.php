<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function livro(): BelongsTo
    {
        return $this->belongsTo(
            Livro::class,
            'EXMLIVRO',
            'LVRCODIGO'
        );
    }
}
