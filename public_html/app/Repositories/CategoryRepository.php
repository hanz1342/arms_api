<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class CategoryRepository.
 */
class CategoryRepository extends BaseRepository
{
   public $table = 'ref_risk_categories';

   function getMany($option = []) {
      $query = DB::table($this->table)
      ->where(function ($query) use ($option) {
         if ( isset($option['search']) && $option['search'] ) {
            $query->orWhere('Level1', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Level2', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Level3', 'like', '%' . $option['search'] . '%');
         }
      });

      if (isset($option['sortColumn'])) {
         $sort = $option['sortType'] == 'ascend' ? 'asc' : 'desc';
         $query->orderBy($option['sortColumn'], $sort);
      } else {
         $query->orderBy('Level1', 'asc');
      }

      return $query->paginate(request()->page_size ?? 15);
   }

   function getById($id) {
      $query = DB::table($this->table);

      return $query->where('RCatID', $id)->first();
   }

   function create($data) {
      $foundCategoryL1 = DB::table($this->table)->where('Level1', trim($data['Level1']))->first();
      // if ($foundCategoryL1) {
      //    return ['error' => 'MESSAGE.EXIST', 'message' => $foundCategoryL1->Level1];
      // }

      $foundCategoryL2 = DB::table($this->table)->where('Level2', trim($data['Level2']))->first();
      // if ($foundCategoryL2) {
      //    return ['error' => 'MESSAGE.EXIST', 'message' => $foundCategoryL2->Level2];
      // }

      $foundCategoryL3 = DB::table($this->table)->where('Level3', trim($data['Level3']))->first();
      if ($foundCategoryL1 && $foundCategoryL2 && $foundCategoryL3) {
         return ['error' => 'MESSAGE.EXIST', 'message' => $foundCategoryL3->Level3];
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   function update($data, $id) {
      $foundCategoryL1 = DB::table($this->table)->where('Level1', trim($data['Level1']))->where('RCatID', '<>', $id)->first();
      // if ($foundCategoryL1) {
      //    return ['error' => 'MESSAGE.EXIST'];
      // }

      $foundCategoryL2 = DB::table($this->table)->where('Level2', trim($data['Level2']))->where('RCatID', '<>', $id)->first();
      // if ($foundCategoryL2) {
      //    return ['error' => 'MESSAGE.EXIST'];
      // }

      $foundCategoryL3 = DB::table($this->table)->where('Level3', trim($data['Level3']))->where('RCatID', '<>', $id)->first();
      if ($foundCategoryL1 && $foundCategoryL2 && $foundCategoryL3) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->where('RCatID', $id)->update($data);
      
      return ['message' => 'SUCCESS'];
   }

   function destroy($id) {
      $category = DB::table($this->table)->where('RCatID', $id)->first();

      $risk = DB::table('rms_risk_register')
      ->where('RiskCategoryL1', $category->Level1)
      ->orWhere('RiskCategoryL2', $category->Level2)
      ->orWhere('RiskCategoryL3', $category->Level3)
      ->first();

      if ($risk) {
         return ['error' => 'RECORD.LINKED'];
      }

      DB::table($this->table)->where('RCatID', $id)->delete();

      return ['message' => 'SUCCESS'];
   }
}
