---
type: Orientation
title: Package (0.7)
description: scrapyard-io/wrench 0.7.0 — PsySH REPL (Workshop command wrench) for ScrapyardIO Machine apps.
resource: .
tags: [orientation, wrench, scrapyard-io, 0.7]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: composer
    resource: composer.json
    title: Package name, version, require, autoload, scrapyard-io providers
  - id: readme
    resource: README.md
    title: Package README
  - id: gitattributes
    resource: .gitattributes
    title: export-ignore for .okf, AGENTS.md, CHANGELOG.md, tests
  - id: provider
    resource: src/WrenchServiceProvider.php
    title: WrenchServiceProvider entry
  - id: command
    resource: src/Console/WrenchCommand.php
    title: Workshop wrench command
---

# What it is

Composer package `scrapyard-io/wrench` at **0.7.0** — a PsySH-based REPL exposed as the Workshop console command `wrench` for ScrapyardIO Machine applications.[^composer][^command]

| Field | Value |
|-------|-------|
| Name | `scrapyard-io/wrench` |
| Version | `0.7.0` |
| PHP | `^8.4\|^8.5\|^8.6` (target for 0.7; confirm `composer.json` when shipping)[^composer] |
| Namespace | `ScrapyardIO\Wrench\` → `src/` |
| Role | REPL companion to `scrapyard-io/framework` 0.7 |
| Discovery | `extra.scrapyard-io.providers` → `ScrapyardIO\Wrench\WrenchServiceProvider`[^composer] |

`.okf/`, `AGENTS.md`, and `CHANGELOG.md` are `export-ignore` from Composer dist.[^gitattributes]

# Requires (0.7)

| Package | Constraint (intended) |
|---------|------------------------|
| `fabricate/console` | `^0.7` |
| `fabricate/contracts` | `^0.7` |
| `fabricate/nuts-and-bolts` | `^0.7` |
| `psy/psysh` | (as in composer.json) |
| `symfony/var-dumper` | (as in composer.json) |

# What it is not

- Not a Fabricate *domain* component under `src/Fabricate/*`. It stays a companion package with its **own** service provider (see [companion provider](../conventions/companion-provider.md)).
- Not a substitute for Workshop itself — it *registers into* Workshop via deferred `command.wrench`.

# Key files

| Path | Role |
|------|------|
| `src/WrenchServiceProvider.php` | Deferred provider, config merge/publish |
| `src/Console/WrenchCommand.php` | PsySH shell + casters + aliases |
| `src/WrenchCaster.php` | Presenter casters |
| `src/ClassAliasAutoloader.php` | Short class aliases in session |
| `config/wrench.php` | Commands, alias lists, trust, pcntl |

# Related

| Topic | Concept |
|-------|---------|
| Provider | [WrenchServiceProvider](../components/service-provider.md) |
| Command | [WrenchCommand](../components/wrench-command.md) |
| Install | [Require wrench](../playbooks/require-wrench.md) |
| 0.7 pitfalls | [0.7 import paths](../traps/07-import-paths.md) |

[^composer]: Package name, version, require, autoload, scrapyard-io providers
[^readme]: Package README
[^gitattributes]: export-ignore for .okf, AGENTS.md, CHANGELOG.md, tests
[^command]: Workshop wrench command
[^provider]: WrenchServiceProvider entry
