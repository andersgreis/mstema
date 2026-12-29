# Momentus Shift WordPress Theme

Et kompakt og moderne WordPress-theme designet specifikt til Momentus Shift.

## Installation

### Trin 1: Download theme

Download filen `momentus-shift-theme.zip` fra dette repository.

### Trin 2: Upload i WordPress

1. Log ind i dit WordPress admin-panel (`/wp-admin`)
2. Gå til **Udseende → Temaer**
3. Klik på **"Tilføj nyt"** øverst
4. Klik på **"Upload tema"**
5. Vælg `momentus-shift-theme.zip` filen
6. Klik **"Installer nu"**
7. Klik **"Aktiver"**

### Trin 3: Opsæt menu

1. Gå til **Udseende → Menuer**
2. Opret en ny menu (kald den f.eks. "Hovedmenu")
3. Tilføj sider:
   - Hjem
   - Om MomentusShift
   - Ledere
   - Specialister
   - Organisationsudvikling
   - Blog
   - Kontakt
4. Under "Menuindstillinger" → Sæt **"Primary Menu"** som location
5. Klik **"Gem menu"**

### Trin 4: Opsæt forside

1. Gå til **Indstillinger → Læsning**
2. Under "Din forside vises" → Vælg **"En statisk side"**
3. Vælg din "Hjem" side som forside
4. Klik **"Gem ændringer"**

### Trin 5: Upload logo (valgfrit)

1. Gå til **Udseende → Tilpas**
2. Klik på **"Site Identity"**
3. Upload dit logo under "Logo"
4. Klik **"Udgiv"**

## Design

Theme'et har:
- **Kompakt typografi** – h1 er 28px (ikke 48px+)
- **Mindre whitespace** – 48px mellem sektioner
- **Sticky header** – navigation altid synlig
- **Marineblå + amber** farvepalette
- **Inter** font fra Google Fonts
- **Mobilvenligt** – responsivt design
- **Ingen page builder** – ren kode, ingen WPBakery

## Filsstruktur

```
momentus-theme/
├── style.css          ← Al styling og theme header
├── functions.php      ← Theme opsætning
├── header.php         ← Header med navigation
├── footer.php         ← Footer
├── front-page.php     ← Forside template
├── page.php           ← Standard side template
├── single.php         ← Blog indlæg template
├── index.php          ← Fallback template
├── screenshot.png     ← Preview i admin
├── inc/
│   └── menu.php       ← Default menu fallback
└── assets/
    └── js/
        └── main.js    ← Mobile menu toggle
```

## Support

Spørgsmål? Kontakt Anders Greis på agreis@momentusshift.dk
