<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskInherent extends Model
{
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'RI_ID';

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
    protected $table = 'rms_risk_inherent';
}
