import markdown, pathlib, sys
d = pathlib.Path(__file__).parent
css = "body{font-family:Segoe UI,Arial,sans-serif;max-width:800px;margin:2rem auto;line-height:1.5;color:#222}h1{color:#1f4d2a;border-bottom:3px solid #f2b632;padding-bottom:.3rem}h2{color:#2f6f3e;margin-top:1.6rem}table{border-collapse:collapse;width:100%}td,th{border:1px solid #bbb;padding:.35rem .6rem;text-align:left}code,pre{background:#f1f4ef;border-radius:4px}pre{padding:.7rem;white-space:pre-wrap}"
for f in sorted(d.glob("[1236]_*.md")):
    html = markdown.markdown(f.read_text(encoding="utf-8"), extensions=["tables", "fenced_code"])
    f.with_suffix(".html").write_text(f"<!doctype html><meta charset=utf-8><title>{f.stem}</title><style>{css}</style>{html}", encoding="utf-8")
    print(f.with_suffix(".html"))
