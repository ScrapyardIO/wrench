---
type: Module
title: config/wrench.php
description: Publishable wrench configuration — commands, aliases, trust_project, use_pcntl.
resource: config/wrench.php
tags: [component, config]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: config
    resource: config/wrench.php
    title: wrench.php
  - id: command
    resource: src/Console/WrenchCommand.php
    title: config consumers
---

# Keys

| Key | Purpose | Default / env |
|-----|---------|----------------|
| `commands` | Extra Workshop command classes available inside wrench | `[]` |
| `alias` | Explicit namespaces/classes allowed to short-alias | `[]` |
| `dont_alias` | Namespaces/classes never aliased | `[]` |
| `trust_project` | PsySH project trust mode | `env('TINKER_TRUST_PROJECT', 'always')`[^config] |
| `use_pcntl` | PsySH process forking | `env('WRENCH_USE_PCNTL', false)` — **keep false** for hardware[^config] |

`WrenchCommand` also merges optional `wrench.casters` when present (custom caster map).[^command]

# Publish

When booted on a Machine in console, the provider publishes this file to the app `config/wrench.php`.

# Related

- [pcntl trap](../traps/pcntl-hardware-fork.md)
- [WrenchServiceProvider](service-provider.md)

[^config]: wrench.php
[^command]: config consumers
