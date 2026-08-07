---
okf_version: "0.2"
---

# scrapyard-io/wrench Knowledge Bundle

Package knowledge for `scrapyard-io/wrench` (PsySH REPL for ScrapyardIO Machine apps, v0.7.0).
Read this index first; open only the concepts needed for the task.

**Trust rule:** Prefer `status: stable`. Treat `deprecated` as historical only. Concepts below are human-verified `stable` unless marked `deprecated`.
**Placement:** Package-root `.okf/` only — not under `src/`.
**Scope:** This companion package only. Fabricate domain rules live in `scrapyard-io/framework` OKF.
**Version note:** Claims track **0.7.0** compatibility (container property, Nab/Chassis import paths, casters, pcntl default). On-disk source may lag until the 0.7 port lands — prefer traps + CHANGELOG for intended surface.

# Orientation

* [Package (0.7)](orientation/package.md) - Composer identity, namespace, role vs framework.

# Components

* [Components](components/) - Provider, Workshop command, casters, alias autoloader, config.
* [WrenchServiceProvider](components/service-provider.md) - Deferred provider; binds `command.wrench`. (`stable`)
* [WrenchCommand](components/wrench-command.md) - Workshop `wrench` PsySH REPL. (`stable`)
* [WrenchCaster](components/wrench-caster.md) - VarDumper casters for Fabricate types. (`stable`)
* [ClassAliasAutoloader](components/class-alias-autoloader.md) - Short-name class aliases in the shell. (`stable`)
* [config/wrench.php](components/config.md) - Publishable wrench config keys. (`stable`)

# Conventions

* [Companion provider (not Fabricate domain)](conventions/companion-provider.md) - Keeps its own provider; discovers via `extra.scrapyard-io.providers`. (`stable`)

# Traps

* [pcntl + MPSSE/FTDI](traps/pcntl-hardware-fork.md) - `wrench.use_pcntl` defaults false; forks break macOS hardware IO. (`stable`)
* [0.7 import paths](traps/07-import-paths.md) - `$this->container`, Nab `DeferrableProvider`, Chassis `BindingResolutionException`, guarded casters. (`stable`)

# Playbooks

* [Require wrench](playbooks/require-wrench.md) - Composer require + discovery. (`stable`)
* [Use wrench](playbooks/use-wrench.md) - Run REPL, execute, publish config. (`stable`)
