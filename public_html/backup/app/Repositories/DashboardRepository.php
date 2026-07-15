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
   /**
    * get select options for form filter
    */
   function getSelectOptions() {
      $riskTreatmentFors = [
         ['value' => RiskType::IMPACT, 'label' => 'Impact Risk Treatment'],
         ['value' => RiskType::LIKE_LIHOOD, 'label' => 'Likelihood Risk Treatment']
      ];

      $departments = DB::table('org_chart')
      ->select([
         'Department AS value',
         'Department AS label'
      ])
      ->distinct()
      ->get();

      $directorates = DB::table('org_chart')
      ->select([
         'Directorate AS value',
         'Directorate AS label'
      ])
      ->distinct()
      ->get();

      $divisions = DB::table('org_chart')
      ->select([
         'Division AS label',
         'Division AS value',
      ])
      ->distinct()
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

      $cycles = [
         ['value' => 'Cycle 1', 'label' => 'Cycle 1'],
         ['value' => 'Cycle 2', 'label' => 'Cycle 2']
      ];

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
