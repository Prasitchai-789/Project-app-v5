<?php

use App\Models\QAC\Certificate;
use App\Livewire\Test\DataTable;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HRE\Employee;
use App\Livewire\ACC\ReceivePriceLive;
use App\Livewire\HRE\LeaveRequestForm;
use App\Livewire\HRE\LeaveRequestList;
use App\Livewire\ACC\ReceivePriceTable;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GL\GLController;
use App\Livewire\HRE\OvertimeRequestLive;
use App\Http\Controllers\RPO\PalmPurchase;
use App\Http\Controllers\CAR\CarController;
use App\Http\Controllers\CAR\UseCarController;
use App\Http\Controllers\HRE\DocAidController;
use App\Http\Controllers\HRE\IdCardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\HRE\StockHREController;
use App\Http\Controllers\MAR\SalesPlanController;
use App\Http\Controllers\PUR\StockCardController;
use App\Http\Controllers\RPO\ReportRPOController;
use App\Http\Controllers\User\UserViewController;
use App\Http\Controllers\PRO\ProductionController;
use App\Http\Controllers\RPO\GraphPriceController;
use App\Http\Controllers\test\DataTableController;
use App\Http\Controllers\Dashboard\GraphController;
use App\Http\Controllers\MAR\SaleInvoiceController;
use App\Http\Controllers\QAC\CertificateController;
use App\Http\Controllers\Dashboard\RecordController;
use App\Http\Controllers\RPO\AveragePriceController;
use App\Http\Controllers\RPO\SalesProductController;
use App\Http\Controllers\ACC\PurchasePriceController;
use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Dashboard\ReportAllController;
use App\Http\Controllers\Technician\WorkOrderController;
use App\Http\Controllers\Dashboard\GraphTotalPalmController;
use App\Http\Controllers\Dashboard\TableTotalPalmController;
use App\Http\Controllers\Learning\VideoController;
use App\Http\Controllers\QMR\DocumentActionRequestController;
use App\Http\Controllers\Technician\MachineryReportController;
use App\Models\Asset\Asset;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/home', function () {
        return view('home-index');
    })->name('home');
});

//-------- permissions ------//
Route::group(['middleware' => ['auth', 'role:developer|admin']], function () {
    Route::resource('permissions', PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [App\Http\Controllers\PermissionController::class, 'destroy']);

    Route::resource('roles', RoleController::class);
    Route::get('roles/{roleId}/delete', [App\Http\Controllers\RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'addPermissionToRole']);
    Route::put('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'givePermissionToRole']);

    Route::resource('users', UserController::class);
    Route::get('users/{userId}/delete', [App\Http\Controllers\UserController::class, 'destroy']);
});

//-------- CAR ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|user|staff']], function () {
    Route::get('/car-request', [CarController::class, 'carRequest'])->name('car-request');
    Route::get('/car-report', [CarController::class, 'carReport'])->name('car-report');
    Route::get('/car-view/{carReportId}', [CarController::class, 'carView'])->name('car-view');
    Route::get('/use-car', [UseCarController::class, 'useCar'])->name('use-car');
});

//-------- HRE ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-HRE|user-HRE']], function () {
    Route::get('/employee', [Employee::class, 'employee'])->name('employee');
    Route::get('/time-log', [Employee::class, 'timeLog'])->name('time-log');
    Route::get('/id-card', [IdCardController::class, 'idCard'])->name('id-card');
    Route::get('/material', [StockHREController::class, 'material'])->name('material');
    Route::get('/stock-report', [StockHREController::class, 'stockReport'])->name('stock-report');
    Route::get('/stock-card', [StockHREController::class, 'stockCard'])->name('stock-card');
    Route::get('/show/employee', [Employee::class, 'showEmployee'])->name('show.employee');
    Route::get('/employee/view/{employeeViewId}', [Employee::class, 'employeeView'])->name('employee.view');
    Route::get('/employee/leave', [Employee::class, 'employeeLeave'])->name('employee.leave');
    Route::get('/leave-request', [Employee::class, 'leaveRequestForm'])->name('leave.request');
    Route::get('/leave-requests', [Employee::class, 'leaveRequestList'])->name('leave.requests');
    Route::get('/employee-leave-sum', [Employee::class, 'employeeLeaveSum'])->name('employee.leaveSum');
    Route::get('/overtime-list', [Employee::class, 'overTimeList'])->name('overtime.list');
    Route::get('/overtime/report', [Employee::class, 'overTimeReport'])->name('overtime.report');
    Route::get('/employee/dashboard', [Employee::class, 'employeeDashboard'])->name('employee.dashboard');
    Route::get('/docaid', [DocAidController::class,'docaid'])->name('docaid');
    Route::get('/cardaid', [DocAidController::class,'cardaid'])->name('cardaid');
    Route::get('/aid/detail/{detailId}', [DocAidController::class, 'showDetail'])->name('aid.detail');
});

