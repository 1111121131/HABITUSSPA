<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ListUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:list {names*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List users by name (prints id, name, email)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $names = $this->argument('names');

        foreach ($names as $n) {
            $u = User::where('name', $n)->first();
            if ($u) {
                $this->line("id: {$u->id} name: {$u->name} email: {$u->email}");
            } else {
                $this->line("missing: {$n}");
            }
        }

        return 0;
    }
}
