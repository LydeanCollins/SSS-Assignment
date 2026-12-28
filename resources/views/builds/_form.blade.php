<div class="form-group">
    <label for="build-name">Build Name</label>
    <input type="text" class="form-control" id="build-name" name="build_name" value="{{ $build->name }}" required>
</div>

<div class="form-group">
    <label for="build-description">
        Build Description
        <span class="text-muted">(optional)</span>
    </label>
    <textarea class="form-control" id="build-description" name="build_description" rows="3">{{ old('description', $build->description) }}
    </textarea>
</div>

<div class=" form-row">
    <div class="form-group col-md-6">
        <label for="build-budget">Build Budget</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">€</span>
            </div>
            <input type="number" class="form-control" id="build-budget" name="build_budget" min="0" step="0.01"
                value="{{ $build->budget }}">
        </div>
    </div>

    <div class="form-group col-md-6">
        <label for="build-status">Build Status</label>
        <select class="form-control" id="build-status" name="build_status" value="{{ $build->status }}">
            <option value="planning" @selected(old('status', $build->status) === 'planning')>
                Planning
            </option>

            <option value="in-progress" @selected(old('status', $build->status) === 'in-progress')>
                In Progress
            </option>

            <option value="completed" @selected(old('status', $build->status) === 'completed')>
                Completed
            </option>
        </select>
    </div>
</div>