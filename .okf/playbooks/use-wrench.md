---
type: Playbook
title: Use wrench
description: Run the wrench REPL, execute one-liners, and tune pcntl / aliases safely.
tags: [playbook, repl, workshop]
generated: { by: okf-documentation-generator/cursor, at: "2026-08-07T04:11:00Z" }
verified: { by: "human:Angel Gonzalez (projectsaturnstudios)", at: "2026-08-07T07:50:00Z" }
status: stable
sources:
  - id: command
    resource: src/Console/WrenchCommand.php
    title: WrenchCommand CLI surface
  - id: config
    resource: config/wrench.php
    title: wrench config
---

# Interactive REPL

```bash
workshop wrench
```

Include files before the shell:

```bash
workshop wrench path/to/bootstrap-snippet.php
```

# One-shot execute

```bash
workshop wrench --execute="dump(app()->version())"
```

# Config knobs

| Goal | Action |
|------|--------|
| Hardware / FTDI / MPSSE work | Leave `wrench.use_pcntl` false[^config] |
| Extra commands in shell | Add FQCNs to `wrench.commands` |
| Alias a vendor class | Add prefix to `wrench.alias` |
| Never alias a class | Add to `wrench.dont_alias` |

# Related

- [WrenchCommand](../components/wrench-command.md)
- [pcntl trap](../traps/pcntl-hardware-fork.md)
- [Require wrench](require-wrench.md)

[^command]: WrenchCommand CLI surface
[^config]: wrench config
