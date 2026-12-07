<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;

class EmprestimoController extends Controller
{
    /**
     * controller para empréstimos
      */

   public function listar()
   {
        $emprestimos = Emprestimo::whereNull('EMPDTDEVOL')
        ->orderBy('EMPCODIGO', 'desc')
        ->get();

        return view('emprestimos.listar', compact('emprestimos'));  
   }

    public function renovar($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        if(! $emprestimo->podeRenovar()) {
            return back()->with('erro', 'o empréstimo não pode ser renovado');
        }

        $emprestimo->EMPDTRENOVACAO = now();
        $emprestimo->EMPDTPREVISTA = $emprestimo->prazo()->copy()->addDays(Emprestimo::DIAS_EMPRESTIMO);
        $emprestimo->EMPRENOVACOES += 1;
        $emprestimo->save();

        return back()->with('sucesso', 'o empréstimo renovado com sucesso!');

     }
}