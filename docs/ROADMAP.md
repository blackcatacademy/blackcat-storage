# blackcat-storage Roadmap

**Role**: Unified storage layer (object, backup, archive) pro `blackcat-data`, `blackcat-recovery`, `blackcat-analytics`.

**Key Integrations**: `blackcat-database`, `blackcat-data`, `blackcat-recovery`, `blackcat-crypto`.

## Stage 1 – Foundation ✅
- Config loader (`StorageConfig`, `config/example.storage.php`) s placeholdery `${env:}`/`${file:}`.
- Storage klient + CLI (`bin/storage driver:list|put|get|delete|list|integrity:check`).
- Referenční drivery: `InMemory`, `S3`, `GCS`, `Azure` (filesystem-backed simulace).
- Integrity checker (sha256) a telemetry skeleton.

## Stage 2 – Integration
- Connect with `blackcat-recovery` (backup/restore workflows) a `blackcat-data`.
- Expand tests (unit, contract, smoke) a dokumentovat installer hooks.
- Emit telemetry/metrics kompatibilní s `blackcat-observability`.

## Stage 3 – Advanced Capabilities
- Deliver differentiating features promised in See ECOSYSTEM.md scope.
- Harden multi-tenant, HA, and governance controls.
- Publish guides + API surface for AI installer + marketplace discovery.

## Follow-ups
- Iterate with `ECOSYSTEM.md` updates and cross-repo RFCs.
- Track adoption metrics through blackcat-usage + payout incentives.

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-storage services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in ECOSYSTEM.md.
- Publish metrics/controls so observability, security, and governance repos can reason about blackcat-storage automatically.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-storage stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
