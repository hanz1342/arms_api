<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Log;
use App\Repositories\BaseRepository;
use App\Models\RiskRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class RiskAggDirectorateRepository.
 */
class RiskAggDepartmentRepository extends BaseRepository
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
          'Quarter',
          'FiscalYear',
          'Department',
          'RiskCategoryL1',
          'RiskCategoryL2',
          'RiskCategoryL3',
          'AggFlag',
          'DptPriority',
          'AggRemarks',
          'RiskStatus',
          DB::raw('CAST(AVG(InherentImpactRating) AS DECIMAL(10,2)) AS AvgInherentImpact'),
          DB::raw('CAST(AVG(InherentLikelihoodRating) AS DECIMAL(10,2)) AS AvgInherentLikelihood'),
          DB::raw('CAST(AVG(InherentImpactRating) * AVG(InherentLikelihoodRating) AS DECIMAL(10,2)) AS AvgInherentScore'),
          DB::raw('CAST(AVG(ResidualImpactRating) AS DECIMAL(10,2)) AS AvgResidualImpact'),
          DB::raw('CAST(AVG(ResidualLikelihoodRating) AS DECIMAL(10,2)) AS AvgResidualLikelihood'),
          DB::raw('CAST(AVG(ResidualImpactRating) * AVG(ResidualLikelihoodRating) AS DECIMAL(10,2)) AS AvgResidualScore')
      )
      ->where(function ($query) use ($option) {
         if (isset($option['department']) && $option['department']) {
            $query->where('DepartmentId', $option['department']);
         }
      })
      ->where(function ($query) use ($option) {
         if (isset($option['quarter']) && $option['quarter']) {
            $query->where('Quarter', $option['quarter']);
         }
      })
      ->where(function ($query) use ($option) {
         if (isset($option['fiscalYear']) && $option['fiscalYear']) {
            $query->where('FiscalYear', $option['fiscalYear']);
         }
      })
      ->whereIn('AggPriority', ['Yes', 'No'])
      ->whereIn('DptPriority', ['Not Assessed', 'Yes', 'No'])
      ->where('AscPriority', 'Not Assessed')
      //->whereIn('AggPriority', ['Yes']) // Yes: sent from Directorate
      //->whereIn('DptPriority', ['Not Assessed', 'No'])
      ->where('RiskStatus', 'Active')
      ->groupBy('Department', 'RiskCategoryL1', 'RiskCategoryL2', 'RiskCategoryL3', 'RiskStatus', 'FiscalYear', 'Quarter', 'AggFlag', 'AggPriority', 'DptPriority', 'AggRemarks');
      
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
            'DptPriority' => $risk['dptPriority'],
            'AggregatedBy' => $aggregatedBy,
            'AggregatedDate' => Carbon::now()->format('Y-m-d H:i:s'),
         ]);
      }
   }

   /**
    * get risk agg departments by options
    */
   function getRiskAggDepartmentByOptions($option) {
      return RiskRegister::with([
         'riskCauses',
         'riskInherents',
         'riskAddTreatments',
         'riskTreatmentLikelihoods'
      ])
      ->where(function($query) use($option) {
         if (isset($option['department']) && $option['department']) {
            $query->where('Department', $option['department']);
            Log::info('Get Risk AggDepartment By Options.', $option);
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
      ->paginate(request()->page_size ?? 15);
   }
}
