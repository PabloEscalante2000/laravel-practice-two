<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:generar-numero')]
class GenerarNumero extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Guess the number!");

        $dificulty = $this->choice("Please select the difficulty level:", ["Easy (10 chances)", "Medium (5 chances)", "Hard (3 chances)"]);

        if (str_contains($dificulty, "10")) {
            $chances = 10;
            $this->info("Easy difficulty selected!");
        } else if (str_contains($dificulty, "5")) {
            $chances = 5;
            $this->info("Medium difficulty selected!");
        } else {
            $chances = 3;
            $this->info("Hard difficulty selected!");
        }

        // Amount of tries
        $count = 0;
        // Number between 1 and 100
        $number = random_int(1, 100);
        // Actual Number
        $act_number = -1;

        for ($i = 0; $i < $chances; $i++) {
            $act_number = $this->ask("Intento: " . ($i + 1) . " Selecciona un numero del 1 al 100");
            if ($act_number < 1 || $act_number > 100 || !ctype_digit($act_number)) {
                $this->error("Error! It has to be an Integer between 1 and 100");
                break;
            } else {
                $act_number = (int) $act_number;
                if ($act_number < $number) {
                    $this->info("The number is greater than $act_number");
                } else if ($act_number > $number) {
                    $this->info("The number is less than $act_number");
                } else if ($act_number === $number) {
                    $this->info("¡Felicidades! ¡Ganaste! Número de intentos: " . ($i + 1));
                    break;
                }
            }
        }
    }
}
