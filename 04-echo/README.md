# Echo 回声

*The Forgotten Deployment · 遗忘的部署*

- **Difficulty:** Beginner
- **Flags:** 3
- **Expected time:** 40–70 minutes
- **Entry point:** `http://<host>:8085`
- **Compose project:** `t4-echo`

## Scenario

An old archive service was deployed years ago and never decommissioned. A single Tomcat host fronts an internal MySQL database, and the host itself has a dangerous permission inherited from a failed hardening script.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8085"| W
  subgraph NETA["netA · 172.32.0.0/24"]
    W["web · 172.32.0.10<br/>Tomcat :8080"]
  end
  subgraph NETB["netB · 172.33.0.0/24 · internal"]
    D["db01 · 172.33.0.20<br/>MySQL :3306"]
  end
  W -.->|"second NIC 172.33.0.10"| D
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web` | 172.32.0.10 | host `:8085` | Tomcat with an outdated deployment configuration |
| `db01` | 172.33.0.20 | No | MySQL, initialized from `mysql/initdb.sh` |

## What you practice

- Tomcat HTTP method misconfiguration
- JSP web shell and reverse shell basics
- Reading application configuration for database credentials
- Local privilege escalation through world-writable system files

## Deployment

```bash
cp .env.example .env
# edit FLAG1..FLAG3 and MYSQL_ROOT_PASSWORD
docker compose up -d --build
docker compose ps
```

The database is seeded on first start. If you change `MYSQL_ROOT_PASSWORD` after the volume exists, reset the lab so MySQL re-initializes.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is `internal: true`.
- The root password and the application database user are lab-only credentials; rotate them for any shared deployment.
- The lab is intentionally vulnerable. Run it only on an isolated network.
