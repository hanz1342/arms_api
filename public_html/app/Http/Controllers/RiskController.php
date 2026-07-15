<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\BaseController;
use App\Exports\RisksExport;
use App\Imports\RisksImport;
use App\Repositories\RiskRepository;
use App\Repositories\MigrateRiskRepository;

class RiskController extends BaseController
{
    
    private $repository;
    private $migrateRiskRepository;

    public function __construct(
        RiskRepository $repository,
        MigrateRiskRepository $migrateRiskRepository
    ) {
        $this->repository = $repository;
        $this->migrateRiskRepository = $migrateRiskRepository;
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $option = $request->only(
            'fiscalYear', 
            'riskEvent', 
            'search', 
            'riskId', 
            'quarter', 
            'department', 
            'directorate', 
            'division', 
            'aggFlag', 
            'inherentRiskScoreDes', 
            'residualRiskScoreDes', 
            'riskStatus', 
            'riskStatuses',
            'sortColumn',
            'sortType'
        );
        return $this->repository->getMany($option);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return response()->json($this->repository->createOrUpdate($request->all(), request()->user()));
    }

    /**
     * Store a newly imported resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function import(Request $request) {
        if ($request->hasFile('file')) {
            $request->file->storeAs('imports', 'filename.xlsx');
            Excel::import(new RisksImport($this->repository->getProfile(request()->user())->EmployeeID), 'imports/filename.xlsx');
            Storage::delete('imports/filename.xlsx');

            return response()->json(['message' => 'SUCCESS']);
        } else {
            return response()->json(['error' => 'NO.FILE']);
        }
    }

    /**
     * Export the resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function export() {
        $currentDateTime = now();
        $formattedDateTime = $currentDateTime->format('YmdHis');
        return Excel::download(new RisksExport, "RiskDetails_$formattedDateTime.xlsx");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        return $this->repository->getRiskById($id, $request->searchDraft);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return response()->json($this->repository->createOrUpdate($request->all(), request()->user(), $id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function markAsCancelled($id)
    {
        return response()->json($this->repository->markRiskAsCancelled($id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function markAsActive($id)
    {
        return response()->json($this->repository->markRiskAsActive($id));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function cancelRisk($id)
    {
        return $this->repository->cancelDraft($id);
    }
    
    public function migrateData() {
        return $this->migrateRiskRepository->carryForwardData();
    }
}
