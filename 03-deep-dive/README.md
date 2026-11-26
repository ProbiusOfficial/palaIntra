# Deep Dive 深潜

*Three-Tier Intranet · 三层内网*

- **Difficulty:** Hard
- **Flags:** 4
- **Expected time:** 150–240 minutes
- **Entry point:** `http://<host>:8084`
- **Compose project:** `t3-deep`

## Scenario

A recruitment site is the only public service. Behind it sit a DMZ application server and a core backup server on a third, deeper network. Reaching the core requires two pivots and local privilege escalation on the DMZ host.

## Topology

```mermaid
flowchart LR
  A(["Attacker"]) -->|":8084"| W
  subgraph NETA["netA · 172.30.0.0/24"]
    W["web-edge · 172.30.0.10<br/>Python · Flask"]
  end
  subgraph NETB["netB · 172.31.0.0/24 · internal"]
    J["dmz-jump · 172.31.0.20<br/>Tomcat · Shiro :8080"]
  end
  subgraph NETC["netC · 10.66.0.0/24 · internal"]
    C["core · 10.66.0.20<br/>SSH only"]
  end
  W -.->|"second NIC 172.31.0.10"| J
  J -.->|"second NIC 10.66.0.10"| C
```

| Service | Address | Exposed to player | Notes |
|---|---|---|---|
| `web-edge` | 172.30.0.10 | host `:8084` | Flask application, low-privilege runtime user |
| `dmz-jump` | 172.31.0.20 | No | Legacy Java application; dual-homed into the core network |
| `core` | 10.66.0.20 | No | Backup server; key-only SSH |

## What you practice

- Server-side template injection
- Reverse SOCKS pivoting with frp
- Java deserialization and SUID privilege escalation
- Multi-hop lateral movement and credential/key reuse

## Deployment

```bash
cp .env.example .env
# edit FLAG1..FLAG4
docker compose up -d --build
docker compose ps
```

The DMZ image builds a small Shiro application and may take several minutes. The core host runs `sshd` and uses a key pair bundled in `dmz-jump/keys/`.

Reset the lab:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

## Notes

- `netB` and `netC` are `internal: true`; only the dual-homed DMZ host connects them.
- The bundled SSH key pair is a lab artifact. Regenerate it if you plan to run this lab outside an isolated environment.
- The lab is intentionally vulnerable. Run it only on an isolated network.
