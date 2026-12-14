"""
MK Butik logosunu siteye hazirlar.

Kaynak: resources/marka/mk logo1-1.png (saydam ya da beyaz zeminli altin logo).
Cikti:  public/img/mk-logo.png     (480 px genislik, saydam zemin)
        public/img/mk-logo-sm.png  (240 px genislik — favicon, panel)

Kaynak zaten saydamsa yalnizca kirpilir. Beyaz zeminliyse zemin "beyazdan ayirma" ile saydamlastirilir: her pikselin beyazdan
uzakligi alfa olur, renk o alfaya gore geri cozulur. Boylece altin
gradyanin yumusak kenarlari koyu zeminde de kirli beyaz hare birakmaz.

Calistirma (proje kokunden):  python resources/marka/logo-hazirla.py
"""

from pathlib import Path

from PIL import Image

KOK = Path(__file__).resolve().parents[2]
KAYNAK = KOK / "resources/marka/mk logo1-1.png"
HEDEF = KOK / "public/img"


def beyazi_ayir(img: Image.Image) -> Image.Image:
    img = img.convert("RGBA")
    px = img.load()
    w, h = img.size
    for y in range(h):
        for x in range(w):
            r, g, b, a = px[x, y]
            # beyazdan en uzak kanal = alfa
            alfa = max(255 - r, 255 - g, 255 - b) / 255
            if alfa <= 0.02:
                px[x, y] = (255, 255, 255, 0)
                continue
            # renk = (piksel - beyaz*(1-alfa)) / alfa
            cr = round((r - 255 * (1 - alfa)) / alfa)
            cg = round((g - 255 * (1 - alfa)) / alfa)
            cb = round((b - 255 * (1 - alfa)) / alfa)
            px[x, y] = (
                max(0, min(255, cr)),
                max(0, min(255, cg)),
                max(0, min(255, cb)),
                round(alfa * a),
            )
    return img


def main() -> None:
    img = Image.open(KAYNAK).convert("RGBA")
    # zemin zaten saydamsa beyaz ayirmaya gerek yok
    if img.getchannel("A").getextrema()[0] == 255:
        img = beyazi_ayir(img)
    kutu = img.getbbox()
    img = img.crop(kutu)
    # nefes payi: kenarlardan %4
    pay = round(max(img.size) * 0.04)
    tuval = Image.new("RGBA", (img.width + 2 * pay, img.height + 2 * pay), (255, 255, 255, 0))
    tuval.paste(img, (pay, pay))

    for ad, genislik in (("mk-logo.png", 480), ("mk-logo-sm.png", 240)):
        yukseklik = round(tuval.height * genislik / tuval.width)
        tuval.resize((genislik, yukseklik), Image.LANCZOS).save(HEDEF / ad, optimize=True)
        print(f"{ad}: {genislik}x{yukseklik}")


if __name__ == "__main__":
    main()
