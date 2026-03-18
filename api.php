<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Disable error display for cleaner API response
error_reporting(0);
ini_set('display_errors', 0);

if (!isset($_GET['ruc']) || empty($_GET['ruc'])) {
    echo json_encode(['success' => false, 'message' => 'RUC es requerido']);
    exit;
}

$ruc = preg_replace('/[^0-9]/', '', $_GET['ruc']);

if (strlen($ruc) !== 11) {
    echo json_encode(['success' => false, 'message' => 'El RUC debe tener 11 dígitos']);
    exit;
}

// Empleando una API pública confiable para consulta RUC, ya que e-consultaruc
// bloquea scrapers con captchas y protecciones de sesión constantemente.
$url = "https://api.apis.net.pe/v1/ruc?numero=" . $ruc;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Headers to simulate a real request in case it's needed
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:122.0) Gecko/20100101 Firefox/122.0',
    'Accept: application/json',
));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($http_code === 200 && $response) {
    $data = json_decode($response, true);
    if (isset($data['numeroDocumento'])) {
        // Format the output to match standard SUNAT API requirements
        echo json_encode([
            'success' => true,
            'data' => [
                'ruc' => $data['numeroDocumento'],
                'razonSocial' => $data['nombre'],
                'estado' => $data['estado'],
                'condicion' => $data['condicion'],
                'direccion' => $data['direccion'],
                'ubigeo' => $data['ubigeo'],
                'departamento' => $data['departamento'],
                'provincia' => $data['provincia'],
                'distrito' => $data['distrito']
            ]
        ]);
    } else {
         echo json_encode(['success' => false, 'message' => 'RUC no encontrado o inactivo']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error al consultar el RUC. Por favor, intente nuevamente.', 'debug' => $error]);
}
?>
