<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
$text = $data['text'] ?? '';

$url = "https://api.sarvam.ai/text-to-speech";

$payload = json_encode([
    "text" => $text,
    "language" => "kn-IN",   // more specific Kannada (India)
    "voice" => "female",     // try "male" also
    "speed" => 0.9,          // slower = clearer (0.8–1.0 best)
    // "pitch" => 1,          // keep natural
    "sample_rate" => 22050   // better clarity
]);

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . API_KEY,
    "Content-Type: application/json"
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo curl_error($ch);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);


// ✅ FIX STARTS HERE
if (isset($result['audios'][0])) {

    $audio_base64 = $result['audios'][0]; // correct key
    $audio = base64_decode($audio_base64);

    header("Content-Type: audio/wav"); // VERY IMPORTANT (WAV format)
    header("Content-Length: " . strlen($audio));

    echo $audio;

} else {
    echo "API Error: " . $response;
}
?>



<!-- file_put_contents("debug.txt", $response); -->
