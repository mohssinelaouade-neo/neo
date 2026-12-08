import json,os,subprocess,sys
repo,site,tpl,out=sys.argv[1:5]
c=json.load(open(repo+'/content.json'))
home=[p for p in c['pages'] if p['slug']=='home'][0]
menus={k:[i[1] for i in v] for k,v in c['menus'].items()}
env=dict(os.environ,THEME=repo+'/theme',SITE=site,TPL=tpl,FAQ=json.dumps(home.get('faq') or []),MENUS=json.dumps(menus))
r=subprocess.run(['php','/home/claude/work/wpstub.php'],env=env,capture_output=True,text=True)
sys.stderr.write(r.stderr[:3000])
os.makedirs(os.path.dirname(out),exist_ok=True)
open(out,'w').write(r.stdout)
import shutil; shutil.copy(repo+'/theme/style.css',os.path.dirname(out)+'/style.css')
print(len(r.stdout))
