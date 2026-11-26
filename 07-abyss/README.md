# Abyss 幽冥

*The Deep Fortress · 纵深要塞*

- **Difficulty:** Hard
- **Flags:** 4
- **Expected time:** 120–240 minutes
- **Entry point:** `http://<host>:8088` (console) · `61616` (OpenWire)
- **Compose project:** `t7-abyss`

## Scenario

A message broker faces the internet. Its outbound traffic is limited to a small protocol allowlist, and the internal network contains a configuration center plus a backup host with a nested Docker daemon.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8088 · :61616"| M
  subgraph NETA["netA · 172.38.0.0/24"]
    M["activemq · 172.38.0.10<br/>ActiveMQ 5.17.3 · NET_ADMIN"]
  end
  subgraph NETB["netB · 172.39.0.0/24 · internal"]
    N["nacos · 172.39.0.20<br/>Nacos :8848"]
    H["host1 · 172.39.0.30<br/>SSH 22 · nested Docker"]
  end
  M -.->|"second NIC 172.39.0.10"| N
  M -.->|"second NIC 172.39.0.10"| H
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `activemq` | 172.38.0.10 | host `:8088`, `:61616` | Console and OpenWire; egress allowlist |
| `nacos` | 172.39.0.20 | No | Configuration center with a legacy auth bypass |
| `host1` | 172.39.0.30 | No | Privileged Docker-in-Docker backup host |

## What you practice

- ActiveMQ OpenWire deserialization
- Building a C2 channel through ICMP/DNS-only egress
- Nacos authentication bypass and configuration theft
- Docker socket abuse and nested container escape

## Deployment

```bash
cp .env.example .env
# edit FLAG1..FLAG4 and HOST1_PASS
docker compose up -d --build
docker compose ps
```

`host1` is privileged because it runs a nested Docker daemon; it loads a small `busybox` image at start. `activemq` needs `NET_ADMIN` for its outbound firewall.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` is `internal: true`.
- The nested daemon inside `host1` is contained in that container; it does not expose the physical host's Docker socket.
- The lab is intentionally vulnerable. Run it only on an isolated network.
