<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Repositories\SettingRepository;

class SettingController extends BaseController {
    
    public function __construct(
        private SettingRepository $repository
    ) {}

    /**
     * Get select options data for dashboard form
     */
    public function getEmployeeSelectOptions() {
        return $this->responses($this->repository->getEmployeeSelectOptions());
    }

    /**
     * Get select options data for dashboard form
     */
    public function getRoleSelectOptions() {
        return $this->responses($this->repository->getRoleSelectOptions());
    }

    /**
     * Get select options data for dashboard form
     */
    public function getRiskDetailSelectOptions() {
        return $this->responses($this->repository->getRiskDetailSelectOptions());
    }

    /**
     * Get select options data for dashboard form
     */
    public function getRiskSelectOptions() {
        return $this->responses($this->repository->getRiskSelectOptions());
    }

    /**
     * Get category level 1
     */
    public function getCategoriesLevel1() {
        return $this->responses($this->repository->getCategoriesLevel1());
    }

    /**
     * Get category level 2
     */
    public function getCategoriesLevel2(Request $request) {
        return $this->responses($this->repository->getCategoriesLevel2($request->level1));
    }

    /**
     * Get category level 3
     */
    public function getCategoriesLevel3(Request $request) {
        return $this->responses($this->repository->getCategoriesLevel3($request->level2));
    }
}