<div>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" required value="{{ old('title', isset($task) ? $task->title : '') }}">
</div>
<p style="color:red">
    @error('title')
    {{ $message }}
    @enderror
</p>

<div>
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', isset($task) ? $task->description : '') }}</textarea>
</div>
<p style="color:red">
    @error('description')
    {{ $message }}
    @enderror
</p>

<div>
    <label for="due_date">Due Date</label>
    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', isset($task) ? $task->due_date : '') }}">
</div>

<p style="color:red">
    @error('due_date')
    {{ $message }}
    @enderror
</p>

<div>
    <label for="status">Status</label>
    <select id="status" name="status" required>
        @foreach(['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $statusValue => $statusName)
        <option value="{{ $statusValue }}" {{ old('status', isset($task) ? $task->status : '') == $statusValue ? 'selected' : '' }}>
            {{ $statusName }}
        </option>
        @endforeach
    </select>
</div>
<p style="color:red">
    @error('status')
    {{ $message }}
    @enderror
</p>