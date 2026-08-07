---
type: Trap
title: pcntl + MPSSE/FTDI
description: PsySH pcntl forking defaults off — forks break macOS CoreFoundation/IOKit paths used by MPSSE, FTDI, and libusb.
tags: [trap, pcntl, hardware, ftdi, mpsse]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: config
    resource: config/wrench.php
    title: use_pcntl default false
  - id: command
    resource: src/Console/WrenchCommand.php
    title: setUsePcntl from config
---

# Trap

PsySH can fork (`pcntl`) before each statement so a fatal error does not kill the REPL. That fork is **unsafe** with macOS CoreFoundation / IOKit, which MPSSE, FTDI, and libusb touch.[^config]

# Rule

1. Keep `wrench.use_pcntl` **false** (default via `WRENCH_USE_PCNTL`).[^config]
2. Only set `true` / `WRENCH_USE_PCNTL=true` when you need fatal isolation **and** you are not opening native device handles.
3. Wrench applies the config with `$config->setUsePcntl((bool) $appConfig->get('wrench.use_pcntl', false))`.[^command]

# Related

- [config/wrench.php](../components/config.md)
- [WrenchCommand](../components/wrench-command.md)

[^config]: use_pcntl default false
[^command]: setUsePcntl from config
