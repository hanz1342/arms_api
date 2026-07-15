<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\EmployeeRepository;

class EmployeeController extends BaseController {
    private EmployeeRepository $repository;
    public function __construct(
        EmployeeRepository $repository
    ) {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $options = $request->only('search', 'department', 'directorate', 'division', 'status', 'roleId', 'sortColumn', 'sortType');
        return $this->responses($this->repository->getMany($options));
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
        $data = $request->only(
            'Firstname',
            'Lastname',
            'Middlename',
            'EmployeeName',
            'Department',
            'Directorate',
            'Division',
            'EmailID',
            'email',
            'Position',
            'Password',
            'Active',
            'roleIds'
        );
        
        return response()->json($this->repository->create($data));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return $this->repository->getById($id);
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
        $data = $request->only(
            'Firstname',
            'Lastname',
            'Middlename',
            'EmployeeName',
            'Department',
            'Directorate',
            'Division',
            'EmailID',
            'email',
            'Position',
            'Password',
            'Active',
            'roleIds'
        );

        return response()->json($this->repository->update($data, $id));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->repository->destroy($id);
        return response()->json(['message' => 'SUCCESS']);
    }
}