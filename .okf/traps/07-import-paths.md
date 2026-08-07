---
type: Trap
title: 0.7 import paths
description: Wrench 0.7 must use $this->container, Nab DeferrableProvider, Chassis BindingResolutionException, and guarded casters — not 0.6 Contracts paths or $this->program.
tags: [trap, 0.7, imports, container, casters]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: nab-sp
    resource: scrapyard-io/framework src/Fabricate/NutsAndBolts/ServiceProvider.php
    title: ServiceProvider::$container
  - id: deferrable
    resource: scrapyard-io/framework src/Fabricate/NutsAndBolts/Contracts/DeferrableProvider.php
    title: DeferrableProvider
  - id: binding
    resource: scrapyard-io/framework src/Fabricate/Chassis/Exceptions/BindingResolutionException.php
    title: BindingResolutionException
  - id: console-kernel
    resource: scrapyard-io/framework src/Fabricate/Core/Console/ConsoleKernel.php
    title: bootstrap loadDeferredProviders
  - id: provider
    resource: src/WrenchServiceProvider.php
    title: Current provider (may lag 0.7 port)
  - id: caster
    resource: src/WrenchCaster.php
    title: Casters (HtmlString / Process)
---

# Trap

0.6-era wrench imports and `$this->program` break against Fabricate 0.7. Prefer these targets:[^nab-sp][^deferrable][^binding]

| Was (0.6-ish) | Use (0.7) |
|---------------|-----------|
| `$this->program` | `$this->container`[^nab-sp] |
| `Fabricate\Contracts\NutsAndBolts\DeferrableProvider` | `Fabricate\NutsAndBolts\Contracts\DeferrableProvider`[^deferrable] |
| `Fabricate\Contracts\Chassis\BindingResolutionException` | `Fabricate\Chassis\Exceptions\BindingResolutionException`[^binding] |
| Hard `HtmlString` caster import | Remove or `class_exists` — **HtmlString not in 0.7**[^caster] |
| Unguarded Process caster | `class_exists('Fabricate\Process\ProcessResult')`[^caster] |

# Deferred load

`ConsoleKernel::bootstrap` must call `loadDeferredProviders()` so the deferred wrench provider actually registers `command.wrench` before Workshop lists/runs commands.[^console-kernel]

# Related

- [WrenchServiceProvider](../components/service-provider.md)
- [WrenchCaster](../components/wrench-caster.md)
- Package [CHANGELOG.md](../../CHANGELOG.md)

[^nab-sp]: ServiceProvider::$container
[^deferrable]: DeferrableProvider
[^binding]: BindingResolutionException
[^console-kernel]: bootstrap loadDeferredProviders
[^provider]: Current provider (may lag 0.7 port)
[^caster]: Casters (HtmlString / Process)
