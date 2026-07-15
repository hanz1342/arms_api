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
        Schema::table('rms_risk_register', function (Blueprint $table) {
            // $table->string('Reference_ID')->nullable(false)->change();
            // $table->string('FiscalYear')->nullable(false)->change();
            // $table->string('Quarter')->nullable(false)->change();
            // $table->string('Department')->nullable(false)->change();
            // $table->string('Directorate')->nullable(false)->change();
            // $table->string('Division')->nullable(false)->change();
            // $table->text('Objectives')->nullable(false)->change();
            // $table->string('RiskCategoryL1')->nullable(false)->change();
            // $table->string('RiskCategoryL2')->nullable(false)->change();
            // $table->string('RiskCategoryL3')->nullable(false)->change();
            // $table->text('RiskEvent')->nullable(false)->change();
            // $table->integer('InherentImpactRating')->nullable(false)->change();
            // $table->string('InherentLikelihoodCategory')->nullable(false)->change();
            // $table->integer('InherentLikelihoodRating')->nullable(false)->change();
            // $table->text('InherentLikelihoodJustification')->nullable(false)->change();
            // $table->text('InherentLikelihoodExisitingCtrlCat')->nullable(false)->change();
            // $table->text('InherentLikelihoodExisitingCtrlInfo')->nullable(false)->change();
            // $table->string('InherentLikelihoodPIC')->nullable(false)->change();
            // $table->integer('InherentRiskScore')->nullable(false)->change();
            // $table->text('InherentRiskScoreDescription')->nullable(false)->change();
            // $table->integer('ResidualImpactRating')->nullable(false)->change();
            // $table->integer('ResidualLikelihoodRating')->nullable(false)->change();
            // $table->integer('ResidualRiskScore')->nullable(false)->change();
            // $table->text('ResidualRiskScoreDescription')->nullable(false)->change();
            // $table->string('AggFlag')->nullable(false)->change();
            // $table->text('AggRemarks')->nullable(false)->change();
            // $table->integer('AggPriority')->nullable(false)->change();
            // $table->integer('DptPriority')->nullable(false)->change();
            // $table->integer('AscPriority')->nullable(false)->change();
            // $table->string('RiskStatus')->nullable(false)->change();
            // $table->string('EnteredBy')->nullable(false)->change();
            // $table->timestamp('EnteredDate')->nullable(false)->change();
            // $table->string('UpdatedBy')->nullable(false)->change();
            // $table->timestamp('UpdatedDate')->nullable(false)->change();
            // $table->string('AggregatedBy')->nullable(false)->change();
            // $table->timestamp('AggregatedDate')->nullable(false)->change();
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
