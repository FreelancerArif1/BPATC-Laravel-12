<div id="workflow_{{ $time }}" class="p-3 mb-3 row border rounded">
    <div class="col-4">
        <h5>Workflow</h5>

        <div class="row row-cols-1">
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">Workflow Name</label>
                <input type="text" name="workflow_name[{{ $time }}]" class="form-control"
                    placeholder="Workflow Name" required>
            </div>
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">Workflow Description</label>
                <input type="text" name="workflow_description[{{ $time }}]" class="form-control"
                    placeholder="Workflow Description" required>
            </div>
            <div class="form-group">
                <label for="" class="text-gray-700 fw-medium form-label">Workflow Order</label>
                <input type="number" name="workflow_order[{{ $time }}]" class="form-control"
                    placeholder="Workflow Order" required>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium form-label">Does it have
                assessment?</label>
            <div class="d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="has_assessment[{{ $time }}]"
                        id="flexSwitchCheckDefault" checked>
                </div>
            </div>
        </div>
    </div>

    <div class="col-8">
        <div id="assessment_container_{{ $time }}" class="row">
            <div class="d-flex align-items-center justify-content-between col-5">
                <h6 class="m-0">Assessments</h6>
                <button type="button" class="btn btn-primary"
                onclick="addAssessment('assessment_container_{{ $time }}', {{ $time }})">Add
                Assessment</button>

            </div>
        {{-- </div>
        <button type="button" class="btn btn-primary"
        onclick="addAssessment('assessment_container_{{ $time }}', {{ $time }})">Add
        Assessment</button> --}}
    </div>

</div>
