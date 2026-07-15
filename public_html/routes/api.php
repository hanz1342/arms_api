<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DirectorateController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ImpactCategoryController;
use App\Http\Controllers\RiskAggASECWideController;
use App\Http\Controllers\RiskAggDepartmentController;
use App\Http\Controllers\RiskAggDirectorateController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\RiskMatrixController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    // 'middleware' => 'api',
    // 'prefix' => 'auth'
], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
    Route::post('change_password', [AuthController::class, 'changePassword']);
    Route::post('reset_password', [AuthController::class, 'resetPassword']);
});

Route::group([
    'middleware' => 'auth:api',
], function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('dashboard/risk_count', [DashboardController::class, 'riskCount']);
    Route::get('dashboard/risk_treatment_by_categories', [DashboardController::class, 'getRiskTreatmentByCategory']);
    Route::get('dashboard/risk_summaries', [DashboardController::class, 'getRiskSummary']);
    Route::get('dashboard/risk_treatment_details', [DashboardController::class, 'getRiskTreatmentDetails']);
    Route::get('dashboard/select_options', [DashboardController::class, 'getSelectOptions']);
    Route::get('employee/select_options', [SettingController::class, 'getEmployeeSelectOptions']);
    Route::get('roles/select_options', [SettingController::class, 'getRoleSelectOptions']);
    Route::get('risk_details/select_options', [SettingController::class, 'getRiskDetailSelectOptions']);
    Route::get('risks/select_options', [SettingController::class, 'getRiskSelectOptions']);
    Route::get('directorate/select_options', [SettingController::class, 'getDirectorateSelectOptions']);
    Route::get('division/select_options', [SettingController::class, 'getDivisionSelectOptions']);
    Route::get('categories_level1', [SettingController::class, 'getCategoriesLevel1']);
    Route::get('risk/directorates', [SettingController::class, 'getDirectorates']);
    Route::get('risk/divisions', [SettingController::class, 'getDivisions']);
    Route::get('categories_level2', [SettingController::class, 'getCategoriesLevel2']);
    Route::get('categories_level3', [SettingController::class, 'getCategoriesLevel3']);
    Route::resource('categories', CategoryController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('impact_categories', ImpactCategoryController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('divisions', DivisionController::class);
    Route::resource('directorates', DirectorateController::class);
    Route::resource('cycles', CycleController::class);
    Route::get('all_cycles', [CycleController::class, 'getAllCycles']);
    Route::resource('roles', RoleController::class);
    Route::get('scopes', [AuthController::class, "getScopes"]);
    
    Route::post('risks/import', [RiskController::class, 'import']);
    Route::post('risks_export', [RiskController::class, 'export']);
    Route::resource('risks', RiskController::class);
    Route::put('mark_risk_as_cancelled/{id}', [RiskController::class, 'markAsCancelled']);
    Route::put('mark_risk_as_active/{id}', [RiskController::class, 'markAsActive']);
    Route::put('cancel_risk/{id}', [RiskController::class, 'cancelRisk']);

    Route::resource('risks_agg_directorate', RiskAggDirectorateController::class);
    Route::get('get_risks_agg_directorate_by_options', [RiskAggDirectorateController::class, 'getRiskAggDirectorateByOptions']);

    Route::resource('risks_agg_department', RiskAggDepartmentController::class);
    Route::get('get_risks_agg_department_by_options', [RiskAggDepartmentController::class, 'getRiskAggDepartmentByOptions']);

    Route::resource('risks_agg_asec_wide', RiskAggASECWideController::class);
    Route::get('get_risks_agg_asec_wide_by_options', [RiskAggASECWideController::class, 'getRiskAggASECWideByOptions']);

    Route::get('risks_matrix', [RiskMatrixController::class, 'index']);
    Route::get('risks_matrix_detail', [RiskMatrixController::class, 'getRiskMatrixDetails']);
    Route::get('risks_matrix_count', [RiskMatrixController::class, 'riskMatrixCount']);
    // Route::get('risks_migrate', [RiskController::class, 'migrateData']);
});

Route::post('accounts/login', [AuthController::class, 'authenticate']);
Route::post('accounts/register', [AuthController::class, 'register']);
Route::post('register',[AuthController::class,'register']);
Route::get('unauthorized', [AuthController::class, 'unauthorized'])->name('unauthorized');
Route::post('logout', [AuthController::class,'logout']);
Route::get('/clear-config-cache', function () {
    Artisan::call('config:cache');
    return 'Config cache cleared';
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

