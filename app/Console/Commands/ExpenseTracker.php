<?php

namespace App\Console\Commands;

use App\Models\Expense;
use Illuminate\Console\Command;

class ExpenseTracker extends Command
{
    /**
     * Execute the console command.
     */

    protected $signature =
    "expense
    {action : Acción a realizar (add, list, update, delete)}
    {id? : ID del gasto (requerido para update y delete)}
    {--description= : Descripción del gasto}
    {--amount= : Monto del gasto}
    {--category= : Categoría del gasto}";

    public function handle()
    {
        $action = $this->argument("action");

        match ($action) {
            'add'    => $this->addExpense(),
            'list'   => $this->listExpenses(),
            'update' => $this->updateExpense(),
            'delete' => $this->deleteExpense(),
            default  => $this->error("Acción \"$action\" no reconocida. Usa: add, list, update, delete.")
        };
    }

    private function addExpense()
    {
        $description = $this->option('description') ?? $this->ask('Descripción');
        $amount      = $this->option('amount')      ?? $this->ask('Monto');
        $category    = $this->option('category')    ?? 'General';

        if (!is_numeric($amount)) {
            $this->error("El monto tiene que ser un número");
            return;
        };

        Expense::create([
            'description' => $description,
            'amount'      => $amount,
            'category'    => $category,
        ]);

        $this->info("Gasto creado exitosamente: $description por S/. $amount");
    }

    private function listExpenses()
    {
        $expenses = Expense::all();

        if ($expenses->isEmpty()) {
            $this->warn("No hay gastos registrados");
        }

        $this->table(
            ['ID', 'Descripción', 'Monto', 'Categoría', 'Fecha'],
            $expenses->map(fn($e) => [
                $e->id,
                $e->description,
                "S/ $e->amount",
                $e->category,
                $e->created_at->format('d/m/Y'),
            ])
        );
    }

    private function updateExpense()
    {
        $id = $this->argument("id");

        if (!$id) {
            $this->error("Tienes que ingresar un id");
            return;
        }

        $expense = Expense::find($id);
        if (!$expense) {
            $this->error("No hay ningún gasto con ID: $id");
            return;
        }

        if ($desc = $this->option('description')) $expense->description = $desc;
        if ($amt  = $this->option('amount'))      $expense->amount      = $amt;
        if ($cat  = $this->option('category'))    $expense->category    = $cat;

        $expense->save();
        $this->info("Gasto actualizado correctamente");
    }

    private function deleteExpense()
    {
        $id = $this->argument("id");

        if (!$id) {
            $this->error("Tienes que ingresar un id");
            return;
        }

        $expense = Expense::find($id);
        if (!$expense) {
            $this->error("No hay ningún gasto con ID: $id");
            return;
        }

        $confirma = $this->confirm("¿Seguro que desea eliminar el gasto: $expense->description - S/. $expense->amount?");

        if (!$confirma) {
            $this->warn("Cancelado");
            return;
        }

        $expense->delete();
        $this->info("Gasto eliminado");
    }
}
