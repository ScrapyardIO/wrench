<?php

namespace ScrapyardIO\Wrench\Console;

use Psy\Shell;
use Throwable;
use Psy\Configuration;
use Fabricate\Console\Command;
use Fabricate\NutsAndBolts\Env;
use Psy\VersionUpdater\Checker;
use ScrapyardIO\Wrench\ClassAliasAutoloader;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Fabricate\Contracts\Chassis\BindingResolutionException;

class WrenchCommand extends Command
{
    /**
     * Artisan commands to include in the wrench shell.
     *
     * @var array
     */
    protected array $commandWhitelist = [
        'clear-compiled', 'down', 'env', 'inspire', 'migrate', 'migrate:install', 'optimize', 'up',
    ];

    /**
     * The console command name.
     *
     * @var string
     */
    protected string $name = 'wrench';

    /**
     * The console command description.
     *
     * @var string
     */
    protected string $description = 'Interact with your application';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws BindingResolutionException
     */
    public function handle(): int
    {
        $this->getApplication()->setCatchExceptions(false);

        $config = Configuration::fromInput($this->input);
        $config->setUpdateCheck(Checker::NEVER);

        $appConfig = $this->getScrapyardIO()->make('config');
        $config->setTrustProject($appConfig->get('wrench.trust_project'));

        // Hardware IO (MPSSE/FTDI/libusb) is unsafe after pcntl_fork on macOS.
        // Default off; opt in via wrench.use_pcntl / WRENCH_USE_PCNTL.
        $config->setUsePcntl((bool) $appConfig->get('wrench.use_pcntl', false));

        $config->getPresenter()->addCasters(
            $this->getCasters()
        );

        if ($this->option('execute')) {
            $config->setRawOutput(true);
        }

        $shell = new Shell($config);
        $shell->addCommands($this->getCommands());
        $shell->setIncludes($this->argument('include'));

        $path = Env::get('COMPOSER_VENDOR_DIR', $this->getScrapyardIO()->basePath().DIRECTORY_SEPARATOR.'vendor');

        $path .= '/composer/autoload_classmap.php';

        $loader = ClassAliasAutoloader::register(
            $shell, $path, $appConfig->get('wrench.alias', []), $appConfig->get('wrench.dont_alias', [])
        );

        if ($code = $this->option('execute')) {
            try {
                $shell->setOutput($this->output);
                $shell->execute($code, true);
            } catch (Throwable $e) {
                $shell->writeException($e);

                return 1;
            } finally {
                $loader->unregister();
            }

            return 0;
        }

        try {
            return $shell->run();
        } finally {
            $loader->unregister();
        }
    }

    /**
     * Get artisan commands to pass through to PsySH.
     *
     * @return array
     * @throws BindingResolutionException
     */
    protected function getCommands(): array
    {
        $commands = [];

        foreach ($this->getApplication()->all() as $name => $command) {
            if (in_array($name, $this->commandWhitelist)) {
                $commands[] = $command;
            }
        }

        $config = $this->getScrapyardIO()->make('config');

        foreach ($config->get('wrench.commands', []) as $command) {
            $commands[] = $this->getApplication()->add(
                $this->getScrapyardIO()->make($command)
            );
        }

        return $commands;
    }

    /**
     * Get an array of ScrapyardIO tailored casters.
     *
     * @return array
     * @throws BindingResolutionException
     */
    protected function getCasters(): array
    {
        $casters = [
            'Fabricate\NutsAndBolts\Collection' => 'ScrapyardIO\Wrench\WrenchCaster::castCollection',
            'Fabricate\NutsAndBolts\HtmlString' => 'ScrapyardIO\Wrench\WrenchCaster::castHtmlString',
            'Fabricate\NutsAndBolts\Stringable' => 'ScrapyardIO\Wrench\WrenchCaster::castStringable',
        ];

        /*
        if (class_exists('Fabricate\Database\Eloquent\Model')) {
            $casters['Fabricate\Database\Eloquent\Model'] = 'ScrapyardIO\Wrench\WrenchCaster::castModel';
        }*/

        if (class_exists('Fabricate\Process\ProcessResult')) {
            $casters['Fabricate\Process\ProcessResult'] = 'ScrapyardIO\Wrench\WrenchCaster::castProcessResult';
        }

        if (class_exists('Fabricate\Core\Machine')) {
            $casters['Fabricate\Core\Machine'] = 'ScrapyardIO\Wrench\WrenchCaster::castApplication';
        }

        $config = $this->getScrapyardIO()->make('config');

        return array_merge($casters, (array) $config->get('wrench.casters', []));
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments(): array
    {
        return [
            ['include', InputArgument::IS_ARRAY, 'Include file(s) before starting wrench'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions(): array
    {
        return [
            ['execute', null, InputOption::VALUE_OPTIONAL, 'Execute the given code using Wrench'],
        ];
    }
}