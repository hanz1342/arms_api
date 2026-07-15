<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskRegister extends Model
{
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'Risk_ID';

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
    protected $table = 'rms_risk_register';

    public function riskCauses() {
      return $this->hasMany(RiskCause::class, 'Risk_ID');
    }

    public function riskInherents() {
      return $this->hasMany(RiskInherent::class, 'Risk_ID');
    }

    public function riskAddTreatments() {
      return $this->hasMany(RiskAddTreatment::class, 'Risk_ID');
    }

    public function riskTreatmentLikelihoods() {
      return $this->hasMany(RiskTreatmentLikelihood::class, 'Risk_ID');
    }
}
