import numpy as np, sys
from PIL import Image
R=4.0; HC=1.7; HF=-1.6   # rayon, plafond, sol (œil à 0)
SP=np.radians(np.arange(0,360,30))      # plots anneau extérieur (rayon 3.3)
SP2=np.radians(np.arange(15,360,30))     # anneau intérieur (rayon 2.0)
rng=np.random.default_rng(1)
# bruit béton : texture périodique basse fréquence
nz=rng.random((64,64)); 
def tex(u,v,s):
    u=(u*s)%64; v=(v*s)%64; i=np.floor(u).astype(int); j=np.floor(v).astype(int); fu=u-i; fv=v-j
    fu=fu*fu*(3-2*fu); fv=fv*fv*(3-2*fv); i1=(i+1)%64; j1=(j+1)%64
    return (nz[j,i]*(1-fu)+nz[j,i1]*fu)*(1-fv)+(nz[j1,i]*(1-fu)+nz[j1,i1]*fu)*fv
def shade(dx,dy,dz):
    n=dx.shape; col=np.zeros(n+(3,))
    hr=np.sqrt(dx*dx+dz*dz); t=R/hr; y=dy*t; ang=np.arctan2(dx,dz)
    wall=(y<HC)&(y>HF)
    # mur : lavis de lumière des plots (gaussiennes en angle) + dégradés
    L=np.zeros(n)
    for a in SP:
        d=np.angle(np.exp(1j*(ang-a)))
        L+=np.exp(-(d/0.20)**2)*np.exp(-((y-0.55)/0.9)**2)
    yy=np.clip((y-HF)/(HC-HF),0,1)
    ao=1-0.10*np.exp(-(y-HF)/0.25)-0.08*np.exp(-(HC-y)/0.2)
    base=np.array([0.905,0.895,0.87])
    w=(base[None,:]*(0.92+0.03*yy)[...,None]+0.12*L[...,None]*np.array([1,0.99,0.95]))*ao[...,None]
    col[wall]=w[wall]
    # plafond
    up=(dy>0)&~wall
    tc=HC/np.where(dy>0,dy,1); px=dx*tc; pz=dz*tc; r=np.hypot(px,pz)
    c=np.array([0.93,0.925,0.91])*(1-0.07*np.clip(r/R,0,1)**4)[...,None]
    for ring,arr in((3.3,SP),(2.0,SP2)):
        for a in arr:
            d=np.hypot(px-ring*np.sin(a),pz-ring*np.cos(a))
            rim=np.clip((0.13-d)/0.012,0,1); core=np.clip((0.085-d)/0.01,0,1)
            glow=np.exp(-(d/0.35)**2)*0.05
            c=c+glow[...,None]
            c=c*(1-rim[...,None])+rim[...,None]*np.array([0.32,0.32,0.33])
            c=c*(1-core[...,None])+core[...,None]*np.array([1.0,0.985,0.94])
    col[up]=c[up]
    # sol béton
    dn=(dy<=0)&~wall
    tf=HF/np.where(dy<0,dy,-1); px=dx*tf; pz=dz*tf; r=np.hypot(px,pz)
    th=np.arctan2(px,pz)
    g=0.60+0.035*(tex(px+8,pz+8,6)-0.5)+0.02*(tex(px+3,pz+5,23)-0.5)
    pool=np.zeros(n)
    for a in SP:
        pool+=np.exp(-(np.hypot(px-3.0*np.sin(a),pz-3.0*np.cos(a))/0.9)**2)
    g=g+0.05*pool+0.05*np.exp(-(r/2.5)**2)
    g=g*(1-0.10*np.exp(-np.clip(R-r,0,None)/0.18))   # ombre douce pied de mur (gorge arrondie)
    col[dn]=(g[...,None]*np.array([1,0.985,0.965]))[dn]
    return col
def render(W,H,mode,ss=2):
    out=np.zeros((H,W,3),np.uint8)
    f=1300*W/3840
    for y0 in range(0,H,90):
        ys=(np.arange(y0*ss,min(H,y0+90)*ss)+0.5)/ss; xs=(np.arange(W*ss)+0.5)/ss
        X,Y=np.meshgrid(xs,ys)
        if mode=='persp':
            dx=(X-W/2)/f; dy=-(Y-H/2)/f; dz=np.ones_like(dx)
        else:  # panorama cylindrique raccordable
            th=X/W*2*np.pi; dx=np.sin(th); dz=np.cos(th); dy=-(Y-H*0.5)/(H*0.62)
        c=shade(dx,dy,dz)
        h=c.shape[0]//ss
        c=c.reshape(h,ss,W,ss,3).mean((1,3))
        c+=rng.normal(0,0.010,c.shape)  # grain fin
        out[y0:y0+h]=np.clip(c*255+0.5,0,255).astype(np.uint8)
    return out
mode=sys.argv[1]; W,H=int(sys.argv[2]),int(sys.argv[3])
Image.fromarray(render(W,H,mode)).save(sys.argv[4],dpi=(200,200))
