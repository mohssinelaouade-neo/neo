import sys,asyncio
from playwright.async_api import async_playwright
async def main(path,out,w,h):
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox'])
        pg=await b.new_page(viewport={'width':int(w),'height':int(h)})
        await pg.goto('file://'+path); await pg.wait_for_timeout(1200)
        await pg.screenshot(path=out,full_page=True)
        await b.close()
asyncio.run(main(*sys.argv[1:5]))
