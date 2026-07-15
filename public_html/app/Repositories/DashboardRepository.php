<?php

namespace App\Repositories;

use App\Enums\RiskType;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class DashboardRepository.
 */
class DashboardRepository extends BaseRepository
{
    function getCycles() {
      return DB::table('cycles')
      ->select([
         'name AS label',
         'name AS value',
         'cycle_start',
         'cycle_end',
         'months'
      ])
      ->get();
   }
   
   /**
    * get select options for form filter
    */
   function getSelectOptions() {
      $riskTreatmentFors = [
         ['value' => RiskType::IMPACT, 'label' => 'Impact Risk Treatment'],
         ['value' => RiskType::LIKE_LIHOOD, 'label' => 'Likelihood Risk Treatment']
      ];

      $profile = $this->getProfile();

      $departments = DB::table('departments')
      ->select([
         'name AS value',
         'name AS label',
         'id'
      ])
      ->where(function($q) use($profile) {
         if ($profile->Department != 'All departments') {
            $q->where('name', $profile->Department);
         }
      })
      ->orderBy('name')
      ->get();

      $directorates = DB::table('directorates')
      ->select([
         'name AS value',
         'name AS label'
      ])
      ->where(function($q) use($profile) {
         if ($profile->Directorate != 'All directorates') {
            $q->where('name', $profile->Directorate);
         }
      })
      ->orderBy('name')
      ->get();

      $divisions = DB::table('divisions')
      ->select([
         'name AS label',
         'name AS value',
      ])
      ->where(function($q) use($profile) {
         if ($profile->Division != 'All divisions') {
            $q->where('name', $profile->Division);
         }
      })
      ->orderBy('name')
      ->get();

      $riskIds = DB::table('rms_risk_register')
      ->select([
         'Risk_ID AS label',
         'Risk_ID AS value',
      ])
      ->distinct()
      ->get();

      $riskEvents = DB::table('rms_risk_register')
      ->select([
         'RiskEvent AS label',
         'RiskEvent AS value',
      ])
      ->distinct()
      ->get();

      $cycles = $this->getCycles();

      $categories = [
         ['value' => 'Avoid', 'label' => 'Avoid'],
         ['value' => 'Transfer', 'label' => 'Transfer'],
         ['value' => 'Mitigate/Reduce', 'label' => 'Mitigate/Reduce']
      ];

      $statuses = [
         ['value' => 'Cancelled', 'label' => 'Cancelled'],
         ['value' => 'Not Started', 'label' => 'Not Started'],
         ['value' => 'In Progress', 'label' => 'In Progress'],
         ['value' => 'Near Due Date', 'label' => 'Near Due Date'],
         ['value' => 'Overdue', 'label' => 'Overdue']
      ];

      $aggregateFlages = [
         ['value' => 'Not Aggregated', 'label' => 'Not Aggregated'],
         ['value' => 'Directorate Level', 'label' => 'Directorate Level'],
      ];

      $residualRiskScores = [
         ['value' => 'Minor', 'label' => 'Minor'],
         ['value' => 'Medium', 'label' => 'Medium'],
         ['value' => 'Very Significant', 'label' => 'Very Significant'],
         ['value' => 'Significant', 'label' => 'Significant'],
         ['value' => 'No Risk Score', 'label' => 'No Risk Score'],
      ];

      $inherentRiskScores = [
         ['value' => 'Minor', 'label' => 'Minor'],
         ['value' => 'Medium', 'label' => 'Medium'],
         ['value' => 'Very Significant', 'label' => 'Very Significant'],
         ['value' => 'Significant', 'label' => 'Significant'],
         ['value' => 'No Risk Score', 'label' => 'No Risk Score'],
      ];

      return [
         'riskTreatmentFors' => $riskTreatmentFors,
         'departments' => $departments,
         'directorates' => $directorates,
         'categories' => $categories,
         'statuses' => $statuses,
         'divisions' => $divisions,
         'cycles' => $cycles,
         'riskIds' => $riskIds,
         'riskEvents' => $riskEvents,
         'aggregateFlages' => $aggregateFlages,
         'residualRiskScores' => $residualRiskScores,
         'inherentRiskScores' => $inherentRiskScores
      ];
   }
}
