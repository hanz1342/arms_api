<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class RoleRepository.
 */
class RoleRepository extends BaseRepository
{
   protected $table = 'roles';

   public function getMany($option = []) {
      $query = DB::table($this->table)->select([
         'id',
         'name',
         'redirect_to',
         'sort',
         'status'
      ])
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
   
   public function create($data) {
      $foundCategory = DB::table($this->table)->where('name', trim($data['name']))->first();

      if ($foundCategory) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
      $foundRole = DB::table($this->table)
      ->where('name', trim($data['name']))
      ->where('id', '<>', $id)
      ->first();

      if ($foundRole) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      DB::table($this->table)->where('id', $id)->update($data);

      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      $linkedUsers = DB::table('tbl_user')->whereJsonContains('roleIds', (int) $id)->get();
      
      if (count($linkedUsers) > 0) {
         return ['error' => 'RECORD.LINKED', 'users' => $linkedUsers];
      }

      DB::table($this->table)->where('id', $id)->delete();
      return ['message' => 'SUCCESS'];
   }
}