<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $superAdmin = User::where(['email' => 'admin@gmail.com'])->first();

        $role = Role::where([])->first();
        $users = DB::table('tbl_user')->where(['Active' => 1, 'roles' => null])->get();

        if (!$superAdmin) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456')
            ]);
        }

        foreach($users as $user) {
            if (empty($user->roles)) {
                DB::table('tbl_user')
                ->where('EmployeeID', $user->EmployeeID)
                ->update([
                    'roles' => json_encode([$role->name]),
                    'roleIds' => json_encode([$role->id])
                ]);
            }
        }
    }
}
