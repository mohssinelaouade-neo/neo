"""Rebuild manifest.json for a site branch: hash every theme file and set a new version.
Usage: python3 tools/manifest.py <repo-root> <version YYYYMMDDHHMM>"""
import json, hashlib, os, sys
root, ver = sys.argv[1], int(sys.argv[2])
files = {}
for dp, _, fs in os.walk(os.path.join(root, 'theme')):
    for f in fs:
        p = os.path.join(dp, f)
        files[os.path.relpath(p, os.path.join(root, 'theme'))] = hashlib.sha256(open(p, 'rb').read()).hexdigest()
json.dump({'version': ver, 'content': 'content.json', 'files': files}, open(os.path.join(root, 'manifest.json'), 'w'), indent=1)
print(len(files), 'files, version', ver)
