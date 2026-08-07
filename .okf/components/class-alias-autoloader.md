---
type: Module
title: ClassAliasAutoloader
description: PsySH session autoloader that aliases short class names from the Composer classmap.
resource: src/ClassAliasAutoloader.php
tags: [component, autoload, alias]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: loader
    resource: src/ClassAliasAutoloader.php
    title: ClassAliasAutoloader
  - id: config
    resource: config/wrench.php
    title: alias / dont_alias
  - id: command
    resource: src/Console/WrenchCommand.php
    title: register / unregister lifecycle
---

# Role

`ScrapyardIO\Wrench\ClassAliasAutoloader` registers an SPL autoloader for the wrench session. Typing a bare class basename in PsySH can resolve to a full FQCN via `class_alias`.[^loader]

# Rules

- Vendor paths under the Composer vendor root are **not** aliased by default.
- `wrench.alias` forces include (namespace/class prefixes).[^config]
- `wrench.dont_alias` excludes matches.[^config]
- Only bare names (no `\`) trigger aliasing; namespaced lookups pass through.
- Unregistered in `finally` / destructor after the shell exits.[^command]

# Related

- [config/wrench.php](config.md)
- [WrenchCommand](wrench-command.md)

[^loader]: ClassAliasAutoloader
[^config]: alias / dont_alias
[^command]: register / unregister lifecycle
