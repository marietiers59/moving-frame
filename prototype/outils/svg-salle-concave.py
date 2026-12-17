import math, sys
W,H=int(sys.argv[1]),int(sys.argv[2]); out=sys.argv[3]
cx,cy=W/2,H*0.5; TM=math.radians(float(sys.argv[4]) if len(sys.argv)>4 else 55)
a,b=H*0.30,H*0.27          # demi-hauteurs du mur au centre (haut, bas)
def th(x): return (x-cx)/(W/2)*TM
def k(x): return 1/math.cos(th(x))
N=240; xs=[W*i/N for i in range(N+1)]
top=[(x,cy-a*k(x)) for x in xs]; bot=[(x,cy+b*k(x)) for x in xs]
P=lambda pts:" ".join(f"{x:.1f},{y:.1f}" for x,y in pts)
wall=f"M{P(top)} L{P(bot[::-1])} Z"
ceil=f"M0,-10 L{W},-10 L{P(top[::-1])} Z"
floor=f"M0,{H+10} L{W},{H+10} L{P(bot[::-1])} Z".replace(f"L{P(bot[::-1])}",f"L{P(bot[::-1])}")
floor=f"M{P(bot)} L{W},{H+10} L0,{H+10} Z"
# bandes de gorge arrondie (raccord doux mur/plafond et mur/sol)
def band(y0f,y1f):
    t=[(x,cy-a*k(x)*y0f) for x in xs]; u=[(x,cy-a*k(x)*y1f) for x in xs]
    return f"M{P(t)} L{P(u[::-1])} Z"
spots=[];washes=[]
step=math.radians(12)
n=int(TM/step)+1
for i in range(-n,n+1):
    t=i*step
    if abs(t)>TM*1.02: continue
    x=cx+t/TM*W/2; kk=1/math.cos(t); s=kk
    ys=cy-a*kk*1.32
    if ys>-20:
        rx=H*0.022*s; ry=rx*0.30
        spots.append(f'<ellipse cx="{x:.1f}" cy="{ys+H*0.012:.1f}" rx="{rx*4:.1f}" ry="{ry*5:.1f}" fill="url(#halo)"/>'
                     f'<ellipse cx="{x:.1f}" cy="{ys:.1f}" rx="{rx:.1f}" ry="{ry:.1f}" fill="#3a3b3e"/>'
                     f'<ellipse cx="{x:.1f}" cy="{ys+ry*0.12:.1f}" rx="{rx*0.66:.1f}" ry="{ry*0.62:.1f}" fill="#fffaf0"/>')
    yw=cy-a*kk*0.15; ww=W/(2*n)*0.55*kk**0.3
    washes.append(f'<ellipse cx="{x:.1f}" cy="{yw:.1f}" rx="{ww:.1f}" ry="{a*kk*0.95:.1f}" fill="url(#wash)"/>')
pool=[f'<ellipse cx="{cx+i*step/TM*W/2:.1f}" cy="{cy+b*1.35/math.cos(i*step):.1f}" rx="{W/(2*n)*0.6:.1f}" ry="{H*0.05/math.cos(i*step):.1f}" fill="url(#pool)"/>' for i in range(-n,n+1)]
svg=f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}">
<defs>
 <linearGradient id="gw" x1="0" x2="1"><stop offset="0" stop-color="#efece6"/><stop offset=".5" stop-color="#e4e1da"/><stop offset="1" stop-color="#efece6"/></linearGradient>
 <linearGradient id="gc" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#e2e0dc"/><stop offset="1" stop-color="#f3f2ef"/></linearGradient>
 <linearGradient id="gf" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#a9a7a3"/><stop offset="1" stop-color="#8f8d8a"/></linearGradient>
 <radialGradient id="wash" cx=".5" cy=".3" r=".5"><stop offset="0" stop-color="#fffdf6" stop-opacity=".75"/><stop offset=".6" stop-color="#fffdf6" stop-opacity=".18"/><stop offset="1" stop-color="#fffdf6" stop-opacity="0"/></radialGradient>
 <radialGradient id="halo"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
 <radialGradient id="pool"><stop offset="0" stop-color="#d8d5cf" stop-opacity=".55"/><stop offset="1" stop-color="#d8d5cf" stop-opacity="0"/></radialGradient>
 <linearGradient id="shade" x1="0" x2="1"><stop offset="0" stop-color="#000" stop-opacity="0"/><stop offset=".5" stop-color="#000" stop-opacity=".05"/><stop offset="1" stop-color="#000" stop-opacity="0"/></linearGradient>
 <clipPath id="cw"><path d="{wall}"/></clipPath><clipPath id="cf"><path d="{floor}"/></clipPath>
 <filter id="blur" x="-5%" y="-50%" width="110%" height="200%"><feGaussianBlur stdDeviation="{H*0.006:.1f}"/></filter>
 <filter id="beton" x="0" y="0" width="100%" height="100%"><feTurbulence type="fractalNoise" baseFrequency="0.004 0.012" numOctaves="4" seed="3"/><feColorMatrix values="0 0 0 0 .35  0 0 0 0 .34  0 0 0 0 .33  0 0 0 .35 0"/></filter>
 <filter id="grain" x="0" y="0" width="100%" height="100%"><feTurbulence type="fractalNoise" baseFrequency=".9" numOctaves="2" seed="7" stitchTiles="stitch"/><feColorMatrix type="saturate" values="0"/><feComponentTransfer><feFuncA type="linear" slope=".05"/></feComponentTransfer></filter>
</defs>
<rect width="{W}" height="{H}" fill="url(#gc)"/>
<path d="{ceil}" fill="url(#gc)"/>
<path d="{wall}" fill="url(#gw)"/>
<g clip-path="url(#cw)">{''.join(washes)}
 <path d="{band(1.0,0.86)}" fill="#cfccc6" opacity=".55" filter="url(#blur)"/>
 <path d="{band(-b/a,-b/a*0.86)}" fill="#bdbab4" opacity=".35" filter="url(#blur)"/>
</g>
<path d="{floor}" fill="url(#gf)"/>
<g clip-path="url(#cf)"><rect width="{W}" height="{H}" filter="url(#beton)"/>{''.join(pool)}
 <path d="{band(-b/a,-b/a*1.12)}" fill="#6f6d6a" opacity=".35" filter="url(#blur)"/></g>
<rect width="{W}" height="{H}" fill="url(#shade)"/>
{''.join(spots)}
<rect width="{W}" height="{H}" filter="url(#grain)"/>
</svg>'''
open(out,'w').write(svg)
