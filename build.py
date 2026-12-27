#!/usr/bin/env python3
"""配布ファイルを作る: python3 build.py （版の番号は theme/ookawachiyama/style.css の Version）"""
import glob, hashlib, json, os, re, subprocess, sys, zipfile
root = os.path.dirname(os.path.abspath(__file__)); src = f'{root}/theme/ookawachiyama'; dist = f'{root}/dist'
ver = re.search(r'^Version:\s*(\d+\.\d+\.\d+)\s*$', open(f'{src}/style.css', encoding='utf-8').read(), re.M).group(1)
for f in glob.glob(f'{src}/**/*.php', recursive=True):
    if subprocess.run(['php', '-l', f], capture_output=True).returncode: sys.exit(f'文法エラー: {f}')
for old in glob.glob(f'{dist}/*.zip'): os.remove(old)
out = f'{dist}/ookawachiyama-{ver}.zip'
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for d, ds, fs in os.walk(src):
        ds.sort()
        for f in sorted(fs):
            p = os.path.join(d, f); z.write(p, 'ookawachiyama/' + os.path.relpath(p, src))
sha = hashlib.sha256(open(out, 'rb').read()).hexdigest()
json.dump({'version': ver, 'sha256': sha}, open(f'{dist}/release.json', 'w')); print(ver, sha)
