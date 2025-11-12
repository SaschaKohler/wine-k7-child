# Wine K7 Webhook-Einstellungen

## Überblick

Das Wine K7 Child Theme enthält jetzt ein konfigurierbares Webhook-System, das Kontaktformular-Einreichungen an externe Dienste senden kann. Damit lassen sich Integrationen mit Slack, Discord, Make.com, Zapier oder eigenen Endpoints umsetzen.

## Zugriff auf die Einstellungen

1. Melde dich im WordPress-Adminbereich an
2. Navigiere zu **Einstellungen → Webhook-Einstellungen**
3. Konfiguriere deine Webhook-Optionen

## Konfigurationsoptionen

### Webhook aktivieren
- **Checkbox**: Webhook-Benachrichtigungen aktivieren/deaktivieren
- Wenn deaktiviert, werden keine Webhooks gesendet – auch dann nicht, wenn eine URL hinterlegt ist
- Nützlich, um Benachrichtigungen vorübergehend abzuschalten, ohne die URL zu entfernen

### Webhook-URL
- **Pflichtfeld**: Die vollständige URL, an die Formular-Einreichungen gesendet werden sollen
- Muss eine gültige URL sein, die mit `http://` oder `https://` beginnt
- Aus Sicherheitsgründen wird HTTPS empfohlen (HTTP nur für localhost/Entwicklung zulässig)
- Beispiele:
  - Slack: `https://hooks.slack.com/services/DEIN/WEBHOOK/URL`
  - Discord: `https://discord.com/api/webhooks/DEIN/WEBHOOK/URL`
  - Custom: `https://deine-domain.com/api/webhook`

### Webhook-Secret (optional)
- **Optional**: Geheimer Schlüssel zur Verifizierung des Webhooks
- Wenn gesetzt, wird er im Header `X-Webhook-Secret` mitgesendet
- Nutze ihn, um sicherzustellen, dass Webhooks tatsächlich von deiner WordPress-Seite stammen
- Für Produktionsumgebungen empfohlen

## Webhook testen

Nach der Konfiguration des Webhooks:

1. Klicke auf der Einstellungsseite auf **„Test-Webhook senden“**
2. Prüfe die Antwort, um sicherzustellen, dass dein Endpoint korrekt funktioniert
3. Die Test-Payload enthält Beispiel-Daten, um den Endpoint leichter einzurichten

## Webhook-Payload-Format

Dein Endpoint erhält eine JSON-POST-Anfrage mit folgendem Aufbau:

```json
{
  "timestamp": "2024-01-15 14:30:00",
  "form_id": 1,
  "site_url": "https://your-site.com",
  "fields": {
    "Name": "John Doe",
    "Email": "john@example.com",
    "Telefon": "+49 123 456789",
    "Nachricht": "Your message here",
    "Interessiertes Paket": "Premium Package"
  },
  "metadata": {
    "user_agent": "Mozilla/5.0...",
    "ip_address": "192.168.1.1",
    "referrer": "https://google.com"
  }
}
```

### Test-Payloads

Test-Webhooks enthalten zusätzlich das Feld `"test": true`, damit du sie leicht erkennst.

## HTTP-Header

Alle Webhook-Anfragen beinhalten folgende Header:

- `Content-Type: application/json`
- `X-Webhook-Secret: dein-geheimer-schluessel` (falls konfiguriert)

## Typische Anwendungsfälle

### Slack-Integration

1. Richte in deinem Workspace einen Slack Incoming Webhook ein
2. Kopiere die Webhook-URL
3. Füge sie im Feld Webhook-URL ein
4. Aktiviere den Webhook
5. Teste ihn über den Button „Test-Webhook senden“

### Discord-Integration

1. Erstelle in den Kanal-Einstellungen deines Discord-Servers einen Webhook
2. Kopiere die Webhook-URL
3. Füge sie im Feld Webhook-URL ein
4. Aktiviere den Webhook
5. Teste ihn

### Integration einer eigenen API

1. Richte deinen API-Endpoint so ein, dass er POST-Anfragen akzeptiert
2. Stelle sicher, dass JSON-Payloads verarbeitet werden
3. Optional: Verifiziere den Header `X-Webhook-Secret`
4. Antworte bei Erfolg mit einem 2xx-Statuscode

## Fehlerbehebung

### Webhook wird nicht ausgelöst

1. Prüfe, ob der Webhook in den Einstellungen **aktiviert** ist
2. Stelle sicher, dass die Webhook-URL korrekt ist
3. Kontrolliere die WordPress-Fehlerlogs auf Webhook-bezogene Meldungen
4. Teste die Verbindung über den Button „Test-Webhook senden“

### Webhook schlägt fehl

1. Prüfe die Logs deines Endpoints auf Fehler
2. Stelle sicher, dass dein Endpoint einen 2xx-Statuscode zurückgibt
3. Vergewissere dich, dass der Endpoint JSON-POST-Anfragen akzeptiert
4. Lies die Fehlermeldung im WordPress-Log nach

### Sicherheitswarnungen

Falls eine Sicherheitswarnung zu HTTP erscheint:
- Nutze in der Produktion ausschließlich HTTPS
- HTTP ist lediglich für localhost/Entwicklung zulässig
- Ziehe einen Dienst in Betracht, der HTTPS unterstützt

## Logging

Alle Webhook-Aktivitäten werden im WordPress-Error-Log protokolliert:

- **Erfolg**: `Wine K7 Webhook Success: 200`
- **Fehler**: `Wine K7 Webhook Failed: 500 - Error message`
- **Verbindungsfehler**: `Wine K7 Webhook Error: Connection timeout`
- **Nicht konfiguriert**: `Wine K7: Webhook URL not configured`
- **Deaktiviert**: `Wine K7: Webhook is not enabled`

Prüfe bei aktiviertem Debugging das WordPress-Debug-Log unter `wp-content/debug.log`.

## Abwärtskompatibilität

Das Webhook-System bleibt abwärtskompatibel zur bisherigen Konfiguration über eine Konstante:

```php
define( 'WK7_CONTACT_WEBHOOK_URL', 'https://your-webhook-url.com/endpoint' );
```

Sind die Admin-Einstellungen nicht konfiguriert, greift das System auf diese Konstante zurück. Sobald Einstellungen im Admin gesetzt sind, haben diese Vorrang.

## Sicherheits-Best-Practices

1. **HTTPS verwenden**: In der Produktion stets HTTPS-URLs einsetzen
2. **Secret konfigurieren**: Einen Webhook-Secret-Key zur Verifizierung setzen
3. **Endpoint validieren**: Den Header `X-Webhook-Secret` am Endpoint prüfen
4. **Logs überwachen**: Regelmäßig Logs auf ungewöhnliche Aktivitäten kontrollieren
5. **Zugriff beschränken**: Nur Administrator:innen sollten Webhook-Einstellungen ändern dürfen

## Support

Bei Fragen oder Problemen rund um die Webhook-Konfiguration prüfe:

1. WordPress-Error-Logs
2. Die Test-Webhook-Funktion auf der Einstellungsseite
3. Logs und Dokumentation deines Endpoints
