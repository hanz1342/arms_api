<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Enums\RiskStatus;
use App\Enums\RiskType;
use App\Models\RiskMatrix;
use App\Repositories\RiskRepository;

/**
 * Class RiskMatrixRepository.
 */
class RiskMatrixRepository extends RiskRepository
{
   /**
    * Get request field from filter option
    */
    public function getRequest(Request $request) {
      return $request->only('search', 'fiscalYear', 'quarter', 'department', 'category', 'directorate', 'division', 'aggFlag', 'riskScoreType', 'iRiskScore', 'rRiskScore');
   }

   /**
    * Get inherent risk matrix
    */
   private function getInhrentMatrix($option) {
      $query = DB::table('rms_risk_register');

      $query->select([
         'InherentImpactRating AS impactRating',
         'InherentLikelihoodRating AS likelihoodRating',
         DB::raw('COUNT(DISTINCT Risk_ID) AS riskCount')
      ]);

      $query->where('InherentRiskScore', '<>', 0)
      ->where('RiskStatus', RiskStatus::ACTIVE);

      $query = $this->filterOption($option, $query);

      $query->groupBy('InherentImpactRating', 'InherentLikelihoodRating');

      return $query->get();
   }

   /**
    * Get residual risk matrix
    */
    private function getResidualMatrix($option) {
      $query = DB::table('rms_risk_register');

      $query->select([
         'ResidualImpactRating AS impactRating',
         'ResidualLikelihoodRating AS likelihoodRating',
         DB::raw('COUNT(DISTINCT Risk_ID) AS riskCount')
      ]);

      $query->where('ResidualRiskScore', '<>', 0)
      ->where('RiskStatus', RiskStatus::ACTIVE);

      // exclude risk score type filter
      unset($option['riskScoreType']);

      $query = $this->filterOption($option, $query);

      $query->groupBy('ResidualImpactRating', 'ResidualLikelihoodRating');

      return $query->get();
   }

   /**
    * Get risk matrix summary by risk score
    */
   function getRiskMatrixCount($option = []) {
      $query = DB::table("rms_risk_register")
      ->select([
         DB::raw('COUNT(Risk_ID) AS count'),
         'InherentRiskScoreDescription AS status'
      ]);

      $query = $this->filterOption($option, $query);

      //TODO: apply access condition record base user role/position

      $query->groupBy('InherentRiskScoreDescription');

      $summaries = $query->where('RiskStatus', RiskStatus::ACTIVE)
      ->get();

      $riskMatrixCount = [
         'withRiskScore' => 0,
         'noRiskScore' => 0
      ];

      foreach($summaries as $summary) {
         if ($summary->status == 'No Risk Score') {
            $riskMatrixCount['noRiskScore'] = $summary->count;
         } else {
            $riskMatrixCount['withRiskScore'] += $summary->count;
         }
      }

      return $riskMatrixCount;
   }

   /**
    * Get risk matrix
    */
   function getRiskMatrix($option = []) {
      $riskMatrixs = [
         new RiskMatrix('5 - Almost Always', 5),
         new RiskMatrix('4 - Often', 4),
         new RiskMatrix('3 - Sometimes', 3),
         new RiskMatrix('2 - Seldom', 2),
         new RiskMatrix('1 - Almost Never', 1),
      ];

      $results = [];

      if (isset($option['riskScoreType'])) {
         if ($option['riskScoreType'] == RiskType::INHERENT) {
            $results = $this->getInhrentMatrix($option);
         } else if ($option['riskScoreType'] == RiskType::RESIDUAL) {
            $results = $this->getResidualMatrix($option);
         }
      } else {
         $results = $this->getInhrentMatrix($option);
      }

      foreach($riskMatrixs as $riskMatrix) {
         $level = $riskMatrix->level;

         foreach($results as $result) {
            if ($result->impactRating == 1 && $result->likelihoodRating == $level) {
               $riskMatrix->veryLow = $result->riskCount;
            } else if ($result->impactRating == 2 && $result->likelihoodRating == $level) {
               $riskMatrix->low = $result->riskCount;
            } else if ($result->impactRating == 3 && $result->likelihoodRating == $level) {
               $riskMatrix->moderate = $result->riskCount;
            } else if ($result->impactRating == 4 && $result->likelihoodRating == $level) {
               $riskMatrix->high = $result->riskCount;
            } else if ($result->impactRating == 5 && $result->likelihoodRating == $level) {
               $riskMatrix->veryHigh = $result->riskCount;
            }
         }
      }

      return $riskMatrixs;
   }

   /**
    * Get risk summary details 
    */
    function getRiskSummaryDetails($option = []) {
      $query = DB::table('rms_risk_register AS RR')
      ->select([
         'Risk_ID AS riskId',
         'FiscalYear AS fiscalYear',
         'Quarter AS quarter',
         'Department AS department',
         'Directorate AS directorate',
         'Division AS division',
         'Objectives AS objectives',
         'RiskEvent AS riskEvent',
         'InherentRiskScore AS inherentRiskScore',
         'InherentLikelihoodRating AS inherentLikelihoodRating',
         'InherentRiskScoreDescription AS inherentRiskScoreDescription',
         'ResidualRiskScore AS residualRiskScore',
         'ResidualRiskScoreDescription AS residualRiskScoreDescription',
         'ResidualLikelihoodRating AS residualLikelihoodRating'
      ])
      ->where('Risk_ID', '<>', '')
      ->where('RiskStatus', 'Active');

      $query = $this->filterOption($option, $query);
      $query = $this->searchOption($option, $query);

      $query->orderByDesc('UpdatedDate');

      if (isset($option['offset']) && $option['offset']) $query->limit($option['offset']);
      if (!isset($option['limit'])) $option['limit'] = $this->limit;

      $query->limit($option['limit']);
      
      return $query->paginate(request()->page_size ?? 15);
   }
}
