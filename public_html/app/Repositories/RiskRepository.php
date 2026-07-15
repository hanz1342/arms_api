<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Repositories\SettingRepository;
use App\Enums\RiskType;
use App\Models\RiskAddTreatment;
use App\Models\RiskCause;
use App\Models\RiskInherent;
use App\Models\RiskRegister;
use App\Models\RiskTreatmentLikelihood;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class RiskRepository.
 */
class RiskRepository extends BaseRepository
{
   private SettingRepository $settingRepository;

   function __construct(SettingRepository $settingRepository)
   {
      $this->settingRepository = $settingRepository;
   }

   /**
    * userId
    */
   private function generateRiskId($userId = null) {
      $rpl ='RSK_'.$userId.'_';
      $result = DB::select("SELECT MAX(CONVERT(REPLACE(Risk_ID, ?, ''), DECIMAL)) AS maxRiskId FROM rms_risk_register WHERE EnteredBy = ?", [$rpl, $userId]);
      if (!empty($result) && isset($result[0]->maxRiskId)) {
         $maxRiskId = $result[0]->maxRiskId + 1;
         $maxRiskId = $rpl . $maxRiskId;
     } else {
         $maxRiskId = 'RSK_'.$userId.'_1';
     }

     return $maxRiskId;
   }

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
    * Get risk repository by risk treatment type
    */
   public function getRiskRepository($rmType) {
      return $rmType == RiskType::LIKE_LIHOOD ? 'likeLihoodRiskRepository' : 'impactRiskRepository';
   }

   /**
    * Get risks
    */
   function getMany($option = []) {
      $query = DB::table('rms_risk_register')
      ->select([
         'Risk_ID AS riskId',
         'Reference_ID AS referenceId',
         'FiscalYear AS fiscalYear',
         'Quarter AS quarter',
         'Department AS department',
         'Directorate AS directorate',
         'Division AS division',
         'Objectives AS objectives',
         'RiskEvent AS riskEvent',
         'InherentRiskScore AS inherentRiskScore',
         'InherentRiskScoreDescription AS inherentRiskScoreDescription',
         'ResidualRiskScore AS residualRiskScore',
         'ResidualRiskScoreDescription AS residualRiskScoreDescription',
         'RiskStatus AS riskStatus'
      ]);
      
      $query = $this->filterOption($option, $query);

      if (isset($option['sortColumn'])) {
         $sort = $option['sortType'] == 'ascend' ? 'asc' : 'desc';
         $query->orderBy($option['sortColumn'], $sort);
      } else {
         $query->orderByDesc('EnteredDate');
      }
      
      return $query->paginate(request()->page_size ?? 15);
   }

