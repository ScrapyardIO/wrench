---
type: Playbook
title: Require wrench
description: Install scrapyard-io/wrench 0.7 alongside a ScrapyardIO Machine app / framework 0.7.
tags: [playbook, composer, install]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: composer
    resource: composer.json
    title: Package require + scrapyard-io.providers
  - id: package
    resource: .okf/orientation/package.md
    title: Package orientation
---

# Steps

1. In a ScrapyardIO Machine app on framework **0.7**:

```bash
composer require scrapyard-io/wrench:^0.7.0
```

2. Confirm Composer discovery lists the provider:

```json
"extra": {
  "scrapyard-io": {
    "providers": [
      "ScrapyardIO\\Wrench\\WrenchServiceProvider"
    ]
  }
}
```

(Already declared by this package — the app’s package discovery / services manifest should pick it up.)[^composer]

3. Ensure console bootstrap loads deferred providers (`loadDeferredProviders()`), or `workshop wrench` will not see `command.wrench`.

4. Optionally publish config:

```bash
workshop vendor:publish --provider="ScrapyardIO\\Wrench\\WrenchServiceProvider"
```

(Exact publish command name follows your Workshop surface.)

# Verify

- `composer show scrapyard-io/wrench` reports `0.7.0` (or your lock).
- `workshop list` / `workshop wrench --help` shows the wrench command after deferred providers load.
- Class exists: `ScrapyardIO\Wrench\Console\WrenchCommand`.

# Related

- [Use wrench](use-wrench.md)
- [Companion provider](../conventions/companion-provider.md)
- [0.7 import paths](../traps/07-import-paths.md)

[^composer]: Package require + scrapyard-io.providers
