# Wine K7 Child Theme - JavaScript Files

Dieses Verzeichnis enthält alle JavaScript-Dateien für das Wine K7 Child Theme.

## 📁 Datei-Übersicht

### `klare-methode.js`
**Zweck:** Interaktive KLARE-Methode Komponente

**Features:**
- ✅ Step-Navigation mit Click-Events
- ✅ Dynamisches Styling (Badge, Icon, Indicator)
- ✅ Detail-View Wechsel mit Fade-In
- ✅ Keyboard-Navigation (Pfeiltasten)
- ✅ Accessibility-Support (ARIA, Tabindex)

**Verwendet von:**
- Klare Methode Section (Divi Builder)

**Abhängigkeiten:** Keine

---

### `animations.js`
**Zweck:** Scroll-basierte Animationen

**Features:**
- Intersection Observer für Scroll-Animationen
- Fade-in, Slide-in, Scale-in Effekte
- Performance-optimiert

**Verwendet von:**
- Alle Sections mit `.animate-on-scroll` Class

**Abhängigkeiten:** Keine

---

### `header.js`
**Zweck:** Header-Funktionalität

**Features:**
- Sticky Header beim Scrollen
- Mobile Menu Toggle
- Smooth Scroll zu Sections

**Verwendet von:**
- Navigation/Header

**Abhängigkeiten:** Keine

---

## 🔧 Enqueue-Logik

Alle JavaScript-Dateien werden in `functions.php` registriert:

```php
wp_enqueue_script(
    'wine-k7-klare-methode',
    get_stylesheet_directory_uri() . '/js/klare-methode.js',
    array(),
    wp_get_theme()->get('Version'),
    true  // Im Footer laden
);
```

## 📝 Best Practices

1. **Performance:**
   - Alle Scripts werden im Footer geladen (`true` Parameter)
   - Keine jQuery-Abhängigkeiten
   - Vanilla JavaScript für beste Performance

2. **Accessibility:**
   - Keyboard-Navigation unterstützt
   - ARIA-Attribute gesetzt
   - Focus-States implementiert

3. **Browser-Support:**
   - Modern JavaScript (ES6+)
   - Keine Polyfills nötig für moderne Browser
   - Graceful Degradation für ältere Browser

## 🐛 Debugging

Falls JavaScript nicht lädt:

1. **Cache leeren:**
   ```bash
   # WordPress Cache
   # Divi Cache: Divi → Theme Options → Builder → Static CSS File Generation → Clear
   ```

2. **Browser Console prüfen:**
   - F12 → Console Tab
   - Nach Fehlern suchen

3. **Datei-Pfad prüfen:**
   ```javascript
   console.log('Klare Methode JS loaded');
   ```

4. **Enqueue prüfen:**
   - View Page Source
   - Nach `klare-methode.js` suchen

## 📚 Weitere Dokumentation

- `KLARE_METHODE_BUILDER_GUIDE.md` - Komplette Anleitung für Divi Builder
- `HERO_BUILDER_GUIDE.md` - Hero Section Anleitung
- `CSS_CLASSES_REFERENCE.md` - Verfügbare CSS Classes