   /**
    * Create new or update risk
    */
   function createOrUpdate($data, $user, $id = null) {
      DB::beginTransaction();
   
      try {
         $data = (object)$data;

         // Prevent user from edit risk record that's not in current period
         if ($id && $this->settingRepository->getIsQuarterExpired($data->fiscalYear, $data->quarter)) {
            return ['error' => 'PERIOD.EXPIRED'];
         }

         $department = DB::table('departments')->where('name', $data->department)->first();

         if ($data->riskStatus == 'CancelDraft' && $id) {
            $this->cancelDraft($id);
         } else {
            $riskRegister = $id ? RiskRegister::find($id) : new RiskRegister();
            // $riskRegister->Risk_ID = $id ?? (string) Uuid::uuid4();
            $Risk_ID = $id ?? (string) $this->generateRiskId($this->getProfile($user)->EmployeeID);
            $riskRegister->Risk_ID = $Risk_ID;
            $riskRegister->FiscalYear = $data->fiscalYear;
            $riskRegister->Quarter = $data->quarter;
            $riskRegister->Department = $data->department ?? '-';
            $riskRegister->DepartmentId = $department ? $department->id : null;
            $riskRegister->Directorate = $data->directorate ?? '-';
            $riskRegister->Division = $data->division ?? '-';
            $riskRegister->Objectives = $data->objectives ?? '-';
            $riskRegister->RiskEvent = $data->riskEvent ?? '-';
            $riskRegister->RiskCategoryL1 = $data->riskCategoryL1 ?? '-';
            $riskRegister->RiskCategoryL2 = $data->riskCategoryL2 ?? '-';
            $riskRegister->RiskCategoryL3 = $data->riskCategoryL3 ?? '-';
            if ($data->maxInherentRating) {
               $riskRegister->InherentImpactRating = $data->maxInherentRating;
            } else {
               $riskRegister->InherentImpactRating = 0;
            }
            $riskRegister->InherentLikelihoodCategory = $data->inherentLikelihoodCategory ?? '-';
            $riskRegister->InherentLikelihoodRating = $data->inherentLikelihoodRating ?? 0;
            $riskRegister->InherentLikelihoodJustification = $data->inherentLikelihoodJustification ?? '-';
            $riskRegister->InherentLikelihoodExisitingCtrlCat = $data->inherentLikelihoodExisitingCtrlCat ?? '-';
            $riskRegister->InherentLikelihoodExisitingCtrlInfo = $data->inherentLikelihoodExisitingCtrlInfo ?? '-';
            $riskRegister->InherentLikelihoodPIC = $data->inherentLikelihoodPIC ?? '-';

            // Residual Risk Assessment
            $riskRegister->ResidualImpactRating = $data->residualImpactRating ?? 0;
            $riskRegister->InherentRiskScoreDescription = $data->inherentRiskScoreDescription ?? '-';
            $riskRegister->InherentRiskScore = $data->inherentRiskScore ?? 0;
            $riskRegister->ResidualLikelihoodRating = $data->residualLikelihoodRating ?? 0;
            $riskRegister->ResidualRiskScoreDescription = $data->residualRiskScoreDescription ?? '-';
            $riskRegister->ResidualRiskScore = $data->residualRiskScore ?? 0;
            
            if (!$id) {
               $riskRegister->EnteredBy = $this->getProfile()->EmployeeID;
               $riskRegister->EnteredDate = Carbon::now()->format('Y-m-d H:i:s');
            }
            
            if (isset($data->aggFlag) && $data->aggFlag) {
               if($data->aggFlag == 'Department Level') {
                  $aggPriority ='Yes';
                  $dptPriority ='Yes';
                  $ascPriority ='Not Assessed';
               } else if($data->aggFlag == 'ASEC Wide') {
                  $aggPriority = 'Yes';
                  $dptPriority = 'Yes';
                  $ascPriority = 'Yes';
               } else if($data->aggFlag === 'Directorate Level') {
                  $aggPriority = 'Yes';
                  $dptPriority = 'Not Assessed';
                  $ascPriority = 'Not Assessed';
               }
            } else if (isset($data->department)) {
               if ($data->department == 'Office of Secretary-General' || $data->division == 'Programme Cooperation and Project Management (PCPM) Division') {
                  $aggFlag ='Department Level';
                  $aggPriority = 'Not Assessed';
                  $dptPriority ='Not Assessed';
                  $ascPriority ='Not Assessed';
               } else {
                  $aggFlag = 'Not Aggregated';
                  $aggPriority = 'Not Assessed';
                  $dptPriority = 'Not Assessed';
                  $ascPriority = 'Not Assessed';
               }
            }

            $riskRegister->AggFlag = $aggFlag ?? '-';

            $riskRegister->AggPriority = $aggPriority ?? '-';
            $riskRegister->DptPriority = $dptPriority ?? '-';
            $riskRegister->AscPriority = $ascPriority ?? '-';
            $riskRegister->RiskStatus = $data->riskStatus ?? 'Active';
            $riskRegister->save();
            
            // Risk causes
            if ($data->riskCauses) {
               foreach($data->riskCauses as $riskCause) {
                  $riskCause = (object)$riskCause;

                  if (isset($riskCause->status) && $riskCause->status == 'ARCHIVE') {
                     RiskCause::destroy($riskCause->id);
                  } else {
                     $newRiskCause = new RiskCause();

                     if (isset($riskCause->id) && $riskCause->id > 0) {
                        $newRiskCause = RiskCause::find($riskCause->id);
                        
                        if (!$newRiskCause) {
                           $newRiskCause = new RiskCause();
                        }
                     }

                     $newRiskCause->Risk_ID = $Risk_ID;
                     $newRiskCause->RiskCategory = $riskCause->category;
                     $newRiskCause->RiskCause = $riskCause->cause;
                     $newRiskCause->save();
                  }
               }
            }

            // Impact inherent risks
            if ($data->impactInherentRisks) {
               foreach($data->impactInherentRisks as $impactInherentRisk) {
                  $impactInherentRisk = (object)$impactInherentRisk;
                  
                  if (isset($impactInherentRisk->status) && $impactInherentRisk->status == 'ARCHIVE') {
                     RiskInherent::destroy($impactInherentRisk->id);
                  } else {
                     $newImpactInherentRisk = new RiskInherent();

                     if (isset($impactInherentRisk->id) && $impactInherentRisk->id > 0) {
                        $newImpactInherentRisk = RiskInherent::find($impactInherentRisk->id);
                        if (!$newImpactInherentRisk) {
                           $newImpactInherentRisk = new RiskInherent();
                        }
                     }

                     $newImpactInherentRisk->Risk_ID = $Risk_ID;
                     $newImpactInherentRisk->InherentImpactCategory = $impactInherentRisk->inherentImpactCategory ?? '-';
                     $newImpactInherentRisk->InherentImpactRating = $impactInherentRisk->inherentImpactRating ?? 0;
                     $newImpactInherentRisk->InherentImpactJustification = $impactInherentRisk->inherentImpactJustification ?? '-';
                     $newImpactInherentRisk->InherentExistingCtrlCategory = $impactInherentRisk->inherentExistingCtrlCategory ?? '-';
                     $newImpactInherentRisk->InherentExistingCtrlInfo = $impactInherentRisk->impactExistingRiskTreatment ?? '-';
                     $newImpactInherentRisk->InherentPersonInCharge = $impactInherentRisk->impactRiskTreatmentFocalPoint ?? 0;
                     $newImpactInherentRisk->save();
                  }
               }
            }

            // Risk Treatment Impacts
            if ($data->riskAddTreatments) {
               foreach($data->riskAddTreatments as $riskAddTreatment) {
                  $riskAddTreatment = (object)$riskAddTreatment;

                  if (isset($riskAddTreatment->status) && $riskAddTreatment->status == 'ARCHIVE') {
                     RiskAddTreatment::destroy($riskAddTreatment->id);
                  } else {
                     $newRiskAddTreatment = new RiskAddTreatment();

                     if (isset($riskAddTreatment->id) && $riskAddTreatment->id > 0) {
                        $newRiskAddTreatment = RiskAddTreatment::find($riskAddTreatment->id);
                        
                        if (!$newRiskAddTreatment) {
                           $newRiskAddTreatment = new RiskAddTreatment();
                        }
                     }

                     $newRiskAddTreatment->Risk_ID = $Risk_ID;
                     $newRiskAddTreatment->ImpactAddCtrlCategory = $riskAddTreatment->impactAddCtrlCategory ?? '-';
                     $newRiskAddTreatment->ImpactAddCtrlDescription = $riskAddTreatment->impactAddCtrlDescription ?? '-';
                     $newRiskAddTreatment->ImpactPIC = $riskAddTreatment->impactPIC ?? '-';
                     $newRiskAddTreatment->ImpactDueDate = $riskAddTreatment->impactDueDate ?? null;
                     $newRiskAddTreatment->ImpactCost = $riskAddTreatment->impactCost ?? 0;
                     $newRiskAddTreatment->ImpactStatus = $riskAddTreatment->impactStatus ?? '-';
                     $newRiskAddTreatment->ImpactRemarks = $riskAddTreatment->impactRemarks ?? '-';
                     $newRiskAddTreatment->save();
                  }
               }
            }

            // Risk Treatment Likelihoods
            if ($data->riskTreatmentLikelihoods) {
               foreach($data->riskTreatmentLikelihoods as $riskTreatmentLikelihood) {
                  $riskTreatmentLikelihood = (object)$riskTreatmentLikelihood;

                  if (isset($riskTreatmentLikelihood->status) && $riskTreatmentLikelihood->status == 'ARCHIVE') {
                     RiskTreatmentLikelihood::destroy($riskTreatmentLikelihood->id);
                  } else {
                     $newRiskTreatmentLikelihood = new RiskTreatmentLikelihood();

                     if (isset($riskTreatmentLikelihood->id) && $riskTreatmentLikelihood->id > 0) {
                        $newRiskTreatmentLikelihood = RiskTreatmentLikelihood::find($riskTreatmentLikelihood->id);

                        if (!$newRiskTreatmentLikelihood) {
                           $newRiskTreatmentLikelihood = new RiskTreatmentLikelihood();
                        }
                     }

                     $newRiskTreatmentLikelihood->Risk_ID = $Risk_ID;
                     $newRiskTreatmentLikelihood->LikelihoodAddCtrlCategory = $riskTreatmentLikelihood->likelihoodAddCtrlCategory ?? '-';
                     $newRiskTreatmentLikelihood->LikelihoodAddCtrlDescription = $riskTreatmentLikelihood->likelihoodAddCtrlDescription ?? '-';
                     $newRiskTreatmentLikelihood->LikelihoodPIC = $riskTreatmentLikelihood->likelihoodPIC ?? '-';
                     $newRiskTreatmentLikelihood->LikelihoodDueDate = $riskTreatmentLikelihood->likelihoodDueDate ?? null;
                     $newRiskTreatmentLikelihood->LikelihoodCost = $riskTreatmentLikelihood->likelihoodCost ?? 0;
                     $newRiskTreatmentLikelihood->LikelihoodStatus = $riskTreatmentLikelihood->likelihoodStatus ?? '-';
                     $newRiskTreatmentLikelihood->LikelihoodRemarks = $riskTreatmentLikelihood->likelihoodRemarks ?? '-';
                     $newRiskTreatmentLikelihood->save();
                  }
               }
            }
         }
      
         DB::commit();

         return ['message' => 'SUCCESS', 'id' => $Risk_ID];
      } catch (\Exception $e) {
         // Rollback the transaction in case of an error
         DB::rollback();

         $errorMessage = $e->getMessage();
         $errorLine = $e->getLine();
         $errorFile = $e->getFile();

         // Handle the exception or log the information
         // For example, you can log the error message, line number, and file name
         Log::error("Error in file $errorFile on line $errorLine: $errorMessage");

         return response()->json(['error' => "Error in file $errorFile on line $errorLine: $errorMessage"], 500);
      }
   }

