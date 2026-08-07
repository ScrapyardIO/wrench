---
type: Module
title: WrenchServiceProvider
description: Deferred ScrapyardIO provider that registers command.wrench and merges/publishes wrench config.
resource: src/WrenchServiceProvider.php
tags: [component, provider, deferred, workshop]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: provider
    resource: src/WrenchServiceProvider.php
    title: WrenchServiceProvider
  - id: composer
    resource: composer.json
    title: scrapyard-io.providers discovery
  - id: nab-sp
    resource: scrapyard-io/framework src/Fabricate/NutsAndBolts/ServiceProvider.php
    title: Fabricate ServiceProvider ($container)
  - id: deferrable
    resource: scrapyard-io/framework src/Fabricate/NutsAndBolts/Contracts/DeferrableProvider.php
    title: DeferrableProvider contract (0.7)
---

# Role

`ScrapyardIO\Wrench\WrenchServiceProvider` registers the Workshop command binding and merges `config/wrench.php`.[^provider][^composer]

It implements `DeferrableProvider` and `provides()` → `['command.wrench']`, so it loads when that binding (or command list path) needs it. Console bootstrap must call `loadDeferredProviders()` so deferred wrench is available for `workshop wrench` / help listing.[^provider]

# 0.7 API expectations

| Concern | 0.7 target |
|---------|------------|
| Base | `Fabricate\NutsAndBolts\ServiceProvider` |
| Deferrable | `Fabricate\NutsAndBolts\Contracts\DeferrableProvider`[^deferrable] |
| App handle | `$this->container` (not `$this->program`)[^nab-sp] |
| Publish gate | `$this->container instanceof Machine && $this->container->runningInConsole()` |
| Singleton | `$this->container->singleton('command.wrench', …)` |

See [0.7 import paths](../traps/07-import-paths.md).

# Lifecycle

1. **register** — singleton `command.wrench` → `WrenchCommand`; `$this->commands(['command.wrench'])`.
2. **boot** — `mergeConfigFrom` wrench config; `publishes` to app `configPath('wrench.php')` when running in console on a Machine; `AboutCommand::add('Environment', …)` overrides Core’s default **Wrench Installed = NO** to **YES**.
3. **provides** — `command.wrench` for deferred loading (ConsoleKernel `loadDeferredProviders()` loads this before Workshop commands, so `about` sees the override).

# Related

- [WrenchCommand](wrench-command.md)
- [config/wrench.php](config.md)
- [Companion provider](../conventions/companion-provider.md)

[^provider]: WrenchServiceProvider
[^composer]: scrapyard-io.providers discovery
[^nab-sp]: Fabricate ServiceProvider ($container)
[^deferrable]: DeferrableProvider contract (0.7)
