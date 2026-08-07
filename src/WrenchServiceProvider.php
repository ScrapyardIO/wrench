<?php

namespace ScrapyardIO\Wrench;

use Fabricate\Chassis\Exceptions\BindingResolutionException;
use Fabricate\Contracts\Core\Program;
use Fabricate\Core\Console\AboutCommand;
use Fabricate\NutsAndBolts\Contracts\DeferrableProvider;
use Fabricate\NutsAndBolts\ServiceProvider;
use ScrapyardIO\Wrench\Console\WrenchCommand;

class WrenchServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register(): void
    {
        $this->container->singleton('command.wrench', function () {
            return new WrenchCommand;
        });

        $this->commands(['command.wrench']);
    }

    /**
     * Boot the service provider.
     *
     * @return void
     *
     * @throws BindingResolutionException
     */
    public function boot(): void
    {
        $source = realpath($raw = __DIR__.'/../config/wrench.php') ?: $raw;

        $inConsole = PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg';

        if ($inConsole && $this->container instanceof Program) {
            $this->publishes([$source => $this->container->configPath('wrench.php')]);
        }

        $this->mergeConfigFrom($source, 'wrench');

        AboutCommand::add('Environment', [
            'Wrench Installed' => AboutCommand::format(
                true,
                console: fn ($value) => $value
                    ? '<fg=green;options=bold>YES</>'
                    : '<fg=yellow;options=bold>NO</>',
            ),
        ]);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return ['command.wrench'];
    }
}