//-------- RPO ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-RPO']], function () {
    Route::get('/palm-purchase', [PalmPurchase::class, 'palmPurchase'])->name('palm-purchase');
    Route::get('/palm-plan', [PalmPurchase::class, 'palmPlan'])->name('palm-plan');
    Route::get('/sales-product', [SalesProductController::class, 'salesProduct'])->name('sales-product');
    Route::get('/report-palm-purchase', [PalmPurchase::class, 'reportPalmPurchase'])->name('report-palm-purchase');
    Route::get('/average-price', [AveragePriceController::class, 'averagePrice'])->name('average-price');
    Route::get('/graph-price', [GraphPriceController::class, 'graphPrice'])->name('graph-price');
    Route::get('/report-purchase', [ReportRPOController::class, 'reportPOInv'])->name('report-purchase');
});

//-------- MAR ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|user-RPO|user-MAR']], function () {
    Route::get('/sales-plan', [SalesPlanController::class, 'salesPlan'])->name('sales-plan');

});

//-------- ACC ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-ACC|user-ACC|admin-RPO']], function () {
    Route::get('/purchase-price', [PurchasePriceController::class, 'purchasePrice'])->name('purchase-price');
    Route::get('/receive-price', [PurchasePriceController::class, 'receivePrice'])->name('receive-price');
});


//-------- Production ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-PRO|user-PRO|Staff-PRO']], function () {
    Route::get('/production', [ProductionController::class, 'Production'])->name('production');
    Route::get('/count-production', [ProductionController::class, 'FFBCountProduction'])->name('count-production');
    Route::get('/report-production', [ProductionController::class, 'reportPro'])->name('report-production');
    Route::get('/count-train', [ProductionController::class, 'countTrain'])->name('count-train');
    Route::get('/set-shift', [ProductionController::class, 'setShift'])->name('set-shift');
});

//-------- Work order ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|user']], function () {
    Route::get('/work-order', [WorkOrderController::class, 'workOrder'])->name('work-order');
});
//-------- Technician ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-PRO|user-PRO|Staff-PRO']], function () {
    Route::get('/machinery', [MachineryReportController::class, 'machinery'])->name('machinery');
    Route::get('/machinery/report/{machineryId}', [MachineryReportController::class, 'machineryReport'])->name('machinery.report');
    Route::get('/machinery/spare-part/{sparePartId}', [MachineryReportController::class, 'sparePart'])->name('spare-part');
    Route::get('/machinery/list-spare-part/', [MachineryReportController::class, 'listSparePart'])->name('list-spare-part');
});

//-------- Dashboard ------//
Route::group(['middleware' => ['auth', 'role:developer']], function () {
    Route::get('/graph-palm', [GraphController::class, 'graphPalmPuchase'])->name('graph-palm');
    Route::get('/table-palm', [TableTotalPalmController::class, 'tableTotalPalm'])->name('table-palm');
    Route::get('/graph-total-palm', [GraphTotalPalmController::class, 'graphTotalPalm'])->name('graph-total-palm');
    Route::get('/report-all', [ReportAllController::class, 'reportAll'])->name('report-all');
    Route::get('/test', [DataTableController::class, 'test'])->name('test');
    Route::get('/stock/record', [RecordController::class, 'stockRecordForm'])->name('stock.record');
    Route::get('/dashboard/all', [RecordController::class, 'dashboard'])->name('dashboard.all');
    Route::get('/gl/report', [GLController::class,'reportGL'])->name('gl.report');
    Route::get('/sales-invoice', [SaleInvoiceController::class, 'saleInvoice'])->name('sales-invoice');
});

