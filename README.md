# Pala Intranet Labs

自建内网渗透靶场

Seven self-contained, deliberately vulnerable Docker labs for practicing intranet penetration: web footholds, egress filtering, port forwarding, SOCKS pivots, multi-tier lateral movement, and container escape.

Each lab is independent, uses its own bridge networks and host ports, and can run beside the others. All flags are injected from `.env`; no live event flags are shipped in this repository.

## Labs

| # | Lab | Difficulty | Flags | Entry | Compose project |
|---|---|---|---|---|---|
| 01 | [Enterprise Portal](01-enterprise-portal)<br/>企业门户 | Beginner | 2 | `http://<host>:8082` | `t1-portal` |
| 02 | [Island Perimeter](02-island-perimeter)<br/>孤岛 | Medium | 3 | `http://<host>:8083` | `t2-island` |
| 03 | [Deep Dive](03-deep-dive)<br/>深潜 | Hard | 4 | `http://<host>:8084` | `t3-deep` |
| 04 | [Echo](04-echo)<br/>回声 | Beginner | 3 | `http://<host>:8085` | `t4-echo` |
| 05 | [Terminal](05-terminal)<br/>终端 | Medium | 3 | `http://<host>:8086` | `t5-terminal` |
| 06 | [Whisper](06-whisper)<br/>密语 | Medium-Hard | 3 | `http://<host>:8087` | `t6-whisper` |
| 07 | [Abyss](07-abyss)<br/>幽冥 | Hard | 4 | `http://<host>:8088` · `61616` | `t7-abyss` |

The labs are ordered as a progression: single boundary host → filtered egress → two pivots → three-tier network → container operations → deep fortress.

## Topologies

### 01 · Enterprise Portal · 企业门户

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

### 02 · Island Perimeter · 孤岛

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

### 03 · Deep Dive · 深潜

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

### 04 · Echo · 回声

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

### 05 · Terminal · 终端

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

### 06 · Whisper · 密语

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

### 07 · Abyss · 幽冥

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

## Requirements

- Linux host, x86_64
- Docker Engine 24+ with Compose v2
- 4 vCPU, 8 GB RAM and 20 GB free disk for all seven labs
- Host ports `8082`–`8088` and `61616` available

Some labs need extra container capabilities: `NET_ADMIN` for outbound firewall rules (02, 06, 07) and privileged containers for Docker-in-Docker (02, 07). Run the labs on a disposable VM or a dedicated training host.

## Quick start

```bash
git clone https://github.com/ProbiusOfficial/palaIntra.git
cd palaIntra/01-enterprise-portal
cp .env.example .env
# edit .env and set your own flags
docker compose up -d --build
docker compose ps
```

Then browse to `http://<host>:8082`.

Run any lab the same way from its directory. All labs can run at the same time; their subnets and host ports do not overlap.

## Flags and configuration

- Every lab ships `.env.example` with placeholder flags. Copy it to `.env` and replace the values before starting.
- Flags are injected at container start by each lab's entrypoint. After changing `.env`, recreate the lab:

```bash
docker compose up -d --force-recreate
```

- Labs that seed flags into a database or image volume (`04-echo`, `06-whisper`) need a full reset when flags change:

```bash
docker compose down -v --remove-orphans
docker compose up -d --build
```

- `.env` is git-ignored. Never commit real event flags.

## Reset and cleanup

Reset one lab, including its volumes and seeded data:

```bash
docker compose down -v --remove-orphans
```

Reset every lab:

```bash
for dir in 0*-*; do
  (cd "$dir" && docker compose down -v --remove-orphans)
done
```

Show status for every lab:

```bash
for dir in 0*-*; do
  echo "== $dir"
  (cd "$dir" && docker compose ps)
done
```

## Repository layout

```text
.
├── 01-enterprise-portal/
├── 02-island-perimeter/
├── 03-deep-dive/
├── 04-echo/
├── 05-terminal/
├── 06-whisper/
└── 07-abyss/
```

Each directory contains its own `docker-compose.yml`, build contexts, `.env.example`, and a lab README with the topology and deployment notes.

## Security notice

This repository contains intentionally vulnerable applications and weak lab credentials. Do not expose any lab directly to the public internet. Run it behind a VPN or on an isolated network, and rotate all credentials before using it in a shared environment. See [SECURITY.md](SECURITY.md).

## License

[MIT](LICENSE)
