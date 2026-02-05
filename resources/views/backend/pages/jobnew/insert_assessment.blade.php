<div id="assessment_{{ $time }}" class="p-3 mb-3 row">
    <div class="col-6 border rounded">
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Assessment Name</label>
            <input type="text" name="assessment_name[{{ $workFlowNum }}][{{ $time }}]" class="form-control"
                placeholder="Assessment Name" required>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Assessment Description</label>
            <input type="text" name="assessment_description[{{ $workFlowNum }}][{{ $time }}]"
                class="form-control" placeholder="Assessment Description" required>
        </div>
        <div class="form-group">
            <label for="" class="text-gray-700 fw-medium form-label">Reviewers</label>
            <select name="assessment_reviewers[{{ $workFlowNum }}][{{ $time }}][]" class="form-control select2" multiple required>
                <option value="">Select Participant</option>
                @foreach ($reviewers as $reviewer)
                    <option value="{{ $reviewer->id }}">{{ $reviewer->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-6" id="assessment_criteria_container_{{ $time }}">
        <div class="d-flex align-items-center justify-content-between">
            <h6 class="m-0">Criteria</h6>
            <button type="button" class="btn btn-primary"
                onclick="addAssessmentCriteria('assessment_criteria_container_{{ $time }}', {{ $time }})">Add
                Assessment
                Criteria</button>
        </div>
    </div>

</div>