//-------- GM ------//
Route::group(['middleware' => ['auth', 'role:developer|GM']], function () {
    Route::get('/graph-palm', [GraphController::class, 'graphPalmPuchase'])->name('graph-palm');
    Route::get('/table-palm', [TableTotalPalmController::class, 'tableTotalPalm'])->name('table-palm');
    Route::get('/graph-total-palm', [GraphTotalPalmController::class, 'graphTotalPalm'])->name('graph-total-palm');
    Route::get('/report-all', [ReportAllController::class, 'reportAll'])->name('report-all');
    // Route::get('/test', [DataTableController::class, 'test'])->name('test');
    // Route::get('/stock/record', [RecordController::class, 'stockRecordForm'])->name('stock.record');
    Route::get('/dashboard/all', [RecordController::class, 'dashboard'])->name('dashboard.all');
    // Route::get('/gl/report', [GLController::class,'reportGL'])->name('gl.report');
});

//-------- QMR ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|user|admin-QMR|user-QMR']], function () {
    Route::get('/document-action', [DocumentActionRequestController::class, 'documentAction'])->name('document-action');
    Route::get('/master-list', [DocumentActionRequestController::class, 'masterList'])->name('master-list');
});

Route::get('/table-user', [DataTableController::class, 'dataTable'])->name('table-user');
Route::get('/employee/table', [DataTableController::class, 'employeeTable'])->name('employee/table');

//-------- User ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-HRE|user-HRE|user']], function () {
    Route::get('/employee/leave', [Employee::class, 'employeeLeave'])->name('employee.leave');
    Route::get('/leave-form', [Employee::class, 'leaveRequestForm'])->name('leave.form');
    Route::get('/leave-list', [Employee::class, 'leaveRequestList'])->name('leave.list');
    Route::get('/employee/leave/list', [UserViewController::class, 'employeeLeaveList'])->name('employee.leave.list');
    Route::get('/employee/view/{employeeViewId}', [Employee::class, 'employeeView'])->name('employee.view');
    Route::get('/overtime-request', [UserViewController::class, 'overtimeRequest'])->name('overtime.request');
    Route::get('/overtime/user', [UserViewController::class, 'overtimeUser'])->name('overtime.user');
    Route::get('/overtime/all', [UserViewController::class, 'overtimeUserAll'])->name('overtime.all');
});


//-------- PUR ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-HRE|user-HRE|user']], function () {
    Route::get('/products', [StockCardController::class, 'ProductList'])->name('products');
    Route::get('/inventory/transaction', [StockCardController::class, 'StockTransaction'])->name('inventory.transaction');

});

//-------- QAC ------//
Route::group(['middleware' => ['auth', 'role:developer|admin|admin-QAC|user-QAC']], function () {
    Route::get('/certificate', [CertificateController::class, 'Certificate'])->name('certificate');
    Route::get('/certificate/kn', [CertificateController::class, 'CertificateKN'])->name('certificate.kn');
    Route::get('/oil/calculator', [CertificateController::class, 'oilMoistureCalculator'])->name('oil.calculator');
    Route::get('/ffb/calculator', [CertificateController::class, 'FfbCalculator'])->name('ffb.calculator');

});

//-------- Asset ------//
Route::group(['middleware' => ['auth', 'role:developer|admin']], function () {
    Route::get('/asset', [AssetController::class, 'asset'])->name('asset');
    Route::get('/asset/information/', [AssetController::class, 'assetInformation'])->name('asset.information');
    Route::get('/asset/information/table', [AssetController::class, 'assetInformationTable'])->name('asset.information.table');
    Route::get('/computer', [AssetController::class, 'computer'])->name('computer');
    Route::get('/windows', [AssetController::class, 'windows'])->name('windows');
    Route::get('/office', [AssetController::class, 'office'])->name('office');
    Route::get('/asset/view/{assetId}', [AssetController::class, 'assetView'])->name('asset.view');
    Route::get('/computer/view/{comId}', [AssetController::class, 'comView'])->name('computer.view');

});


Route::group(['middleware' => ['auth', 'role:developer|admin|GM|admin-HRE|user-HRE|user']], function () {
    Route::get('/learning', [VideoController::class, 'learning'])->name('learning');
    Route::get('/learning/form', [VideoController::class, 'learningForm'])->name('learning.form');
    Route::get('/learning/palm', [VideoController::class, 'learningPalm'])->name('learning.palm');

});




// Route::get('/export-aids', function () {
//     $start = request('start_date');
//     $end = request('end_date');

//     return Excel::download(new AidsExport($start, $end), 'aid-documents.xlsx');
// });
