import sys, numpy as np
from PIL import Image, ImageDraw
src, out = sys.argv[1], sys.argv[2]
im = Image.open(src).convert('RGBA')
a = np.array(im)
# Drop the web address line (below the wordmark, right of the globe)
a[740:, 900:, 3] = 0
im = Image.fromarray(a)
SS = 4  # supersample for smooth disc edge
def badge(size, fill=0.94):
    D = 2048
    canvas = Image.new('RGBA', (D, D), (0,0,0,0))
    mask = Image.new('L', (D*SS, D*SS), 0)
    ImageDraw.Draw(mask).ellipse((0,0,D*SS-1,D*SS-1), fill=255)
    mask = mask.resize((D,D), Image.LANCZOS)
    disc = Image.new('RGBA', (D,D), (255,255,255,255)); disc.putalpha(mask)
    canvas.alpha_composite(disc)
    logo = im.crop(im.getbbox())
    w, h = logo.size
    # fit rectangle inside circle: diagonal <= fill*D
    scale = fill*D / (w*w+h*h)**0.5
    logo = logo.resize((round(w*scale), round(h*scale)), Image.LANCZOS)
    canvas.alpha_composite(logo, ((D-logo.width)//2, (D-logo.height)//2))
    return canvas
def globe():
    g = im.crop((0,0,900,im.height)); g = g.crop(g.getbbox())
    D = max(g.size); c = Image.new('RGBA',(D,D),(0,0,0,0))
    c.alpha_composite(g, ((D-g.width)//2,(D-g.height)//2)); return c
b = badge(2048); gl = globe()
import os
os.makedirs(out, exist_ok=True)
for s in (512,192,180,32):
    b.resize((s,s), Image.LANCZOS).save(f'{out}/polish-abroad-badge-{s}.png', optimize=True)
    gl.resize((s,s), Image.LANCZOS).save(f'{out}/polish-abroad-globe-{s}.png', optimize=True)
