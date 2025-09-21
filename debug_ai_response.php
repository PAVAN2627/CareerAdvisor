<?php
session_start();
require_once 'config/database.php';
require_once 'config/google_cloud.php';
require_once 'models/User.php';
require_once 'models/Assessment.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$user = new User();
$assessment = new Assessment();

$user_data = $user->getUserById($_SESSION['user_id']);
$assessment_data = $assessment->getUserAssessment($_SESSION['user_id']);

if ($assessment_data) {
    $googleAI = new GoogleCloudAI();
    
    // Get the prompt
    $prompt = $googleAI->buildPrompt($user_data, $assessment_data);
    echo "<h3>Prompt Sent to AI:</h3>";
    echo "<pre>" . htmlspecialchars($prompt) . "</pre>";
    
    // Call AI directly and see raw response
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=AIzaSyB5MB9rpvdyfQY2rbWBqZ87xszeJfv9ip8";
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);
    
    echo "<h3>Raw AI Response:</h3>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    $result = json_decode($response, true);
    echo "<h3>Decoded Response:</h3>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        echo "<h3>AI Generated Text:</h3>";
        echo "<pre>" . htmlspecialchars($result['candidates'][0]['content']['parts'][0]['text']) . "</pre>";
    }
}
?>