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

   public function getMany($option = []) {
      $query = DB::table($this->table)
      ->leftJoin('directorates', 'directorates.id', '=', 'divisions.directorate_id')
      ->select('divisions.id', 'divisions.name', DB::raw('directorates.name AS directorate'), 'divisions.status')
      ->where(function ($query) use ($option) {
         if (isset($option['search']) && $option['search']) {
            $query->where('divisions.name', 'like', '%' . $option['search'] . '%');
         }
      });

      if (isset($option['sortColumn'])) {
         $sort = $option['sortType'] == 'ascend' ? 'asc' : 'desc';
         $query->orderBy($option['sortColumn'], $sort);
      } else {
         $query->orderBy('divisions.name', 'asc');
      }

      return $query->paginate(request()->page_size ?? $this->limit);
   }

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
