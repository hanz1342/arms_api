<?php

namespace App\Repositories;

use App\Models\RiskRegister;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class RiskAggDirectorateRepository.
 */
class RiskAggASECWideRepository extends BaseRepository
{

   /**
    * Search condition base on provide text search
    */
   protected function searchOption($option, $query) {
      if ( isset($option['search']) && $option['search'] ) {
         $query->orWhere('RR.Risk_ID', 'like', '%' . $option['search'] . '%');
         $query->orWhere('RiskEvent', 'like', '%' . $option['search'] . '%');
         $query->orWhere('Department', 'like', '%' . $option['search'] . '%');
         $query->orWhere('Directorate', 'like', '%' . $option['search'] . '%');
         $query->orWhere('Division', 'like', '%' . $option['search'] . '%');
      }

      return $query;
   }

   /**
    * Get risks
    */
   function getMany($option = []) {
      $query = DB::table('rms_risk_register')
      ->select(
          DB::raw('GROUP_CONCAT(risk_id SEPARATOR ",") AS Risk_IDs'),
          /*'Department',
          'Directorate', */
          'RiskCategoryL1',
          'RiskCategoryL2',
          'RiskCategoryL3',
          'FiscalYear',
          'Quarter',
          'AggFlag',
          'AscPriority',
          'AggRemarks',
          'RiskStatus', 
          DB::raw('CAST(AVG(InherentImpactRating) AS DECIMAL(10,2)) AS AvgInherentImpact'),
          DB::raw('CAST(AVG(InherentLikelihoodRating) AS DECIMAL(10,2)) AS AvgInherentLikelihood'),
          DB::raw('CAST(AVG(InherentImpactRating) * AVG(InherentLikelihoodRating) AS DECIMAL(10,2)) AS AvgInherentScore'),
          DB::raw('CAST(AVG(ResidualImpactRating) AS DECIMAL(10,2)) AS AvgResidualImpact'),
          DB::raw('CAST(AVG(ResidualLikelihoodRating) AS DECIMAL(10,2)) AS AvgResidualLikelihood'),
          DB::raw('CAST(AVG(ResidualImpactRating) * AVG(ResidualLikelihoodRating) AS DECIMAL(10,2)) AS AvgResidualScore')
      )
    //   ->where(function ($query) use ($option) {
    //      if (isset($option['department']) && $option['department']) {
    //         $query->orWhere('Department', $option['department']);
    //      }
    //   })
      ->where(function ($query) use ($option) {
         if (isset($option['quarter']) && $option['quarter']) {
            $query->orWhere('Quarter', $option['quarter']);
         }
      })
      ->where(function ($query) use ($option) {
         if (isset($option['fiscalYear']) && $option['fiscalYear']) {
            $query->orWhere('FiscalYear', $option['fiscalYear']);
         }
      })
      ->whereIn('AggPriority', ['Yes', 'No'])
      ->whereIn('DptPriority', ['Yes', 'No'])
      ->whereIn('AscPriority', ['Not Assessed', 'Yes', 'No'])
      //->whereIn('AggPriority', ['Yes', 'No'])
      //->whereIn('DptPriority', ['Yes', 'No'])
      ->where('Riskstatus', 'Active')
      ->groupBy(/*'Directorate', 'Department', */'FiscalYear', 'Quarter', 'AggFlag', 'AggPriority', 'DptPriority', 'AscPriority', 'AggRemarks', 'RiskStatus', 'RiskCategoryL1', 'RiskCategoryL2', 'RiskCategoryL3');

      return $query->paginate(request()->page_size ?? 15);
   }

   /**
    * Update risks
    */
    function updateRisks($risks = [], $aggregatedBy) {
      foreach($risks as $risk) {
         $riskIds = explode(",", $risk['riskIds']);
         DB::table('rms_risk_register')
         ->where('RiskStatus', '=', 'Active')
         ->whereIn('Risk_ID', $riskIds)
         ->update([
            'AggFlag' => $risk['aggFlag'],
            'AggRemarks' => $risk['aggRemarks'],
            'AscPriority' => $risk['ascPriority'],
            'AggregatedBy' => $aggregatedBy,
            'AggregatedDate' => Carbon::now()->format('Y-m-d H:i:s'),
         ]);
      }

      return ['message' => 'SUCCESS'];
   }

   /**
    * get risk agg ASEC Wide by options
    */
    function getRiskAggASECWideByOptions($option) {
      return RiskRegister::with([
         'riskCauses',
         'riskInherents',
         'riskAddTreatments',
         'riskTreatmentLikelihoods'
      ])
      ->where(function($query) use($option) {
         if (isset($option['department']) && $option['department']) {
            $query->where('Department', $option['department']);
         }

         if (isset($option['quarter']) && $option['quarter']) {
            $query->where('Quarter', $option['quarter']);
         }

         if (isset($option['fiscalYear']) && $option['fiscalYear']) {
            $query->where('FiscalYear', $option['fiscalYear']);
         }

         if (isset($option['riskCategoryL1']) && $option['riskCategoryL1']) {
            $query->where('RiskCategoryL1', $option['riskCategoryL1']);
         }

         if (isset($option['riskCategoryL2']) && $option['riskCategoryL2']) {
            $query->where('RiskCategoryL2', $option['riskCategoryL2']);
         }

         if (isset($option['riskCategoryL3']) && $option['riskCategoryL3']) {
            $query->where('RiskCategoryL3', $option['riskCategoryL3']);
         }

         if (isset($option['riskStatus']) && $option['riskStatus']) {
            $query->where('RiskStatus', $option['riskStatus']);
         } else {
             $query->where('RiskStatus', 'Active');
         }
      })
      ->orderBy('Risk_ID')
      ->get();
   }
}
