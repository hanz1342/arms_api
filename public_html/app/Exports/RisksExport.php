<?php

namespace App\Exports;

use App\Models\RiskRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class RisksExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection() {
        $user = request()->user();
        $profile = DB::table('tbl_user')->where('user_id', $user->id)->first();
        
        $option = [
            'fiscalYear' => request()->fiscalYear,
            'riskEvent' => request()->riskEvent, 
            'search' => request()->search, 
            'riskId' => request()->riskId, 
            'quarter' => request()->quarter, 
            'department' => request()->department, 
            'directorate' => request()->directorate, 
            'division' => request()->division, 
            'aggFlag' => request()->aggFlag, 
            'inherentRiskScoreDes' => request()->inherentRiskScoreDes, 
            'residualRiskScoreDes' => request()->residualRiskScoreDes, 
            'riskStatus' => request()->riskStatus, 
            'riskStatuses' => request()->riskStatuses,
        ];

        $orderByField = request()->orderByField;
        $orderBy = request()->orderBy;

        $query = RiskRegister::with([
            'riskCauses',
            'riskInherents',
            'riskAddTreatments',
            'riskTreatmentLikelihoods'
        ])
        ->select([
            'Risk_ID',
            'FiscalYear',
            'Quarter',
            'Department',
            'Directorate',
            'Division',
            'Objectives',
            'RiskCategoryL1',
            'RiskCategoryL2',
            'RiskCategoryL3',
            'RiskEvent',
            
            // risk_cause
            DB::raw("'' AS RiskCategory"),
            DB::raw("'' AS RiskCause"),

            // rms_risk_inherent
            DB::raw("'' as InherentImpactCategory"),
            DB::raw('InherentImpactRating AS MaxInherentImpactRating'),
            DB::raw("'' as InherentImpactRating"),
            DB::raw("'' as InherentImpactJustification"),
            DB::raw("'' as InherentExistingCtrlCategory"),
            DB::raw("'' as InherentExistingCtrlInfo"),
            DB::raw("'' as InherentPersonInCharge"),

            'InherentLikelihoodCategory',
            'InherentLikelihoodRating',
            'InherentLikelihoodJustification',
            'InherentLikelihoodExisitingCtrlCat',
            'InherentLikelihoodExisitingCtrlInfo',
            'InherentLikelihoodPIC',
            'InherentRiskScore',
            'InherentRiskScoreDescription',

            // rms_risk_add_treatment
            DB::raw("'' as ImpactAddCtrlCategory"),
            DB::raw("'' as ImpactAddCtrlDescription"),
            DB::raw("'' as ImpactPIC"),
            DB::raw("'' as ImpactDueDate"),
            DB::raw("'' as ImpactCost"),
            DB::raw("'' as ImpactStatus"),
            DB::raw("'' as ImpactRemarks"),

            // rms_add_risk_treatment_likelihood
            DB::raw("'' as LikelihoodAddCtrlCategory"),
            DB::raw("'' as LikelihoodAddCtrlDescription"),
            DB::raw("'' as LikelihoodPIC"),
            DB::raw("'' as LikelihoodDueDate"),
            DB::raw("'' as LikelihoodCost"),
            DB::raw("'' as LikelihoodStatus"),
            DB::raw("'' as LikelihoodRemarks"),

            'ResidualImpactRating',
            'ResidualLikelihoodRating',
            'ResidualRiskScore',
            'ResidualRiskScoreDescription',
            'AggFlag',
            'RiskStatus',
            'AggPriority',
            'DptPriority',
            'AscPriority'
        ]);
        
        if ( isset($option['fiscalYear']) && $option['fiscalYear'] ) {
            $query->where('FiscalYear', $option['fiscalYear']);
         }
   
         if ( isset($option['quarter']) && $option['quarter'] ) {
            $query->where('Quarter', $option['quarter']);
         }

         // View limitation
         $departments = [];
         $directorates = [];
         $divisions = [];

         if ($profile->Department == 'All departments') {
            $departments = [];
         } else {
            array_push($departments, $profile->Department);
         }

         if ($profile->Directorate == 'All directorates') {
            $directorates = [];
         } else {
            array_push($directorates, $profile->Directorate);
         }

         if ($profile->Division == 'All divisions') {
            $divisions = [];
         } else {
            array_push($divisions, $profile->Division);
         }
   
         if ( isset($option['department']) && $option['department'] ) {
            array_push($departments, $option['department']);
         }
   
         if ( isset($option['directorate']) && $option['directorate'] ) {
            array_push($directorates, $option['directorate']);
         }
   
         if ( isset($option['division']) && $option['division'] ) {
            array_push($divisions, $option['division']);
         }

         if (count($departments) > 0) {
            $query->whereIn('Department', $departments);
         }

         if (count($directorates) > 0) {
            $query->whereIn('Directorate', $directorates);
         }

         if (count($divisions) > 0) {
            $query->whereIn('Division', $divisions);
         }

         // End view limitation
   
         if ( isset($option['category']) && $option['category'] ) {
            $query->where('ImpactAddCtrlCategory', $option['category']);
         }
   
         if ( isset($option['impactStatus']) && $option['impactStatus'] ) {
            $query->where('ImpactStatus', $option['impactStatus']);
         }
   
         if ( isset($option['riskId']) && $option['riskId'] ) {
            $query->where('Risk_ID', $option['riskId']);
         }
   
         if ( isset($option['riskEvent']) && $option['riskEvent'] ) {
            $query->where('RiskEvent', $option['riskEvent']);
         }
   
         if ( isset($option['aggFlag']) && $option['aggFlag'] ) {
            $query->where('AggFlag', $option['aggFlag']);
         }
   
         if ( isset($option['inherentRiskScoreDes']) && $option['inherentRiskScoreDes'] ) {
            $query->where('InherentRiskScoreDescription', $option['inherentRiskScoreDes']);
         }
   
         if ( isset($option['residualRiskScoreDes']) && $option['residualRiskScoreDes'] ) {
            $query->where('ResidualRiskScoreDescription', $option['residualRiskScoreDes']);
         }
   
         if ( isset($option['riskStatus']) && $option['riskStatus'] ) {
            $query->where('RiskStatus', $option['riskStatus']);
         }
   
         if ( isset($option['riskStatuses']) && count(explode(',', $option['riskStatuses'])) > 0 ) {
            $query->whereIn('RiskStatus', explode(',', $option['riskStatuses']));
         }

        if ($orderByField && $orderBy) {
            $query->orderBy($orderByField, $orderBy);
        }

        $results = $query->get();

        foreach($results as $result) {
            $riskCategories = [];
            $riskCauses = [];
            
            $inherentImpactCategories = [];
            $inherentImpactRatings = [];
            $inherentImpactJustifications = [];
            $inherentExistingCtrlCategories = [];
            $inherentExistingCtrlInfos = [];
            $inherentPersonInCharges = [];

            $impactAddCtrlCategories = [];
            $impactAddCtrlDescriptions = [];
            $impactPICs = [];
            $impactDueDates = [];
            $impactCosts = [];
            $impactStatus = [];
            $impactRemarks = [];

            $likelihoodAddCtrlCategories = [];
            $likelihoodAddCtrlDescriptions = [];
            $likelihoodPICs = [];
            $likelihoodDueDates = [];
            $likelihoodCosts = [];
            $likelihoodStatus = [];
            $likelihoodRemarks = [];

            foreach ($result->riskCauses as $riskCause) {
                $riskCategories[] = $riskCause->RiskCategory;
                $riskCauses[] = $riskCause->RiskCause;
            }

            foreach ($result->riskInherents as $riskInherent) {
                $inherentImpactCategories[] = $riskInherent->InherentImpactCategory;
                $inherentImpactRatings[] = $riskInherent->InherentImpactRating;
                $inherentImpactJustifications[] = $riskInherent->InherentImpactJustification;
                $inherentExistingCtrlCategories[] = $riskInherent->InherentExistingCtrlCategory;
                $inherentExistingCtrlInfos[] = $riskInherent->InherentExistingCtrlInfo;
                $inherentPersonInCharges[] = $riskInherent->InherentPersonInCharge;
            }

            foreach($result->riskAddTreatments as $riskAddTreatment) {
                $impactAddCtrlCategories[] = $riskAddTreatment->ImpactAddCtrlCategory;
                $impactAddCtrlDescriptions[] = $riskAddTreatment->ImpactAddCtrlDescription;
                $impactPICs[] = $riskAddTreatment->ImpactPIC;
                $impactDueDates[] = Carbon::parse($riskAddTreatment->ImpactDueDate)->format('d/m/Y');
                $impactCosts[] = $riskAddTreatment->ImpactCost;
                $impactStatus[] = $riskAddTreatment->ImpactStatus;
                $impactRemarks[] = $riskAddTreatment->ImpactRemarks;
            }

            foreach($result->riskTreatmentLikelihoods as $riskTreatmentLikelihood) {
                $likelihoodAddCtrlCategories[] = $riskTreatmentLikelihood->LikelihoodAddCtrlCategory;
                $likelihoodAddCtrlDescriptions[] = $riskTreatmentLikelihood->LikelihoodAddCtrlDescription;
                $likelihoodPICs[] = $riskTreatmentLikelihood->LikelihoodPIC;
                $likelihoodDueDates[] = Carbon::parse($riskTreatmentLikelihood->LikelihoodDueDate)->format('d/m/Y');
                $likelihoodCosts[] = $riskTreatmentLikelihood->LikelihoodCost;
                $likelihoodStatus[] = $riskTreatmentLikelihood->LikelihoodStatus;
                $likelihoodRemarks[] = $riskTreatmentLikelihood->LikelihoodRemarks;
            }

            $result['RiskCategory'] = implode("\n-", $riskCategories);
            $result['RiskCause'] = implode("\n-", $riskCauses);

            $result['InherentImpactCategory'] = implode("\n-", $inherentImpactCategories);
            $result['InherentImpactRating'] = implode("\n-", $inherentImpactRatings);
            $result['InherentImpactJustification'] = implode("\n-", $inherentImpactJustifications);
            $result['InherentExistingCtrlCategory'] = implode("\n-", $inherentExistingCtrlCategories);
            $result['InherentExistingCtrlInfo'] = implode("\n-", $inherentExistingCtrlInfos);
            $result['InherentPersonInCharge'] = implode("\n-", $inherentPersonInCharges);

            $result['ImpactAddCtrlCategory'] = implode("\n-", $impactAddCtrlCategories);
            $result['ImpactAddCtrlDescription'] = implode("\n-", $impactAddCtrlDescriptions);
            $result['ImpactPIC'] = implode("\n-", $impactPICs);
            $result['ImpactDueDate'] = implode("\n-", $impactDueDates);
            $result['ImpactCost'] = implode("\n-", $impactCosts);
            $result['ImpactStatus'] = implode("\n-", $impactStatus);
            $result['ImpactRemarks'] = implode("\n-", $impactRemarks);

            $result['LikelihoodAddCtrlCategory'] = implode("\n-", $likelihoodAddCtrlCategories);
            $result['LikelihoodAddCtrlDescription'] = implode("\n-", $likelihoodAddCtrlDescriptions);
            $result['LikelihoodPIC'] = implode("\n-", $likelihoodPICs);
            $result['LikelihoodDueDate'] = implode("\n-", $likelihoodDueDates);
            $result['LikelihoodCost'] = implode("\n-", $likelihoodCosts);
            $result['LikelihoodStatus'] = implode("\n-", $likelihoodStatus);
            $result['LikelihoodRemarks'] = implode("\n-", $likelihoodRemarks);

            unset($result['riskCauses']);
            unset($result['riskInherents']);
            unset($result['riskAddTreatments']);
            unset($result['riskTreatmentLikelihoods']);
        }

        $header = [
            'RiskID' => "Risk ID",
            'FiscalYear' => "Fiscal Year",
            'Quarter' => "Quarter",
            'Department' => "Department",
            'Directorate' => "Directorate",
            'Division' => "Division",
            'Objectives' => "Objectives",
            'RiskCategoryL1' => "Risk Category Level 1",
            'RiskCategoryL2' => "Risk Category Level 2",
            'RiskCategoryL3' => "Risk Category Level 3",
            'RiskEvent' => "Risk Event",
            'RiskCategory' => "Risk Category",
            'RiskCause' => "Risk Cause",
            'InherentImpactCategory' => "Inherent Impact Category",
            'MaxInherentImpactRating' => "Maximum Inherent Impact Rating",
            'InherentImpactRating' => "Impact Rating",
            'InherentImpactJustification' => "Inherent Impact Justification",
            'InherentExistingCtrlCategory' => "Inherent Impact Existing Risk Treatment Category",
            'InherentExistingCtrlInfo' => "Inherent Impact Existing Risk Treatment Information",
            'InherentPersonInCharge' => "Inherent Impact Risk Treatment Focal Point",
            'InherentLikelihoodCategory' => "Inherent Likelihood Category",
            'InherentLikelihoodRating' => "Inherent Likelihood Rating",
            'InherentLikelihoodJustification' => "Inherent Likelihood Justification",
            'InherentLikelihoodExisitingCtrlCat' => "Inherent Likelihood Existing Risk Treatment Category",
            'InherentLikelihoodExisitingCtrlInfo' => "Inherent Likelihood Existing Risk Treatment Information",
            'InherentLikelihoodPIC' => "Inherent Likelihood Risk Treatment Focal Point",
            'InherentRiskScore' => "Inherent Risk Score",
            'InherentRiskScoreDescription' => "Inherent Risk Score Description",
            'ImpactAddCtrlCategory' => "Impact Additional Control Category",
            'ImpactAddCtrlDescription' => "Impact Additional Control Description",
            'ImpactPIC' => "Impact Risk Treatment Focal Point",
            'ImpactDueDate' => "Impact Due Date",
            'ImpactCost' => "Impact Cost",
            'ImpactStatus' => "Impact Status",
            'ImpactRemarks' => "Impact Remarks",
            'LikelihoodAddCtrlCategory' => "Likelihood Additional Control Category",
            'LikelihoodAddCtrlDescription' => "Likelihood Additional Control Description",
            'LikelihoodPIC' => "Likelihood Risk Treatment Focal Point",
            'LikelihoodDueDate' => "Likelihood Due Date",
            'LikelihoodCost' => "Likelihood Cost",
            'LikelihoodStatus' => "Likelihood Status",
            'LikelihoodRemarks' => "Likelihood Remarks",
            'ResidualImpactRating' => "Residual Impact Rating",
            'ResidualLikelihoodRating' => "Residual Likelihood Rating",
            'ResidualRiskScore' => "Residual Risk Score",
            'ResidualRiskScoreDescription' => "Residual Risk Score Description",
            'AggFlag' => "Aggregated Flag",
            'RiskStatus' => "Risk Status",
            'AggPriority' => "Directorate Priority",
            'DptPriority' => "Department Priority",
            'AscPriority' => "ASEC Priority",
        ];

        return collect([(object) $header])->merge($results);
    }

    public function columnFormats(): array
    {
        return [
            'A' => 'Risk ID',
            'B' => 'Fiscal Year',
            'C' => 'Quarter',
            'D' => 'Department',
            'E' => 'Directorate',
            'F' => 'Division',
            'G' => 'Objectives',
            'H' => 'Risk Category Level 1',
            'I' => 'Risk Category Level 2',
            'J' => 'Risk Category Level 3',
            'K' => 'Risk Event',
            'L' => 'Risk Category',
            'M' => 'Risk Cause',
            'N' => 'Existing Control Information',
            'O' => 'Inherent Impact Category',
            'P' => 'Maximum Inherent Impact Rating',
            'Q' => 'Impact Rating',
            'R' => 'Inherent Impact Justification',
            'S' => 'Inherent Impact Existing Risk Treatment Category',
            'T' => 'Inherent Impact Existing Risk Treatment Information',
            'U' => 'Inherent Impact Risk Treatment Focal Point',
            'V' => 'Inherent Likelihood Category',
            'W' => 'Inherent Likelihood Rating',
            'X' => 'Inherent Likelihood Justification',
            'Y' => 'Inherent Likelihood Existing Risk Treatment Category',
            'Z' => 'Inherent Likelihood Existing Risk Treatment Information',
            'AA' => 'Inherent Likelihood Risk Treatment Focal Point',
            'AB' => 'Inherent Risk Score',
            'AC' => 'Inherent Risk Score Description',
            'AD' => 'Impact Additional Control Category',
            'AE' => 'Impact Additional Control Description',
            'AF' => 'Impact Risk Treatment Focal Point',
            'AG' => 'Impact Due Date',
            'AH' => 'Impact Cost',
            'AI' => 'Impact Status',
            'AJ' => 'Impact Remarks',
            'AK' => 'Likelihood Additional Control Category',
            'AL' => 'Likelihood Additional Control Description',
            'AM' => 'Likelihood Risk Treatment Focal Point',
            'AN' => 'Likelihood Due Date',
            'AO' => 'Likelihood Cost',
            'AP' => 'Likelihood Status',
            'AQ' => 'Likelihood Remarks',
            'AR' => 'Residual Impact Rating',
            'AS' => 'Residual Likelihood Rating',
            'AT' => 'Residual Risk Score',
            'AU' => 'Residual Risk Score Description',
            'AV' => 'Aggregated Flag',
            'AW' => 'Risk Status',
            'AX' => 'Directorate Priority',
            'AY' => 'Department Priority',
            'AZ' => 'ASEC Priority',
        ];
    }

}
