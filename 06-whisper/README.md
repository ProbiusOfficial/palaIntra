# Whisper 密语

*Full-Text Search · 全文检索*

- **Difficulty:** Medium-Hard
- **Flags:** 3
- **Expected time:** 90–150 minutes
- **Entry point:** `http://<host>:8087`
- **Compose project:** `t6-whisper`

## Scenario

A search platform exposes Solr on the edge. Outbound traffic is restricted to a narrow allowlist, and an internal Docker Registry holds build artifacts that were never meant to be public.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8087"| W
  subgraph NETA["netA · 172.36.0.0/24"]
    W["web · 172.36.0.10<br/>Solr :8983 · NET_ADMIN"]
  end
  subgraph NETB["netB · 172.37.0.0/24 · internal"]
    R["registry · 172.37.0.20<br/>Docker Registry :5000"]
    S["seed · 172.37.0.30<br/>one-shot image publisher"]
  end
  W -.->|"second NIC 172.37.0.10"| R
  S -.->|"push"| R
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web` | 172.36.0.10 | host `:8087` | Solr with Log4j; egress allowlist |
| `registry` | 172.37.0.20 | No | Unauthenticated registry |
| `seed` | 172.37.0.30 | No | Runs once to publish the artifact image |

## What you practice

- Log4j JNDI exploitation
- Encrypted reverse shells through an egress allowlist
- Unauthenticated Docker Registry enumeration and layer extraction
- Cron/PATH privilege escalation

## Deployment

```bash
cp .env.example .env
# edit FLAG1..FLAG3
docker compose up -d --build
docker compose ps
```

The `seed` container exits after publishing its image; this is expected. The registry data lives in a volume, so rebuilding the seed image does not overwrite an existing artifact unless you reset the volume.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is `internal: true`.
- `web` needs `NET_ADMIN` for its outbound firewall.
- The lab is intentionally vulnerable. Run it only on an isolated network.
