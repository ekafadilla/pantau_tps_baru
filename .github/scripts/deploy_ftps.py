"""Only deploy recognized application files; never remove remote files."""
import argparse
import ftplib
import hashlib
import io
import json
import os
from pathlib import Path, PurePosixPath
import re
import ssl
import subprocess

STATE = ".sipantau-deploy-state.json"
SOURCE_DIRS = {"app", "config", "resources", "routes"}
PUBLIC_DIRS = {"css", "js", "images", "fonts"}
SUFFIXES = {".php", ".js", ".jsx", ".ts", ".tsx", ".css", ".json", ".svg",
            ".png", ".jpg", ".jpeg", ".webp", ".ico", ".woff", ".woff2", ".ttf",
            ".gif", ".map", ".avif"}
MIGRATION = re.compile(r"^\d{4}_\d{2}_\d{2}_\d{6}_.+\.php$")
BACKUP = re.compile(r"backup|before[_-]?fix|\.bak(?:[_.-]|$)|\.old(?:[_.-]|$)|\.tmp(?:[_.-]|$)", re.I)

def allowed(p):
    q = PurePosixPath(p)
    parts = q.parts
    if not parts or q.is_absolute() or ".." in parts or any(i.startswith(".") for i in parts):
        return False
    if any(BACKUP.search(i) for i in parts):
        return False
    if p == "public/robots.txt":
        return True
    if q.suffix.lower() not in SUFFIXES:
        return False
    if parts[0] in SOURCE_DIRS:
        return True
    if p in ("bootstrap/app.php", "bootstrap/providers.php", "public/index.php", "public/sw.js", "public/robots.txt"):
        return True
    return len(parts) >= 3 and parts[0] == "public" and parts[1] in PUBLIC_DIRS

def source_files():
    raw = subprocess.check_output(["git", "ls-files", "-z"]).decode("utf-8")
    paths = {p for p in raw.split("\0") if p and allowed(p)}
    build = Path("public/build")
    if not (build / "manifest.json").is_file():
        raise RuntimeError("Vite build belum tersedia.")
    for p in build.rglob("*"):
        if p.is_file() and not p.is_symlink():
            paths.add(p.as_posix())
    for p in paths:
        if not Path(p).is_file() or Path(p).is_symlink():
            raise RuntimeError("File tidak valid: " + p)
    return sorted(paths)

def remote_bytes(ftp, p, missing=False):
    out = io.BytesIO()
    try:
        ftp.retrbinary("RETR " + p, out.write)
    except ftplib.error_perm as exc:
        if missing and str(exc).startswith("550"):
            return None
        raise
    return out.getvalue()

def sha(b):
    return hashlib.sha256(b).hexdigest()

def check_dependencies(ftp):
    def packages(b):
        lock = json.loads(b)
        return sorted((p["name"], p["version"], (p.get("source") or {}).get("reference"),
                       (p.get("dist") or {}).get("reference")) for p in lock["packages"])
    if packages(Path("composer.lock").read_bytes()) != packages(remote_bytes(ftp,"composer.lock")):
        raise RuntimeError("Dependency production berbeda. Update vendor/composer.lock secara terkontrol sebelum deploy.")
    local = {p.name:p for p in Path("database/migrations").glob("*.php") if MIGRATION.fullmatch(p.name)}
    names = {PurePosixPath(x).name for x in ftp.nlst("database/migrations")}
    remote = {x for x in names if MIGRATION.fullmatch(x)}
    if set(local) != remote or any(p.read_bytes().replace(b"\r\n", b"\n") != remote_bytes(ftp, "database/migrations/"+n).replace(b"\r\n", b"\n") for n,p in local.items()):
        raise RuntimeError("Migration berbeda. Verifikasi dan terapkan perubahan skema database secara terkontrol terlebih dahulu.")

def ensure_parent(ftp, p, created):
    parts = PurePosixPath(p).parent.parts
    for n in range(1, len(parts)+1):
        d = "/".join(parts[:n])
        if d in created: continue
        try: ftp.mkd(d)
        except ftplib.error_perm as exc:
            if not str(exc).startswith("550"): raise
            # Confirm directory exists; never treat all 550 as success.
            here=ftp.pwd()
            ftp.cwd(d)
            ftp.cwd(here)
        created.add(d)

def main():
    ap=argparse.ArgumentParser()
    ap.add_argument("mode", choices=["check","plan","deploy"])
    args=ap.parse_args()
    with ftplib.FTP_TLS(context=ssl.create_default_context(), timeout=45) as ftp:
        ftp.connect(os.environ["FTP_HOST"], 21)
        ftp.login(os.environ["FTP_USERNAME"], os.environ["FTP_PASSWORD"])
        ftp.prot_p()
        ftp.cwd(os.environ["FTP_DIRECTORY"])
        names={PurePosixPath(x).name for x in ftp.nlst()}
        if not {"app","public","routes","resources","vendor"}.issubset(names):
            raise RuntimeError("Folder FTP bukan root Laravel yang diharapkan.")
        print("FTPS berhasil; struktur Laravel terdeteksi.")
        if args.mode=="check": return
        check_dependencies(ftp)
        paths=source_files()
        hashes={p:sha(Path(p).read_bytes()) for p in paths}
        state=remote_bytes(ftp,STATE,missing=True)
        previous=json.loads(state) if state else {}
        if not isinstance(previous,dict):
            raise RuntimeError("State deploy tidak valid.")
        changes=[]
        for p,h in hashes.items():
            # Plan always verifies hosting, not just cached manifest.
            if args.mode=="plan" or os.getenv("VERIFY_ALL")=="true" or previous.get(p)!=h:
                remote=remote_bytes(ftp,p,missing=True)
                if remote is None or sha(remote)!=h:
                    changes.append(p)
        # Build manifest last; old asset files retained for active requests.
        changes.sort(key=lambda p: (p.startswith("public/build/") and p.endswith("manifest.json"), not p.startswith("public/build/"), p))
        for p in changes: print("UPLOAD",p)
        print(f"{len(changes)} file perlu diunggah; tidak ada penghapusan.")
        if args.mode=="plan": return
        created=set()
        for p in changes:
            ensure_parent(ftp,p,created)
            with open(p,"rb") as f:
                ftp.storbinary("STOR "+p,f)
        payload=json.dumps(hashes,sort_keys=True).encode()
        ftp.storbinary("STOR "+STATE,io.BytesIO(payload))
        print("Deploy selesai. Uji website production.")
if __name__=="__main__":
    main()
