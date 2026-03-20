<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:generar-numero')]
#[Description('Command description')]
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
        } else if (str_contains($dificulty, "5")) {
            $chances = 5;
        } else {
            $chances = 3;
        }
    }
}
