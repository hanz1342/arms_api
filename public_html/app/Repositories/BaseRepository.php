<?php

namespace App\Repositories;

use App\Enums\RiskType;
use Illuminate\Support\Facades\DB;

class BaseRepository {

   protected $model;

   protected $table;

   protected $page = 6;

   protected $limit = 15;

   /**
    * Get profile
    */
   public function getProfile($user = null) {
      $user = $user ? $user : request()->user();
      if ($user) {
         $profile = DB::table('tbl_user')->where('user_id', $user->id)->first();
         return $profile;
      } else {
         return null;
      }
   }

   /**
    * Filter option base on provided condition
   */
   protected function filterOption($option, $query, $overideSearch = false) {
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

      if ( isset($option['fiscalYear']) && $option['fiscalYear'] ) {
         $query->where('FiscalYear', $option['fiscalYear']);
      }

      if ( isset($option['quarter']) && $option['quarter'] ) {
         $query->where('Quarter', $option['quarter']);
      }

      if ( isset($option['department']) && $option['department'] ) {
         $query->where('Department', $option['department']);
      }

      if ( isset($option['directorate']) && $option['directorate'] ) {
         $query->where('Directorate', $option['directorate']);
      }

      if ( isset($option['division']) && $option['division'] ) {
         $query->where('Division', $option['division']);
      }

      if ( isset($option['category']) && $option['category'] ) {
         $query->where('ImpactAddCtrlCategory', $option['category']);
      }

      if ( isset($option['impactStatus']) && $option['impactStatus'] ) {
         $query->where('ImpactStatus', $option['impactStatus']);
      }

      if ( isset($option['riskId']) && $option['riskId'] ) {
         $query->where('Risk_ID', $option['riskId']);
      }

      if ( isset($option['riskEvent']) && $option['riskEvent'] ) {
         $query->where('RiskEvent', $option['riskEvent']);
      }

      if ( isset($option['aggFlag']) && $option['aggFlag'] ) {
         $query->where('AggFlag', $option['aggFlag']);
      }

      if ( isset($option['inherentRiskScoreDes']) && $option['inherentRiskScoreDes'] ) {
         $query->where('InherentRiskScoreDescription', $option['inherentRiskScoreDes']);
      }

      if ( isset($option['residualRiskScoreDes']) && $option['residualRiskScoreDes'] ) {
         $query->where('ResidualRiskScoreDescription', $option['residualRiskScoreDes']);
      }

      if ( isset($option['riskStatus']) && $option['riskStatus'] ) {
         $query->where('RiskStatus', $option['riskStatus']);
      }

      if ( isset($option['riskStatuses']) && count(explode(',', $option['riskStatuses'])) > 0 ) {
         $query->whereIn('RiskStatus', explode(',', $option['riskStatuses']));
      }

      if (!$overideSearch) {
         $query->where(function ($query) use ($option) {
            if ( isset($option['search']) && $option['search'] ) {
               $query->orWhere('Risk_ID', $option['search']);
               $query->orWhere('FiscalYear', $option['search']);
               $query->orWhere('RiskStatus', $option['search']);
               $query->orWhere('RiskEvent', 'like', '%' . $option['search'] . '%');
               $query->orWhere('Department', 'like', '%' . $option['search'] . '%');
               $query->orWhere('Directorate', 'like', '%' . $option['search'] . '%');
               $query->orWhere('Division', 'like', '%' . $option['search'] . '%');
            }
         });
      }

      if ( isset($option['iRiskScore']) ) {
         $query->where(DB::raw('CONCAT(InherentImpactRating, InherentLikelihoodRating)'), $option['iRiskScore']);
      } else if (isset($option['rRiskScore']) && $option['rRiskScore']) {
         $query->where(DB::raw('CONCAT(ResidualImpactRating, ResidualLikelihoodRating)'), $option['rRiskScore']);
      }

      if ( isset($option['rmType']) && $option['rmType'] ) {
         $rmType = $option['rmType'];
         if ($rmType == RiskType::IMPACT) {
            $query->where('ImpactAddCtrlCategory', '<>', "Accept");
         } else if ($rmType == RiskType::LIKE_LIHOOD) {
            $query->where('LikelihoodAddCtrlCategory', '<>', "Accept");
         } else if ($rmType == RiskType::INHERENT) {

         } else if ($rmType == RiskType::RESIDUAL) {

         }
      }

      return $query;
   }

   public function getMany($option = []) {
      $query = DB::table($this->table)
      ->where(function ($query) use ($option) {
         if (isset($option['search']) && $option['search']) {
            $query->where('name', 'like', '%' . $option['search'] . '%');
         }
      });

      if (isset($option['sortColumn'])) {
         $sort = $option['sortType'] == 'ascend' ? 'asc' : 'desc';
         $query->orderBy($option['sortColumn'], $sort);
      } else {
         $query->orderBy('name', 'asc');
      }

      return $query->paginate(request()->page_size ?? $this->limit);
   }

   public function getAllCycles() {
      $query = DB::table($this->table);

      return $query->get();
   }

   public function getById($id) {
      $query = DB::table($this->table);

      return $query->where('id', $id)->first();
   }

   public function create($data) {
      DB::table($this->table)->insert($data);
      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
      DB::table($this->table)->where('id', $id)->update($data);
      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      DB::table($this->table)->where('id', $id)->delete();
      return ['message' => 'SUCCESS'];
   }
}
