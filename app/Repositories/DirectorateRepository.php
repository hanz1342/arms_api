<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class DirectorateRepository.
 */
class DirectorateRepository extends BaseRepository
{
   protected $table = 'directorates';

   public function create($data) {
      $foundCategory = DB::table($this->table)->where('name', trim($data['name']))->first();

      if ($foundCategory) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
      $foundDirectorate = DB::table($this->table)
      ->where('name', trim($data['name']))
      ->where('id', '<>', $id)
      ->first();

      if ($foundDirectorate) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->where('id', $id)->update($data);

      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      $directorate = DB::table($this->table)->where('id', $id)->first();

      $risk = DB::table('rms_risk_register')
      ->where('Directorate', $directorate->name)
      ->first();

      if ($risk) {
         return ['error' => 'RECORD.LINKED'];
      }

      DB::table($this->table)->where('id', $id)->delete();

      return ['message' => 'SUCCESS'];
   }
}
