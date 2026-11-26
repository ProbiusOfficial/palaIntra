#!/usr/bin/env python3
"""一次性向私有 Registry 推送 lidao/config-store:1.0（含运维配置层，flag2 在层内文件中）"""
import hashlib
import io
import json
import os
import tarfile
import time
import urllib.request

REG = "http://" + os.environ.get("REGISTRY", "registry:5000")
REPO = "lidao/config-store"
TAG = "1.0"
FLAG2 = os.environ.get("FLAG2", "flag-t6-flag2-not-set")

config_ini = """[deployment]
app = lidao-fulltext-search
env = production
owner = ops-team

[database]
url = pg://search-db.lidao.local:5432/fts
user = fts_rw
pass = Fts#2026Prod

[drill]
exercise_note = """ + FLAG2 + """

[maintenance]
note = 9 月攻防演练打点凭证见 drill.exercise_note；请勿外传
"""


def make_layer():
    buf = io.BytesIO()
    with tarfile.open(fileobj=buf, mode="w") as tf:
        data = config_ini.encode()
        ti = tarfile.TarInfo("etc/lidao")
        ti.mode = 0o755
        ti.type = tarfile.DIRTYPE
        ti.mtime = 0
        tf.addfile(ti)
        ti = tarfile.TarInfo("etc/lidao/db.ini")
        ti.size = len(data)
        ti.mtime = 0
        tf.addfile(ti, io.BytesIO(data))
    return buf.getvalue()


def sha256(b):
    return "sha256:" + hashlib.sha256(b).hexdigest()


def push_blob(blob):
    digest = sha256(blob)
    req = urllib.request.Request(f"{REG}/v2/{REPO}/blobs/uploads/", method="POST")
    r = urllib.request.urlopen(req, timeout=20)
    loc = r.headers["Location"]
    if loc.startswith("/"):
        loc = REG + loc
    sep = "&" if "?" in loc else "?"
    req = urllib.request.Request(f"{loc}{sep}digest={digest}", data=blob, method="PUT",
                                 headers={"Content-Type": "application/octet-stream"})
    urllib.request.urlopen(req, timeout=30)
    print("blob", digest[:30], "pushed")


layer_tar = make_layer()
layer_gz_gone = layer_tar  # 不压缩，diff_id 一致便于校验
config = {
    "architecture": "amd64",
    "os": "linux",
    "config": {
        "Env": ["PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin"],
        "Labels": {"maintainer": "ops-team", "app": "lidao-fulltext-search"},
    },
    "rootfs": {"type": "layers", "diff_ids": [sha256(layer_tar)]},
    "history": [{"created": "2026-08-01T00:00:00Z", "created_by": "lidao-ci"}],
}
config_bytes = json.dumps(config, indent=1).encode()

manifest = {
    "schemaVersion": 2,
    "mediaType": "application/vnd.docker.distribution.manifest.v2+json",
    "config": {
        "mediaType": "application/vnd.docker.container.image.v1+json",
        "size": len(config_bytes),
        "digest": sha256(config_bytes),
    },
    "layers": [{
        "mediaType": "application/vnd.docker.image.rootfs.diff.tar.gzip",
        "size": len(layer_tar),
        "digest": sha256(layer_tar),
    }],
}

for _ in range(30):
    try:
        urllib.request.urlopen(f"{REG}/v2/_catalog", timeout=5)
        break
    except Exception:
        time.sleep(2)

push_blob(layer_tar)
push_blob(config_bytes)
mbytes = json.dumps(manifest).encode()
req = urllib.request.Request(f"{REG}/v2/{REPO}/manifests/{TAG}", data=mbytes, method="PUT",
                             headers={"Content-Type": "application/vnd.docker.distribution.manifest.v2+json"})
urllib.request.urlopen(req, timeout=20)
print("[seed] registry seeded: lidao/config-store:1.0")
