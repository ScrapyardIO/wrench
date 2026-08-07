<?php

namespace ScrapyardIO\Wrench;

use Fabricate\Core\Machine;
use Fabricate\NutsAndBolts\Collection;
use Fabricate\NutsAndBolts\Stringable;
use Symfony\Component\VarDumper\Caster\Caster;

class WrenchCaster
{
    /**
     * Application methods to include in the presenter.
     *
     * @var list<string>
     */
    private static array $appProperties = [
        'configurationIsCached',
        'environment',
        'environmentFile',
        'eventsAreCached',
        'runningUnitTests',
        'version',
        'path',
        'basePath',
        'configPath',
        'databasePath',
        'storagePath',
        'bootstrapPath',
    ];

    /**
     * Get an array representing the properties of an application.
     *
     * @param  Machine  $machine
     * @return array<string, mixed>
     */
    public static function castApplication(Machine $machine): array
    {
        $results = [];

        foreach (self::$appProperties as $property) {
            try {
                $val = $machine->$property();

                if (! is_null($val)) {
                    $results[Caster::PREFIX_VIRTUAL.$property] = $val;
                }
            } catch (\Throwable) {
                //
            }
        }

        return $results;
    }

    /**
     * Get an array representing the properties of a collection.
     *
     * @param  Collection  $collection
     * @return array<string, mixed>
     */
    public static function castCollection(Collection $collection): array
    {
        return [
            Caster::PREFIX_VIRTUAL.'all' => $collection->all(),
        ];
    }

    /**
     * Get an array representing the properties of a fluent string.
     *
     * @param  Stringable  $stringable
     * @return array<string, mixed>
     */
    public static function castStringable(Stringable $stringable): array
    {
        return [
            Caster::PREFIX_VIRTUAL.'value' => (string) $stringable,
        ];
    }

    /**
     * Get an array representing the properties of a process result.
     *
     * Registered only when Fabricate\Process\ProcessResult exists.
     *
     * @param  object  $result
     * @return array<string, mixed>
     */
    public static function castProcessResult(object $result): array
    {
        return [
            Caster::PREFIX_VIRTUAL.'output' => $result->output(),
            Caster::PREFIX_VIRTUAL.'errorOutput' => $result->errorOutput(),
            Caster::PREFIX_VIRTUAL.'exitCode' => $result->exitCode(),
            Caster::PREFIX_VIRTUAL.'successful' => $result->successful(),
        ];
    }
}
