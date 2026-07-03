#!/bin/sh

# Interval aus HA Options-Datei lesen (/data/options.json)
OPTIONS_FILE="/data/options.json"

if [ -f "$OPTIONS_FILE" ]; then
    INTERVAL=$(cat "$OPTIONS_FILE" | grep -o '"interval":[0-9]*' | grep -o '[0-9]*')
fi

# Fallback auf 5 wenn leer
if [ -z "$INTERVAL" ] || [ "$INTERVAL" -lt 1 ] 2>/dev/null; then
    INTERVAL=5
fi

SLEEP=$((INTERVAL * 60))

echo "[Kostal] Gestartet - Abfrageintervall: ${INTERVAL} Minuten"

while true; do
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Starte kostal.php ..."
    php /app/kostal.php
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Fertig. Warte ${INTERVAL} Minuten ..."
    sleep ${SLEEP}
done
