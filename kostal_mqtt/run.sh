#!/bin/sh
echo "[Kostal] Gestartet - laeuft alle 5 Minuten"
while true; do
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Starte kostal.php ..."
    php /app/kostal.php
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Fertig. Warte 5 Minuten ..."
    sleep 300
done
