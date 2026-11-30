#!/usr/bin/env python3
"""
Gera as cópias otimizadas usadas pelo site a partir dos arquivos originais.

Fontes (nunca alteradas):
  Design/LOGO, Design/PNG, Design/FONTES  -> identidade visual original
  assets-src/fotos                         -> fotografias (masters sem EXIF/GPS)

Saída:
  site/assets/img/fotos/<nome>-<largura>.{webp,jpg}
  site/assets/img/marca/*.{png,webp}
  site/assets/img/elementos/*.{png,webp}
  site/assets/fonts/axiforma-*.woff2
  site/app/data/imagens.json   (manifesto lido pelo PHP)

Requisitos: Python 3.8+, Pillow, fonttools, brotli
  python3 -m venv .venv && .venv/bin/pip install pillow fonttools brotli
  .venv/bin/python tools/build_assets.py
"""
import json
import os
import sys
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
DESIGN = ROOT / "Design"
FOTOS_SRC = ROOT / "assets-src" / "fotos"
OUT = ROOT / "site" / "assets"
MANIFEST = ROOT / "site" / "app" / "data" / "imagens.json"

PHOTO_WIDTHS = [480, 800, 1200, 1800]

LOGOS = {
    # nome no site: (arquivo original, largura de saída)
    "logo-horizontal": ("LOGO ESCOLA HIGIENÓPOLIS (2).png", 720),        # fundos claros
    "logo-horizontal-negativo": ("LOGO ESCOLA HIGIENÓPOLIS (3).png", 720),  # fundos escuros/coloridos
    "logo-selo": ("LOGO ESCOLA HIGIENÓPOLIS (1).png", 560),
    "simbolo-branco": ("LOGO ESCOLA HIGIENÓPOLIS (4).png", 274),
}

ELEMENTOS = {
    "circulo-laranja": "EHIG_ASTPrancheta-3-copiar.png",
    "circulo-vermelho": "EHIG_ASTPrancheta-3.png",
    "circulo-amarelo": "EHIG_ASTPrancheta-4.png",
    "circulo-roxo": "EHIG_ASTPrancheta-5.png",
    "circulo-rosa": "EHIG_ASTPrancheta-6.png",
    "anel-fino-amarelo": "EHIG_ASTPrancheta-7-copiar-2.png",
    "anel-fino-roxo": "EHIG_ASTPrancheta-7-copiar-3.png",
    "anel-fino-rosa": "EHIG_ASTPrancheta-7-copiar-4.png",
    "anel-fino-laranja": "EHIG_ASTPrancheta-7-copiar.png",
    "anel-fino-vermelho": "EHIG_ASTPrancheta-7.png",
    "anel-amarelo": "EHIG_ASTPrancheta-8-copiar-2.png",
    "anel-roxo": "EHIG_ASTPrancheta-8-copiar-3.png",
    "anel-rosa": "EHIG_ASTPrancheta-8-copiar-4.png",
    "anel-laranja": "EHIG_ASTPrancheta-8-copiar.png",
    "anel-vermelho": "EHIG_ASTPrancheta-8.png",
    "meio-anel-vermelho": "EHIG_ASTPrancheta-8-copiar-5.png",
    "meio-anel-laranja": "EHIG_ASTPrancheta-8-copiar-6.png",
    "meio-anel-amarelo": "EHIG_ASTPrancheta-8-copiar-7.png",
    "meio-anel-rosa": "EHIG_ASTPrancheta-8-copiar-8.png",
    "meio-anel-roxo": "EHIG_ASTPrancheta-8-copiar-9.png",
    "borboleta-amarela": "EHIG_AST_BORBOLETA_AMA.png",
    "borboleta-laranja": "EHIG_AST_BORBOLETA_LAR.png",
    "borboleta-rosa": "EHIG_AST_BORBOLETA_ROS.png",
    "borboleta-roxa": "EHIG_AST_BORBOLETA_ROX.png",
    "borboleta-vermelha": "EHIG_AST_BORBOLETA_VER.png",
    "ondas-amarelas": "EHIG_AST_ONDAS_AMA.png",
    "ondas-brancas": "EHIG_AST_ONDAS_BRA.png",
    "ondas-laranjas": "EHIG_AST_ONDAS_LAR.png",
    "ondas-pretas": "EHIG_AST_ONDAS_PRE.png",
    "ondas-rosas": "EHIG_AST_ONDAS_ROS.png",
    "ondas-roxas": "EHIG_AST_ONDAS_ROX.png",
    "ondas-vermelhas": "EHIG_AST_ONDAS_VER.png",
    "padrao-amarelo": "EHIG_AST_PADRÃO_AMA.png",
    "padrao-laranja": "EHIG_AST_PADRÃO_LAR.png",
    "padrao-rosa": "EHIG_AST_PADRÃO_ROS.png",
    "padrao-roxo": "EHIG_AST_PADRÃO_ROX.png",
    "padrao-vermelho": "EHIG_AST_PADRÃO_VER.png",
}

FONTS = {
    "axiforma-regular": "Kastelov  Axiforma Regular.otf",
    "axiforma-italic": "Kastelov  Axiforma Italic.otf",
    "axiforma-medium": "Kastelov  Axiforma Medium.otf",
    "axiforma-semibold": "Kastelov  Axiforma SemiBold.otf",
    "axiforma-bold": "Kastelov  Axiforma Bold.otf",
    "axiforma-extrabold": "Kastelov  Axiforma ExtraBold.otf",
}


