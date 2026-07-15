<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\RiskMatrixRepository;

class RiskMatrixController extends BaseController {
    
    private $repository;

    public function __construct(RiskMatrixRepository $repository) {
        $this->repository = $repository;
    }

    /**
     * Get count risk
     */
    public function riskMatrixCount(Request $request)
    {
        $option = $this->repository->getRequest($request);
        return $this->responses($this->repository->getRiskMatrixCount($option));
    }

    /**
     * Get risk matrix
     */
    public function index(Request $request)
    {
        $option = $this->repository->getRequest($request);
        return $this->responses($this->repository->getRiskMatrix($option));
    }

    /**
     * Get risk matrix details
     */
    public function getRiskMatrixDetails(Request $request)
    {
        $option = $this->repository->getRequest($request);
        return $this->responses($this->repository->getRiskSummaryDetails($option));
    }
}