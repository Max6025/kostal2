#!/bin/sh

# Interval aus HA Add-on Optionen lesen (Standard: 5 Minuten)
INTERVAL=$(bashio::config 'interval' 2>/dev/null || echo "5")
SLEEP=$((INTERVAL * 60))

echo "[Kostal] Gestartet - Abfrageintervall: ${INTERVAL} Minuten"

while true; do
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Starte kostal.php ..."
    php /app/kostal.php
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Fertig. Warte ${INTERVAL} Minuten ..."
    sleep ${SLEEP}
done
