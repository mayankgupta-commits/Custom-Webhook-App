<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class LogCommandServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        $this->commands([
            \App\Console\Commands\LogTailCommand::class,
        ]);
    }
}
