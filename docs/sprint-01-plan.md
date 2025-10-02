# Sprint 01 Plan (2 Weeks)

## Sprint Goal
- Deliver MySQL→MySQL schema-only sync with dry-run/apply, enforce safety guardrails for prod targets, and wire the CLI “Schema Only Sync” to real logic.

## Scope
- Implement schema diff + SQL generation (MySQL-first), connect to CLI and basic web preview, add guardrails, and fix MySQL export gating.

## Backlog — User Stories

### S1: Schema Introspection (MySQL)
- Description: Service to fetch tables, columns, PKs, indexes, FKs from a MySQL connection.
- Acceptance:
  - Returns structured schema model
  - Unit tests on fixtures
  - Handles empty/missing tables gracefully
- Estimate: 5 pts

### S2: Schema Diff Engine (MySQL)
- Description: Compare source vs target; detect table/column/index/PK differences; mark destructive ops (drop) as guarded.
- Acceptance:
  - Deterministic diff for fixtures
  - Snapshot tests
  - Flags for destructive changes
- Estimate: 8 pts

### S3: SQL Generation (MySQL)
- Description: Generate ordered CREATE/ALTER statements; support dry-run printing and apply mode execution (transactional where possible).
- Acceptance:
  - Generated SQL applies on test DB
  - Dry-run shows complete plan
  - Apply reports success/errors
- Estimate: 8 pts

### S4: CLI Wiring — Schema Only Sync
- Description: Hook menu option “Schema Only Sync” to real diff/plan/apply; prompt for source/target, dry-run, and confirmation.
- Acceptance:
  - End-to-end CLI flow 
  - Summary table with counts and SQL preview
  - Optional write with confirmation
- Estimate: 3 pts

### S5: Safety Guardrails
- Description: Environment role tagging (dev/test/stage/prod), block prod targets unless --force and backup confirmed; log decisions.
- Acceptance:
  - Guardrails enforced; UX prompts
  - Unit tests for rule matrix
- Estimate: 3 pts

### S6: MySQL Export Gating
- Description: Make export-to-SQL explicitly MySQL-only for now; emit clear errors for other drivers; keep CSV/JSON generic.
- Acceptance:
  - Helpful error on non-MySQL
  - Docs note limitation
- Estimate: 2 pts

### S7: Tests & Fixtures
- Description: Unit tests for introspection, diff, SQL generation using schema fixtures; snapshot tests for SQL.
- Acceptance:
  - Tests pass in CI
  - Core paths covered
  - Fixtures under tests/Fixtures
- Estimate: 5 pts

### S8: Web Diff Preview (Read‑Only)
- Description: Add API endpoint to preview schema diff between two saved connections; return JSON diff; simple Blade viewer.
- Acceptance:
  - Endpoint returns structured diff
  - Page renders summary
  - No apply in web yet
- Estimate: 5 pts

## Defects / Tech Debt
- D1: SQL Server getTableColumns bug — uses undefined `$column` in WHERE; query invalid. Priority: High.
- D2: MySQL‑specific SQL export in generic paths — `SHOW CREATE TABLE` used for all drivers. Priority: High (covered by S6).
- D3: Monolithic CLI with duplication — refactor into services in a later sprint. Priority: Medium.
- D4: Docs-state mismatch — README/RELEASE_NOTES claim completed features. Priority: Medium (update post S1–S4).
- D5: SQLite path handling edge cases — path normalization in CLI createConnection. Priority: Low.

## Non‑Goals (This Sprint)
- Cross‑driver schema diff (PostgreSQL/SQLite/SQL Server)
- Data diff/replication
- Automated backup/restore across drivers
- Transactions across cross‑DB engines

## Deliverables
- MySQL schema introspection, diff, and SQL generation services
- CLI “Schema Only Sync” wired to real engine with dry-run/apply
- Safety guardrails for prod targets
- Web JSON diff preview and lightweight viewer
- Updated README sections for current status/limitations
- Unit tests and fixtures for diff/SQL generation

## Milestones
- Day 3–4: S1 complete; fixtures ready
- Day 6–7: S2 complete; snapshot tests pass
- Day 9: S3 complete; SQL applies on test DB
- Day 10: S4 wired; CLI E2E validated
- Day 11: S5 guardrails; S6 gating
- Day 13: S7 tests stabilized; S8 web diff preview
- Day 14: Hardening, docs, demo script

## Risks & Mitigations
- Cross-driver drift: Limit scope to MySQL; gate other drivers (S6)
- Unsafe operations: Enforce guardrails and dry‑run by default (S5)
- SQL correctness: Snapshot tests + apply on local fixture DB (S3/S7)

## Definition of Done
- Feature code merged with tests and docs
- CLI dry‑run/apply produce consistent, audited output
- Guardrails enforced for prod targets
- No failing tests; lint/build clean

