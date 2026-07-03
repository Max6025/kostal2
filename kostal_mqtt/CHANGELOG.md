# Changelog – Kostal PV Add-on

## 3.0.3
- Fix: Abfrageintervall wird jetzt korrekt aus /data/options.json gelesen

## 3.0.2
- Dockerfile Fix: php:8.2-cli-alpine direkt verwendet (build.json entfernt)

## 3.0.1
- Addon umbenannt von "Kostal PV MQTT" zu "Kostal PV"
- build.json hinzugefügt für automatische Update-Erkennung in HA

## 3.0.0
- Einstellbares Abfrageintervall in Minuten (Standard: 5)
- Logo für HA Add-on hinzugefügt
- Änderungsprotokoll (CHANGELOG) hinzugefügt

## 2.0.3
- Sensor-Prefix auf `kostal_eu_` geändert

## 2.0.2
- `require vendor/autoload.php` entfernt (kein Composer nötig)

## 2.0.1
- Wechselrichter-Passwort korrigiert

## 2.0.0
- MQTT komplett durch HA REST API ersetzt
- 10 Sensoren werden direkt in HA geschrieben
- `host_network: true` für Netzwerkzugriff

## 1.0.1
- `intval()` Fix für Leistungsphasen
- `uniqid()` für MQTT Client-ID

## 1.0.0
- Erstes Release
- Kostal Wechselrichter HTML-Parsing
- MQTT Publishes für alle Werte
