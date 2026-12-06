<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Emprestimo extends Model
{
    /** 
     * regras para empréstimos
     */ 
    protected $table = 'EMPRESTIMOS';
    protected $primaryKey = 'EMPCODIGO';        

    public const MAX_RENOVACOES = 1;
    public const DIAS_EMPRESTIMO = 7;
       
    protected $casts = [
        'EMPDTEMPR' => 'date',
        'EMPDTDEVOL' => 'date',
        'EMPDTRENOVACAO' => 'date',
        'EMPDTPREVISTA' => 'date',
    ];

    public function prazo()
    {
        return $this->EMPDTPREVISTA
        ?? $this->EMPDTEMPR->copy()->addDays(self::DIAS_EMPRESTIMO);
    }

    public function atrasado()
    {
        return $this->prazo()->copy()->endOfDay()->isPast();
    }

    public function filaDeEspera()
    {
        if (!Schema::hasTable('RESERVAS')) {
            return false;
        }
        return false;
    }

    public function podeRenovar()
    {
    if ($this->EMPDTDEVOL) {
    return false;
    }
    
    if ($this->atrasado()) {
    return false;
    }  
    
    if( $this->EMPRENOVACOES >= self::MAX_RENOVACOES) {
    return false;
    } 

    if ($this->filaDeEspera()) {
    return false;
    }   
       return true;
    }
}
