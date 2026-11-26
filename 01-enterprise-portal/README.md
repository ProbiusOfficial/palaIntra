# Enterprise Portal 企业门户

*First Foothold · 初入内网*

- **Difficulty:** Beginner
- **Flags:** 2
- **Expected time:** 60–90 minutes
- **Entry point:** `http://<host>:8082`
- **Compose project:** `t1-portal`

## Scenario

A legacy corporate portal is still exposed to the internet with an old CMS and an isolated database/cache host behind it. The portal is the only path into the internal segment.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8082"| W
  subgraph NETA["netA · 172.26.0.0/24"]
    W["web · 172.26.0.10<br/>PHP · Apache · MariaDB"]
  end
  subgraph NETB["netB · 172.27.0.0/24 · internal"]
    I["intranet · 172.27.0.20<br/>SSH 22 · Redis 6379"]
  end
  W -.->|"second NIC 172.27.0.10"| I
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web` | 172.26.0.10 | host `:8082` | Dual-homed boundary host |
| `intranet` | 172.27.0.20 | No | SSH and Redis, `internal: true` |

## What you practice

- Web application enumeration and injection
- Upload filter bypass to a web shell
- Dual-homed pivot discovery
- Lateral movement over SSH and Redis

## Deployment

```bash
cp .env.example .env
# edit FLAG1, FLAG2 (and SSH_PASS if you want a different lab password)
docker compose up -d --build
docker compose ps
```

Both containers have health checks. The first build installs MariaDB and PHP extensions and usually takes a few minutes.

Reset the lab, including database state:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is declared `internal: true`; it has no outbound internet access and is not reachable from the host.
- Resource limits are set in `docker-compose.yml` (web 0.5 CPU / 512 MB, intranet 0.25 CPU / 256 MB).
- The lab is intentionally vulnerable. Run it only on an isolated network.
