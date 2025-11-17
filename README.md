# BlackCat Storage Services

Repo pro storage řešení (object store, backup vaults). Integrace s recovery, analytics, data platform.

## Stage 1 – Deliverables ✅

- **Konfigurace** – `StorageConfig::fromFile()` + `config/example.storage.php` (drivery `local`, `s3`, `gcs`, `azure`).
- **StorageClient** – sjednocený klient schopný přepínat drivery, integrace na `blackcat-crypto`/`blackcat-data`.
- **CLI** – `bin/storage` (`driver:list`, `put`, `get`, `delete`, `list`, `integrity:check`).
- **Drivery** – `InMemory`, `S3`, `Gcs`, `AzureBlob` (filesystem stub), připravené na reálné SDK.
- **Integrity** – `IntegrityChecker` (sha256) + připravená Telemetry (Prometheus Stage 2).

### Příklady

```bash
export BLACKCAT_STORAGE_CONFIG=blackcat-storage/config/example.storage.php

# Vylistuj drivery
blackcat-storage/bin/storage $BLACKCAT_STORAGE_CONFIG driver:list

# Upload a download
blackcat-storage/bin/storage $BLACKCAT_STORAGE_CONFIG put backups/2025-02-01.tar.gz data.tar.gz
blackcat-storage/bin/storage $BLACKCAT_STORAGE_CONFIG get backups/2025-02-01.tar.gz downloaded.tar.gz

# Integrity check
blackcat-storage/bin/storage $BLACKCAT_STORAGE_CONFIG integrity:check backups/2025-02-01.tar.gz $(shasum -a 256 data.tar.gz | cut -d' ' -f1)
```
