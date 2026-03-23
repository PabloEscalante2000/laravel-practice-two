<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class TaskTracker extends Command
{
    /**
     * Execute the console command.
     */

    protected $signature =
    "task-cli
    {action1 : acción de crear, eliminar, listar, actualizar}
    {action2? : id, segundo parámetro en lista}
    {action3? : descripcion de la tarea}";

    public function handle()
    {
        $action1 = $this->argument("action1");

        match ($action1) {
            "add" => $this->addTask(),
            "update" => $this->updateTask(),
            "delete" => $this->deleteTask(),
            "list" => $this->listTask(),
            "mark-in-progress" => $this->markInProgressTask(),
            "mark-done" => $this->markDoneTask(),
            default => $this->error("Incorrect Command")
        };
    }

    private function addTask()
    {
        $description = $this->argument("action2") ?? $this->ask("Description:");

        Task::create([
            "description" => $description,
            "state" => "todo"
        ]);

        $this->info("Task created");
    }

    private function updateTask()
    {
        $id = $this->argument("action2");
        $description = $this->argument("action3") ?? $this->ask("Description");

        if (!$id) {
            $this->error("Id not found!");
            return;
        }

        $task = Task::find($id);

        if (!$task) {
            $this->error("Task not found!");
            return;
        }

        $task->update([
            "description" => $description
        ]);

        $this->info("Task updated succesfully");
    }

    private function deleteTask()
    {
        $id = $this->argument("action2");

        if (!$id) {
            $this->error("Id not found!");
            return;
        }

        $task = Task::find($id);

        if (!$task) {
            $this->error("Task not found!");
            return;
        }

        $task->delete();
        $task->info("Task deleted succesfully!");
    }

    private function listTask()
    {
        $tasks = Task::all();

        if (!$tasks) {
            $this->warn("There aren't any tasks yet!");
            return;
        }

        $this->table(
            ["ID", "description", "state"],
            $tasks->map(fn($e) => [
                $e->id,
                $e->description,
                $e->state
            ])
        );
    }

    private function markInProgressTask()
    {
        $id = $this->argument("action2");

        if (!$id) {
            $this->error("Id not found!");
            return;
        }

        $task = Task::find($id);

        if (!$task) {
            $this->error("Task not found!");
            return;
        }

        $task->update([
            "description" => "in-progress"
        ]);

        $this->info("Task updated succesfully");
    }

    private function markDoneTask()
    {
        $this->info("markDone Task");
    }
}
