---
type: Convention
title: Companion provider (not Fabricate domain)
description: wrench keeps ScrapyardIO\Wrench\WrenchServiceProvider and discovers via composer extra.scrapyard-io.providers — not a Fabricate domain owned by Core.
tags: [convention, provider, discovery, companion]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: composer
    resource: composer.json
    title: extra.scrapyard-io.providers
  - id: provider
    resource: src/WrenchServiceProvider.php
    title: WrenchServiceProvider
  - id: framework-magic
    resource: scrapyard-io/framework .okf/conventions/magic-aliases.md
    title: Framework magic-aliases convention (domains stay pure)
---

# Rule

`scrapyard-io/wrench` is a **companion** to `scrapyard-io/framework` 0.7, not a Fabricate domain package under `Fabricate\*`.[^composer]

Therefore:

1. It **owns** `ScrapyardIO\Wrench\WrenchServiceProvider` in this package.[^provider]
2. Discovery uses Composer `extra.scrapyard-io.providers` (not Core-owned domain providers / MagicAliases).[^composer]
3. Do not relocate wrench’s provider into framework Core “for purity” — framework’s domain-purity rule applies to **Fabricate domains**, not this companion.[^framework-magic]

# Related

- [Package (0.7)](../orientation/package.md)
- [WrenchServiceProvider](../components/service-provider.md)

[^composer]: extra.scrapyard-io.providers
[^provider]: WrenchServiceProvider
[^framework-magic]: Framework magic-aliases convention (domains stay pure)
