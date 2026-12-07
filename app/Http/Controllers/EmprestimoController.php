<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;

/**
 * controlador para os empréstimos
 */
class EmprestimoController extends Controller
{
    /**
     * renovar um empréstimo se ele estiver em dia
     */
    public function renovar($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        if (! $emprestimo->podeRenovar()) {
            return back()->with('erro', 'o empréstimo não pode ser renovado');
        }

        $emprestimo->EMPDTRENOVACAO = now();
        $emprestimo->EMPDTPREVISTA = $emprestimo->prazo()->copy()->addDays(Emprestimo::DIAS_EMPRESTIMO);
        $emprestimo->EMPRENOVACOES += 1;
        $emprestimo->save();

        return back()->with('sucesso', 'o empréstimo renovado com sucesso!');

    }
}
