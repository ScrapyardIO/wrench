# Agent guidelines — scrapyard-io/wrench

## Knowledge Bundle (OKF)

This package ships an Open Knowledge Format bundle at [`.okf/`](.okf/) (excluded from Composer dist via `.gitattributes` `export-ignore`).

Before changing wrench code or advising on this package:

1. Read [`.okf/index.md`](.okf/index.md) first (progressive disclosure).
2. Open only the linked concepts needed for the task.
3. Prefer `status: stable` concepts; treat `deprecated` as historical only. Concepts in this bundle are human-verified `stable` unless marked `deprecated`.
4. When you learn something durable about **this package**, update the affected `.okf` concept(s) and append `.okf/log.md`. New/changed concepts stay `status: draft` until a human verifies them.
5. Keep knowledge at the package-root `.okf/` only — do not nest `.okf` under `src/`.
6. Scope claims to **wrench**. Fabricate framework architecture belongs in `scrapyard-io/framework` OKF.

## Package rules (quick) — 0.7.0

- Composer: `scrapyard-io/wrench` **0.7.0**. PHP target `^8.4|^8.5|^8.6`.
- Namespace: `ScrapyardIO\Wrench\` → `src/`.
- Role: PsySH REPL as Workshop command `wrench` for ScrapyardIO Machine apps.
- Companion to `scrapyard-io/framework` 0.7 — **not** a Fabricate domain; owns `WrenchServiceProvider` and discovers via `extra.scrapyard-io.providers`.
- 0.7 provider: use `$this->container` (not `$this->program`); `Fabricate\NutsAndBolts\Contracts\DeferrableProvider`; `Fabricate\Chassis\Exceptions\BindingResolutionException`.
- Casters: guard/remove `HtmlString` (absent in 0.7); `class_exists` for Process types.
- `wrench.use_pcntl` defaults **false** (MPSSE/FTDI fork safety).
- Deferred provider needs `ConsoleKernel` bootstrap `loadDeferredProviders()`.
