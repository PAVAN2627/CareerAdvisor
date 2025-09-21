<?php
echo "=== Direct AI Test ===" . PHP_EOL;

// Direct test of AI generation
try {
    // Test API key first
    $api_key = 'AIzaSyB5MB9rpvdyfQY2rbWBqZ87xszeJfv9ip8';
    
    echo "1. Testing API connectivity..." . PHP_EOL;
    
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;
    
    $simple_prompt = "Generate a JSON array with 2 job titles for someone with PHP and JavaScript skills. Format: [{\"career_title\": \"Job Title\", \"description\": \"Brief description\"}]";
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $simple_prompt]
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
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    echo "2. Making API call..." . PHP_EOL;
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_error($ch)) {
        echo "❌ CURL Error: " . curl_error($ch) . PHP_EOL;
        curl_close($ch);
        exit;
    }
    
    curl_close($ch);
    
    echo "3. Response Analysis:" . PHP_EOL;
    echo "   HTTP Code: $http_code" . PHP_EOL;
    echo "   Response Length: " . strlen($response) . PHP_EOL;
    
    if ($http_code == 200) {
        echo "✅ API call successful!" . PHP_EOL;
        
        $result = json_decode($response, true);
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $ai_text = $result['candidates'][0]['content']['parts'][0]['text'];
            echo "✅ AI Response received:" . PHP_EOL;
            echo "   Length: " . strlen($ai_text) . PHP_EOL;
            echo "   Preview: " . substr($ai_text, 0, 200) . "..." . PHP_EOL;
            
            // Try to parse JSON
            if (preg_match('/\[\s*\{.*?\}\s*\]/s', $ai_text, $matches)) {
                $json_str = $matches[0];
                $parsed = json_decode($json_str, true);
                
                if ($parsed && is_array($parsed)) {
                    echo "✅ JSON parsing successful!" . PHP_EOL;
                    echo "   Found " . count($parsed) . " recommendations:" . PHP_EOL;
                    
                    foreach($parsed as $i => $item) {
                        echo "   " . ($i+1) . ". " . ($item['career_title'] ?? 'No title') . PHP_EOL;
                    }
                } else {
                    echo "❌ JSON parsing failed: " . json_last_error_msg() . PHP_EOL;
                    echo "   Extracted JSON: " . $json_str . PHP_EOL;
                }
            } else {
                echo "❌ No JSON structure found in response" . PHP_EOL;
                echo "   Full AI Text: " . $ai_text . PHP_EOL;
            }
            
        } else {
            echo "❌ No AI text found in response" . PHP_EOL;
            echo "   Full response: " . print_r($result, true) . PHP_EOL;
        }
    } else {
        echo "❌ API call failed with HTTP code: $http_code" . PHP_EOL;
        echo "   Response: " . $response . PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== Direct Test Complete ===" . PHP_EOL;
?>
<!DOCTYPE html>
<html>
<head><title>Direct AI Test</title></head>
<body>
<h2>Direct AI Test Complete!</h2>
<p>Check the output above for API test results.</p>
<p><a href="test_google_ai.php">Run Full AI Test</a></p>
<p><a href="views/simple_assessment.php">Try Assessment Form</a></p>
</body>
</html>