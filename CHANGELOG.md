# Changelog

All notable changes to `scrapyard-io/wrench` are documented in this file.

## [0.7.0] — 2026-08-07

Companion release aligned with `scrapyard-io/framework` / Fabricate **0.7**.

### Compatibility

- Target PHP `^8.4|^8.5|^8.6`.
- Require `fabricate/console`, `fabricate/contracts`, and `fabricate/nuts-and-bolts` at `^0.7`.
- `WrenchServiceProvider` uses `$this->container` (Fabricate `ServiceProvider` no longer exposes `$this->program`).
- Implement `Fabricate\NutsAndBolts\Contracts\DeferrableProvider` (moved out of `Fabricate\Contracts\NutsAndBolts\…`).
- Import `Fabricate\Chassis\Exceptions\BindingResolutionException` (concrete Chassis exception, not Contracts path).
- Remove or `class_exists`-guard `HtmlString` caster — `Fabricate\NutsAndBolts\HtmlString` is not present in 0.7.
- Keep `ProcessResult` caster registration behind `class_exists` when Process is optional.
- Rely on console bootstrap `loadDeferredProviders()` so deferred `command.wrench` is available to Workshop.

### Safety / config

- `wrench.use_pcntl` defaults to `false` (`WRENCH_USE_PCNTL`) so PsySH forking does not break MPSSE/FTDI/libusb on macOS.
- Prefer `WRENCH_TRUST_PROJECT` for PsySH trust mode (falls back to legacy `TINKER_TRUST_PROJECT`).
- Drop `isLocal` from Machine caster property list (not on 0.7 Machine).
- Document hardware fork hazard for operators enabling pcntl.

### Packaging

- Ship package-root OKF knowledge bundle (`.okf/`), `AGENTS.md`, and this changelog as `export-ignore` in Composer dist via `.gitattributes`.

### Notes

- Remains a ScrapyardIO companion package (`ScrapyardIO\Wrench\`), not a Fabricate domain component. Discovery stays on `extra.scrapyard-io.providers` → `WrenchServiceProvider`.
