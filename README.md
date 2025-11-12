# Wine K7 Child Theme

Divi-Child-Theme für die Migration der Wine-K7-Website von Next.js nach WordPress (Divi 5). Enthält einheitliche Design-Tokens, Tailwind-Styling und Custom-JavaScript für Animationen und Interaktionen.

## 🚀 Überblick
- **Basis:** Divi 5 (Parent Theme `Divi` erforderlich)
- **Design System:** CSS-Variablen in `style.css` + Tailwind-Konfiguration
- **Animationen & Interaktionen:** Custom JS in `js/`
- **Legal Pages:** Eigene Vorlage `page-legal.php`
- **Support-Material:** `_support/` enthält Test- und Dokumentationsdateien

## 📂 Struktur
```
wine-k7-child/
├── assets/                # Kompilierte CSS (Tailwind) und Medien
├── js/                    # Animations- & Interaktionsskripte
├── style.css              # Theme Header + umfangreiche CSS-Variablen
├── functions.php          # Enqueues, Tailwind, Optimierungen
├── page-legal.php         # Template für Datenschutz/Impressum
├── tailwind.config.js     # Tailwind Theme-Konfiguration
└── _support/              # interne Helfer (nicht produktiv nötig)
```

## 🛠️ Lokale Entwicklung
1. **DDEV starten** (WordPress-Instanz):
   ```bash
   ddev start
   ```
2. **Child Theme aktivieren:** WordPress-Admin → Design → Themes → "Wine K7 Child Theme".
3. **CSS anpassen:**
   - `style.css` für zentrale Variablen & kleine Anpassungen
   - `assets/css/tailwind.css` wird extern erzeugt (Tailwind via CLI oder Build-Task)
4. **JavaScript:** Anpassungen in `js/animations.js`, `js/header.js`, `js/klare-methode.js`.

> Pushes ins Remote-Repository erfolgen nur nach abgeschlossenen Arbeitspaketen. Vor dem Commit lokalen Zustand prüfen (`ddev ssh`, `wp theme status`).

## 🎨 Tailwind & Design Tokens
- Tailwind-Konfiguration in `tailwind.config.js`
- Design-Tokens (Farben, Typografie, Abstände) in `style.css` (`:root` Variablen)
- Falls Tailwind neu gebaut wird, Ausgabe-Datei in `assets/css/tailwind.css` aktualisieren

## 🔧 Theme-Funktionen (Auszug)
- Automatisches Laden von Parent- und Tailwind-Styling (`functions.php`)
- Custom Body Class: `wine-k7-dark-theme`
- Custom Image Sizes (`wine-k7-hero`, `wine-k7-card`, `wine-k7-thumbnail`)
- Preloads für Google Fonts & Entfernen von `jquery-migrate`

## 📄 Rechtliches & Docs
- `page-legal.php` referenziert auf die Divi Builder Layouts für Datenschutz/Impressum
- `_support/WEBHOOK_SETTINGS.md` enthält Hinweise zur Kontaktformular-Automatisierung
- `_support/email-templates/` stellt HTML-Beispiele für Transaktionsmails bereit

## ✅ Checkliste vor Deployment
- Tailwind-CSS aktuell? (`assets/css/tailwind.css` neu gebaut)
- Skripte minimiert? (bei Bedarf per Build-Tool)|
- Legal-Seiten mit aktuellem Inhalt befüllt
- Theme-Version in `style.css` anheben, falls relevante Änderungen

## 📞 Support & Kontakt

Bei Fragen oder Support-Anfragen:

- E-Mail: <support@sascha-kohler.at>
- Website: <https://vision.sascha-kohler.at>

## 📝 Lizenz
GPL v2 oder neuer (entspricht dem Divi Child Theme Lizenzmodell).
