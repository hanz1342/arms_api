<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Repositories\RiskAggASECWideRepository;
use App\Repositories\ImpactRiskRepository;
use App\Repositories\LikeLihoodRiskRepository;

class RiskAggASECWideController extends BaseController
{
    
    public function __construct(
        private RiskAggASECWideRepository $repository,
        private ImpactRiskRepository $impactRiskRepository,
        private LikeLihoodRiskRepository $likeLihoodRiskRepository,
    ) {}


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $option = $request->only('fiscalYear', 'riskEvent', 'search', 'quarter', 'department', 'directorate', 'division', 'aggFlag');
        return $this->repository->getMany($option);
    }

    /**
     * get risk agg ASEC Wide by options
     */
    public function getRiskAggASECWideByOptions(Request $request) {
        $option = $request->only('directorate', 'quarter', 'fiscalYear', 'riskCategoryL1', 'riskCategoryL2' , 'riskCategoryL3');
        return $this->repository->getRiskAggASECWideByOptions($option);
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
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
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
        $aggregatedBy = $this->repository->getProfile(request()->user())->EmployeeID;
        
        return response()->json($this->repository->updateRisks($request->risks, $aggregatedBy));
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
}
