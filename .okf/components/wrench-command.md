---
type: Module
title: WrenchCommand
description: Workshop console command wrench — PsySH REPL with casters, aliases, and optional execute.
resource: src/Console/WrenchCommand.php
tags: [component, console, psysh, repl]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: command
    resource: src/Console/WrenchCommand.php
    title: WrenchCommand
  - id: config
    resource: config/wrench.php
    title: wrench config
  - id: binding
    resource: scrapyard-io/framework src/Fabricate/Chassis/Exceptions/BindingResolutionException.php
    title: BindingResolutionException (0.7)
---

# Role

`ScrapyardIO\Wrench\Console\WrenchCommand` is the Workshop command named `wrench`. It boots a PsySH shell against the Machine container.[^command]

# Surface

| Piece | Detail |
|-------|--------|
| Name | `wrench` |
| Description | Interact with your application |
| Argument | `include` (array) — files to include before the shell |
| Option | `--execute=` — run code non-interactively |
| Exception import (0.7) | `Fabricate\Chassis\Exceptions\BindingResolutionException`[^binding] |

# Behavior (high level)

1. Build PsySH `Configuration` from input; disable update checks.
2. `trust_project` from `config('wrench.trust_project')`.
3. `use_pcntl` from `config('wrench.use_pcntl')` — **default false** (hardware-safe).[^config]
4. Register [WrenchCaster](wrench-caster.md) (and config `wrench.casters`).
5. Register [ClassAliasAutoloader](class-alias-autoloader.md) from Composer classmap + `wrench.alias` / `wrench.dont_alias`.
6. Optionally whitelist a small set of Workshop commands inside the shell; merge `wrench.commands`.
7. Interactive `run()` or `--execute` path; always unregister the alias loader.

# Related

- [WrenchCaster](wrench-caster.md)
- [ClassAliasAutoloader](class-alias-autoloader.md)
- [pcntl trap](../traps/pcntl-hardware-fork.md)
- [Use wrench](../playbooks/use-wrench.md)

[^command]: WrenchCommand
[^config]: wrench config
[^binding]: BindingResolutionException (0.7)
