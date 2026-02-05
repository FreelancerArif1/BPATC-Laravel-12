@extends('backend.include.app')

@section('content')
    <h1 class="mb-4 ms-2">Workflow Setup</h1>

    @if (session('success'))
        <div class="alert alert-success ms-2">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('workflow.setup.store') }}">
        @csrf

        <div class="mb-4">
            <label for="requisition_type" class="form-label ms-2">Requisition Type</label>
            <select name="requisition_type" id="requisition_type" class="form-control" required>
                <option value="">-- Select Type --</option>
                @foreach ($requisitionTypes as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label d-block ms-2">Workflow Steps</label>

            <!-- Single Select2 field: Predefined + Custom -->
            <select id="step-selector" class="form-select mb-3">
                <option value="">-- Select or type to add a new step --</option>
                @foreach ($workflowSteps as $step)
                    <option value="{{ $step->name }}">{{ $step->name }}</option>
                @endforeach
            </select>

            <!-- Draggable Steps List -->
            <div id="steps-container" class="mt-3">
                <!-- Steps will be injected here -->
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4 me-2">
            <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
                Save Workflow
            </button>
        </div>
    </form>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- jQuery UI for drag-to-reorder -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .workflow-step {
            display: flex;
            align-items: flex-start;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 12px;
            font-size: 15px;
            max-width: 800px;
            margin-left: 10px;
        }

        .drag-handle {
            cursor: move;
            font-size: 20px;
            margin-right: 15px;
            color: #6c757d;
            margin-top: 4px;
        }

        .drag-handle:hover {
            color: #495057;
        }

        .step-main {
            flex: 1;
        }

        .step-text {
            font-weight: 500;
            margin-bottom: 8px;
        }

        .roles-checkboxes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 10px;
            margin-top: 8px;
        }

        .roles-checkboxes .form-check {
            margin-bottom: 0;
        }

        .roles-checkboxes .form-check-label {
            font-size: 14px;
            cursor: pointer;
        }

        .remove-step {
            color: white;
            background: #dc3545;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 16px;
            margin-left: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .remove-step:hover {
            background: #c82333;
        }

        #steps-container:empty::after {
            content: "No steps added yet. Use the field above to add steps.";
            color: #6c757d;
            font-style: italic;
            display: block;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
            border-radius: 6px;
            margin-left: 10px;
            max-width: 800px;
        }

        #requisition_type,
        #step-selector {
            max-width: 800px;
            margin-left: 10px;
        }

        .select2-container {
            max-width: 800px !important;
            margin-left: 10px;
        }

        .select2-container--default .select2-selection--single {
            height: 48px;
            padding: 8px 12px;
            font-size: 15px;
        }

        .roles-checkboxes {
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            margin-top: 6px;
        }

        .select2-selection__rendered {
            line-height: 25px !important;
        }
    </style>

    <script>
        $(document).ready(function() {
            const $typeSelect = $('#requisition_type');
            const $selector = $('#step-selector');
            const $container = $('#steps-container');
            const $submitBtn = $('#submit-btn');
            const loadUrlBase = '{{ url('admin/workflow-setup/load') }}';

            // Roles from database: array of {id: 1, name: "Admin"}
            const availableRoles = @json($roles->map(fn($role) => ['id' => $role->id, 'name' => $role->name])->toArray());

            // Initialize Select2
            $selector.select2({
                tags: true,
                placeholder: "-- Select or type to add a new step --",
                allowClear: true,
            });

            // Generate role checkboxes using role ID as value
            function generateRoleCheckboxes(index, selectedRoleIds = []) {
                let html = '<div class="roles-checkboxes">';
                availableRoles.forEach(role => {
                    const checked = selectedRoleIds.includes(role.id) ? 'checked' : '';
                    html += `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="step_roles[${index}][]" value="${role.id}" ${checked}>
                            <label class="form-check-label">${role.name}</label>
                        </div>
                    `;
                });
                html += '</div>';
                return html;
            }

            // Render steps
            function renderSteps(stepsData = []) {
                $container.empty();
                stepsData.forEach((item, index) => {
                    const stepName = typeof item === 'string' ? item : item.name;
                    // selectedRoleIds = array of integers (role IDs)
                    const selectedRoleIds = typeof item === 'object' && item.role_ids ? item.role_ids : [];

                    const html = `
                        <div class="workflow-step" data-step="${stepName}" data-index="${index}">
                            <span class="drag-handle"><i class="fas fa-arrows-alt-v"></i></span>
                            <div class="step-main">
                                <div class="step-text">(Order: ${index + 1}) ${stepName}</div>
                                ${generateRoleCheckboxes(index, selectedRoleIds)}
                            </div>
                            <input type="hidden" name="workflow_steps[]" value="${stepName}">
                            <button type="button" class="remove-step btn btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    $container.append(html);
                });
            }

            // Make sortable
            $container.sortable({
                handle: '.drag-handle',
                axis: 'y',
                placeholder: 'ui-state-highlight',
                update: function() {
                    const currentData = [];
                    $container.find('.workflow-step').each(function() {
                        const stepName = $(this).data('step');
                        const selectedRoleIds = [];
                        $(this).find('.roles-checkboxes input:checked').each(function() {
                            selectedRoleIds.push(parseInt($(this).val()));
                        });
                        currentData.push({
                            name: stepName,
                            role_ids: selectedRoleIds
                        });
                    });
                    renderSteps(currentData);
                }
            });

            // Add new step
            $selector.on('select2:select', function(e) {
                const newStep = e.params.data.text.trim();
                if (newStep && !$container.find(`[data-step="${newStep}"]`).length) {
                    const current = getCurrentStepsData();
                    current.push({
                        name: newStep,
                        role_ids: []
                    });
                    renderSteps(current);
                }
                $selector.val(null).trigger('change');
            });

            // Remove step
            $container.on('click', '.remove-step', function() {
                $(this).closest('.workflow-step').remove();
                renumberSteps();
            });

            function renumberSteps() {
                $container.find('.workflow-step').each(function(index) {
                    const name = $(this).data('step');
                    $(this).find('.step-text').text(`(Order: ${index + 1}) ${name}`);
                });
            }

            function getCurrentStepsData() {
                const steps = [];
                $container.find('.workflow-step').each(function() {
                    const stepName = $(this).data('step');
                    const selectedRoleIds = [];
                    $(this).find('.roles-checkboxes input:checked').each(function() {
                        selectedRoleIds.push(parseInt($(this).val()));
                    });
                    steps.push({
                        name: stepName,
                        role_ids: selectedRoleIds
                    });
                });
                return steps;
            }

            // Load existing workflow
            $typeSelect.on('change', function() {
                const type = $(this).val();
                if (!type) {
                    renderSteps([]);
                    $submitBtn.prop('disabled', true);
                    return;
                }
                $submitBtn.prop('disabled', false);

                $.ajax({
                    url: loadUrlBase + '/' + encodeURIComponent(type),
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        renderSteps(data);
                    },
                    error: function() {
                        alert('Failed to load workflow.');
                        renderSteps([]);
                    }
                });
            });

            $submitBtn.prop('disabled', true);
        });
    </script>
@endsection
