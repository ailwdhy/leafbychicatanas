<?php
require_once __DIR__ . '/../config/config.php';

// --- función genérica para llamar al API ---
function llamarAPI($endpoint) {
    global $usuario, $clave;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, "$usuario:$clave");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $resultado = curl_exec($ch);

    if (curl_errno($ch)) {
        die("Error cURL: " . curl_error($ch));
    }

    curl_close($ch);
    return json_decode($resultado, true);
}

// --- FUNCIONES ESPECÍFICAS PARA CADA VARIABLE ---

function getTemperatura($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT1H/t_2m:C/{$lat},{$lon}/json";
    return llamarAPI($url);
}

function getViento($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:P1D/wind_speed_FL30:kmh/{$lat},{$lon}/json?model=mix";
    return llamarAPI($url);
}

function getSuelo($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT1H/soil_moisture_index:soil_moisture_deficit:mm/{$lat},{$lon}/json";
    return llamarAPI($url);
}

function getDias($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT1H/days_with_snow:days_with_rain:days_with_frost:days_with_hot:days_with_dry:days_with_wind:idx/{$lat},{$lon}/json";
    return llamarAPI($url);
}

function getIconos($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT1H/weather_symbol_1h:idx/{$lat},{$lon}/json";
    return llamarAPI($url);
}

function getTexto($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT12H/weather_text:txt/{$lat},{$lon}/csv";
    $ch = curl_init();
    global $usuario, $clave;
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, "$usuario:$clave");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $resultado = curl_exec($ch);
    curl_close($ch);
    return $resultado;
}

function getSensacion($inicio, $fin, $lat, $lon) {
    $url = "https://api.meteomatics.com/{$inicio}T00:00:00Z--{$fin}T00:00:00Z:PT1H/feels_like_t_2m:C/{$lat},{$lon}/json";
    return llamarAPI($url);
}

// --- PROCESAR PETICIÓN Y DEVOLVER JSON ---
header('Content-Type: application/json');

// Validar parámetros
$variable = $_GET['variable'] ?? null;
$inicio   = $_GET['fecha_inicio'] ?? null;
$fin      = $_GET['fecha_fin'] ?? null;
$lat      = $_GET['lat'] ?? null;
$lon      = $_GET['lon'] ?? null;

if (!$variable || !$inicio || !$fin || !$lat || !$lon) {
    echo json_encode(['error' => 'Faltan parámetros']);
    exit;
}

// Seleccionar función según variable
switch ($variable) {
    case 'temperatura':
        $data = getTemperatura($inicio, $fin, $lat, $lon);
        // Procesar datos para frontend
        $result = [];
        if (isset($data['data'][0]['coordinates'][0]['dates'])) {
            foreach ($data['data'][0]['coordinates'][0]['dates'] as $item) {
                $result[] = [
                    'fecha' => $item['date'],
                    'valor' => $item['value']
                ];
            }
        }
        echo json_encode($result);
        break;

    case 'viento':
        $data = getViento($inicio, $fin, $lat, $lon);
        // LOG de la respuesta cruda de la API
        file_put_contents(__DIR__ . '/debug_viento.log', print_r($data, true));
        $result = [];
        if (isset($data['data'][0]['coordinates'][0]['dates'])) {
            foreach ($data['data'][0]['coordinates'][0]['dates'] as $i => $item) {
                $valor = $item['value'];
                $result[] = [
                    'fecha' => $item['date'],
                    'velocidad' => $valor
                ];
            }
        }
        echo json_encode($result);
        break;

    case 'sensacion':
        $data = getSensacion($inicio, $fin, $lat, $lon);
        $result = [];
        if (isset($data['data'][0]['coordinates'][0]['dates'])) {
            foreach ($data['data'][0]['coordinates'][0]['dates'] as $item) {
                $result[] = [
                    'fecha' => $item['date'],
                    'valor' => $item['value']
                ];
            }
        }
        echo json_encode($result);
        break;

    case 'suelo':
        $data = getSuelo($inicio, $fin, $lat, $lon);
        $result = [];
        if (isset($data['data'][1]['coordinates'][0]['dates'])) {
            foreach ($data['data'][1]['coordinates'][0]['dates'] as $item) {
                $result[] = [
                    'fecha' => $item['date'],
                    'deficit' => $item['value']
                ];
            }
        }
        echo json_encode($result);
        break;

    case 'dias':
        $data = getDias($inicio, $fin, $lat, $lon);
        $result = [];
        if (isset($data['data'][1]['coordinates'][0]['dates'])) {
            foreach ($data['data'][1]['coordinates'][0]['dates'] as $item) {
                $result[] = [
                    'fecha' => $item['date'],
                    'lluvia' => $item['value']
                ];
            }
        }
        echo json_encode($result);
        break;

    case 'iconos':
        $data = getIconos($inicio, $fin, $lat, $lon);
        // Puedes agregar un log si quieres depurar:
        // file_put_contents(__DIR__ . '/debug_iconos.log', print_r($data, true));
        $result = [];
        if (isset($data['data'][0]['coordinates'][0]['dates'])) {
            foreach ($data['data'][0]['coordinates'][0]['dates'] as $item) {
                $result[] = [
                    'fecha' => $item['date'],
                    'icono' => $item['value']
                ];
            }
        }
        echo json_encode($result);
        break;

    default:
        echo json_encode(['error' => 'Variable no soportada']);
        break;
}