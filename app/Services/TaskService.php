<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    protected Task $model;

    public function __construct(Task $model)
    {
        $this->model = $model;
    }

    public function getAllTasks(){
        return $this->model
        ->orderBy('due_date', 'asc')
        ->get();
    }   

    public function store(array $data)
    {
        $data['created_by'] = Auth::id();
        return $this->model->create($data);
    }

    public function update(Task $task, array $data)
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task)
    {
        $task->delete();
        return true;
    }

    public function getTaskById(int $id)
    {
        return $this->model->findOrFail($id);
    }

}
