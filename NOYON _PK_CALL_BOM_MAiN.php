<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$creditBanner = [
    'send_by'      => 'NOYON PK💫',
    'telegram'     => 'AB CYBER Time 🌸',
    'script_type'  => 'OPEN Source SCRIPT ....!',
    'public_link'  => 'https://t.me/Ab_CYBER424',
];

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);

$mobileNum = $_GET['num'] ?? $_POST['num'] ?? $input['num'] ?? $input['mobileNum'] ?? null;

if (!$mobileNum || !preg_match('/^01[3-9]\d{8}$/', $mobileNum)) {
    http_response_code(400);
    echo json_encode([
        'success'     => false,
        'message'     => 'Invalid mobileNum',
        'public_link' => $creditBanner['public_link'],
        'credit'      => $creditBanner,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$operationType = 5;

$authorization = 'bd7b11a0-03ab-4829-a6b6-a6cd5de45b53';
$merchant      = 'basa8bdtf2';
$cookie        = '_ga=GA1.1.60632877.1795731132; g_state={"i_l":0,"i_ll":1795731145309,"i_b":"o7fctfQnfRhJ56EJhggFUeX+2Pe201POax4MWYODPTw","i_e":{"enable_itp_optimization":24},"i_et":1795731145309}; captchaId=d6d074db-cd56-451f-af18-5d9ac7062b77; SHELL_deviceId=01e8f374-ff8c-4cba-ac5f-6f1d8d841df9; remember_me=7cf6393b624d2b3cc584d4251a8df84af563b5a07af50e2b8a75e192a1dc73b2:7bad3d77-b53a-474b-9469-3591feedadab:USERNAME; _ga_NKBC0CSS2F=GS2.1.s1795731132$o1$g1$t1795731283$j31$l0$h0';
$xRealUa       = 'TW96aWxsYS81LjAgKExpbnV4OyBBbmRyb2lkIDE2LjAuMDsgMjQwOUJSTjJDQSkgQXBwbGVXZWJLaXQvNTM3LjM2IChLSFRNTCwgbGlrZSBHZWNrbykgQ2hyb21lLzE1Ny4wLjAuMCBNb2JpbGUgU2FmYXJpLzUzNy4zNg==';
$userAgent     = 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36';

$payload = json_encode([
    'mobileNum'     => $mobileNum,
    'operationType' => $operationType,
]);

$headers = [
    'User-Agent: ' . $userAgent,
    'Accept: application/json, text/plain, */*',
    'Accept-Encoding: gzip, deflate, br, zstd',
    'Content-Type: application/json',
    'x-real-ua: ' . $xRealUa,
    'language: BN',
    'sec-ch-ua-platform: "Android"',
    'authorization: ' . $authorization,
    'sec-ch-ua: "Not-A.Brand";v="99", "Google Chrome";v="157", "Chromium";v="157"',
    'x-timestamp: ' . round(microtime(true) * 1000),
    'sec-ch-ua-mobile: ?1',
    'merchant: ' . $merchant,
    'dnt: 1',
    'origin: https://www.basa18.com',
    'sec-fetch-site: same-origin',
    'sec-fetch-mode: cors',
    'sec-fetch-dest: empty',
    'referer: https://www.basa18.com/m/myAccount/index',
    'accept-language: en-US,en;q=0.9',
    'priority: u=1, i',
    'Cookie: ' . $cookie,
    'X-Public-Link: ' . $creditBanner['public_link'],
    'X-Powered-By-Team: PORAN_TACH_BD',
];

$ch = curl_init('https://www.basa18.com/wps/v2/verification/sms/send');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_2_0,
    CURLOPT_ENCODING       => '',
]);

$response   = curl_exec($ch);
$httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError  = curl_error($ch);
curl_close($ch);

if ($curlError) {
    http_response_code(502);
    echo json_encode([
        'success'     => false,
        'message'     => 'Upstream request failed',
        'error'       => $curlError,
        'public_link' => $creditBanner['public_link'],
        'credit'      => $creditBanner,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

http_response_code($httpCode);
echo json_encode([
    'success'     => $httpCode >= 200 && $httpCode < 300,
    'status'      => $httpCode,
    'public_link' => $creditBanner['public_link'],
    'credit'      => $creditBanner,
    'response'    => json_decode($response, true) ?? $response,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
#____ SEND BY :> NOYON PK 💫
