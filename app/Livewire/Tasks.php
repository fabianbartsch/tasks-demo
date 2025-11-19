<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class Tasks extends Component
{
    use WithPagination;

    public $name = '';
    public $description = '';
    public $due_date = '';
    public $priority = 'medium';
    public $taskId = null;
    public $showModal = false;
    public $filter = 'all'; // all, active, completed

    public function updatedFilter()
    {
        $this->resetPage();
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
        'priority' => 'required|in:low,medium,high',
    ];

    public function openModal($id = null)
    {
        $this->taskId = $id;
        if ($id) {
            $task = Task::findOrFail($id);
            $this->name = $task->name;
            $this->description = $task->description ?? '';
            $this->due_date = $task->due_date?->format('Y-m-d') ?? '';
            $this->priority = $task->priority;
        } else {
            $this->reset(['name', 'description', 'due_date', 'priority']);
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['name', 'description', 'due_date', 'priority', 'taskId']);
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        if ($this->taskId) {
            $task = Task::findOrFail($this->taskId);
            $task->update([
                'name' => $this->name,
                'description' => $this->description,
                'due_date' => $this->due_date ?: null,
                'priority' => $this->priority,
            ]);
            session()->flash('message', 'Task updated successfully.');
        } else {
            Task::create([
                'user_id' => auth()->id(),
                'name' => $this->name,
                'description' => $this->description,
                'due_date' => $this->due_date ?: null,
                'priority' => $this->priority,
            ]);
            session()->flash('message', 'Task created successfully.');
        }

        $this->closeModal();
        $this->resetPage();
    }

    public function toggleComplete($id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'completed_at' => $task->completed_at ? null : now(),
        ]);
    }

    public function delete($id)
    {
        Task::findOrFail($id)->delete();
        session()->flash('message', 'Task deleted successfully.');
        $this->resetPage();
    }

    public function render()
    {
        $query = Task::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($this->filter === 'active') {
            $query->whereNull('completed_at');
        } elseif ($this->filter === 'completed') {
            $query->whereNotNull('completed_at');
        }

        $tasks = $query->paginate(10);

        return view('livewire.tasks', [
            'tasks' => $tasks,
        ]);
    }
}
