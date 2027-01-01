#!/usr/bin/env python3
"""Subset material-symbols-outlined.woff2 to exact used OpenType ligatures."""
import pathlib
import sys
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont
from fontTools import subset

SRC = pathlib.Path("node_modules/material-symbols/material-symbols-outlined.woff2")
ICON_LIST = pathlib.Path("resources/fonts/material-symbols-icons.txt")
OUT = pathlib.Path("resources/fonts/material-symbols-outlined-subset.woff2")


def extract_ligatures(font: TTFont) -> dict[str, tuple[str, list[str]]]:
    cmap = font.getBestCmap()
    gname_to_char = {gname: chr(cp) for cp, gname in cmap.items() if 0 <= cp <= 127}
    if "GSUB" not in font:
        raise RuntimeError("GSUB table missing from font")

    found: dict[str, tuple[str, list[str]]] = {}
    for lookup in font["GSUB"].table.LookupList.Lookup:
        for st in lookup.SubTable:
            ltype = lookup.LookupType
            if ltype == 7:
                ltype = st.ExtensionLookupType
                st = st.ExtSubTable
            if ltype != 4:
                continue
            for first_g, lig_list in st.ligatures.items():
                first_ch = gname_to_char.get(first_g)
                if not first_ch:
                    continue
                for lig in lig_list:
                    chars = [first_ch]
                    ok = True
                    for comp_g in lig.Component:
                        ch = gname_to_char.get(comp_g)
                        if not ch:
                            ok = False
                            break
                        chars.append(ch)
                    if ok:
                        found.setdefault("".join(chars), (lig.LigGlyph, [first_g, *lig.Component]))
    return found


def main() -> int:
    target_icons = sorted({
        line.strip()
        for line in ICON_LIST.read_text(encoding="utf-8").splitlines()
        if line.strip() and not line.strip().startswith("#")
    })
    if not target_icons:
        print("ERROR: icon list is empty", file=sys.stderr)
        return 1

    print(f"Loading {SRC} ({SRC.stat().st_size / 1024:.1f} KB)...")
    font = TTFont(str(SRC))
    font.flavor = None

    if "fvar" in font:
        desired = {"FILL": 0, "GRAD": 0, "wght": 400, "opsz": 24}
        axis_limits = {
            axis.axisTag: max(axis.minValue, min(axis.maxValue, desired.get(axis.axisTag, axis.defaultValue)))
            for axis in font["fvar"].axes
        }
        print("Instancing variable axes:", axis_limits)
        font = instantiateVariableFont(font, axis_limits, inplace=False)

    lig_map = extract_ligatures(font)
    missing = [name for name in target_icons if name not in lig_map]
    if missing:
        print("ERROR: missing icons in font:", missing, file=sys.stderr)
        return 1

    kept_glyphs = {".notdef"}
    for name in target_icons:
        lig_glyph, comp_glyphs = lig_map[name]
        kept_glyphs.add(lig_glyph)
        kept_glyphs.update(comp_glyphs)

    cmap = font.getBestCmap()
    if 0x20 in cmap:
        kept_glyphs.add(cmap[0x20])

    opts = subset.Options()
    opts.layout_features = ["*"]
    opts.layout_closure = False
    opts.hinting = True
    opts.desubroutinize = True
    opts.notdef_outline = True
    opts.name_IDs = ["*"]
    opts.name_legacy = False
    opts.name_languages = ["*"]

    subsetter = subset.Subsetter(options=opts)
    subsetter.populate(glyphs=kept_glyphs)
    subsetter.subset(font)

    OUT.parent.mkdir(parents=True, exist_ok=True)
    font.flavor = "woff2"
    font.save(str(OUT))

    check_font = TTFont(str(OUT))
    check_ligs = set(extract_ligatures(check_font).keys())
    target_set = set(target_icons)
    lost = sorted(target_set - check_ligs)
    extra = sorted(check_ligs - target_set)
    chars_in_cmap = {chr(cp) for cp in check_font.getBestCmap() if 0 <= cp <= 127}
    missing_chars = sorted(set("".join(target_icons)) - chars_in_cmap)

    if lost or missing_chars:
        print(f"ERROR: lost={lost} missing_chars={missing_chars}", file=sys.stderr)
        return 1

    print(
        f"OK: {OUT} ({OUT.stat().st_size / 1024:.1f} KB) | "
        f"icons={len(target_set)} | verified={len(check_ligs & target_set)} | extra={len(extra)}"
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
