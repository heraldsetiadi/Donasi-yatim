import os
import re
import requests

URL = "https://sites.google.com/view/istana-yatim-ykmtc/home"
OUT_DIR = "scraped_images"
os.makedirs(OUT_DIR, exist_ok=True)

headers = {
    "User-Agent": "Mozilla/5.0 (Linux; Android 13) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36"
}
resp = requests.get(URL, headers=headers, timeout=20)
html = resp.text.replace("\\/", "/").replace("\\u003d", "=").replace("\\u0026", "&")

# 1. Cari semua URL dari tag img, background-image, atau domain gambar Google
pola_urls = [
    r'<img[^>]+src=["\'](https?://[^"\']+)["\']',
    r'url\(["\']?(https?://[^"\'\)]+)["\']?\)',
    r'https?://[a-zA-Z0-9\-\.]*google(?:usercontent)?\.com/[^\s"\'<>\\]+',
]

kandidat = []
for pola in pola_urls:
    kandidat.extend(re.findall(pola, html))

# Bersihkan karakter sisa di akhir & hapus duplikat
urls = []
for u in kandidat:
    u = u.rstrip("),;]")
    if u not in urls:
        urls.append(u)

# Filter hanya yang kemungkinan besar gambar/aset
img_keywords = ("googleusercontent", "sitesv", "lh3.", "lh4.", "lh5.", "lh6.", "lh7.", ".jpg", ".jpeg", ".png", ".webp", ".gif", "drive.google")
urls = [u for u in urls if any(k in u.lower() for k in img_keywords)]

print(f"Total kandidat URL gambar: {len(urls)}")
for idx, u in enumerate(urls[:10], 1):
    print(f"  {idx}. {u[:90]}")

count = 0
for i, img_url in enumerate(urls, 1):
    try:
        r = requests.get(img_url, headers=headers, timeout=15)
        ctype = r.headers.get("content-type", "")
        if r.ok and "image" in ctype:
            ext = ctype.split("/")[-1].split(";")[0]
            if ext == "jpeg":
                ext = "jpg"
            count += 1
            path = os.path.join(OUT_DIR, f"img_{count:03d}.{ext}")
            with open(path, "wb") as f:
                f.write(r.content)
            print(f"OK: {path} ({len(r.content)//1024} KB)")
        else:
            print(f"SKIP {i}: HTTP {r.status_code} | {ctype}")
    except Exception as e:
        print(f"Gagal {i}: {e}")

print(f"\nSelesai! Total gambar tersimpan: {count}")
