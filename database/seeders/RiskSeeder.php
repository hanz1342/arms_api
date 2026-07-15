<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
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
        
        DB::table('impact_categories')->insert($impactCategories);
        
    }
}
