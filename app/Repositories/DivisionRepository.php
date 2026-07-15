<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class DevisionRepository.
 */
class DivisionRepository extends BaseRepository
{
   protected $table = 'divisions';

   public function create($data) {
      $foundCategory = DB::table($this->table)->where('name', trim($data['name']))->first();

      if ($foundCategory) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
      $foundDepartment = DB::table($this->table)
      ->where('name', trim($data['name']))
      ->where('id', '<>', $id)
      ->first();

      if ($foundDepartment) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->where('id', $id)->update($data);

      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      $department = DB::table($this->table)->where('id', $id)->first();

      $risk = DB::table('rms_risk_register')
      ->where('Division', $department->name)
      ->first();

      if ($risk) {
         return ['error' => 'RECORD.LINKED'];
      }

      DB::table($this->table)->where('id', $id)->delete();

      return ['message' => 'SUCCESS'];
   }
}
