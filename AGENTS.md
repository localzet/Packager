<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Packager development guidance

- Keep changes within this repository unless the task explicitly names another repository. Preserve existing work and inspect `git status` before editing.
- Keep the manifest schema and CLI behavior compatible. Changes to either need regression tests and updated CLI documentation.
- Build only trusted project trees and pinned toolchain inputs in an isolated environment. The Packager is not a sandbox for hostile manifests or source code.
- Never add application secrets, private keys, certificates, customer data, or real licensed artifacts to the repository or fixtures.
- Describe platform and runtime support only at the level verified by tests. PHAR and micro SAPI packaging do not encrypt PHP source, and license checks are not an anti-tamper guarantee.
- Use short English comments only when code behavior is otherwise unclear. Keep user-facing documentation in Russian and English in step with the existing README and guides.
- Do not publish, deploy, change repository visibility, or alter licensing based on this file alone.

## Checks

Read `composer.json`, the relevant test, and the affected code before choosing checks. The repository currently defines:

```sh
composer validate --strict
composer check
```

For changes to manifest validation or binary construction, include rejection-path coverage. A successful unit/smoke run does not replace testing a real standalone runtime on each claimed target.

## Project references

- [CLI guide](docs/cli.md)
- [Architecture and release gates](docs/architecture.md)
- [Security policy](.github/SECURITY.md)
- [Contributing guide](.github/CONTRIBUTING.md)
