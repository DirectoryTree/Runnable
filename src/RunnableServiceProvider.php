<?php

namespace DirectoryTree\Runnable;

use Illuminate\Container\Container;
use Illuminate\Support\ServiceProvider;

class RunnableServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        $this->app->singleton(Runner::class, static fn () => new Runner(Container::getInstance(...)));
    }
}
