<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rms_add_risk_treatment_likelihood', function (Blueprint $table) {
            // $table->string('LikelihoodAddCtrlCategory')->nullable(false)->change();
            // $table->string('LikelihoodAddCtrlDescription')->nullable(false)->change();
            // $table->string('LikelihoodPIC')->nullable(false)->change();
            // $table->date('LikelihoodDueDate')->nullable(false)->change();
            // $table->decimal('LikelihoodCost', 10, 2)->nullable(false)->change();
            // $table->string('LikelihoodStatus')->nullable(false)->change();
            // $table->string('LikelihoodRemarks')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
