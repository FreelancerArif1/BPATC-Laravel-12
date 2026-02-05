<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Workflow;
use App\Models\WorkflowSetup;
use Illuminate\Http\Request;

class WorkflowSetupController extends Controller
{
    // Hardcoded requisition types - update this array with your actual types
    private $requisitionTypes = [
        'Product' => 'Product',
        'Rental' => 'Rental',
        'Printing Job' => 'Printing Job',
        'Return' => 'Return',
        'Replacement' => 'Replacement',
        'Hiring Requisition' => 'Hiring Requisition',
    ];

    public function create()
    {
        $requisitionTypes = $this->requisitionTypes;
        $workflowSteps = Workflow::all();
        $roles = Role::where('id', '!=', 2)->get();

        return view('backend.pages.workflow_setup.create', compact('requisitionTypes', 'workflowSteps', 'roles'));
    }

    public function load($requisitionType)
    {
        $steps = WorkflowSetup::where('requisition_type', $requisitionType)
            ->orderBy('order')
            ->get(['step_name', 'access_by_role']);

        return response()->json(
            $steps->map(function ($step) {
                $roleIds = $step->access_by_role
                    ? array_map('intval', explode(',', $step->access_by_role))
                    : [];

                return [
                    'name' => $step->step_name,
                    'role_ids' => $roleIds,
                ];
            })->toArray()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'requisition_type' => 'required',
            'workflow_steps' => 'required|array',
            'workflow_steps.*' => 'required|string|min:1',
        ]);

        $type = $request->requisition_type;
        $steps = $request->workflow_steps;

        WorkflowSetup::where('requisition_type', $type)->delete();

        foreach ($steps as $index => $stepName) {
            $stepName = trim($stepName);
            if (empty($stepName))
                continue;

            $selectedRoleIds = $request->input("step_roles.{$index}", []);

            // Convert to integers and implode
            $roleIdsArray = array_map('intval', $selectedRoleIds);
            $rolesString = implode(',', $roleIdsArray);

            WorkflowSetup::create([
                'requisition_type' => $type,
                'step_name' => $stepName,
                'order' => $index + 1,
                'access_by_role' => $rolesString,
            ]);
        }

        return redirect()->back()->with('success', 'Workflow saved successfully!');
    }

}