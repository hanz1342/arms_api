<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RMSImportExcel extends Model
{
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'dtt_id';

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'rms_importexcel';
   
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'dtt_id',
      'FiscalYear',
      'Quarter',
      'Department',
      'Directorate',
      'Division',
      'Objectives',
      'RiskCategoryLevel1',
      'RiskCategoryLevel2',
      'RiskCategoryLevel3',
      'RiskEvent',
      'RiskCategory',
      'RiskCause',
      'InherentImpactCategory',
      'ImpactRating',
      'InherentImpactJustification',
      'InherentExistingCtrlCategory',
      'InherentExisitingControlInformation',
      'InherentPersonInCharge',
      'InherentLikelihoodCategory',
      'InherentLikelihoodRating',
      'InherentLikelihoodJustification',
      'InherentLikelihoodExisitingCtrlCat',
      'InherentLikelihoodExisitingCtrlInfo',
      'InherentLikelihoodPIC',
      'InherentRiskScore',
      'ImpactAdditionalControlCategory',
      'ImpactAdditionalControlDescription',
      'ImpactPIC',
      'ImpactDueDate',
      'ImpactCost',
      'ImpactStatus',
      'ImpactRemarks',
      'LikelihoodAdditionalControlCategory',
      'LikelihoodAdditionalControlDescription',
      'LikelihoodPIC',
      'LikelihoodDueDate',
      'LikelihoodCost',
      'LikelihoodStatus',
      'LikelihoodRemarks',
      'ResidualImpactRating',
      'ResidualLikelihoodRating',
      'ResidualRiskScore',
      'AggFlag',
      'Reference_ID',
      'EnteredBy'
      // Add any other fields you may have
   ];
}
