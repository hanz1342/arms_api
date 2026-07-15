<?php

namespace Database\Seeders;

use App\Enums\Privilege;
use App\Repositories\SettingRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function __construct(private SettingRepository $settingRepository) {
        
    }
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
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
            DB::table('roles')->insert($role);
        }
    }
}
