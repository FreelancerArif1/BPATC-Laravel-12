<div id="criteria_{{ $time }}" class="card p-3 mb-3">
    <div class="form-group">
        <label for="" class="text-gray-700 fw-medium form-label">Assessment Criteria Name</label>
        <input type="text" name="criteria_name[{{ $assessmentTime }}][]" class="form-control"
            placeholder="Assessment Name" required>
    </div>
    <div class="form-group">
        <label for="" class="text-gray-700 fw-medium form-label">Marks</label>
        <input type="number" name="criteria_marks[{{ $assessmentTime }}][]" class="form-control" placeholder="Marks"
            required>
    </div>
    <div class="form-group">
        <label for="" class="text-gray-700 fw-medium form-label">Passing Marks</label>
        <input type="number" name="criteria_passing_marks[{{ $assessmentTime }}][]" class="form-control"
            placeholder="Passing Marks" required>
    </div>
</div>
