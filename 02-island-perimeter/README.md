# Island Perimeter 孤岛

*Sealed Boundary · 封锁边界*

- **Difficulty:** Medium
- **Flags:** 3
- **Expected time:** 90–150 minutes
- **Entry point:** `http://<host>:8083`
- **Compose project:** `t2-island`

## Scenario

A business system sits on a sealed network boundary: outbound traffic is filtered, so a classic reverse shell does not work. The internal OA and an unauthenticated container operations host are only reachable through the boundary application.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8083"| W
  subgraph NETA["netA · 172.28.0.0/24"]
    W["web-edge · 172.28.0.10<br/>PHP · Apache · ThinkPHP"]
  end
  subgraph NETB["netB · 172.29.0.0/24 · internal"]
    O["oa · 172.29.0.20<br/>Internal OA portal :80"]
    D["ops-docker · 172.29.0.30<br/>Docker API :2375 · privileged"]
  end
  W -.->|"second NIC 172.29.0.10"| O
  W -.->|"second NIC 172.29.0.10"| D
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web-edge` | 172.28.0.10 | host `:8083` | `NET_ADMIN`, applies outbound firewall |
| `oa` | 172.29.0.20 | No | Internal collaboration portal |
| `ops-docker` | 172.29.0.30 | No | Privileged Docker-in-Docker host, unauthenticated API |

## What you practice

- Frameworks with public exploits
- Working through an egress-filtered boundary
- HTTP-based pivoting instead of raw reverse shells
- Unauthenticated Docker API abuse

## Deployment

```bash
cp .env.example .env
# edit FLAG1, FLAG2, FLAG3
docker compose up -d --build
docker compose ps
```

The `ops-docker` service needs privileged mode because it runs a nested Docker daemon. `web-edge` needs `NET_ADMIN` to install its outbound firewall rules.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is `internal: true`; nothing in it is directly reachable from the host.
- The outbound policy is loaded at container start and archived at `/opt/firewall.rules` for reference.
- The lab is intentionally vulnerable. Run it only on an isolated network.
