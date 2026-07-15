<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskTreatmentLikelihood extends Model
{
  /**
   * The primary key associated with the table.
   *
   * @var string
   */
  protected $primaryKey = 'RAT_ID';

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
  protected $table = 'rms_add_risk_treatment_likelihood';
}
