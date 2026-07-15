<?php

namespace App\Repositories;

use App\Enums\Privilege;
use App\Enums\RiskType;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class SettingRepository.
 */
class SettingRepository extends BaseRepository
{
   /**
    * Get risk treatment for
    */
   function getRiskTreatmentFors() {
      return [
         ['value' => RiskType::IMPACT, 'label' => 'Impact Risk Treatment'],
         ['value' => RiskType::LIKE_LIHOOD, 'label' => 'Likelihood Risk Treatment']
      ];
   }

   /**
    * Get departments
    */
   function getDepartments() {
      return DB::table('departments')
      ->select([
         'name AS value',
         'name AS label'
      ])
      ->get();
   }

   /**
    * Get directorates
    */
   function getDirectorates() {
      return DB::table('directorates')
      ->select([
         'name AS value',
         'name AS label'
      ])
      ->get();
   }

   /**
    * Get divisions
    */
   function getDivisions() {
      return DB::table('divisions')
      ->select([
         'name AS label',
         'name AS value',
      ])
      ->get();
   }

   /**
    * Get risk ids
    */
   function getRiskIds() {
      return DB::table('rms_risk_register')
      ->select([
         'Risk_ID AS label',
         'Risk_ID AS value',
      ])
      ->distinct()
      ->get();
   }

   /**
    * Get risk events
    */
   function getRiskEvents() {
      return DB::table('rms_risk_register')
      ->select([
         'RiskEvent AS label',
         'RiskEvent AS value',
      ])
      ->distinct()
      ->get();
   }

   /**
    * Get cycles
    */
   function getCycles() {
      return DB::table('cycles')
      ->select([
         'name AS label',
         'name AS value',
         'months'
      ])
      ->get();
   }

   function getPeriod($cycles = []) {
      $currentYear = Carbon::now()->format('Y');
      $currentMonth = Carbon::now()->format('n');
      $quarter = '';
      foreach($cycles as $cycle) {
         $months = json_decode($cycle->months);
         if (in_array($currentMonth, $months)) {
            $quarter = $cycle->label;
         }
      }
      return [
         'fiscalYear' => $currentYear,
         'quarter' => $quarter
      ];
   }

   /**
    * Get categories
    */
   function getCategories() {
      return [
         ['value' => 'Avoid', 'label' => 'Avoid'],
         ['value' => 'Transfer', 'label' => 'Transfer'],
         ['value' => 'Mitigate/Reduce', 'label' => 'Mitigate/Reduce']
      ];
   }

   /**
    * Get risk status
    */
   function getRiskStatuses() {
      return [
         ['value' => 'Cancelled', 'label' => 'Cancelled'],
         ['value' => 'Not Started', 'label' => 'Not Started'],
         ['value' => 'In Progress', 'label' => 'In Progress'],
         ['value' => 'Near Due Date', 'label' => 'Near Due Date'],
         ['value' => 'Overdue', 'label' => 'Overdue']
      ];
   }

