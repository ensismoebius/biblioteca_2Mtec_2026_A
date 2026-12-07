<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('EMPRESTIMOS', function (Blueprint $table) {
        // quantas vezes o empréstimo foi renovado
        $table->unsignedTinyInteger('EMPRENOVACOES')->default(0);
        // data da última renovação
        $table->date('EMPDTRENOVACAO')->nullable();
        // data prevista para devolução após a última renovação
        $table->date('EMPDTPREVISTA')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('EMPRESTIMOS', function (Blueprint $table) {
            //
            $table->dropColumn(['EMPRENOVACOES', 'EMPDTRENOVACAO', 'EMPDTPREVISTA']);
        });
    }
};
