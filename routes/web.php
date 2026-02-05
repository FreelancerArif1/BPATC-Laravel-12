<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\SupplierController;
use App\Models\Company;
use App\Models\JobParticipant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Backend\JobController;
use App\Http\Controllers\Backend\ItemController;
use App\Http\Controllers\Backend\ItemDetailsController;

use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\EventController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\WorkflowController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ItemStockController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Backend\EquipmentsController;
use App\Http\Controllers\Backend\MaintancesController;
use App\Http\Controllers\Backend\PreferenceController;
use App\Http\Controllers\Backend\JobReviewrsController;
use App\Http\Controllers\Backend\MaintenanceController;
use App\Http\Controllers\Backend\ParticipantController;
use App\Http\Controllers\Backend\RequisitionController;
use App\Http\Controllers\Backend\ItemCategoryController;
use App\Http\Controllers\Backend\CallForNoticeController;
use App\Http\Controllers\Backend\CustomOptionsController;
use App\Http\Controllers\WorkflowSetupController;
use App\Http\Controllers\Backend\JobCustomOptionController;
use App\Http\Controllers\Backend\LandingPageSetupController;
use App\Http\Controllers\Backend\PrintingPriceController;

use App\Http\Controllers\Backend\JobCustomOptionsSetupController;
use App\Http\Controllers\Backend\JobParticipantDetailsController;
use App\Http\Controllers\Frontend\JobController as FrontendJobController;
use App\Http\Controllers\Frontend\EventController as FrontendEventController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::get('register', 'registration')->name('register');
    Route::get('reset-password', 'forgotPassword');
    Route::any('reset-otp-send', 'resetOtpSend');
    Route::any('change-password', 'otp');
});

