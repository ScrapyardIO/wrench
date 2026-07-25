<?php

namespace ScrapyardIO\Wrench;

use Fabricate\NutsAndBolts\ServiceProvider;
use ScrapyardIO\Wrench\Console\WrenchCommand;
use Fabricate\Core\Machine as ScrapyardIOMachine;
use Fabricate\Contracts\NutsAndBolts\DeferrableProvider;
use Fabricate\Contracts\Chassis\BindingResolutionException;

class WrenchServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register(): void {
        $this->program->singleton('command.wrench', function () {
            return new WrenchCommand();
        });

        $this->commands(['command.wrench']);
    }

    /**
     * Boot the service provider.
     *
     * @return void
     * @throws BindingResolutionException
     */
    public function boot(): void {
        $source = realpath($raw = __DIR__.'/../config/wrench.php') ?: $raw;

        if ($this->program instanceof ScrapyardIOMachine && $this->program->runningInConsole()) {
            $this->publishes([$source => $this->program->configPath('wrench.php')]);
        }

        $this->mergeConfigFrom($source, 'wrench');
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides(): array
    {
        return ['command.wrench'];
    }
}