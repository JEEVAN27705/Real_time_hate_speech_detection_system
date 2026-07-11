<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'];

    // Send message to FastAPI
    $data = json_encode(["text" => $message]);

    $ch = curl_init('http://127.0.0.1:8000/predict');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($data)
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $category = $result['category'];

    if ($category === "Hate") {
        echo "❌ Hate Language is Detected!";
    } elseif ($category === "Offensive") {
        echo "⚠️ Offensive content detected! Please use the language carefully";
    } else {
        echo "✅ Message is clean. You can display/send it.";
    }
}
?>