// Auth route
Route::post('login-post', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('signup', [LoginController::class, 'signup'])->name('registration.post');
Route::get('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

// admin route start
Route::get('/admin', function () {
    if (Auth::user()) {
        return redirect()->route('admin.index');
    } else {
        return view('auth.pages.login');
    }
})->name('admin');


Route::get('/sso-login', [LoginController::class, 'externalLogin'])->name('sso-login');


Route::get('/testemail', function () {
    $data = [
        'participant' => [
            "id" => "RP2448",
            "order_id" => null,
            "product_id" => null,
            "reference_id" => null,
            "type" => "Application",
            "quantity" => null,
            "unit_price" => null,
            "company_id" => null,
            "status" => 1,
            "ancestor_id" => null,
            "created_at" => "2024-10-07T10:53:55.000000Z",
            "updated_at" => "2024-10-10T12:33:37.000000Z",
            "discount_type" => null,
            "budget" => 200000.0,
            "discount" => null,
            "subtotal" => null,
            "revised_proposal" => "uploads/job-proposal/172838456167050e3120219Call for Research Proposal Notice (1).pdf",
            "rapporteur_report" => "uploads/job-proposal/17283654406704c38066fa0Call for Research Proposal Notice (1).pdf",
            "proposal_file" => "uploads/job-proposal/17283654406704c38066fa0Call for Research Proposal Notice (1).pdf",
            "cv_of_researcher" => "uploads/job-proposal/17283654406704c38066fa0Call for Research Proposal Notice (1).pdf",
            "research_team" => "uploads/job-proposal/17283654406704c38066fa0Call for Research Proposal Notice (1).pdf",
            "topic_name" => "Workforce Development and Employment Generation",
            "research_team_info" => [
                "name" => "sdfsd",
                "phone" => "sadasd",
                "email" => "sadasda@gmail.com",
                "designation" => "asdasd"
            ]
        ],
        'message' => "All documents and budget are send to you, please check.",
        'participant_user' => [
            "id" => "2790",
            "type" => "Researcher",
            "job_id" => "5",
            "assessment_id" => null,
            "reviewer_id" => null,
            "name" => "testuser1",
            "email" => "testuser1@gmail.com",
            "phone" => "235324523",
            "designation" => null,
            "status" => 1,
            "created_at" => "2024-06-06T13:52:39.000000Z",
            "updated_at" => "2024-06-06T13:54:33.000000Z"
        ],
        'teams' => [
            [
                "name" => "sdfsd",
                "phone" => "sadasd",
                "email" => "sadasda@gmail.com",
                "designation" => "asdasd"
            ]
        ],
        'type' => 'Application',
        'form_link' => '/',
        'note' => 'note',
    ];

    return view('mails.send-repartments', compact('data'));
});

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    // profile
    Route::get('profile', [LoginController::class, 'adminProfile'])->name('admin.profile');
    Route::post('profile/update', [LoginController::class, 'adminProfileUpdate'])->name('admin.profile.update');
    Route::get('profile/setting', [LoginController::class, 'adminProfileSetting'])->name('admin.profile.setting');
    Route::post('profile/change/password', [LoginController::class, 'adminChangePassword'])->name('admin.change.password');

    // dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.index');
    Route::get('dashboard-get-data', [DashboardController::class, 'getData'])->name('admin.dashboard.get.data');

    // user routes
    Route::group(['prefix' => '/user'], function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/get/list', [UserController::class, 'getList']);
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::any('/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::get('/delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
        Route::post('/change', [UserController::class, 'changePassword'])->name('admin.user.changepassword');

        Route::get('/{id}', [UserController::class, 'userDetails'])->name('admin.user.details');
        Route::get('/details/get/list', [UserController::class, 'getDetailList']);

        Route::get('/ajax/change/region', [UserController::class, 'ajaxChangeRegion'])->name('ajax.change.region');
    });

    //  role routes
    Route::group(['prefix' => '/role'], function () {
        Route::get('/generate/right/{mdule_name}', [RoleController::class, 'generate'])->name('admin.role.right.generate');

        Route::get('/', [RoleController::class, 'index'])->name('admin.role');
        Route::get('/get/role/list', [RoleController::class, 'getRoleList']);
        Route::get('/create', [RoleController::class, 'create'])->name('admin.role.create');
        Route::post('/store', [RoleController::class, 'store'])->name('admin.role.store');
        Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('admin.role.edit');
        Route::any('/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
        Route::get('/delete/{id}', [RoleController::class, 'delete'])->name('admin.role.delete');

        Route::get('/right', [RoleController::class, 'right'])->name('admin.role.right');
        Route::get('/get/right/list', [RoleController::class, 'getRightList']);
        Route::post('/right/store', [RoleController::class, 'rightStore'])->name('admin.role.right.store');
        Route::get('/right/edit/{id}', [RoleController::class, 'editRight'])->name('admin.role.right.edit');
        Route::any('/right/update/{id}', [RoleController::class, 'roleRightUpdate'])->name('admin.role.right.update');
        Route::get('/right/delete/{id}', [RoleController::class, 'rightDelete'])->name('admin.role.right.delete');
    });



    Route::group(['prefix' => '/setting'], function () {
        Route::get('/general', [SettingController::class, 'general'])->name('admin.setting.general');
        Route::get('/static-content', [SettingController::class, 'staticContent'])->name('admin.setting.static.content');
        Route::get('/legal-content', [SettingController::class, 'legalContent'])->name('admin.setting.legal.content');
        Route::post('/update', [SettingController::class, 'update'])->name('admin.setting.update');
        Route::get('/change-language', [SettingController::class, 'changeLanguage'])->name('admin.setting.change.language');

        // landing page dynamic setup routes
        Route::get('/general/landing/page', [LandingPageSetupController::class, 'general_landing_page'])->name('admin.setting.general.page');
        Route::get('/general/landing/hero/page', [LandingPageSetupController::class, 'hero_setup_section'])->name('admin.setting.hero.section');
    });


    Route::group(['prefix' => '/preference'], function () {
        Route::get('/', [PreferenceController::class, 'index'])->name('admin.preference.all');
        Route::get('/get/list', [PreferenceController::class, 'getList'])->name('admin.preference.list');
        Route::get('/create', [PreferenceController::class, 'create'])->name('admin.preference.create');
        Route::post('/store', [PreferenceController::class, 'store'])->name('admin.preference.store');
        Route::get('/edit', [PreferenceController::class, 'edit'])->name('admin.preference.edit');
        Route::post('/update', [PreferenceController::class, 'update'])->name('admin.preference.update');
        Route::post('/delete', [PreferenceController::class, 'destroy'])->name('admin.preference.destroy');
    });


    // custom options configure routes
    Route::group(['custom_option' => '/custom/options'], function () {
        Route::get('/', [CustomOptionsController::class, 'index'])->name('admin.custom.options.all');
        Route::get('/get/list', [CustomOptionsController::class, 'getList'])->name('admin.custom.options.list');
        Route::get('/create', [CustomOptionsController::class, 'create'])->name('admin.custom.options.create');
        Route::post('/store', [CustomOptionsController::class, 'store'])->name('admin.custom.options.store');
        Route::get('/edit', [CustomOptionsController::class, 'edit'])->name('admin.custom.options.edit');
        Route::post('/update', [CustomOptionsController::class, 'update'])->name('admin.custom.options.update');
        Route::post('/delete', [CustomOptionsController::class, 'destroy'])->name('admin.custom.options.destroy');
        Route::get('/admin/custom-options/fetchValue', [CustomOptionsController::class, 'fetchValue'])->name('admin.custom.options.fetchValue');
    });


    Route::group(['prefix' => '/participant'], function () {
        Route::get('/', [ParticipantController::class, 'index'])->name('admin.participant.index');
        Route::get('/get/list', [ParticipantController::class, 'getList'])->name('admin.participant.list');
        Route::post('/store', [ParticipantController::class, 'store'])->name('admin.participant.store');
        Route::get('/edit', [ParticipantController::class, 'edit'])->name('admin.participant.edit');
        Route::any('/update', [ParticipantController::class, 'update'])->name('admin.participant.update');
        Route::post('/delete', [ParticipantController::class, 'delete'])->name('admin.participant.delete');
        Route::get('/get-notice-steps/{id}', [ParticipantController::class, 'getStepByNotice'])->name('admin.participant.get.steps');

        Route::get('/reports', [JobParticipantDetailsController::class, 'reports'])->name('admin.participant.reports');
        Route::any('/report/update', [JobParticipantDetailsController::class, 'reportupdate'])->name('admin.participant.report.update');
    });


    // Items-category
    // Route::resource('item-categories', ItemCategoryController::class)->parameters(['item-categories' => 'itemCategory']);
    Route::group(['prefix' => '/item-categories'], function () {
        Route::get('/', [ItemCategoryController::class, 'index'])->name('admin.items.categories.index');
        Route::get('/get/list', [ItemCategoryController::class, 'getList'])->name('admin.items.categories.list');
        Route::post('/store', [ItemCategoryController::class, 'store'])->name('admin.items.categories.store');
        Route::get('/edit', [ItemCategoryController::class, 'edit'])->name('admin.items.categories.edit');
        Route::any('/update', [ItemCategoryController::class, 'update'])->name('admin.items.categories.update');
        Route::post('/delete', [ItemCategoryController::class, 'delete'])->name('admin.items.categories.delete');
    });

    //Parent Items-category option fetch after ajax reload
    Route::get('/items/categories/parents', function () {
        return \App\Models\ItemCategory::whereNull('parent_id')->get();
    })->name('admin.items.categories.parents');


    // Items
    Route::group(['prefix' => '/items'], function () {
        Route::get('/', [ItemController::class, 'index'])->name('admin.items.index');
        Route::get('/get/list', [ItemController::class, 'getList'])->name('admin.items.list');
        Route::post('/store', [ItemController::class, 'store'])->name('admin.items.store');
        Route::get('/edit/{id}', [ItemController::class, 'edit'])->name('admin.items.edit');
        Route::any('/update/{id}', [ItemController::class, 'update'])->name('admin.items.update');
        Route::delete('/delete/{id}', [ItemController::class, 'delete'])->name('admin.items.delete');
        Route::get('/items/categories/subcategories', [ItemController::class, 'getSubcategories'])->name('admin.items.categories.subcategories');
    });

    // Items Details
    Route::group(['prefix' => '/items-details'], function () {
        Route::get('/show/{id}', [ItemDetailsController::class, 'show'])->name('admin.items.datails.show');
        Route::get('/', [ItemDetailsController::class, 'index'])->name('admin.items.details.index');
        Route::get('/get/list', [ItemDetailsController::class, 'getList'])->name('admin.items.datails.list');
        Route::post('/store', [ItemDetailsController::class, 'store'])->name('admin.items.datails.store');
        Route::get('/edit/{id}', [ItemDetailsController::class, 'edit'])->name('admin.items.datails.edit');

        Route::any('/update/{id}', [ItemDetailsController::class, 'update'])->name('admin.items.datails.update');
        Route::delete('/delete/{id}', [ItemDetailsController::class, 'delete'])->name('admin.items.datails.delete');
        Route::get('/items-details/categories/subcategories', [ItemDetailsController::class, 'getSubcategories'])->name('admin.items.datails.categories.subcategories');
    });

    // items-stock
    Route::group(['prefix' => '/items-stock'], function () {
        Route::get('/', [ItemStockController::class, 'index'])->name('admin.items.stock.index');
        Route::get('/get/list', [ItemStockController::class, 'getList'])->name('admin.items.stock.list');
        Route::post('/store', [ItemStockController::class, 'store'])->name('admin.items.stock.store');
        Route::get('/edit/{id}', [ItemStockController::class, 'edit'])->name('admin.items.stock.edit');
        Route::get('/show/{id}', [ItemStockController::class, 'show'])->name('admin.items.stock.show');
        Route::get('/multiple-show/{id}', [ItemStockController::class, 'showMutiple'])->name('admin.items.stock.showMutiple');
        Route::any('/update', [ItemStockController::class, 'update'])->name('admin.items.stock.update');
        Route::post('/delete', [ItemStockController::class, 'delete'])->name('admin.items.stock.delete');
        Route::get('/get-items/{categoryId}', [ItemController::class, 'getItemsByCategory'])->name('items.get');
        // Route::get('/generate-serial', [ItemStockController::class, 'generateSerial'])->name('generate.serial');
        Route::post('/items/stock/updateStatus', [ItemStockController::class, 'updateStatus'])->name('admin.items.stock.updateStatus');
    });

    Route::group(['prefix' => '/requisition-form'], function () {
        Route::get('/', [RequisitionController::class, 'index'])->name('admin.requisition.stock.index');
        Route::get('/maintenance', [RequisitionController::class, 'maintenanceindex'])->name('admin.maintenance.stock.index');
        Route::get('/get/list', [RequisitionController::class, 'getList'])->name('admin.requisition.stock.list');
        Route::get('/create', [RequisitionController::class, 'create'])->name('admin.requisition.stock.create');
        Route::post('/store', [RequisitionController::class, 'store'])->name('admin.requisition.stock.store');
        Route::get('/edit/{id}/{type?}', [RequisitionController::class, 'edit'])->name('admin.requisition.stock.edit');
        Route::get('/show/{id}/{type?}', [RequisitionController::class, 'show'])->name('admin.requisition.stock.show');
        Route::put('/update/{id}', [RequisitionController::class, 'update'])->name('admin.requisition.stock.update');
        Route::post('/delete', [RequisitionController::class, 'delete'])->name('admin.requisition.stock.delete');
        Route::get('/get-items/{categoryId}', [ItemController::class, 'getItemsByCategory'])->name('items.get');
        Route::get('/generate-serial', [RequisitionController::class, 'generateSerial'])->name('generate.serial');

        Route::get('/get-item-stocks', [RequisitionController::class, 'getItemStockOptions'])->name('admin.requisition.getItemStocks');
        Route::get('/get-dynamic-items', [RequisitionController::class, 'getDynamicItems'])->name('admin.requisition.getDynamicItems');
        Route::get('/requisition-items/{userId}', [RequisitionController::class, 'getRequisitionItems'])->name('requisition.items');

        Route::post('/requisition/update-status', [RequisitionController::class, 'updateStatus'])->name('admin.requisition.updateStatus');
        Route::post('/requisition/update-cancelstatus', [RequisitionController::class, 'updateCancelStatus'])->name('admin.requisition.updateCancelStatus');
        Route::any('/requisition/approve/{requisition}', [RequisitionController::class, 'approveRequisition'])->name('admin.requisition.stock.approve');
    });


    // Rent Return Route
    Route::post('/requisitions/rent/return-all', [RequisitionController::class, 'returnAllRentItems'])->name('requisitions.rent.return-all');
    // Printing Job
    Route::patch('/requisitions/{requisition}/approve', [RequisitionController::class, 'approve'])
        ->name('requisitions.approve');

    Route::patch('/requisitions/{requisition}/reject', [RequisitionController::class, 'reject'])
        ->name('requisitions.reject');



    // equipments
    Route::group(['prefix' => '/equipments'], function () {
        Route::get('/', [EquipmentsController::class, 'index'])->name('admin.equipments.stock.index');
        Route::get('/get/list', [EquipmentsController::class, 'getList'])->name('admin.equipments.stock.list');
        Route::any('/store', [EquipmentsController::class, 'store'])->name('admin.equipments.stock.store');
        Route::get('/create', [EquipmentsController::class, 'create'])->name('admin.equipments.stock.create');
        Route::get('/edit/{id}', [EquipmentsController::class, 'edit'])->name('admin.equipments.stock.edit');
        Route::get('/show/{id}', [EquipmentsController::class, 'show'])->name('admin.equipments.stock.show');
        Route::any('/update', [EquipmentsController::class, 'update'])->name('admin.equipments.stock.update');
        Route::post('/delete', [EquipmentsController::class, 'delete'])->name('admin.equipments.stock.delete');
        Route::get('/get-items/{categoryId}', [ItemController::class, 'getItemsByCategory'])->name('items.get');
        Route::get('/generate-serial', [EquipmentsController::class, 'generateSerial'])->name('generate.serial');
        Route::get('/requisitions/{id}', [EquipmentsController::class, 'fetchRequisitionDetails'])->name('requisitions.details');
        Route::get('/approval-modal/{id}', [EquipmentsController::class, 'approvalModal'])->name('admin.equipments.approval.modal');
        Route::get('/requisitions-show/{requisition}', [EquipmentsController::class, 'getRequisitionDetails'])->name('requisitions.show');
    });


    Route::group(['prefix' => '/maintenances'], function () {
        Route::get('/', [MaintenanceController::class, 'index'])->name('admin.maintenances.stock.index');
        Route::get('/get/list', [MaintenanceController::class, 'getList'])->name('admin.maintenances.stock.list');
        Route::post('/store', [MaintenanceController::class, 'store'])->name('admin.maintenances.stock.store');
        Route::get('/create', [MaintenanceController::class, 'create'])->name('admin.maintenances.stock.create');
        Route::get('/edit/{id}', [MaintenanceController::class, 'edit'])->name('admin.maintenances.stock.edit');
        Route::get('/show/{id}', [MaintenanceController::class, 'show'])->name('admin.maintenances.stock.show');
        Route::any('/update', [MaintenanceController::class, 'update'])->name('admin.maintenances.stock.update');
        Route::post('/delete', [MaintenanceController::class, 'delete'])->name('admin.maintenances.stock.delete');
        Route::get('/get-items/{categoryId}', [ItemController::class, 'getItemsByCategory'])->name('items.get');
        Route::get('/generate-serial', [EquipmentsController::class, 'generateSerial'])->name('generate.serial');
        Route::get('/requisitions/{id}', [MaintenanceController::class, 'fetchRequisitionDetails'])->name('maintenance.requisitions.details');
        Route::get('/maintenances-requisitions-show/{id}', [MaintenanceController::class, 'getRequisitionDetails'])->name('maintenance.requisitions.show');
        Route::get('/maintenances-requisitions-show-damage/{id}', [MaintenanceController::class, 'MaintenanceshowDamage'])->name('maintenance.requisitions.showDamage');
        Route::get('/maintenances-requisitions-show-damage_two/{id}', [MaintenanceController::class, 'MaintenanceshowDamage_two'])->name('maintenance.requisitions.showDamage_two');
        Route::post('/maintenance/replace/{id}', [MaintenanceController::class, 'markAsDamaged'])
            ->name('maintenance.replace');
    });

    Route::group(['prefix' => '/issue'], function () {
        Route::get('/product', [IssueController::class, 'index'])->name('admin.issue.index');
        Route::get('/get/list', [IssueController::class, 'getList'])->name('admin.issue.getList');
        Route::get('/rental', [IssueController::class, 'rental'])->name('admin.issue.rental');
        Route::get('/printing-job', [IssueController::class, 'printing_job'])->name('admin.issue.printing-job');
        Route::get('/return', [IssueController::class, 'return'])->name('admin.issue.return');
        Route::get('/replacement', [IssueController::class, 'replace'])->name('admin.issue.replace');
        Route::get('/hiring', [IssueController::class, 'hiring_requisition'])->name('admin.issue.hiring-requisition');
    });

    //Vendor & Organization Management
    Route::group(['prefix' => '/vendor-organization'], function () {
        Route::resource('companies', CompanyController::class);
        Route::get('/company/list', [CompanyController::class, 'compnaList'])->name('admin.company.list');
        Route::resource('departments', DepartmentController::class);
        Route::get('department/list', [DepartmentController::class, 'departmentList'])->name('admin.department.list');
        Route::get('suppliers/datatable', [SupplierController::class, 'supplierList'])
            ->name('admin.supplier.datatable');
        Route::resource('suppliers', SupplierController::class)
            ->where(['supplier' => '[0-9]+']);
    });

    Route::get('/departments/by-company', [DepartmentController::class, 'getByCompany'])->name('admin.departments.by-company');

    //Workflow Setup
    Route::get('/workflow-setup', [WorkflowSetupController::class, 'create'])->name('workflow.setup.create');
    Route::post('/workflow-setup', [WorkflowSetupController::class, 'store'])->name('workflow.setup.store');
    Route::get('/workflow-setup/load/{requisition_type}', [WorkflowSetupController::class, 'load'])
        ->name('workflow.setup.load');
});



// backend-workflow
Route::group(['prefix' => 'admin', 'middleware' => 'auth', 'as' => 'admin.'], function () {
    // workflow_step - required work
    Route::resource('workflow_setup', WorkflowSetupController::class)->names([
        'index' => 'workflow_setup.index',
        'create' => 'workflow_setup.create',
        'store' => 'workflow_setup.store',
        'edit' => 'workflow_setup.edit',
        'update' => 'workflow_setup.update',
        'destroy' => 'workflow_setup.destroy',
    ]);
    Route::get('admin/workflow/getlist', [WorkflowSetupController::class, 'getlist'])->name('workflow_setup.getlist');

    // workflow
    Route::resource('workflow', WorkflowController::class)->names([
        'index' => 'workflow.index',
        'create' => 'workflow.create',
        'store' => 'workflow.store',
        'edit' => 'workflow.edit',
        'update' => 'workflow.update',
        'destroy' => 'workflow.destroy',
    ]);
    Route::get('admin/workflow_step/getlist', [WorkflowController::class, 'getlist'])->name('workflow.getlist');

    // events
    Route::resource('events', EventController::class)->names([
        'index' => 'events.index',
        'show' => 'events.show',
        'create' => 'events.create',
        'store' => 'events.store',
        'edit' => 'events.edit',
        'update' => 'events.update',
        'destroy' => 'events.destroy',
    ]);
    Route::get('admin/events/getlist', [EventController::class, 'getlist'])->name('events.getlist');

    Route::resource('printing', PrintingPriceController::class);
    Route::get('/printing-list', [PrintingPriceController::class, 'list'])->name('admin.printing.price.list');
});

// frontend routes
Route::controller(FrontendController::class)->group(function () {
    // Route::get('/', 'index')->name('/');

    Route::get('/', function () {
        return redirect()->route('login'); // Redirect to the /admin route
    })->name('/');
    Route::get('/contact', 'contact')->name('contactUs');
    Route::get('/about', 'about')->name('about');
    Route::get('/eventdetails/{id}', 'eventDetails')->name('front.event.details');
    Route::get('/job/{id}', 'jobDetails')->name('front.job.details');

    Route::post('/job/poposal-store', 'jobPoposalStore')->name('front.store.job.details');

    // news feeds setup
    Route::get('/news-feeds/description/{id}', 'feeds_page_show')->name('front.feeds.description');

    // evaluation form
    Route::get('/evaluation/marking/form', 'evaluationMarkingForm')->name('front.evaluation.marking.form');
    Route::any('/evaluation/marking/form/store/{id}/{evaluator_no}', 'evaluationMarkingFormStore')->name('front.evaluation.marking.form.store');

    // recommend
    Route::get('/proposal/recommend/{id}/{committee}', 'recomendProposalForm')->name('front.proposal.recommend');
    Route::get('/proposal/notrecommend/{id}/{committee}', 'notrecomendProposalForm')->name('front.proposal.notrecommend');

    Route::post('/proposal/recommend/store/{id}/{committee}', 'recomendProposal')->name('front.proposal.recommend.store');
    Route::post('/proposal/notrecommend/store/{id}/{committee}', 'notRecomendProposal')->name('front.proposal.notrecommend.store');

    // rector approval
    Route::get('/rector/approval/{id}/{rector}', 'rectorApprovalFrom')->name('front.proposal.rector.approval');
    Route::post('/rector/approval/{id}', 'rectorApprovalStore')->name('front.proposal.rector.approval.store');
});

Route::get('profile/{id}', [FrontendController::class, 'profile'])->name('front.user.profile')->middleware('auth');
Route::get('profile/{id}/view', [FrontendController::class, 'view'])->name('front.user.view')->middleware('auth');
// Route::get('profile/edit',[FrontendController::class, 'editProfile'])->name('front.user.profile.update');

Route::get('profile-edit', function () {
    $data['user'] = Auth::user();
    $data['jobapplications'] = JobParticipant::with('application_report')->where('participant_id', Auth::user()->id)->get();
    $data['totalApplications'] = JobParticipant::where('participant_id', Auth::user()->id)->where('type', 'Application')->count();
    $data['approvedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
        ->where('status', 1)
        ->where('type', 'Application')
        ->count();
    $data['rejectedApplications'] = JobParticipant::where('participant_id', Auth::user()->id)
        ->where('status', 2)
        ->where('type', 'Application')
        ->count();
    $data['pendingApplications'] = $data['totalApplications'] - ($data['approvedApplications'] + $data['rejectedApplications']);
    return view('frontend.pages.profile.edit', $data);
})->name('user.profile.edit');

Route::put('profile/update/{id}', [FrontendController::class, 'updateProfile'])->name('profile.update');

Route::post('profile/upload/revised/proposal', [FrontendController::class, 'uploadRevisedProposal'])->name('front.user.upload.revised.proposal')->middleware('auth');
Route::post('profile/sumbit/report', [FrontendController::class, 'submitReport'])
    ->name('front.user.submit.report')
    ->middleware('auth');
Route::any('profile/budget/approve/reject', [FrontendController::class, 'budgetApproveReject'])->name('front.user.budget.approve.reject')->middleware('auth');
Route::controller(ContractController::class)->group(function () {
    Route::post('/contract', 'contract')->name('front.contract');
});


Route::resource('jobs', FrontendJobController::class)->names([
    'index' => 'jobs.index',
    'show' => 'jobs.show',
    'create' => 'jobs.create',
    'store' => 'jobs.store',
    'edit' => 'jobs.edit',
    'update' => 'jobs.update',
    'destroy' => 'jobs.destroy',
]);


Route::get('jobs/details/{id}', [FrontendJobController::class, 'show'])->name('jobs.details');
Route::get('jobs/filter/{id}', [FrontendController::class, 'filter'])->name('jobs.filter');

// call for notice pdf
Route::get('jobs/call-for-notice/{job_id}', [FrontendJobController::class, 'callForNotice'])->name('jobs.call.for.notice');
Route::get('jobs/call-for-notice/download/{job_id}', [FrontendJobController::class, 'downloadCallForNotice'])->name('jobs.call.for.notice.download');



Route::resource('events', FrontendEventController::class)->names([
    'index' => 'events.index',
    'show' => 'events.show',
    'create' => 'events.create',
    'store' => 'events.store',
    'edit' => 'events.edit',
    'update' => 'events.update',
    'destroy' => 'events.destroy',
]);
