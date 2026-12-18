"""Generate the Lottie JSON animations used by the BBS design."""
import json, os, sys

OUT = sys.argv[1]
os.makedirs(OUT, exist_ok=True)

def hexc(h, a=1):
    h = h.lstrip('#')
    return [round(int(h[i:i+2], 16) / 255, 4) for i in (0, 2, 4)] + [a]

V, VD, MINT, CORAL, SUN = '#6C5CE7', '#4A3BC4', '#2EC4A6', '#FF8A65', '#FFC857'
LILAC, LILAC2, WHITE, LINE, RED, ROSE = '#ECE8FF', '#C9C2FF', '#FFFFFF', '#E3E0F7', '#E5533D', '#FFF1EE'

def s(v):
    return {"a": 0, "k": v}

def a(keys):
    """keys: list of (frame, value). Smooth ease in/out between keys."""
    out = []
    for i, (t, v) in enumerate(keys):
        v = v if isinstance(v, list) else [v]
        k = {"t": t, "s": v}
        if i < len(keys) - 1:
            k["o"] = {"x": [0.42], "y": [0]}
            k["i"] = {"x": [0.58], "y": [1]}
        out.append(k)
    return {"a": 1, "k": out}

def tr(p=(0, 0), anc=(0, 0), sc=(100, 100), r=0, o=100):
    return {"ty": "tr", "p": p if isinstance(p, dict) else s(list(p)),
            "a": s(list(anc)), "s": sc if isinstance(sc, dict) else s(list(sc)),
            "r": r if isinstance(r, dict) else s(r),
            "o": o if isinstance(o, dict) else s(o), "sk": s(0), "sa": s(0)}

def rect(cx, cy, w, h, r=0):
    return {"ty": "rc", "d": 1, "p": s([cx, cy]), "s": s([w, h]), "r": s(r)}

def ell(cx, cy, w, h=None):
    return {"ty": "el", "d": 1, "p": s([cx, cy]), "s": s([w, h if h is not None else w])}

def path(pts, closed=True, tangents=None):
    n = len(pts)
    ins = [[0, 0]] * n
    outs = [[0, 0]] * n
    if tangents:
        ins, outs = tangents
    return {"ty": "sh", "ks": s({"i": ins, "o": outs, "v": [list(p) for p in pts], "c": closed})}

def fill(c, o=100):
    return {"ty": "fl", "c": s(hexc(c)), "o": s(o), "r": 1}

def stroke(c, w, dash=None):
    st = {"ty": "st", "c": s(hexc(c)), "o": s(100), "w": s(w), "lc": 2, "lj": 2, "ml": 4}
    if dash:
        st["d"] = [{"n": "d", "nm": "dash", "v": s(dash[0])},
                   {"n": "g", "nm": "gap", "v": s(dash[1])},
                   {"n": "o", "nm": "offset", "v": s(0)}]
    return st

def trim(end):
    return {"ty": "tm", "s": s(0), "e": end, "o": s(0), "m": 1}

def grp(*items, t=None):
    return {"ty": "gr", "it": list(items) + [t or tr()]}

_ind = [0]
def layer(name, shapes, p=(0, 0), anc=(0, 0), sc=(100, 100), r=0, o=100, op=180):
    _ind[0] += 1
    ks = {"o": o if isinstance(o, dict) else s(o),
          "r": r if isinstance(r, dict) else s(r),
          "p": p if isinstance(p, dict) else s(list(p) + [0]),
          "a": s(list(anc) + [0]),
          "s": sc if isinstance(sc, dict) else s(list(sc) + [100])}
    return {"ddd": 0, "ind": _ind[0], "ty": 4, "nm": name, "sr": 1, "ks": ks, "ao": 0,
            "shapes": shapes, "ip": 0, "op": op, "st": 0, "bm": 0}

def comp(name, w, h, op, layers):
    _ind[0] = 0
    return {"v": "5.7.4", "fr": 60, "ip": 0, "op": op, "w": w, "h": h, "nm": name,
            "ddd": 0, "assets": [], "layers": layers}

def bob(x, y, amp, op, phase=0):
    """Position that floats up and down once per loop."""
    m = op // 2
    if phase:
        return a([(0, [x, y - amp, 0]), (m, [x, y + amp, 0]), (op, [x, y - amp, 0])])
    return a([(0, [x, y + amp, 0]), (m, [x, y - amp, 0]), (op, [x, y + amp, 0])])

def save(name, data):
    with open(os.path.join(OUT, name + '.json'), 'w') as f:
        json.dump(data, f, separators=(',', ':'))