def find(directory: Path, name: str) -> Path:
    """Localiza o arquivo tolerando diferenças de normalização Unicode (NFC/NFD) do macOS."""
    import unicodedata
    target = unicodedata.normalize("NFC", name)
    for p in directory.iterdir():
        if unicodedata.normalize("NFC", p.name) == target:
            return p
    raise FileNotFoundError(directory / name)


def build_photos(manifest):
    out = OUT / "img" / "fotos"
    out.mkdir(parents=True, exist_ok=True)
    for src in sorted(FOTOS_SRC.glob("*.jpg")):
        name = src.stem
        im = Image.open(src).convert("RGB")
        w0, h0 = im.size
        widths = [w for w in PHOTO_WIDTHS if w < w0] + [min(w0, PHOTO_WIDTHS[-1])]
        widths = sorted(set(widths))
        for w in widths:
            h = round(h0 * w / w0)
            r = im.resize((w, h), Image.LANCZOS)
            r.save(out / f"{name}-{w}.webp", "WEBP", quality=80, method=6)
            r.save(out / f"{name}-{w}.jpg", "JPEG", quality=80, optimize=True, progressive=True)
        manifest["fotos"][name] = {"w": w0, "h": h0, "widths": widths}
        print("foto", name, widths)


def build_png(src: Path, dest_dir: Path, name: str, width: int, manifest_key, manifest):
    dest_dir.mkdir(parents=True, exist_ok=True)
    im = Image.open(src).convert("RGBA")
    bbox = im.getbbox()
    if bbox:
        im = im.crop(bbox)
    if im.width > width:
        im = im.resize((width, round(im.height * width / im.width)), Image.LANCZOS)
    im.save(dest_dir / f"{name}.png", "PNG", optimize=True)
    im.save(dest_dir / f"{name}.webp", "WEBP", quality=90, method=6)
    manifest[manifest_key][name] = {"w": im.width, "h": im.height}


def build_brand(manifest):
    for name, (fname, width) in LOGOS.items():
        build_png(find(DESIGN / "LOGO", fname), OUT / "img" / "marca", name, width, "marca", manifest)
        print("marca", name)
    for name, fname in ELEMENTOS.items():
        width = 1200 if name.startswith("ondas") else (800 if name.startswith("padrao") else 480)
        build_png(find(DESIGN / "PNG", fname), OUT / "img" / "elementos", name, width, "elementos", manifest)
    print("elementos", len(ELEMENTOS))

    # Favicons a partir do símbolo vermelho (elemento oficial da marca)
    bor = Image.open(find(DESIGN / "PNG", ELEMENTOS["borboleta-vermelha"])).convert("RGBA")
    bor = bor.crop(bor.getbbox())
    for size, fname in [(32, "favicon-32.png"), (180, "apple-touch-icon.png"), (192, "icon-192.png"), (512, "icon-512.png")]:
        canvas = Image.new("RGBA", (size, size), (255, 255, 255, 255 if size >= 180 else 0))
        pad = round(size * (0.16 if size >= 180 else 0.04))
        b = bor.copy()
        b.thumbnail((size - 2 * pad, size - 2 * pad), Image.LANCZOS)
        canvas.alpha_composite(b, ((size - b.width) // 2, (size - b.height) // 2))
        canvas.save(OUT / "img" / "marca" / fname, "PNG", optimize=True)
    # OG image padrão: fachada com selo
    og = Image.new("RGB", (1200, 630), (173, 14, 10))
    try:
        fach = Image.open(FOTOS_SRC / "fachada-escola.jpg").convert("RGB")
        ratio = max(1200 / fach.width, 630 / fach.height)
        fach = fach.resize((round(fach.width * ratio), round(fach.height * ratio)), Image.LANCZOS)
        left = (fach.width - 1200) // 2
        top = (fach.height - 630) // 2
        og.paste(fach.crop((left, top, left + 1200, top + 630)))
    except FileNotFoundError:
        pass
    og.save(OUT / "img" / "marca" / "og-padrao.jpg", "JPEG", quality=85, optimize=True)


def build_fonts():
    try:
        from fontTools.ttLib import TTFont
    except ImportError:
        print("fonttools não instalado; fontes não geradas", file=sys.stderr)
        return
    out = OUT / "fonts"
    out.mkdir(parents=True, exist_ok=True)
    for name, fname in FONTS.items():
        f = TTFont(find(DESIGN / "FONTES" / "PRINCIPAL", fname))
        f.flavor = "woff2"
        f.save(out / f"{name}.woff2")
        print("fonte", name)


def main():
    manifest = {"fotos": {}, "marca": {}, "elementos": {}}
    build_photos(manifest)
    build_brand(manifest)
    build_fonts()
    MANIFEST.parent.mkdir(parents=True, exist_ok=True)
    MANIFEST.write_text(json.dumps(manifest, indent=1, ensure_ascii=False), encoding="utf-8")
    print("manifesto:", MANIFEST.relative_to(ROOT))


if __name__ == "__main__":
    main()
