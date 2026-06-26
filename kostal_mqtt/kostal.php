<?php
require __DIR__ . '/vendor/autoload.php';

// =============================================================================
// Konfiguration
// =============================================================================
$ha_url    = 'http://192.168.1.155:8123';
$ha_token  = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiIxMzJiMDZhOTU4MDA0YTQ5YWFjY2FhNmE0YTQ3YmZhOSIsImlhdCI6MTc4MjUwMjM3MSwiZXhwIjoyMDk3ODYyMzcxfQ.1V2ye4fwI3URw1x8DY4qjwXz_pWR2jvTujc4Ug_ZDBQ';
$url       = 'http://pvserver:Veronika99@192.168.1.28';
$timeout   = 10;

$remove = array('<', '/', 'd', 't', '>');
$leer   = false;

// =============================================================================
// Wechselrichter abrufen
// =============================================================================
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

if ($response === false) {
    echo "Fehler: Keine Verbindung zum Wechselrichter: " . curl_error($ch) . "\n";
    curl_close($ch);
    exit(1);
}
curl_close($ch);
echo "Wechselrichter: Verbindung OK\n";

// =============================================================================
// HTML parsen
// =============================================================================
$response = str_replace(array("\r\n", "\r", " "), "", $response);

// Aktuell – hat er Leistung?
$start = strpos($response, 'aktuell');
$temp  = substr($response, $start, 100);
$start = strpos($temp, 'FF">') + 4;
$temp2 = substr($temp, $start, 4);
if (str_contains($temp2, 'x')) {
    echo "Keine Leistung\n";
    $leer  = true;
    $daten = "0";
} else {
    echo "Leistung vorhanden\n";
    $leer  = false;
    $daten = "1";
}

// Energie-Block
$start = strpos($response, "Gesamtenergie");
$stop  = strpos($response, "Einspeisen") - $start;
$temp  = substr($response, $start, $stop);

// Gesamtenergie
$start     = strpos($temp, 'FF"') + 4;
$totalwatt = intval(substr($temp, $start, 8));
$temp      = substr($temp, $start + 3);

// Tagesenergie
$start   = strpos($temp, 'F">') + 3;
$tagwatt = str_replace($remove, "", substr($temp, $start, 5));

// L1
$start = strpos($response, "L1");
$stop  = strpos($response, "L2") - $start - 2;
$temp  = substr($response, $start, $stop);

$start       = strpos($temp, 'F">') + 3;
$voltstring1 = $leer ? 0 : intval(substr($temp, $start, 3));
$temp        = substr($temp, $start + 3);

$start      = strpos($temp, 'F">') + 3;
$voltphase1 = $leer ? 0 : intval(substr($temp, $start, 3));
$temp       = substr($temp, $start + 3);

$start        = strpos($temp, 'F">') + 3;
$stromstring1 = $leer ? 0 : str_replace($remove, "", substr($temp, $start, 4));
$temp         = substr($temp, $start + 4);

$start         = strpos($temp, 'F">') + 3;
$leistungphase1 = $leer ? 0 : str_replace($remove, "", substr($temp, $start, 4));

// L2
$start = strpos($response, "L2");
$stop  = strpos($response, "L3") - $start - 2;
$temp  = substr($response, $start, $stop);

$start       = strpos($temp, 'F">') + 3;
$voltstring2 = $leer ? 0 : intval(substr($temp, $start, 3));
$temp        = substr($temp, $start + 3);

$start      = strpos($temp, 'F">') + 3;
$voltphase2 = $leer ? 0 : intval(substr($temp, $start, 3));
$temp       = substr($temp, $start + 3);

$start        = strpos($temp, 'F">') + 3;
$stromstring2 = $leer ? 0 : str_replace($remove, "", substr($temp, $start, 4));
$temp         = substr($temp, $start + 4);

$start          = strpos($temp, 'F">') + 3;
$leistungphase2 = $leer ? 0 : str_replace($remove, "", substr($temp, $start, 4));

// L3
$start = strpos($response, "L3");
$temp  = substr($response, $start);

$start      = strpos($temp, 'F">') + 3;
$voltphase3 = $leer ? 0 : intval(substr($temp, $start, 3));
$temp       = substr($temp, $start + 3);

$start          = strpos($temp, 'F">') + 3;
$leistungphase3 = $leer ? 0 : str_replace($remove, "", substr($temp, $start, 4));

$stromstring1 = str_replace(".", "", $stromstring1);
$stromstring2 = str_replace(".", "", $stromstring2);
$aktuellwatt  = intval($leistungphase1) + intval($leistungphase2) + intval($leistungphase3);

echo "Gesamtleistung: {$aktuellwatt} W | Gesamt: {$totalwatt} kWh | Heute: {$tagwatt} kWh\n";

// =============================================================================
// Funktion: Sensor in HA setzen
// =============================================================================
function ha_set_sensor(string $entity_id, $value, string $unit, string $name, string $ha_url, string $ha_token): void {
    $data = json_encode([
        'state'      => $value,
        'attributes' => [
            'unit_of_measurement' => $unit,
            'friendly_name'       => $name,
            'device_class'        => $unit === 'W' ? 'power' : ($unit === 'kWh' ? 'energy' : ($unit === 'V' ? 'voltage' : ($unit === 'A' ? 'current' : null))),
        ]
    ]);

    $ch = curl_init("{$ha_url}/api/states/{$entity_id}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $ha_token,
        'Content-Type: application/json',
    ]);
    $result = curl_exec($ch);
    $code   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code === 200 || $code === 201) {
        echo "OK: {$entity_id} = {$value} {$unit}\n";
    } else {
        echo "FEHLER: {$entity_id} (HTTP {$code}): {$result}\n";
    }
}

// =============================================================================
// Sensoren in HA setzen
// =============================================================================
ha_set_sensor('sensor.kostal_volt_string_a',    $voltstring1,    'V',   'Kostal Volt String A',    $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_strom_string_a',   $stromstring1,   'A',   'Kostal Strom String A',   $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_volt_string_b',    $voltstring2,    'V',   'Kostal Volt String B',    $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_strom_string_b',   $stromstring2,   'A',   'Kostal Strom String B',   $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_leistung_phase_a', $leistungphase1, 'W',   'Kostal Leistung Phase A', $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_leistung_phase_b', $leistungphase2, 'W',   'Kostal Leistung Phase B', $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_leistung_phase_c', $leistungphase3, 'W',   'Kostal Leistung Phase C', $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_wechselrichter',   $aktuellwatt,    'W',   'Kostal Gesamtleistung',   $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_gesamt_energie',   $totalwatt,      'kWh', 'Kostal Gesamtenergie',    $ha_url, $ha_token);
ha_set_sensor('sensor.kostal_tag_energie',      $tagwatt,        'kWh', 'Kostal Tagesenergie',     $ha_url, $ha_token);

// Logdatei
if ($aktuellwatt > 0) {
    $filename = date("Y-M ") . "Kostal.txt";
    $heute    = date("d.m-H:i");
    $inhalt   = $heute . ";" . $totalwatt . ";" . $tagwatt . ";" . $aktuellwatt . "\r\n";
    file_put_contents($filename, $inhalt, FILE_APPEND);
}

echo "Fertig!\n";
