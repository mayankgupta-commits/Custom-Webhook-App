<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LogTailCommand extends Command
{
    /**
     * The name and signature of the console command.
     * We forward to the existing `tail` command (from spatie/laravel-tail).
     */
    protected $signature = 'log:tail {environment?} {--file=} {--lines=0} {--clear} {--grep=} {--debug}';

    /**
     * The console command description.
     */
    protected $description = 'Alias for `tail` - tail application logs';

    public function handle()
    {
        $arguments = [];

        if ($this->argument('environment') !== null) {
            $arguments['environment'] = $this->argument('environment');
        }

        foreach (['file', 'lines', 'clear', 'grep', 'debug'] as $opt) {
            if ($this->option($opt) !== null) {
                $arguments["--{$opt}"] = $this->option($opt);
            }
        }

        // Forward execution to the `tail` command
        return $this->call('tail', $arguments);
    }
}
