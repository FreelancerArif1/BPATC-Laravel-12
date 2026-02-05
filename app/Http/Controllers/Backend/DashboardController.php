<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\EquipmentApproved;
use App\Models\Inventory;
use App\Models\InventoryItems;
use App\Models\ItemCategory;
use App\Models\Job;
use App\Models\JobParticipant;
use App\Models\Order;
use App\Models\RequisitionModel;
use App\Models\Supplier;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function home()
    {
        if (Auth::user()) {
            return redirect(route('admin.index'));
        } else {
            return redirect(route('login'));
        }
    }

    public function index()
    {
        $labels = [];
        $data = [];
        $chartData = [];
        $participants = RequisitionModel::all()->count();
        $totalEquipments = InventoryItems::all()->count();
        $totalBudget = Inventory::selectRaw('SUM(price * quantity) as total')->value('total');
        $data = [
            'participants' => $participants,
            'total_participants' => $totalEquipments,
            'totalbudget' => $totalBudget,
        ];

        $monthlyData = RequisitionModel::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('count', 'month');




        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i)->format('Y-m');
            $monthName = Carbon::now()->subMonths($i)->format('F');

            $labels[] = $monthName;
            $chartData[] = $monthlyData->get($date, 0);
        }


        return view('backend.pages.dashboard.index', compact('data', 'labels', 'chartData'));
    }

    public function getData(Request $request)
    {
        $users = User::all()->count();
        $product_category = ItemCategory::where('parent_id', null)->count();
        $requisition_count = RequisitionModel::all()->count();
        $requisition_pending = RequisitionModel::where('status', 0)->count();
        $requisition_approved = RequisitionModel::where('status', 1)->count();
        $requisition_issued = RequisitionModel::where('status', 2)->count();
        $suppliers = Supplier::all()->count();
        $departments = Department::all()->count();


        $data = [

            'users' => $users,
            'product_category' => $product_category,
            'requisition_count' => $requisition_count,
            'requisition_pending' => $requisition_pending,
            'requisition_approved' => $requisition_approved,
            'requisition_issued' => $requisition_issued,
            'suppliers' => $suppliers,
            'departments' => $departments
        ];

        $html = view('backend.pages.dashboard.data', $data)->render();
        $response = [
            'html' => $html,

            'requisition_count' => $data['requisition_count'],

        ];

        return response()->json($response);
    }
}