   /**
    * $riskId
    */
   function cancelDraft($riskId) {
      DB::table('rms_risk_register')->where('Risk_ID', $riskId)->delete();
      DB::table('rms_risk_cause')->where('Risk_ID', $riskId)->delete();
      DB::table('rms_risk_inherent')->where('Risk_ID', $riskId)->delete();
      DB::table('rms_risk_add_treatment')->where('Risk_ID', $riskId)->delete();
      DB::table('rms_add_risk_treatment_likelihood')->where('Risk_ID', $riskId)->delete();
   }

   /**
    * $riskId
    */
   function markRiskAsCancelled($riskId) {
      DB::table('rms_risk_register')->where('Risk_ID', $riskId)->update(['RiskStatus' => 'Cancelled']);
      return ['message' => 'SUCCESS'];
   }

   /**
    * $riskId
    */
    function markRiskAsActive($riskId) {
      DB::table('rms_risk_register')->where('Risk_ID', $riskId)->update(['RiskStatus' => 'Active']);
      return ['message' => 'SUCCESS'];
   }

   /**
    * Get risk by id
    */
    function getRiskById($id, $isSearchDraft = false) {
      $result = DB::table('rms_risk_register')
      ->select([
         'Risk_ID AS riskId',
         'FiscalYear AS fiscalYear',
         'Quarter AS quarter',
         'Department AS department',
         'Directorate AS directorate',
         'Division AS division',
         'Objectives AS objectives',
         'RiskCategoryL1 AS riskCategoryL1',
         'RiskCategoryL2 AS riskCategoryL2',
         'RiskCategoryL3 AS riskCategoryL3',
         'RiskEvent AS riskEvent',
         'InherentImpactRating AS inherentImpactRating',
         'InherentLikelihoodCategory AS inherentLikelihoodCategory',
         'InherentLikelihoodRating AS inherentLikelihoodRating',
         'InherentLikelihoodJustification AS inherentLikelihoodJustification',
         'InherentLikelihoodExisitingCtrlCat AS inherentLikelihoodExisitingCtrlCat',
         'InherentLikelihoodExisitingCtrlInfo AS inherentLikelihoodExisitingCtrlInfo',
         'InherentLikelihoodPIC AS inherentLikelihoodPIC',
         'InherentRiskScore AS inherentRiskScore',
         'InherentRiskScoreDescription AS inherentRiskScoreDescription',
         'ResidualImpactRating AS residualImpactRating',
         'ResidualLikelihoodRating AS residualLikelihoodRating',
         'ResidualRiskScore AS residualRiskScore',
         'ResidualRiskScoreDescription AS residualRiskScoreDescription',
         'RiskStatus AS riskStatus'
      ])
      ->where('Risk_ID', $id)
      ->where(function($query) use($isSearchDraft) {
         if ($isSearchDraft) {
            $query->where('RiskStatus', 'Draft');

            // View limitation
            $profile = $this->getProfile();
            if ($profile) {
               $departments = [];
               $directorates = [];
               $divisions = [];

               $roleIds = $profile->roleIds;
               if ($roleIds) {
                  $roles = DB::table('roles')->whereIn('id', json_decode($roleIds))->get();
                  if (count($roles) > 0) {

                     // Define view limitation base roles
                     foreach($roles as $role) {
                        $accessableMetadata = json_decode($role->accessable_metadata);
                        if (isset($accessableMetadata->departments)) {
                           $departments = array_merge($departments, $accessableMetadata->departments);
                        }

                        if (isset($accessableMetadata->directorates)) {
                           $directorates = array_merge($directorates, $accessableMetadata->directorates);
                        }

                        if (isset($accessableMetadata->divisions)) {
                           $divisions = array_merge($divisions, $accessableMetadata->divisions);
                        }
                     }
                  }
               }

               // Define view limitation base user
               if ($profile->Department == 'All departments') {
                  $departments = [];
               } else {
                  array_push($departments, $profile->Department);
               }

               if ($profile->Directorate == 'All directorates') {
                  $directorates = [];
               } else {
                  array_push($directorates, $profile->Directorate);
               }

               if ($profile->Division == 'All divisions') {
                  $divisions = [];
               } else {
                  array_push($divisions, $profile->Division);
               }

               if (count($departments) > 0) {
                  $query->whereIn('Department', $departments);
               }

               if (count($directorates) > 0) {
                  $query->whereIn('Directorate', $directorates);
               }

               if (count($divisions) > 0) {
                  $query->whereIn('Division', $divisions);
               }
            }
         }
      })
      ->first();

      if ($result) {
         $result->riskCauses = DB::table('rms_risk_cause')
         ->select([
            'RC_ID AS id',
            'RiskCategory AS category',
            'RiskCause AS cause',
            DB::raw('"Active" AS status'),
         ])
         ->where('Risk_ID', $id)
         ->get();
      }

      if ($result) {
         $result->impactInherentRisks = DB::table('rms_risk_inherent')
         ->select([
            'RI_ID AS id',
            'InherentImpactCategory AS inherentImpactCategory',
            'InherentImpactRating AS inherentImpactRating',
            'InherentImpactJustification AS inherentImpactJustification',
            'InherentExistingCtrlCategory AS inherentExistingCtrlCategory',
            'InherentExistingCtrlInfo AS inherentExistingCtrlInfo',
            'InherentPersonInCharge AS inherentPersonInCharge',
            DB::raw('"Active" AS status'),
         ])
         ->where('Risk_ID', $id)
         ->get();  
      }
      
      if ($result) {
         $result->likelihoodInherentRisks = [
            [
               'inherentLikelihoodCategory' => $result->inherentLikelihoodCategory,
               'inherentLikelihoodRating' => $result->inherentLikelihoodRating,
               'inherentLikelihoodJustification' => $result->inherentLikelihoodJustification,
               'inherentLikelihoodExisitingCtrlCat' => $result->inherentLikelihoodExisitingCtrlCat,
               'inherentLikelihoodExisitingCtrlInfo' => $result->inherentLikelihoodExisitingCtrlInfo,
               'inherentLikelihoodPIC' => $result->inherentLikelihoodPIC
            ]
         ];
      }

      if ($result) {
         $result->impactRiskTreatments = DB::table('rms_risk_add_treatment')
         ->select([
            'RAT_ID AS id',
            'ImpactAddCtrlCategory AS impactAddCtrlCategory',
            'ImpactAddCtrlDescription AS impactAddCtrlDescription',
            'ImpactPIC AS impactPIC',
            "ImpactRemarks AS impactRemarks",
            DB::raw('DATE_FORMAT(ImpactDueDate, "%d-%m-%Y") AS impactDueDate'),
            'ImpactCost AS impactCost',
            'ImpactStatus AS impactStatus',
            DB::raw('"Active" AS status'),
         ])
         ->where('Risk_ID', $id)->get();
      }

      if ($result) {
         $result->likelihoodRiskTreatments = DB::table('rms_add_risk_treatment_likelihood')
         ->select([
            'RAT_ID AS id',
            'LikelihoodAddCtrlCategory AS likelihoodAddCtrlCategory',
            'LikelihoodAddCtrlDescription AS likelihoodAddCtrlDescription',
            'LikelihoodPIC AS likelihoodPIC',
            DB::raw('DATE_FORMAT(LikelihoodDueDate, "%d-%m-%Y") AS likelihoodDueDate'),
            'LikelihoodCost AS likelihoodCost',
            'LikelihoodRemarks AS likelihoodRemarks',
            'LikelihoodStatus AS likelihoodStatus',
            DB::raw('"Active" AS status'),
         ])
         ->where('Risk_ID', $id)
         ->get();
      }

      return $result;
   }

}
