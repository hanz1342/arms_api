<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Class EmployeeRepository.
 */
class EmployeeRepository extends BaseRepository
{
   public $table = 'tbl_user';
   private $defaultPassword = 'Password@123';

   protected function filterOption($option, $query, $overideSearch = false) {
      if ( isset($option['status']) ) {
         $query->where('Active', $option['status']);
      }

      if ( isset($option['roleId']) && $option['roleId'] ) {
         $query->where('roleIds', 'LIKE', '%' . $option['roleId'] . '%');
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

      return $query;
   }

   function getMany($option = []) {
      $query = DB::table($this->table)
      ->where(function ($query) use ($option) {
         if ( isset($option['search']) && $option['search'] ) {
            $query->orWhere('Firstname', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Lastname', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Middlename', 'like', '%' . $option['search'] . '%');
            $query->orWhere('EmployeeName', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Department', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Directorate', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Division', 'like', '%' . $option['search'] . '%');
            $query->orWhere('EmailID', 'like', '%' . $option['search'] . '%');
            $query->orWhere('email', 'like', '%' . $option['search'] . '%');
            $query->orWhere('Position', 'like', '%' . $option['search'] . '%');
            $query->orWhere('roles', 'like', '%' . $option['search'] . '%');
         }
      });

      $query = $this->filterOption($option, $query);

      if (isset($option['sortColumn']) && $option['sortColumn']) {
         $sort = $option['sortType'] == 'ascend' ? 'asc' : 'desc';
         $query->orderBy($option['sortColumn'], $sort);
      }
      
      return $query->paginate(request()->page_size ?? 15);
   }

   function getById($id) {
      $query = DB::table($this->table);
      return $query->where('EmployeeID', $id)->first();
   }

   function create($data) {
      DB::beginTransaction();
      try {
         $foundUser = DB::table('tbl_user')->where('EmailID', $data['EmailID'])->first();
         if ($foundUser) {
            return ['error' => 'MESSAGE.EMAIL.TAKEN'];
         }

         $data['EmployeeID'] = Str::uuid();
         $data['EmployeeName'] = $data['Firstname'] . ' ' . $data['Lastname'];

         $user = new User();
         $user->name = $data['EmployeeName'];
         $user->email = $data['EmailID'];
         $user->password = bcrypt($this->defaultPassword);
         $user->save();

         $firstInitial = substr($data['Firstname'], 0, 1);
         $lastInitial = substr($data['Lastname'], 0, 1);

         $data['code'] = $firstInitial . $lastInitial;
         $data['user_id'] = $user->id;

         $roleIds = json_decode($data['roleIds']);

         $roles = DB::table('roles')->whereIn('id', $roleIds)->pluck('name')->toArray();

         $data['roles'] = json_encode($roles);

         DB::table($this->table)->insert($data);

         foreach($roleIds as $roleId) {
            DB::table('user_roles')->insert([
               'user_id' => $user->id,
               'role_id' => $roleId
            ]);
         }
         
         DB::commit();

         return ['message' => 'SUCCESS'];

      } catch (\Exception $e) {
         DB::rollback();

         $errorMessage = $e->getMessage();
         $errorLine = $e->getLine();
         $errorFile = $e->getFile();

         // Handle the exception or log the information
         // For example, you can log the error message, line number, and file name
         Log::error("Error in file $errorFile on line $errorLine: $errorMessage");

         return response(['error' => "Error in file $errorFile on line $errorLine: $errorMessage"], 500);
      }
   }

   function update($data, $id) {
      DB::beginTransaction();
      try {
         $employee = DB::table($this->table)->where('EmployeeID', $id)->first();

         $data['EmployeeName'] = $data['Firstname'] . ' ' . $data['Lastname'];
         
         $firstInitial = substr($data['Firstname'], 0, 1);
         $lastInitial = substr($data['Lastname'], 0, 1);

         $data['code'] = $firstInitial . $lastInitial;

         $roleIds = json_decode($data['roleIds']);

         $roles = DB::table('roles')->whereIn('id', $roleIds)->pluck('name')->toArray();

         $data['roles'] = json_encode($roles);

         if ($employee->user_id) {
            User::where('id', $employee->user_id)->update([
               'name' => $data['EmployeeName']
            ]);
         } else {
            $user = new User();
            $user->name = $data['EmployeeName'];
            $user->email = $data['EmailID'];
            $user->password = bcrypt($this->defaultPassword);
            $user->save();
         }

         $data['user_id'] = $employee->user_id ?? $user->id;
         
         DB::table($this->table)->where('EmployeeID', $id)->update($data);
         DB::table('user_roles')->where('user_id', $employee->user_id)->delete();

         foreach($roleIds as $roleId) {
            DB::table('user_roles')->insert([
               'user_id' => $employee->user_id ?? $user->id,
               'role_id' => $roleId
            ]);
         }
         
         DB::commit();
         
         return ['message' => 'SUCCESS'];
      } catch (\Exception $e) {
         DB::rollback();

         return response()->json(['error' => 'Failed to insert record.' . $e->getMessage()], 500);
      }
   }

   function destroy($id) {
      DB::table($this->table)->where('EmployeeID', $id)->delete();
   }
}