   /**
    * Get categories level1
    */
   function getCategoriesLevel1() {
      $categoriesLevel1 = DB::table('ref_risk_categories')
      ->select([
         'Level1 AS label',
         'Level1 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->get();

      return $categoriesLevel1;
   }

   /**
    * Get categories level2
    */
   function getCategoriesLevel2($level1) {
      $categoriesLevel2 = DB::table('ref_risk_categories')
      ->select([
         'Level2 AS label',
         'Level2 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->where('Level1', $level1)
      ->get();

      return $categoriesLevel2;
   }

   /**
    * Get categories level3
    */
    function getCategoriesLevel3($level2) {
      $categoriesLevel3 = DB::table('ref_risk_categories')
      ->select([
         'Level3 AS label',
         'Level3 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->where('Level2', $level2)
      ->get();

      return $categoriesLevel3;
    }

   /**
    * Get risk categories
    */
    function getRiskCategories() {
      $categoriesLevel1 = DB::table('ref_risk_categories')
      ->select([
         'Level1 AS label',
         'Level1 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->get();

      $categoriesLevel2 = DB::table('ref_risk_categories')
      ->select([
         'Level2 AS label',
         'Level2 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->get();

      $categoriesLevel3 = DB::table('ref_risk_categories')
      ->select([
         'Level3 AS label',
         'Level3 AS value'
      ])
      ->distinct()
      ->where('Enabled', 'Yes')
      ->get();

      $result = [
         'categoriesLevel1' => $categoriesLevel1,
         'categoriesLevel2' => $categoriesLevel2,
         'categoriesLevel3' => $categoriesLevel3,
     ];

      return $result;
   }

   /**
    * Get risk cause categories
    */
   function getRiskCauseCategories() {
      return [
         ['label' => 'External', 'value' => 'External'],
         ['label' => 'People', 'value' => 'People'],
         ['label' => 'Process', 'value' => 'Process'],
         ['label' => 'Tools', 'value' => 'Tools'],
      ];
   }

   /**
    * Get aggregate flages
    */
   function getAggregateFlages() {
      return [
         ['value' => 'Not Aggregated', 'label' => 'Not Aggregated'],
         ['value' => 'Directorate Level', 'label' => 'Directorate Level'],
      ];
   }

   /**
    * Get residual risk scores
    */
   function getResidualRiskScores() {
      return [
         ['value' => 'Minor', 'label' => 'Minor'],
         ['value' => 'Medium', 'label' => 'Medium'],
         ['value' => 'Very Significant', 'label' => 'Very Significant'],
         ['value' => 'Significant', 'label' => 'Significant'],
         ['value' => 'No Risk Score', 'label' => 'No Risk Score'],
      ];
   }

   /**
    * Get inherent risk scores
    */
   function getInherentRiskScores() {
      return [
         ['value' => 'Minor', 'label' => 'Minor'],
         ['value' => 'Medium', 'label' => 'Medium'],
         ['value' => 'Very Significant', 'label' => 'Very Significant'],
         ['value' => 'Significant', 'label' => 'Significant'],
         ['value' => 'No Risk Score', 'label' => 'No Risk Score'],
      ];
   }

   /**
    * Get impact risk categories
    */
   function getImpactCategories() {
      return DB::table('impact_categories')
      ->select([
         'name AS label',
         'name AS value'
      ])
      ->where('status', 1)
      ->orderBy('name')
      ->get();
   }

   /**
    * Get likelihood categories
    */
   function getLikelihoodCategories() {
      return [
         ['label' => 'Probability', 'value' => 'Probability'],
         ['label' => 'Percentage of Occurrence', 'value' => 'Percentage of Occurrence'],
         ['label' => 'Frequency', 'value' => 'Frequency'],
      ];
   }

   /**
    * Get Inherent Impact Rating
    */
   function getInherentImpactRating() {
      return [
         ['label' => '1 - Very Low', 'value' => 1],
         ['label' => '2 - Low', 'value' => 2],
         ['label' => '3 - Moderate', 'value' => 3],
         ['label' => '4 - High', 'value' => 4],
         ['label' => '5 - Very High', 'value' => 5],
      ];
   }

   /**
    * Get Inherent Likelihood Rating
    */
   function getInherentLikelihoodRating() {
      return [
         ['label' => '1 - Almost Never', 'value' => 1],
         ['label' => '2 - Seldom', 'value' => 2],
         ['label' => '3 - Sometimes', 'value' => 3],
         ['label' => '4 - Often', 'value' => 4],
         ['label' => '5 - Almost Always', 'value' => 5]
      ];
   }

   /**
    * Get existing risk treamtment categories
    */
   function getExistingRiskTreatmentCategory() {
      return [
         ['label' => 'Accept', 'value' => 'Accept'],
         ['label' => 'Avoid', 'value' => 'Avoid'],
         ['label' => 'Mitigate/Reduce', 'value' => 'Mitigate/Reduce'],
         ['label' => 'Transfer', 'value' => 'Transfer'],
      ];
   }

   /**
    * Get risk treatment focal point
    */
   function getRiskTreatmentFocalPoint() {
      return DB::table('org_chart')
      ->select([
         'Division AS label',
         'Division AS value'
      ])
      ->distinct()
      ->get();
   }

   /**
    * Get risk treatment status
    */
   function getRiskTreatmentStatus() {
      return [
         ['label' => 'Not Started', 'value' => 'Not Started'],
         ['label' => 'In progress', 'value' => 'In progress'],
         ['label' => 'Done', 'value' => 'Done'],
         ['label' => 'Cancelled', 'value' => 'Cancelled'],
         ['label' => 'Overdue', 'value' => 'Overdue'],
      ];
   }

   /**
    * Get residual imptact rating
    */
   function getResidualImpactRating() {
      return [
         ['label' => '1 - Very Low', 'value' => 1],
         ['label' => '2 - Low', 'value' => 2],
         ['label' => '3 - Moderate', 'value' => 3],
         ['label' => '4 - High', 'value' => 4],
         ['label' => '5 - Very High', 'value' => 5],
      ];
   }

   /**
    * Get residual likelihood rating
    */
    function getResidualLikelihoodRating() {
      return [
         ['label' => '1 - Almost Never', 'value' => 1],
         ['label' => '2 - Seldom', 'value' => 2],
         ['label' => '3 - Sometimes', 'value' => 3],
         ['label' => '4 - Often', 'value' => 4],
         ['label' => '5 - Almost Always', 'value' => 5],
      ];
   }

   /**
    * Get user types
    */
   function getUserTypes() {
      return DB::table('roles')
      ->select([
         'name AS label',
         'id AS value',
         'status'
      ])
      ->orderBy('sort')
      ->get();
   }

   /**
    * Get privileges
    */
   function getPrivileges() {
      return [
            [
               'label' => 'Dashboard',
               'key' => 'DASHBOARD',
               'privileges' => [
                  [
                     'label' => 'View Dashboard',
                     'value' => Privilege::DASHBOARD_VIEW
                  ],
                  [
                     'label' => 'Risk Summary',
                     'value' => Privilege::DASHBOARD_RISK_SUMMARY
                  ],
                  [
                     'label' => 'Risk Count',
                     'value' => Privilege::DASHBOARD_RISK_COUNT
                  ],
                  [
                     'label' => 'Impact Risk',
                     'value' => Privilege::DASHBOARD_IMPACT_RISK
                  ]
               ]
            ],
            [
               'label' => 'Risk Matrix',
               'key' => 'RISK_MATRIX',
               'privileges' => [
                  [
                     'label' => 'View Risk Matrix',
                     'value' => Privilege::RISK_MATRIX_VIEW
                  ]
               ]
            ],
            [
               'label' => 'Risk Detail',
               'key' => 'RISK_DETAIL',
               'privileges' => [
                  [
                     'label' => 'View Risk Detail',
                     'value' => Privilege::RISK_DETAIL_VIEW
                  ],
                  [
                     'label' => 'Export To Excel',
                     'value' => Privilege::RISK_DETAIL_EXPORT
                  ]
               ]
            ],
            [
               'label' => 'Risk Management',
               'key' => 'RISK',
               'privileges' => [
                  [
                     'label' => 'Create New',
                     'value' => Privilege::RISK_CREATE_NEW
                  ],
                  [
                     'label' => 'Update Risk',
                     'value' => Privilege::RISK_UPDATE
                  ],
                  [
                     'label' => 'Cancel Risk',
                     'value' => Privilege::RISK_CANCEL_RISK
                  ],
                  [
                     'label' => 'Import Risk',
                     'value' => Privilege::RISK_IMPORT
                  ],
                  [
                     'label' => 'Save Draft',
                     'value' => Privilege::RISK_SAVE_DRAFT
                  ],
                  [
                     'label' => 'Cancel Draft',
                     'value' => Privilege::RISK_CANCEL_DRAFT
                  ]
               ]
            ],
            [
               'label' => 'Risk Category',
               'key' => 'RISK_CATEGORY',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::RISK_CATEGORY_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::RISK_CATEGORY_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::RISK_CATEGORY_EDIT
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::RISK_CATEGORY_DELETE
                  ]
               ]
            ],
            [
               'label' => 'Cancelled Risk',
               'key' => 'CANCELLED_RISK',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::CANCELLED_RISK_VIEW
                  ],
                  [
                     'label' => 'Update',
                     'value' => Privilege::CANCELLED_RISK_UPDATE
                  ],
               ]
            ],
            [
               'label' => 'Employee Management',
               'key' => 'EMPLOYEE',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::EMPLOYEE_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::EMPLOYEE_CREATE
                  ],
                  [
                     'label' => 'Update',
                     'value' => Privilege::EMPLOYEE_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::EMPLOYEE_DELETE
                  ],
                  [
                     'label' => 'Reset Password',
                     'value' => Privilege::EMPLOYEE_RESET_PASSWORD
                  ]
               ]
            ],
            [
               'label' => 'Impact Category',
               'key' => 'IMPACT_CATEGORY',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::IMPACT_CATEGORY_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::IMPACT_CATEGORY_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::IMPACT_CATEGORY_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::IMPACT_CATEGORY_DELETE
                  ]
               ]
            ],
            [
               'label' => 'Department',
               'key' => 'DEPARTMENT',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::DEPARTMENT_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::DEPARTMENT_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::DEPARTMENT_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::DEPARTMENT_DELETE
                  ]
               ]
            ],
            [
               'label' => 'Directorate',
               'key' => 'DIRECTORATE',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::DIRECTORATE_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::DIRECTORATE_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::DIRECTORATE_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::DIRECTORATE_DELETE
                  ]
               ]
            ],
            [
               'label' => 'Division',
               'key' => 'DIVISION',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::DIVISION_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::DIVISION_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::DIVISION_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::DIVISION_DELETE
                  ]
               ]
            ],
            [
               'label' => 'Role',
               'key' => 'ROLE',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::ROLE_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::ROLE_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::ROLE_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::ROLE_DELETE
                  ]
               ]
            ],

            [
               'label' => 'Quarter',
               'key' => 'quarter',
               'privileges' => [
                  [
                     'label' => 'View',
                     'value' => Privilege::QUARTER_VIEW
                  ],
                  [
                     'label' => 'Create New',
                     'value' => Privilege::QUARTER_CREATE
                  ],
                  [
                     'label' => 'Edit',
                     'value' => Privilege::QUARTER_UPDATE
                  ],
                  [
                     'label' => 'Delete',
                     'value' => Privilege::QUARTER_DELETE
                  ]
               ]
            ],
      ];
   }

   /**
    * get select employee options for form filter
    */
   function getEmployeeSelectOptions() {
      $riskTreatmentFors = $this->getRiskTreatmentFors();

      $departments = $this->getDepartments();

      $directorates = $this->getDirectorates();

      $divisions = $this->getDivisions();

      $riskIds = $this->getRiskIds();

      $riskEvents = $this->getRiskEvents();

      $cycles = $this->getCycles();

      $categories = $this->getCategories();

      $statuses = $this->getRiskStatuses();

      $aggregateFlages = $this->getAggregateFlages();

      $userTypes = $this->getUserTypes();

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
         'userTypes' => $userTypes
      ];
   }

   /**
    * get select role options for form
    */
   function getRoleSelectOptions() {
      $redirectablePages = [
         ['label' => 'Dashboard', 'value' => '/dashboard'],
         ['label' => 'Risk Matrix', 'value' => '/riskmatrix'],
         ['label' => 'Risk Details', 'value' => '/risk_details'],
         ['label' => 'Risk Entry Form', 'value' => '/risks/create'],
         ['label' => 'Risk Update Entry Form', 'value' => '/risks/edit']
      ];

      return [
         'redirectablePages' => $redirectablePages,
         'privilegeModules' => $this->getPrivileges(),
         'departments' => $this->getDepartments(),
         'directorates' => $this->getDirectorates(),
         'divisions' => $this->getDivisions(),
      ];
   }

   /**
    * get select risk details options for form entry
    */
    function getRiskDetailSelectOptions() {
      $riskTreatmentFors = $this->getRiskTreatmentFors();

      $departments = $this->getDepartments();

      $directorates = $this->getDirectorates();

      $divisions = $this->getDivisions();

      $riskIds = $this->getRiskIds();

      $riskEvents = $this->getRiskEvents();

      $cycles = $this->getCycles();

      $categories = $this->getCategories();

      $statuses = $this->getRiskStatuses();

      $aggregateFlages = $this->getAggregateFlages();

      $riskCategories = $this->getRiskCategories();

      return [
         'riskTreatmentFors' => $riskTreatmentFors,
         'departments' => $departments,
         'directorates' => $directorates,
         'categories' => $categories,
         'riskCauseCategories' => $this->getRiskCauseCategories(),
         'categoriesLevel1' => $riskCategories['categoriesLevel1'],
         'categoriesLevel2' => $riskCategories['categoriesLevel2'],
         'categoriesLevel3' => $riskCategories['categoriesLevel3'],
         'statuses' => $statuses,
         'divisions' => $divisions,
         'cycles' => $cycles,
         'riskIds' => $riskIds,
         'riskEvents' => $riskEvents,
         'aggregateFlages' => $aggregateFlages,
         'period' => $this->getPeriod($cycles)
      ];
   }

   /**
    * get select risk options for form entry
    */
   function getRiskSelectOptions() {
      $riskTreatmentFors = $this->getRiskTreatmentFors();

      $departments = $this->getDepartments();

      $directorates = $this->getDirectorates();

      $divisions = $this->getDivisions();

      $cycles = $this->getCycles();

      $categories = $this->getCategories();

      $statuses = $this->getRiskStatuses();

      $riskCategories = $this->getRiskCategories();

      return [
         'riskTreatmentFors' => $riskTreatmentFors,
         'departments' => $departments,
         'directorates' => $directorates,
         'categories' => $categories,
         'riskCauseCategories' => $this->getRiskCauseCategories(),
         'categoriesLevel1' => $riskCategories['categoriesLevel1'],
         'categoriesLevel2' => [],
         'categoriesLevel3' => [],
         // 'categoriesLevel2' => $riskCategories['categoriesLevel2'],
         // 'categoriesLevel3' => $riskCategories['categoriesLevel3'],
         'impactCategories' => $this->getImpactCategories(),
         'inherentImpactRatings' => $this->getInherentImpactRating(),
         'inherentLikelihoodRatings' => $this->getInherentLikelihoodRating(),
         'existingRiskTreatmentCategories' => $this->getExistingRiskTreatmentCategory(),
         'riskTreatmentFocalPoints' => $this->getRiskTreatmentFocalPoint(),
         'likelihoodCategories' => $this->getLikelihoodCategories(),
         'riskTreatmentStatuses' => $this->getRiskTreatmentStatus(),
         'residualImpactRatings' => $this->getResidualImpactRating(),
         'residualLikelihoodRatings' => $this->getResidualLikelihoodRating(),
         'statuses' => $statuses,
         'divisions' => $divisions,
         'period' => $this->getPeriod($cycles)
      ];
   }
}
