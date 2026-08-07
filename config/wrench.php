<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Console Commands
    |--------------------------------------------------------------------------
    |
    | This option allows you to add additional Workshop commands that should
    | be available within the Wrench environment. Once the command is in
    | this array you may execute the command in Wrench using its name.
    |
    */

    'commands' => [
        // App\Console\Commands\ExampleCommand::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto Aliased Classes
    |--------------------------------------------------------------------------
    |
    | Wrench will not automatically alias classes in your vendor namespaces
    | but you may explicitly allow a subset of classes to get aliased by
    | adding the names of each of those classes to the following list.
    |
    */

    'alias' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Classes That Should Not Be Aliased
    |--------------------------------------------------------------------------
    |
    | Typically, Wrench automatically aliases classes as you require them in
    | Wrench. However, you may wish to never alias certain classes, which
    | you may accomplish by listing the classes in the following array.
    |
    */

    'dont_alias' => [

    ],

    /*
    |--------------------------------------------------------------------------
    | Project Trust Mode
    |--------------------------------------------------------------------------
    |
    | PsySH restricts local project features unless your project is trusted.
    | Set this to "always" to avoid untrusted project warnings in Wrench.
    | Accepted values: "prompt", "always", "never", true, false, null.
    |
    */

    'trust_project' => env('WRENCH_TRUST_PROJECT', env('TINKER_TRUST_PROJECT', 'always')),

    /*
    |--------------------------------------------------------------------------
    | PsySH Process Forking (pcntl)
    |--------------------------------------------------------------------------
    |
    | PsySH can fork before each statement so a fatal error does not kill the
    | REPL. That fork is unsafe with macOS CoreFoundation / IOKit, which MPSSE,
    | FTDI, and libusb touch. Keep this false for hardware work; set true only
    | if you need fatal isolation and are not opening native device handles.
    |
    */

    'use_pcntl' => env('WRENCH_USE_PCNTL', false),

];
