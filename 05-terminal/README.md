# Terminal 终端

*Collaboration Platform · 协作平台*

- **Difficulty:** Medium
- **Flags:** 3
- **Expected time:** 60–100 minutes
- **Entry point:** `http://<host>:8086`
- **Compose project:** `t5-terminal`

## Scenario

A developer community runs an old Drupal site on the edge and a Jenkins build server inside the network. The Jenkins instance is reachable only from the web host.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8086"| W
  subgraph NETA["netA · 172.34.0.0/24"]
    W["web · 172.34.0.10<br/>Drupal · Apache :80"]
  end
  subgraph NETB["netB · 172.35.0.0/24 · internal"]
    J["jenkins · 172.35.0.20<br/>Jenkins :8080"]
  end
  W -.->|"second NIC 172.35.0.10"| J
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web` | 172.34.0.10 | host `:8086` | Drupal with a preinstalled SQLite site |
| `jenkins` | 172.35.0.20 | No | CI server with anonymous access |

## What you practice

- Drupal remote code execution
- Reverse shell stabilization with a PTY
- Jenkins Script Console abuse
- Linux capability-based privilege escalation

## Deployment

```bash
cp .env.example .env
# edit FLAG1..FLAG3
docker compose up -d --build
docker compose ps
```

Jenkins starts with the setup wizard disabled; the first start can take a few minutes. Drupal's SQLite site is copied from `web/preinstall/` at container start.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is `internal: true`.
- Jenkins is intentionally configured with anonymous read/execute access.
- The lab is intentionally vulnerable. Run it only on an isolated network.
