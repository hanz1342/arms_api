<?php

namespace App\Imports;

use App\Models\RMSImportExcel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class RisksImport implements ToCollection
{
    private $userId;
    private $rpl = 'RSK_AA_1_';

    public function __construct($userId)
    {
        $this->userId = $userId;
        $this->rpl = "RSK_{$userId}_";
    }

    private function generateRiskId() {
        $result = DB::select("SELECT MAX(CONVERT(REPLACE(Risk_ID, ?, ''), DECIMAL)) AS maxRiskId FROM rms_risk_register WHERE EnteredBy = ?", [$this->rpl, $this->userId]);
        if (!empty($result) && isset($result[0]->maxRiskId)) {
           $maxRiskId = $result[0]->maxRiskId + 1;
       } else {
           $maxRiskId = null;
       }
  
       return $maxRiskId;
    }

    public function collection(Collection $rows) {
        try {
            $enteredBy = $this->userId;
            $enteredDate	= date('Y-m-d H:i:s');
            
            foreach ($rows as $key => $row) 
            {   
                if ($row[0] && $key > 0) {
                    $data = [
                        'dtt_id'                            => (int) $row[0],
                        'FiscalYear'                        => $row[1],
                        'Quarter'                           => $row[2],
                        'Department'                        => $row[3],
                        'Directorate'                       => $row[4],
                        'Division'                          => $row[5],
                        'Objectives'                        => $row[6],
                        'RiskCategoryLevel1'                => $row[7],
                        'RiskCategoryLevel2'                => $row[8],
                        'RiskCategoryLevel3'                => $row[9],
                        'RiskEvent'                         => $row[10],
                        'RiskCategory'                      => $row[11],
                        'RiskCause'                         => $row[12],
                        'InherentImpactCategory'            => $row[13],
                        'ImpactRating'                      => $row[14],
                        'InherentImpactJustification'       => $row[15],
                        'InherentExistingCtrlCategory'      => $row[16],
                        'InherentExisitingControlInformation' => $row[17],
                        'InherentPersonInCharge'            => $row[18],
                        'InherentLikelihoodCategory'        => $row[19],
                        'InherentLikelihoodRating'          => $row[20],
                        'InherentLikelihoodJustification'   => $row[21],
                        'InherentLikelihoodExisitingCtrlCat' => $row[22],
                        'InherentLikelihoodExisitingCtrlInfo' => $row[23],
                        'InherentLikelihoodPIC'             => $row[24],
                        'InherentRiskScore'                 => $row[25],
                        'ImpactAdditionalControlCategory'   => $row[26],
                        'ImpactAdditionalControlDescription' => $row[27],
                        'ImpactPIC'                         => $row[28],
                        'ImpactDueDate'                     => $row[29],
                        'ImpactCost'                        => $row[30],
                        'ImpactStatus'                      => $row[31],
                        'ImpactRemarks'                     => $row[32],
                        'LikelihoodAdditionalControlCategory' => $row[33],
                        'LikelihoodAdditionalControlDescription' => $row[34],
                        'LikelihoodPIC'                     => $row[35],
                        'LikelihoodDueDate'                 => $row[36],
                        'LikelihoodCost'                    => $row[37],
                        'LikelihoodStatus'                  => $row[38],
                        'LikelihoodRemarks'                 => $row[39],
                        'ResidualImpactRating'              => $row[40],
                        'ResidualLikelihoodRating'          => $row[41],
                        'ResidualRiskScore'                 => $row[42],
                        'AggFlag'                           => $row[43],
                        'Reference_ID'                      => $row[44],
                        'EnteredBy'                         => $enteredBy
                    ];
        
                    RMSImportExcel::create($data);
                }
            }

            // Read from RMS import excel to import to rms_risk_register
            $importedRisks = DB::select("SELECT DISTINCT
                FiscalYear,
                Quarter,
                Department,
                Directorate,
                Division,
                Objectives,
                RiskCategoryLevel1,
                RiskCategoryLevel2,
                RiskCategoryLevel3,
                RiskEvent,
                MAX(ImpactRating) AS maxInherentRating,
                InherentLikelihoodCategory,
                InherentLikelihoodRating,
                InherentLikelihoodJustification,
                InherentLikelihoodExisitingCtrlCat,
                InherentLikelihoodExisitingCtrlInfo,
                InherentLikelihoodPIC,
                MAX(InherentRiskScore) AS InherentRiskScore,
                ResidualImpactRating,
                ResidualLikelihoodRating,
                ResidualRiskScore,
                AggFlag,
                AggPriority,
                Reference_ID
            FROM rms_importexcel
            WHERE EnteredBy = ?
            GROUP BY FiscalYear,
                Quarter,
                Department,
                Directorate,
                Division,
                Objectives,
                RiskCategoryLevel1,
                RiskCategoryLevel2,
                RiskCategoryLevel3,
                RiskEvent,
                InherentLikelihoodCategory,
                InherentLikelihoodRating,
                InherentLikelihoodJustification,
                InherentLikelihoodExisitingCtrlCat,
                InherentLikelihoodExisitingCtrlInfo,
                InherentLikelihoodPIC,
                ResidualImpactRating,
                ResidualLikelihoodRating,
                ResidualRiskScore,
                AggFlag,
                AggPriority,
                Reference_ID", [$enteredBy]);

            foreach ($importedRisks as $importedRisk) {
                DB::insert('INSERT INTO rms_risk_register 
                    (Risk_ID,
                    Reference_ID,
                    FiscalYear,
                    Quarter,
                    Department,
                    Directorate,
                    Division,
                    Objectives,
                    RiskCategoryL1,
                    RiskCategoryL2,
                    RiskCategoryL3,
                    RiskEvent,
                    InherentImpactRating,
                    InherentLikelihoodCategory,
                    InherentLikelihoodRating,
                    InherentLikelihoodJustification,
                    InherentLikelihoodExisitingCtrlCat,
                    InherentLikelihoodExisitingCtrlInfo,
                    InherentLikelihoodPIC,
                    InherentRiskScore,
                    ResidualImpactRating,
                    ResidualLikelihoodRating,
                    ResidualRiskScore,
                    AggFlag,
                    AggPriority,
                    EnteredBy,
                    EnteredDate
                    ) 
                    VALUES 
                    (
                    "'.$this->rpl . $this->generateRiskId().'",
                    "'.$importedRisk->Reference_ID.'",
                    "'.$importedRisk->FiscalYear.'",
                    "'.$importedRisk->Quarter.'",
                    "'.$importedRisk->Department.'",
                    "'.$importedRisk->Directorate.'",
                    "'.$importedRisk->Division.'",
                    "'.$importedRisk->Objectives.'",
                    "'.$importedRisk->RiskCategoryLevel1.'",
                    "'.$importedRisk->RiskCategoryLevel2.'",
                    "'.$importedRisk->RiskCategoryLevel3.'",
                    "'.$importedRisk->RiskEvent.'",
                    "'.$importedRisk->maxInherentRating.'",
                    "'.$importedRisk->InherentLikelihoodCategory.'",
                    "'.$importedRisk->InherentLikelihoodRating.'",
                    "'.$importedRisk->InherentLikelihoodJustification.'",
                    "'.$importedRisk->InherentLikelihoodExisitingCtrlCat.'",
                    "'.$importedRisk->InherentLikelihoodExisitingCtrlInfo.'",
                    "'.$importedRisk->InherentLikelihoodPIC.'",
                    "'.$importedRisk->InherentRiskScore.'",
                    "'.$importedRisk->ResidualImpactRating.'",
                    "'.$importedRisk->ResidualLikelihoodRating.'",
                    "'.$importedRisk->ResidualRiskScore.'",
                    "'.$importedRisk->AggFlag.'",
                    "'.$importedRisk->AggPriority.'",
                    "'.$enteredBy.'",
                    "'.$enteredDate.'"
                    )');
            }

            /** UPDATE Inherent Risk Score Description **/
            DB::update('UPDATE rms_risk_register RR
                LEFT JOIN  ref_riskrating_description RD
                ON RR.InherentImpactRating = RD.ImpactRating
                AND RR.InherentLikelihoodRating = RD.LikelihoodRating
                SET RR.InherentRiskScoreDescription = RD.RiskDescription');

            /** UPDATE Inherent Risk Score Description **/
            DB::update('UPDATE rms_risk_register RR
                LEFT JOIN ref_riskrating_description RD
                ON RR.ResidualImpactRating = RD.ImpactRating
                AND RR.ResidualLikelihoodRating = RD.LikelihoodRating
                SET RR.ResidualRiskScoreDescription = RD.RiskDescription');

            /** Insert to RMS_RISK_CAUSE **/
            DB::insert('INSERT INTO rms_risk_cause(RiskCategory, RiskCause, Risk_ID)
                SELECT A.RiskCategory, A.RiskCause, B.Risk_ID FROM rms_importexcel A INNER JOIN	rms_risk_register B ON A.FiscalYear= B.FiscalYear
                AND A.Quarter = B.Quarter
                AND A.Department = B.Department
                AND A.Directorate = B.Directorate
                AND A.Division = B.Division
                AND A.Objectives = B.Objectives
                AND A.RiskCategoryLevel1 = B.RiskCategoryL1
                AND A.RiskCategoryLevel2 = B.RiskCategoryL2
                AND A.RiskCategoryLevel3 = B.RiskCategoryL3
                AND A.RiskEvent = B.RiskEvent
                AND A.InherentLikelihoodCategory = B.InherentLikelihoodCategory
                AND A.InherentLikelihoodRating = B.InherentLikelihoodRating
                AND A.InherentLikelihoodJustification = B.InherentLikelihoodJustification
                AND A.InherentLikelihoodExisitingCtrlCat = B.InherentLikelihoodExisitingCtrlCat
                AND A.InherentLikelihoodExisitingCtrlInfo = B.	InherentLikelihoodExisitingCtrlInfo
                AND A.InherentLikelihoodPIC = B.InherentLikelihoodPIC
                AND A.ResidualImpactRating = B.ResidualImpactRating
                AND A.ResidualLikelihoodRating = B.ResidualLikelihoodRating
                AND A.ResidualRiskScore = B.ResidualRiskScore
                AND A.AggFlag = B.AggFlag
                AND	A.AggPriority = B.AggPriority
                AND A.EnteredBy = B.EnteredBy
                WHERE A.EnteredBy = ?
                AND	A.RiskCategory <> ""
                GROUP BY A.RiskCategory, A.RiskCause, B.Risk_ID', [$enteredBy]);

            /** Insert to RMS_ADDITIONAL_TREATMENT_INHERENT **/
            DB::insert('INSERT INTO rms_risk_add_treatment 
                (
                    ImpactAddCtrlCategory,
                    ImpactAddCtrlDescription,
                    ImpactPIC,
                    ImpactDueDate,
                    ImpactCost,
                    ImpactStatus,
                    ImpactRemarks,
                    Risk_ID
                ) 
                SELECT 
                    A.ImpactAdditionalControlCategory,
                    A.ImpactAdditionalControlDescription, 
                    A.ImpactPIC,
                    DATE_FORMAT(A.ImpactDueDate, "%m/%d/%Y") AS ImpactDueDate,
                    A.ImpactCost,
                    A.ImpactStatus,
                    A.ImpactRemarks,
                    B.Risk_ID
                FROM 
                    rms_importexcel A
                INNER JOIN	
                    rms_risk_register B
                ON 
                    A.FiscalYear = B.FiscalYear
                    AND A.Quarter = B.Quarter
                    AND A.Department = B.Department
                    AND A.Directorate = B.Directorate
                    AND A.Division = B.Division
                    AND A.Objectives = B.Objectives
                    AND A.RiskCategoryLevel1 = B.RiskCategoryL1
                    AND A.RiskCategoryLevel2 = B.RiskCategoryL2
                    AND A.RiskCategoryLevel3 = B.RiskCategoryL3
                    AND A.RiskEvent = B.RiskEvent
                    AND A.InherentLikelihoodCategory = B.InherentLikelihoodCategory
                    AND A.InherentLikelihoodRating = B.InherentLikelihoodRating
                    AND A.InherentLikelihoodJustification = B.InherentLikelihoodJustification
                    AND A.InherentLikelihoodExisitingCtrlCat = B.InherentLikelihoodExisitingCtrlCat
                    AND A.InherentLikelihoodExisitingCtrlInfo = B.InherentLikelihoodExisitingCtrlInfo
                    AND A.InherentLikelihoodPIC = B.InherentLikelihoodPIC
                    AND A.ResidualImpactRating = B.ResidualImpactRating
                    AND A.ResidualLikelihoodRating = B.ResidualLikelihoodRating
                    AND A.ResidualRiskScore = B.ResidualRiskScore
                    AND A.AggFlag = B.AggFlag
                    AND A.AggPriority = B.AggPriority
                    AND A.EnteredBy = B.EnteredBy
                WHERE 
                    A.EnteredBy = ?
                    AND A.ImpactAdditionalControlCategory <> ""
                GROUP BY 
                    A.ImpactAdditionalControlCategory,
                    A.ImpactAdditionalControlDescription, 
                    A.ImpactPIC,
                    ImpactDueDate,
                    A.ImpactCost,
                    A.ImpactStatus,
                    A.ImpactRemarks,
                    B.Risk_ID', [$enteredBy]);
            
            /** Insert to RMS_ADDITIONAL_TREATMENT_LIKELIHOOD **/
            DB::insert(
                'INSERT INTO rms_add_risk_treatment_likelihood
                (
                    LikelihoodAddCtrlCategory,
                    LikelihoodAddCtrlDescription,
                    LikelihoodPIC,
                    LikelihoodDueDate,
                    LikelihoodCost,
                    LikelihoodStatus,
                    LikelihoodRemarks,
                    Risk_ID
                ) 
                SELECT
                    A.LikelihoodAdditionalControlCategory,
                    A.LikelihoodAdditionalControlDescription, 
                    A.LikelihoodPIC,
                    DATE_FORMAT(A.LikelihoodDueDate, "%m/%d/%Y") AS LikelihoodDueDate,
                    A.LikelihoodCost,
                    A.LikelihoodStatus,
                    A.LikelihoodRemarks,
                    B.Risk_ID
                FROM
                    rms_importexcel A
                INNER JOIN
                    rms_risk_register B
                ON
                    A.FiscalYear = B.FiscalYear
                    AND A.Quarter = B.Quarter
                    AND A.Department = B.Department
                    AND A.Directorate = B.Directorate
                    AND A.Division = B.Division
                    AND A.Objectives = B.Objectives
                    AND A.RiskCategoryLevel1 = B.RiskCategoryL1
                    AND A.RiskCategoryLevel2 = B.RiskCategoryL2
                    AND A.RiskCategoryLevel3 = B.RiskCategoryL3
                    AND A.RiskEvent = B.RiskEvent
                    AND A.InherentLikelihoodCategory = B.InherentLikelihoodCategory
                    AND A.InherentLikelihoodRating = B.InherentLikelihoodRating
                    AND A.InherentLikelihoodJustification = B.InherentLikelihoodJustification
                    AND A.InherentLikelihoodExisitingCtrlCat = B.InherentLikelihoodExisitingCtrlCat
                    AND A.InherentLikelihoodExisitingCtrlInfo = B.InherentLikelihoodExisitingCtrlInfo
                    AND A.InherentLikelihoodPIC = B.InherentLikelihoodPIC
                    AND A.ResidualImpactRating = B.ResidualImpactRating
                    AND A.ResidualLikelihoodRating = B.ResidualLikelihoodRating
                    AND A.ResidualRiskScore = B.ResidualRiskScore
                    AND A.AggFlag = B.AggFlag
                    AND A.AggPriority = B.AggPriority
                    AND A.EnteredBy = B.EnteredBy
                WHERE
                    A.EnteredBy = ?
                    AND A.LikelihoodAdditionalControlCategory <> ""
                GROUP BY
                    A.LikelihoodAdditionalControlCategory,
                    A.LikelihoodAdditionalControlDescription, 
                    A.LikelihoodPIC,
                    LikelihoodDueDate,
                    A.LikelihoodCost,
                    A.LikelihoodStatus,
                    A.LikelihoodRemarks,
                    B.Risk_ID',
                [$enteredBy]
            );

            /** DELETE TO IMPORT EXCEL **/
            DB::delete('DELETE FROM rms_importexcel WHERE EnteredBy = ?', [$enteredBy]);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            $errorLine = $e->getLine();
            $errorFile = $e->getFile();

            // Handle the exception or log the information
            // For example, you can log the error message, line number, and file name
            Log::error("Error in file $errorFile on line $errorLine: $errorMessage");

            return response()->json(['error' => "Error in file $errorFile on line $errorLine: $errorMessage"], 500);
        }
    }
}