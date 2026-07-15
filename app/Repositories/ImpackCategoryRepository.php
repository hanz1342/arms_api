<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class ImpackCategoryRepository.
 */
class ImpackCategoryRepository extends BaseRepository
{
   protected $table = 'impact_categories';

   public function create($data) {
      $foundCategory = DB::table($this->table)->where('name', trim($data['name']))->first();

      if ($foundCategory) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
      $foundCategory = DB::table($this->table)
      ->where('name', trim($data['name']))
      ->where('id', '<>', $id)
      ->first();

      if ($foundCategory) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->where('id', $id)->update($data);

      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      $impactCategory = DB::table($this->table)->where('id', $id)->first();

      $riskInherent = DB::table('rms_risk_inherent')
      ->where('InherentImpactCategory', $impactCategory->name)
      ->first();

      if ($riskInherent) {
         return ['error' => 'RECORD.LINKED'];
      }

      DB::table($this->table)->where('id', $id)->delete();

      return ['message' => 'SUCCESS'];
   }
}
