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
        Schema::table('rms_risk_add_treatment', function (Blueprint $table) {
            // $table->string('ImpactAddCtrlCategory')->nullable(false)->change();
            // $table->string('ImpactAddCtrlDescription')->nullable(false)->change();
            // $table->string('ImpactPIC')->nullable(false)->change();
            // $table->date('ImpactDueDate')->nullable(false)->change();
            // $table->decimal('ImpactCost', 10, 2)->nullable(false)->change();
            // $table->string('ImpactStatus')->nullable(false)->change();
            // $table->string('ImpactRemarks')->nullable(false)->change();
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
