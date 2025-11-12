# Sascha Kohler Email Templates für Make.com

## Übersicht

Dieses Verzeichnis enthält die Email-Templates für Make.com Automatisierungen. Die Templates werden **nicht direkt von WordPress** versendet, sondern dienen als Vorlage für Make.com Workflows.

**Design basiert auf**: [vision.sascha-kohler.at](https://vision.sascha-kohler.at/)

## Verfügbare Templates

### 1. Bestätigungs-Email (`contact-confirmation.html`)

**Zweck**: Automatische Bestätigung an den Absender nach Formular-Übermittlung

**Design Features**:
- Sascha Kohler Branding mit SK-Logo
- Responsive Design für alle Geräte
- Dark Theme (#0a0a0a Background, #ededed Text)
- Brand Colors: Orange (#f59e0b), Grün (#10b981)
- Inline CSS für maximale Email-Client-Kompatibilität
- Microsoft Outlook-optimiert
- Basiert auf vision.sascha-kohler.at Design

**Inhalt**:
- Persönliche Begrüßung (falls Name vorhanden)
- Bestätigung des Eingangs
- 24-Stunden-Antwort-Garantie
- Nächste Schritte
- Kontaktinformationen
- Social Media Links
- Footer mit Datenschutz/Impressum

### 2. Plain-Text Version (`contact-confirmation.txt`)

**Zweck**: Fallback für Email-Clients ohne HTML-Support

**Features**:
- ASCII-Art Formatierung
- Alle Informationen aus der HTML-Version
- Gut lesbar in jedem Email-Client

## Verwendung mit Make.com

### Workflow Setup

1. **Webhook Trigger einrichten**:
   - Erstellen Sie ein neues Szenario in Make.com
   - Fügen Sie einen Webhook-Trigger hinzu
   - Kopieren Sie die Webhook-URL
   - Fügen Sie die URL in WordPress unter **Settings → Webhook Settings** ein

2. **Email-Modul konfigurieren**:
   - Fügen Sie ein Email-Modul zu Ihrem Make.com Szenario hinzu
   - Wählen Sie "Send an Email (HTML)" oder Ihren Email-Provider
   - **Subject**: `Bestätigung Ihrer Anfrage - Wir melden uns innerhalb von 24h`
   - Kopieren Sie den HTML-Code aus `contact-confirmation.html`
   - Fügen Sie ihn in das Email-Template-Feld ein

3. **Variablen mappen**:
   - Ersetzen Sie die Platzhalter mit Make.com Variablen:
     - `{{name}}` → Webhook-Daten: `fields.Name`
     - `{{email}}` → Webhook-Daten: `fields.Email`
     - Weitere Felder nach Bedarf

### Webhook-Daten Struktur

Das WordPress-Plugin sendet folgende Daten an Make.com:

```json
{
  "timestamp": "2025-11-10 14:30:00",
  "form_id": 1,
  "site_url": "https://vision.sascha-kohler.at",
  "fields": {
    "Name": "Max Mustermann",
    "Email": "max@example.com",
    "Telefon": "+43 123 456789",
    "Nachricht": "Ihre Nachricht hier"
  },
  "metadata": {
    "user_agent": "Mozilla/5.0...",
    "ip_address": "192.168.1.1",
    "referrer": "https://google.com"
  }
}
```

## Anpassung

### Template-Dateien bearbeiten

1. **HTML-Template** (`contact-confirmation.html`):
   - Öffnen Sie die Datei in einem Editor
   - Passen Sie Texte, Farben oder Layout an
   - Testen Sie in verschiedenen Email-Clients

2. **Text-Template** (`contact-confirmation.txt`):
   - Einfache Textdatei
   - Ändern Sie Texte nach Bedarf
   - Behalten Sie die ASCII-Formatierung bei

### Platzhalter

Die folgenden Platzhalter werden automatisch ersetzt:

- `{{name}}` - Name des Absenders
- `{{email}}` - Email des Absenders
- `{{date}}` - Aktuelles Datum
- `{{time}}` - Aktuelle Uhrzeit
- `{{site_url}}` - Website-URL
- `{{site_name}}` - Website-Name

### Kontaktdaten anpassen

Bearbeiten Sie diese Zeilen im HTML-Template:

```html
<div class="detail-item">
    <span class="detail-icon">✉️</span>
    <span>kontakt@sascha-kohler.at</span>
</div>
<div class="detail-item">
    <span class="detail-icon">🌐</span>
    <span>vision.sascha-kohler.at</span>
</div>
<div class="detail-item">
    <span class="detail-icon">📍</span>
    <span>Österreich</span>
</div>
```

### Social Media Links

Passen Sie die Social Media Links im Footer an:

```html
<div class="social-links">
    <a href="https://facebook.com/ihr-profil" class="social-link">f</a>
    <a href="https://linkedin.com/in/ihr-profil" class="social-link">in</a>
    <a href="mailto:kontakt@sascha-kohler.at" class="social-link">✉</a>
</div>
```

## Make.com Einstellungen

Konfigurieren Sie den Webhook unter:
**WordPress Admin → Einstellungen → Webhook Settings**

Hier können Sie:
- Webhook aktivieren/deaktivieren
- Webhook-URL für Make.com eingeben
- Optional: Secret Key für zusätzliche Sicherheit
- Test-Webhook senden

## Testing

### Webhook testen

1. Gehen Sie zu **WordPress Admin → Einstellungen → Webhook Settings**
2. Klicken Sie auf "Send Test Webhook"
3. Prüfen Sie in Make.com, ob die Daten ankommen
4. Testen Sie den Email-Versand in Make.com

### Email-Client-Tests

Testen Sie das Template in:
- ✅ Gmail (Desktop & Mobile)
- ✅ Outlook (Desktop & Web)
- ✅ Apple Mail (macOS & iOS)
- ✅ Thunderbird
- ✅ Yahoo Mail
- ✅ ProtonMail

## Troubleshooting

### Email kommt nicht an

1. **Prüfen Sie die Einstellungen**:
   - Gehen Sie zu Settings → Webhook Settings
   - Stellen Sie sicher, dass "Bestätigungs-Email senden" aktiviert ist

2. **Prüfen Sie den Spam-Ordner**:
   - Automatische Emails landen oft im Spam
   - Fügen Sie die Absender-Adresse zum Adressbuch hinzu

3. **Prüfen Sie die WordPress-Logs**:
   - Aktivieren Sie WP_DEBUG_LOG in wp-config.php
   - Suchen Sie nach "Wine K7 Email" im Debug-Log

4. **SMTP-Plugin verwenden**:
   - Installieren Sie ein SMTP-Plugin (z.B. WP Mail SMTP)
   - Konfigurieren Sie einen zuverlässigen SMTP-Server
   - Verbessert die Zustellrate erheblich

### Email sieht falsch aus

1. **Inline-CSS prüfen**:
   - Alle Styles müssen inline sein
   - Keine externen Stylesheets

2. **Bilder prüfen**:
   - SVG-Logo ist inline eingebettet
   - Keine externen Bild-URLs nötig

3. **Tabellen-Layout**:
   - Email verwendet Tabellen für Layout
   - Das ist Standard für Email-Templates

## Best Practices

### Design

- ✅ Maximale Breite: 600px
- ✅ Inline CSS verwenden
- ✅ Tabellen für Layout
- ✅ Alt-Text für Bilder
- ✅ Responsive Design
- ✅ Dark Mode freundlich

### Inhalt

- ✅ Klare Call-to-Actions
- ✅ Kurze, prägnante Texte
- ✅ Persönliche Ansprache
- ✅ Kontaktinformationen prominent
- ✅ Datenschutz-Links im Footer

### Technisch

- ✅ Multipart (HTML + Text)
- ✅ UTF-8 Encoding
- ✅ Valides HTML
- ✅ Getestet in allen großen Clients
- ✅ GDPR-konform

## Support

Bei Fragen oder Problemen:

1. Prüfen Sie die WordPress Debug-Logs
2. Testen Sie mit verschiedenen Email-Adressen
3. Überprüfen Sie die Webhook-Einstellungen
4. Kontaktieren Sie Ihren Hosting-Provider bei Zustellproblemen

## Changelog

### Version 1.0.0 (2025-11-10)
- ✨ Initiales Release
- ✨ HTML-Template mit Wine K7 Branding
- ✨ Plain-Text Fallback
- ✨ Automatischer Versand nach Webhook
- ✨ Admin-Benachrichtigungen
- ✨ Konfigurierbar über WordPress Admin
