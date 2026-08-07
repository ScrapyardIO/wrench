---
type: Module
title: WrenchCaster
description: Symfony VarDumper casters for Machine, Collection, Stringable, and optional ProcessResult.
resource: src/WrenchCaster.php
tags: [component, caster, var-dumper]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: caster
    resource: src/WrenchCaster.php
    title: WrenchCaster
  - id: command
    resource: src/Console/WrenchCommand.php
    title: getCasters registration
---

# Role

`ScrapyardIO\Wrench\WrenchCaster` supplies presenter casters so PsySH dumps of Fabricate types show useful virtual properties.[^caster]

# Casters (0.7 intent)

| Target | Method | 0.7 note |
|--------|--------|----------|
| `Fabricate\Core\Machine` | `castApplication` | Register when `class_exists(Machine)`[^command] |
| `Fabricate\NutsAndBolts\Collection` | `castCollection` | Core Nab type |
| `Fabricate\NutsAndBolts\Stringable` | `castStringable` | Core Nab type |
| `Fabricate\Process\ProcessResult` | `castProcessResult` | **Guard** with `class_exists` — Process may be absent[^command] |
| `Fabricate\NutsAndBolts\HtmlString` | `castHtmlString` | **Not in 0.7** — remove or `class_exists` guard; do not hard-require the class[^caster] |
| Eloquent Model | `castModel` | Commented / deferred until database lands |

Hard `use Fabricate\NutsAndBolts\HtmlString` (or Process types) at file top will fatally fail if the class is missing — prefer guarded registration from `WrenchCommand::getCasters()` and soft imports inside methods where needed.

# Related

- [WrenchCommand](wrench-command.md)
- [0.7 import paths](../traps/07-import-paths.md)

[^caster]: WrenchCaster
[^command]: getCasters registration
