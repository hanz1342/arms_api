<?php

namespace Database\Seeders;

use App\Enums\Privilege;
use App\Models\Role;
use App\Models\User;
use App\Repositories\SettingRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataMigrationSeeder extends Seeder
{
    public function __construct(
        private SettingRepository $settingRepository
    ) {}
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Seeding Roles
        $classReflection = new \ReflectionClass(Privilege::class);
        $constants = $classReflection->getConstants();
        $scopes = json_encode(array_values($constants), JSON_PRETTY_PRINT);

        $roles = [
            [
                'name' => 'Super Admin',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ],
            [
                'name' => 'Risk Champion',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ],
            [
                'name' => 'Risk Focal Point',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ],
            [
                'name' => 'Risk Member',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ],
            [
                'name' => 'Risk Management Committe(RMC) - Monitor',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ],
            [
                'name' => 'Risk Management Committe(RMC) - Master',
                'redirect_to' => '/dashboard',
                'scopes' => $scopes
            ]
        ];

        foreach($roles as $role) {
            $existRole = DB::table('roles')->where('name', $role['name'])->first();
            if (empty($existRole)) {
                DB::table('roles')->insert($role);
            }
        }

        // Seeding User
        $superAdminEmail = 'armsadmin@asean.org';
        $password = 'Password@123';

        $role = Role::where([])->first();
        $employees = DB::table('tbl_user')->where(['Active' => 1])->get();

        // if (empty($superAdmin)) {
        //     User::factory()->create([
        //         'name' => 'Admin',
        //         'email' => $superAdminEmail,
        //         'password' => Hash::make($password)
        //     ]);
        // }

        foreach($employees as $employee) {
            if (empty($employee->roles)) {
                DB::table('tbl_user')
                ->where('EmployeeID', $employee->EmployeeID)
                ->update([
                    'roles' => json_encode([$role->name]),
                    'roleIds' => json_encode([$role->id])
                ]);
            }

            $userAccount = User::where(['email' => $employee->EmailID])->first();
            if (empty($userAccount) && $employee->EmailID) {
                User::factory()->create([
                    'name' => $employee->EmployeeName,
                    'email' => $employee->EmailID,
                    'password' => Hash::make($password)
                ]);

                $createdAccount = User::where(['email' => $employee->EmailID])->first();
                DB::table('tbl_user')
                ->where('EmailID', $employee->EmailID)
                ->update([
                    'user_id' => $createdAccount->id
                ]);
            }

            if (empty($employee->user_id) && $userAccount) {
                DB::table('tbl_user')
                ->where('EmployeeID', $employee->EmployeeID)
                ->update([
                    'user_id' => $userAccount->id
                ]);
            }
        }

        // ======================================= Seeding Risk =======================================

        // Impact Categories
        $impactCategories = [
            ["name" => "Unutilised/overutilised Annual Operating Budget (AOB)"],
            ["name" => "Availability of Funding from Donor"],
            ["name" => "Loss of Assets and Facilities"],
            ["name" => "Stakeholders Dissatisfaction"],
            ["name" => "Negative Reputation of ASEAN Secretariat"],
            ["name" => "Delay in Project/Program Completion"],
            ["name" => "Endanger the health and safety of ASEC personnel"],
            ["name" => "Security threats"],
            ["name" => "Operation Disruption"],
            ["name" => "IT Disruption"],
            ["name" => "Disputes (including with internal and external parties)"],
            ["name" => "Sanctions from Regulators and/or Law Enforcement Officials"],
        ];
        
        foreach($impactCategories as $impactCategory) {
            $foundImpactCategory = DB::table('impact_categories')->where('name', $impactCategory['name'])->first();
            if (empty($foundImpactCategory)) {
                DB::table('impact_categories')->insert($impactCategories);
            }
        }

        // Departments
        $departments = DB::table('org_chart')->select(['Department AS name'])->distinct()->get();
        foreach($departments as $department) {
            $foundDepartment = DB::table('departments')->where('name', $department->name)->first();
            if (empty($foundDepartment)) {
                DB::table('departments')->insert(['name' => $department->name]);
            }
        }

        // Directorates
        $directorates = DB::table('org_chart')->select(['Directorate AS name'])->distinct()->get();
        foreach($directorates as $directorate) {
            $foundDirectorate = DB::table('directorates')->where('name', $directorate->name)->first();
            if (empty($foundDirectorate)) {
                DB::table('directorates')->insert(['name' => $directorate->name]);
            }
        }

        // Divisions
        $divisions = DB::table('org_chart')->select(['Division AS name'])->distinct()->get();
        foreach ($divisions as $division) {
            $foundDivision = DB::table('divisions')->where('name', $division->name)->first();

            if (empty($foundDivision)) {
                DB::table('divisions')->insert(['name' => $division->name]);
            }
        }

    }
}
