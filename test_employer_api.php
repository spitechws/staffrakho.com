<?php

// Test the employer registration API
$url = 'https://staffrakho.com/api/employer-register';
$data = [
    'name' => 'Anand',
    'cname' => 'SpiTech',
    'email' => 'spitechtesting@gmail.com',
    'mobile' => '9309590484',
    'password' => 'Meta@190712'
];

$jsonData = json_encode($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($error) {
    echo "cURL Error: $error\n";
}

$decodedResponse = json_decode($response, true);
if ($decodedResponse) {
    echo "\nDecoded Response:\n";
    print_r($decodedResponse);
}

?>