# 1. hero-chat ---------------------------------------------------------------
OP = 180
def dot(x, color, delay):
    k = [(0, [100, 100]), (20 + delay, [100, 100]), (40 + delay, [125, 125]),
         (60 + delay, [100, 100]), (OP, [100, 100])]
    pos = a([(0, [x, 224, 0]), (20 + delay, [x, 224, 0]), (40 + delay, [x, 216, 0]),
             (60 + delay, [x, 224, 0]), (OP, [x, 224, 0])])
    return pos, k

L = []
L.append(layer("sparkle", [grp(path([(0, -14), (4, -4), (14, 0), (4, 4), (0, 14), (-4, 4), (-14, 0), (-4, -4)]), fill(SUN))],
               p=(372, 174), r=a([(0, 0), (OP, 90)]),
               sc=a([(0, [100, 100, 100]), (OP // 2, [130, 130, 100]), (OP, [100, 100, 100])])))
for x, c, d in [(246, V, 0), (278, MINT, 12), (310, CORAL, 24)]:
    pos, _ = dot(x, c, d)
    L.append(layer("dot", [grp(ell(0, 0, 16), fill(c))], p=pos, op=OP))
L.append(layer("bubble2", [
    grp(path([(330, 258), (344, 286), (312, 262)]), fill(WHITE)),
    grp(rect(278, 224, 164, 76, 24), stroke(LINE, 2), fill(WHITE)),
], p=bob(0, 0, 6, OP, phase=1), op=OP))
L.append(layer("bubble1", [
    grp(rect(172, 123, 120, 10, 5), fill(WHITE, 90)),
    grp(rect(152, 147, 80, 10, 5), fill(WHITE, 60)),
    grp(path([(112, 180), (104, 210), (138, 182)]), fill(V)),
    grp(rect(184, 138, 200, 92, 26), fill(V)),
], p=bob(0, 0, 8, OP), op=OP))
for cx, cy, r, c, d in [(370, 70, 28, '#FFB199', 0), (62, 290, 20, MINT, 40)]:
    L.append(layer("pop", [grp(ell(0, 0, r), fill(c))], p=(cx, cy),
                   sc=a([(0 + d, [70, 70, 100]), (60 + d, [110, 110, 100]), (OP, [70, 70, 100])]) if d == 0 else
                   a([(0, [110, 110, 100]), (90, [70, 70, 100]), (OP, [110, 110, 100])]), op=OP))
L.append(layer("bg", [grp(ell(0, 0, 236), fill(LILAC))], p=(220, 180), op=OP))
L.append(layer("ring", [grp(ell(0, 0, 300), stroke('#DCD6FF', 2, dash=(4, 10)))],
               p=(220, 180), r=a([(0, 0), (OP, 60)]), op=OP))
save("hero-chat", comp("hero-chat", 440, 360, OP, L))

# 2. paper-plane --------------------------------------------------------------
OP = 120
L = [
    layer("plane", [grp(path([(150, 56), (184, 22), (162, 56)]), fill(VD)),
                    grp(path([(128, 40), (184, 22), (162, 76), (150, 56)]), fill(V))],
          anc=(156, 48), p=a([(0, [150, 54, 0]), (60, [164, 40, 0]), (OP, [150, 54, 0])]),
          r=a([(0, -4), (60, 4), (OP, -4)]), op=OP),
    layer("trail", [grp(path([(10, 100), (130, 52)], closed=False,
                             tangents=([[0, 0], [-40, 6]], [[50, 0], [0, 0]])),
                        stroke(LILAC2, 3, dash=(6, 8)), trim(a([(0, 0), (70, 100), (OP, 100)])))], op=OP),
    layer("dot1", [grp(ell(30, 30, 12), fill(MINT))], o=a([(0, 40), (60, 100), (OP, 40)]), op=OP),
    layer("dot2", [grp(ell(58, 16, 8), fill(CORAL))], o=a([(0, 100), (60, 40), (OP, 100)]), op=OP),
]
save("paper-plane", comp("paper-plane", 200, 120, OP, L))

# 3. writing ------------------------------------------------------------------
OP = 180
L = [
    layer("pen", [grp(path([(66, 124), (70, 140), (82, 136)]), fill('#FFD7C9')),
                  grp(path([(110, 84), (118, 76), (130, 88), (122, 96)]), fill(V)),
                  grp(path([(70, 124), (110, 84), (122, 96), (82, 136), (66, 140)]), fill(CORAL))],
          anc=(70, 138),
          p=a([(0, [70, 138, 0]), (45, [100, 146, 0]), (90, [140, 138, 0]), (135, [100, 146, 0]), (OP, [70, 138, 0])]),
          r=a([(0, 0), (45, 6), (90, 0), (135, 6), (OP, 0)]), op=OP),
    layer("paper", [
        grp(path([(62, 146), (102, 146), (142, 146)], closed=False,
                 tangents=([[0, 0], [-10, -12], [-10, 12]], [[10, -12], [10, 12], [0, 0]])),
            stroke(MINT, 5), trim(a([(0, 0), (90, 100), (OP, 0)]))),
        grp(rect(117, 120, 110, 8, 4), fill(LILAC)),
        grp(rect(125, 100, 126, 8, 4), fill(LILAC)),
        grp(rect(112, 73, 100, 10, 5), fill(LILAC2)),
        grp(rect(125, 115, 170, 150, 18), fill(WHITE)),
    ], p=bob(0, 0, 4, OP), op=OP),
    layer("moon", [grp(ell(200, 56, 96), fill('#2B2850'))], op=OP),
]
save("writing", comp("writing", 260, 220, OP, L))

# 4. empty --------------------------------------------------------------------
OP = 180
blink = a([(0, [100, 100, 100]), (100, [100, 100, 100]), (108, [100, 10, 100]), (116, [100, 100, 100]), (OP, [100, 100, 100])])
L = [
    layer("eyeL", [grp(ell(0, 0, 10), fill(V))], p=bob(62, 58, 4, OP), sc=blink, op=OP),
    layer("eyeR", [grp(ell(0, 0, 10), fill(V))], p=bob(98, 58, 4, OP), sc=blink, op=OP),
    layer("face", [grp(path([(70, 72), (90, 72)], closed=False, tangents=([[0, 0], [-4, -6]], [[4, -6], [0, 0]])), stroke(V, 3)),
                   grp(path([(56, 90), (52, 106), (70, 92)]), fill(LILAC)),
                   grp(rect(80, 60, 88, 64, 20), fill(LILAC))], p=bob(0, 0, 4, OP), op=OP),
    layer("shadow", [grp(ell(80, 108, 88, 12), fill(LILAC))],
          sc=a([(0, [90, 100, 100]), (OP // 2, [110, 100, 100]), (OP, [90, 100, 100])]), anc=(80, 108), p=(80, 108), op=OP),
]
save("empty", comp("empty", 160, 120, OP, L))

# 5. success ------------------------------------------------------------------
OP = 150
def confetti(x, y, c, square, delay):
    shape = rect(0, 0, 8, 8, 2) if square else ell(0, 0, 8)
    return layer("confetti", [grp(shape, fill(c))],
                 p=a([(0, [x, y - 10, 0]), (delay + 60, [x, y + 14, 0]), (OP, [x, y - 10, 0])]),
                 r=a([(0, 0), (OP, 360)]), op=OP)
L = [
    layer("check", [grp(path([(64, 60), (75, 71), (96, 49)], closed=False), stroke(WHITE, 7),
                        trim(a([(0, 0), (20, 0), (50, 100), (OP, 100)])))], op=OP),
    layer("circle", [grp(ell(0, 0, 72), fill(MINT))], p=(80, 60),
          sc=a([(0, [0, 0, 100]), (24, [112, 112, 100]), (36, [100, 100, 100]), (OP, [100, 100, 100])]), op=OP),
    layer("ring", [grp(ell(0, 0, 80), stroke(MINT, 3))], p=(80, 60),
          sc=a([(20, [80, 80, 100]), (70, [130, 130, 100]), (OP, [130, 130, 100])]),
          o=a([(20, 90), (70, 0), (OP, 0)]), op=OP),
    confetti(26, 24, SUN, True, 0), confetti(136, 32, V, True, 10),
    confetti(130, 96, CORAL, False, 20), confetti(28, 92, V, False, 5),
]
save("success", comp("success", 160, 120, OP, L))

# 6. delete (trash shake) -----------------------------------------------------
OP = 90
L = [
    layer("trash", [grp(path([(26, 30), (54, 30)], closed=False), stroke(RED, 3.5)),
                    grp(path([(34, 30), (34, 25), (46, 25), (46, 30)], closed=False), stroke(RED, 3.5)),
                    grp(path([(29, 30), (31, 56), (49, 56), (51, 30)], closed=False), stroke(RED, 3.5))],
          anc=(40, 26), p=(40, 26),
          r=a([(0, 0), (12, -9), (24, 9), (36, -6), (48, 0), (OP, 0)]), op=OP),
    layer("bg", [grp(ell(40, 40, 72), fill(ROSE))], op=OP),
]
save("delete", comp("delete", 80, 80, OP, L))
print("ok")
