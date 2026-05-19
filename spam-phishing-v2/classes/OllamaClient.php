<?php
require_once __DIR__ . '/../config/config.php';

class OllamaClient {
    private $baseUrl;
    private $model;
    
    public function __construct($url = null, $model = null) {
        $this->baseUrl = $url ?: OLLAMA_URL;
        $this->model = $model ?: OLLAMA_MODEL;
    }
    
    /**
     * Analyze email using Ollama AI
     */
    public function analyzeEmail($emailContent, $subject = '', $senderEmail = '') {
        $prompt = $this->buildPrompt($emailContent, $subject, $senderEmail);
        
        try {
            $response = $this->makeRequest($prompt);
            return $this->parseResponse($response);
        } catch (Exception $e) {
            // Fallback to rule-based analysis if Ollama fails
            throw new Exception("Ollama analysis failed: " . $e->getMessage());
        }
    }
    
    private function buildPrompt($emailContent, $subject, $senderEmail) {
        return "Analyze this email for spam and phishing indicators. Pay special attention to URLs in the email. Provide a JSON response with the following structure:

{
  \"risk_score\": 0-100,
  \"classification\": \"Safe\" or \"Suspicious\" or \"Phishing\",
  \"suspicious_keywords\": [\"keyword1\", \"keyword2\"],
  \"suspicious_urls\": [{\"url\": \"http://example.com\", \"reason\": \"uses HTTP not HTTPS\"}],
  \"analysis_summary\": \"Brief explanation\",
  \"threats_found\": [\"threat1\", \"threat2\"],
  \"confidence\": 0-100
}

CRITICAL URL ANALYSIS RULES:
1. HTTP-only links (not HTTPS) are HIGHLY SUSPICIOUS - legitimate services always use HTTPS for security
2. Check if the link domain matches the official domain of the service mentioned in the email (e.g., if email mentions PayPal, link should go to paypal.com, not paypal-secure.com or other domains)
3. Look for domain mismatches - if email claims to be from a bank/company but links go to different domains, it's likely a scam
4. Suspicious domains include: shortened URLs (bit.ly, tinyurl.com), suspicious TLDs (.tk, .ml, .ga, .cf), IP addresses in URLs
5. Watch for typosquatting - domains that look like official ones but have typos (e.g., paypai.com instead of paypal.com)

Email Subject: {$subject}
Sender: {$senderEmail}
Email Content:
{$emailContent}

Analyze this email and provide only the JSON response, no additional text. Be thorough in URL analysis - check HTTPS usage and domain authenticity.";
    }
    
    private function makeRequest($prompt) {
        $url = rtrim($this->baseUrl, '/') . '/api/generate';
        
        $data = [
            'model' => $this->model,
            'prompt' => $prompt,
            'stream' => false,
            'format' => 'json'
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new Exception("CURL error: " . $error);
        }
        
        if ($httpCode !== 200) {
            throw new Exception("HTTP error: " . $httpCode);
        }
        
        return json_decode($response, true);
    }
    
    private function parseResponse($response) {
        if (!isset($response['response'])) {
            throw new Exception("Invalid Ollama response format");
        }
        
        $jsonText = $response['response'];
        
        // Extract JSON from markdown code blocks if present
        if (preg_match('/```json\s*(.*?)\s*```/s', $jsonText, $matches)) {
            $jsonText = $matches[1];
        } elseif (preg_match('/```\s*(.*?)\s*```/s', $jsonText, $matches)) {
            $jsonText = $matches[1];
        }
        
        // Clean up JSON string
        $jsonText = trim($jsonText);
        $jsonText = preg_replace('/^[^{]*/', '', $jsonText); // Remove text before {
        $jsonText = preg_replace('/[^}]*$/', '', $jsonText); // Remove text after }
        $jsonText .= '}';
        
        $analysis = json_decode($jsonText, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            // If JSON parsing fails, try to extract from the raw response
            throw new Exception("Failed to parse JSON: " . json_last_error_msg());
        }
        
        // Normalize the response
        return [
            'risk_score' => isset($analysis['risk_score']) ? (int)$analysis['risk_score'] : 50,
            'classification' => $analysis['classification'] ?? 'Suspicious',
            'suspicious_keywords' => $analysis['suspicious_keywords'] ?? [],
            'suspicious_urls' => $analysis['suspicious_urls'] ?? [],
            'analysis_summary' => $analysis['analysis_summary'] ?? '',
            'threats_found' => $analysis['threats_found'] ?? [],
            'confidence' => $analysis['confidence'] ?? 70,
            'ai_powered' => true
        ];
    }
    
    /**
     * Check if Ollama is available
     */
    public function isAvailable() {
        try {
            $url = rtrim($this->baseUrl, '/') . '/api/tags';
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            return $httpCode === 200;
        } catch (Exception $e) {
            return false;
        }
    }
}

