#!/usr/bin/env python3
"""Deploy PCH to Namecheap shared hosting via SFTP on port 21098"""
import subprocess
import os
import sys

# First, let's try using paramiko if available, otherwise use rsync/scp approach
try:
    import paramiko
    HAS_PARAMIKO = True
except ImportError:
    HAS_PARAMIKO = False

HOST = os.getenv("PCH_SFTP_HOST")
PORT = int(os.getenv("PCH_SFTP_PORT", "22"))
USER = os.getenv("PCH_SFTP_USER")
PASS = os.getenv("PCH_SFTP_PASSWORD")
LOCAL_DIR = os.getenv("PCH_LOCAL_DIR", os.getcwd())

if not all([HOST, USER, PASS]):
    raise SystemExit("Set PCH_SFTP_HOST, PCH_SFTP_USER, and PCH_SFTP_PASSWORD before deploying.")

if not HAS_PARAMIKO:
    print("paramiko not available, trying pip install...")
    subprocess.run([sys.executable, "-m", "pip", "install", "paramiko"], check=True)
    import paramiko

def deploy():
    print(f"Connecting to {HOST}:{PORT}...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    
    try:
        ssh.connect(HOST, port=PORT, username=USER, password=PASS, timeout=30)
        print("Connected successfully!")
        
        # Check current directory
        stdin, stdout, stderr = ssh.exec_command("pwd && ls -la")
        output = stdout.read().decode()
        errors = stderr.read().decode()
        print(f"Remote pwd:\n{output}")
        if errors:
            print(f"Errors: {errors}")
            
        # Check if vendor exists
        stdin, stdout, stderr = ssh.exec_command("ls -d vendor/ 2>&1 && echo 'VENDOR_EXISTS' || echo 'VENDOR_MISSING'")
        output = stdout.read().decode()
        print(f"Vendor check: {output}")
        
    except Exception as e:
        print(f"Connection failed: {e}")
    finally:
        ssh.close()

if __name__ == "__main__":
    deploy()
