<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/OllamaClient.php';
require_once __DIR__ . '/EmailParser.php';

class EmailAnalyzer {
    private $conn;
    private $ollamaClient;
    
    // Suspicious keywords with weights
    private $suspiciousKeywords = [
        'urgent action required' => 15,
        'click here immediately' => 20,
        'verify your account' => 18,
        'suspended account' => 20,
        'unusual activity' => 12,
        'win a prize' => 15,
        'free money' => 15,
        'congratulations you won' => 18,
        'limited time offer' => 10,
        'act now or lose' => 18,
        'confirm your identity' => 18,
        'update payment information' => 20,
        'tax refund' => 12,
        'nigerian prince' => 25,
        'inheritance' => 20,
        'click below' => 12,
        'urgent response needed' => 15,
        'security alert' => 15,
        'account verification' => 18,
        'verify now' => 15
    ];
    
    // Suspicious URL patterns
    private $suspiciousUrlPatterns = [
        'bit.ly', 'tinyurl.com', 'goo.gl', 't.co', 'short.link',
        'is.gd', 'v.gd', 'ow.ly', 'buff.ly', 'rebrand.ly'
    ];
    
    // Suspicious domains
    private $suspiciousDomains = [
        '.tk', '.ml', '.ga', '.cf', '.gq', '.xyz'
    ];
    
    // Official domains for common services (for domain mismatch detection)
    private $officialDomains = [
        // Payment & E-commerce
        'paypal' => ['paypal.com', 'paypal-us.com'],
        'ebay' => ['ebay.com'],
        'amazon' => ['amazon.com', 'amazon.co.uk', 'amazon.de', 'amazon.fr'],
        
        // Technology Companies
        'microsoft' => ['microsoft.com', 'office.com', 'outlook.com', 'live.com', 'hotmail.com'],
        'google' => ['google.com', 'gmail.com', 'youtube.com', 'googlemail.com'],
        'apple' => ['apple.com', 'icloud.com', 'me.com'],
        'adobe' => ['adobe.com'],
        'dropbox' => ['dropbox.com'],
        
        // Social Media
        'facebook' => ['facebook.com', 'fb.com'],
        'twitter' => ['twitter.com', 'x.com'],
        'linkedin' => ['linkedin.com'],
        
        // Entertainment
        'netflix' => ['netflix.com'],
        
        // Shipping
        'dhl' => ['dhl.com'],
        'fedex' => ['fedex.com'],
        'ups' => ['ups.com'],
        
        // International Banks
        'bankofamerica' => ['bankofamerica.com'],
        'chase' => ['chase.com', 'jpmorgan.com'],
        'wellsfargo' => ['wellsfargo.com'],
        'citibank' => ['citi.com', 'citibank.com'],
        
        // Malaysian Banks
        'affin bank' => ['affinbank.com.my', 'affinislamic.com.my'],
        'alliance bank' => ['alliancebank.com.my', 'allianceislamicbank.com.my'],
        'ambank' => ['ambank.com.my', 'ambankislamic.com.my'],
        'bangkok bank' => ['bangkokbank.com.my'],
        'bank of china' => ['bankofchina.com.my'],
        'bnp paribas' => ['bnpparibas.com'],
        'ccb' => ['ccb.com.my'],
        'china construction bank' => ['ccb.com.my'],
        'cimb' => ['cimb.com', 'cimbclicks.com.my', 'cimbislamic.com.my'],
        'deutsche bank' => ['db.com'],
        'hong leong bank' => ['hlb.com.my', 'hlbislamic.com.my'],
        'hsbc' => ['hsbc.com.my', 'hsbcamanah.com.my'],
        'icbc' => ['icbc.com.my'],
        'industrial and commercial bank of china' => ['icbc.com.my'],
        'india international bank' => ['india-international-bank.com'],
        'jpmorgan' => ['jpmorgan.com'],
        'maybank' => ['maybank.com', 'maybank2u.com.my'],
        'malayan banking' => ['maybank.com', 'maybank2u.com.my'],
        'mizuho bank' => ['mizuho-fg.com'],
        'mufg bank' => ['mufg.jp'],
        'ocbc' => ['ocbc.com.my'],
        'public bank' => ['publicbank.com', 'pbebank.com', 'publicislamicbank.com.my'],
        'rhb bank' => ['rhbgroup.com', 'rhbnow.com'],
        'rhb' => ['rhbgroup.com', 'rhbnow.com'],
        'standard chartered' => ['sc.com', 'standardchartered.com.my'],
        'sumitomo mitsui' => ['smfg.co.jp'],
        'uob' => ['uob.com.my'],
        'united overseas bank' => ['uob.com.my'],
        'exim bank' => ['exim.com.my'],
        'bsn' => ['bsn.com.my'],
        'bank simpanan nasional' => ['bsn.com.my'],
        'bank rakyat' => ['bankrakyat.com.my'],
        'sme bank' => ['smebank.com.my'],
        'agrobank' => ['agrobank.com.my'],
        'bank pertanian' => ['agrobank.com.my'],
        'al rajhi bank' => ['alrajhibank.com.my'],
        'bank muamalat' => ['muamalat.com.my'],
        'bank islam' => ['bankislam.com.my'],
        'kfh' => ['kfh.com.my'],
        'kuwait finance house' => ['kfh.com.my'],
        'mbsb bank' => ['mbsbbank.com'],
        'ocbc al-amin' => ['ocbc.com.my'],
        'saadiq' => ['standardchartered.com.my'],
        'gx bank' => ['gxbank.my'],
        'boost bank' => ['boost.com.my'],
        'aeon bank' => ['aeonbank.com.my'],
        'kaf digital bank' => ['kafdigitalbank.my'],
        'ryt bank' => ['rytbank.my']
    ];
    
    public function __construct() {
        $this->conn = getDBConnection();
        $this->loadPatternsFromDB();
        
        // Initialize Ollama client (will use fallback if unavailable)
        try {
            $this->ollamaClient = new OllamaClient();
        } catch (Exception $e) {
            $this->ollamaClient = null;
        }
    }
    
    private function loadPatternsFromDB() {
        $query = "SELECT pattern_value, severity FROM suspicious_patterns WHERE pattern_type = 'keyword'";
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $weight = $row['severity'] == 'high' ? 20 : ($row['severity'] == 'medium' ? 12 : 8);
                $this->suspiciousKeywords[strtolower($row['pattern_value'])] = $weight;
            }
        }
    }
    
    public function analyze($rawEmailContent, $senderEmail = '', $senderName = '', $subject = '') {
        // Parse email if raw content provided
        $parsed = EmailParser::parse($rawEmailContent);
        
        // Use parsed values if original parameters are empty
        $subject = !empty($subject) ? $subject : $parsed['subject'];
        $senderEmail = !empty($senderEmail) ? $senderEmail : $parsed['sender_email'];
        $senderName = !empty($senderName) ? $senderName : $parsed['sender_name'];
        $emailContent = $parsed['body'] ?: $rawEmailContent;
        
        // Try Ollama analysis first
        if ($this->ollamaClient && $this->ollamaClient->isAvailable()) {
            try {
                $aiAnalysis = $this->ollamaClient->analyzeEmail($emailContent, $subject, $senderEmail);
                // Merge with rule-based analysis for comprehensive results
                $ruleAnalysis = $this->ruleBasedAnalyze($emailContent, $senderEmail, $senderName, $subject);
                return $this->mergeAnalyses($aiAnalysis, $ruleAnalysis, $emailContent, $senderEmail, $senderName, $subject);
            } catch (Exception $e) {
                // Fall through to rule-based analysis
            }
        }
        
        // Fallback to rule-based analysis
        return $this->ruleBasedAnalyze($emailContent, $senderEmail, $senderName, $subject);
    }
    
    private function ruleBasedAnalyze($emailContent, $senderEmail = '', $senderName = '', $subject = '') {
        $riskScore = 0;
        $details = [];
        $foundKeywords = [];
        $foundUrls = [];
        
        // Combine all email content for analysis
        $fullText = strtolower($subject . ' ' . $emailContent);
        
        // 1. Check for suspicious keywords
        foreach ($this->suspiciousKeywords as $keyword => $weight) {
            if (stripos($fullText, $keyword) !== false) {
                $riskScore += $weight;
                $foundKeywords[] = $keyword;
                $details[] = "Found suspicious keyword: '$keyword' (+$weight points)";
            }
        }
        
        // 2. Extract and analyze URLs
        $urls = $this->extractUrls($emailContent);
        foreach ($urls as $url) {
            $urlAnalysis = $this->analyzeUrl($url, $emailContent, $subject);
            if ($urlAnalysis['suspicious']) {
                $riskScore += $urlAnalysis['score'];
                $foundUrls[] = [
                    'url' => $url,
                    'reason' => $urlAnalysis['reason']
                ];
                $details[] = "Suspicious URL detected: " . substr($url, 0, 50) . "... ({$urlAnalysis['reason']}) (+{$urlAnalysis['score']} points)";
            }
        }
        
        // 3. Analyze sender email
        $senderAnalysis = $this->analyzeSender($senderEmail, $senderName);
        if ($senderAnalysis['suspicious']) {
            $riskScore += $senderAnalysis['score'];
            $details[] = "Suspicious sender: {$senderAnalysis['reason']} (+{$senderAnalysis['score']} points)";
        }
        
        // 4. Check for excessive urgency indicators
        $urgencyScore = $this->checkUrgency($fullText);
        $riskScore += $urgencyScore;
        if ($urgencyScore > 0) {
            $details[] = "Multiple urgency indicators detected (+$urgencyScore points)";
        }
        
        // 5. Check for poor grammar/spelling (common in phishing)
        $grammarScore = $this->checkGrammar($fullText);
        $riskScore += $grammarScore;
        if ($grammarScore > 0) {
            $details[] = "Poor grammar/spelling detected (+$grammarScore points)";
        }
        
        // 6. Check email structure (missing greeting, signature)
        $structureScore = $this->checkStructure($emailContent);
        $riskScore += $structureScore;
        if ($structureScore > 0) {
            $details[] = "Unusual email structure detected (+$structureScore points)";
        }
        
        // Normalize risk score (0-100)
        $riskScore = min(100, max(0, $riskScore));
        
        // Classify email
        $classification = $this->classify($riskScore);
        
        return [
            'risk_score' => $riskScore,
            'classification' => $classification,
            'suspicious_keywords' => $foundKeywords,
            'suspicious_urls' => $foundUrls,
            'details' => $details,
            'sender_analysis' => $senderAnalysis,
            'ai_powered' => false
        ];
    }
    
    private function mergeAnalyses($aiAnalysis, $ruleAnalysis, $emailContent, $senderEmail, $senderName, $subject) {
        // Combine risk scores with strong emphasis on AI detection
        // When AI detects risk, prioritize AI score and add bonus points
        $aiRiskScore = $aiAnalysis['risk_score'];
        $ruleRiskScore = $ruleAnalysis['risk_score'];
        
        // Start with the higher of the two scores (prioritize AI if it detects risk)
        $baseScore = max($aiRiskScore, $ruleRiskScore);
        
        // If AI detects any risk (score > 0), add significant bonus points
        if ($aiRiskScore >= 60) {
            // High risk detected by AI - use AI score as base and add 15 bonus points
            $combinedRiskScore = $aiRiskScore + 15;
        } elseif ($aiRiskScore >= 30) {
            // Medium risk detected by AI - use AI score as base and add 10 bonus points
            $combinedRiskScore = $aiRiskScore + 10;
        } elseif ($aiRiskScore > 0) {
            // Low risk detected by AI - use AI score as base and add 5 bonus points
            $combinedRiskScore = $aiRiskScore + 5;
        } else {
            // No risk from AI - use weighted average (70% AI, 30% rule-based)
            $combinedRiskScore = (int)(($aiRiskScore * 0.7) + ($ruleRiskScore * 0.3));
        }
        
        // Also consider rule-based score if it's significantly higher (add 30% of the difference)
        if ($ruleRiskScore > $combinedRiskScore) {
            $difference = $ruleRiskScore - $combinedRiskScore;
            $combinedRiskScore += (int)($difference * 0.3);
        }
        
        // Ensure score doesn't exceed 100
        $combinedRiskScore = min(100, max(0, (int)$combinedRiskScore));
        
        // Merge keywords (unique)
        $allKeywords = array_unique(array_merge($aiAnalysis['suspicious_keywords'], $ruleAnalysis['suspicious_keywords']));
        
        // Merge URLs (unique by URL)
        $allUrls = [];
        $urlMap = [];
        foreach (array_merge($aiAnalysis['suspicious_urls'], $ruleAnalysis['suspicious_urls']) as $urlData) {
            $url = is_array($urlData) ? $urlData['url'] : (is_string($urlData) ? $urlData : '');
            if (!empty($url) && !isset($urlMap[$url])) {
                $urlMap[$url] = true;
                $allUrls[] = is_array($urlData) ? $urlData : ['url' => $urlData, 'reason' => 'Suspicious'];
            }
        }
        
        // Combine details
        $details = array_merge($ruleAnalysis['details']);
        if (!empty($aiAnalysis['analysis_summary'])) {
            array_unshift($details, "AI Analysis: " . $aiAnalysis['analysis_summary']);
        }
        if (!empty($aiAnalysis['threats_found'])) {
            foreach ($aiAnalysis['threats_found'] as $threat) {
                $details[] = "AI Detected Threat: " . $threat;
            }
        }
        
        // Use AI classification if confidence is high, otherwise use combined score
        $classification = $aiAnalysis['confidence'] > 75 
            ? $aiAnalysis['classification'] 
            : $this->classify($combinedRiskScore);
        
        return [
            'risk_score' => $combinedRiskScore,
            'classification' => $classification,
            'suspicious_keywords' => array_values($allKeywords),
            'suspicious_urls' => $allUrls,
            'details' => $details,
            'sender_analysis' => $ruleAnalysis['sender_analysis'],
            'ai_powered' => true,
            'ai_summary' => $aiAnalysis['analysis_summary'] ?? '',
            'confidence' => $aiAnalysis['confidence'] ?? 0
        ];
    }
    
    private function extractUrls($text) {
        $pattern = '/\b(https?:\/\/[^\s<>"{}|\\^`\[\]]+)/i';
        preg_match_all($pattern, $text, $matches);
        return array_unique($matches[1]);
    }
    
    private function analyzeUrl($url, $emailContent = '', $subject = '') {
        $urlLower = strtolower($url);
        $score = 0;
        $reasons = [];
        
        // CRITICAL: Check for HTTP (non-HTTPS) - MAJOR RED FLAG
        if (preg_match('/^http:\/\//i', $url) && !preg_match('/^https:\/\//i', $url)) {
            $score += 25; // High score for HTTP-only links
            $reasons[] = "Uses HTTP instead of HTTPS (insecure connection)";
        }
        
        // Check for URL shortening services
        foreach ($this->suspiciousUrlPatterns as $pattern) {
            if (strpos($urlLower, $pattern) !== false) {
                $score += 15;
                $reasons[] = "URL shortening service";
                break;
            }
        }
        
        // Check for suspicious TLDs
        foreach ($this->suspiciousDomains as $tld) {
            if (strpos($urlLower, $tld) !== false) {
                $score += 20;
                $reasons[] = "Suspicious top-level domain";
                break;
            }
        }
        
        // Check for IP addresses in URL (suspicious)
        if (preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}/', $url)) {
            $score += 18;
            $reasons[] = "IP address in URL";
        }
        
        // Extract domain from URL
        $domain = '';
        if (preg_match('/https?:\/\/([^\/\?:]+)/', $url, $matches)) {
            $domain = strtolower($matches[1]);
            // Remove www. prefix for comparison
            $domain = preg_replace('/^www\./', '', $domain);
            
            // Check for domain mismatch with official services
            if (!empty($emailContent) || !empty($subject)) {
                $fullText = strtolower($subject . ' ' . $emailContent);
                foreach ($this->officialDomains as $serviceName => $officialDomainsList) {
                    // Check if email mentions the service
                    if (stripos($fullText, $serviceName) !== false || stripos($fullText, str_replace('of', 'of ', $serviceName)) !== false) {
                        $isOfficialDomain = false;
                        foreach ($officialDomainsList as $officialDomain) {
                            // Check if domain matches or is a subdomain of official domain
                            if ($domain === $officialDomain || strpos($domain, '.' . $officialDomain) !== false) {
                                $isOfficialDomain = true;
                                break;
                            }
                        }
                        if (!$isOfficialDomain) {
                            $score += 22; // High score for domain mismatch
                            $reasons[] = "Domain mismatch: email mentions '{$serviceName}' but link goes to '{$domain}' (not official)";
                            break;
                        }
                    }
                }
            }
            
            // Look for suspicious patterns like numbers in domain
            if (preg_match('/\d/', $domain) && strlen($domain) > 15) {
                $score += 10;
                $reasons[] = "Suspicious domain pattern";
            }
            
            // Check for typosquatting patterns (common scammer technique)
            if (preg_match('/(paypai|paypa1|paypa1|microsft|microsof|goog1e|gooogle|amazom|amazonn|app1e|appie|bankofamerica1|chase-bank|wellsfargo1)/', $domain)) {
                $score += 20;
                $reasons[] = "Possible typosquatting domain (common scammer technique)";
            }
        }
        
        return [
            'suspicious' => $score > 0,
            'score' => $score,
            'reason' => implode(', ', $reasons) ?: 'Normal URL'
        ];
    }
    
    private function analyzeSender($email, $name) {
        $score = 0;
        $reasons = [];
        
        if (empty($email)) {
            return ['suspicious' => false, 'score' => 0, 'reason' => ''];
        }
        
        $emailLower = strtolower($email);
        
        // Check for suspicious email patterns
        if (preg_match('/[0-9]{6,}/', $email)) {
            $score += 10;
            $reasons[] = "Many numbers in email";
        }
        
        // Check for free email providers (less suspicious but common in phishing)
        $freeProviders = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
        $domain = substr(strrchr($emailLower, "@"), 1);
        if (in_array($domain, $freeProviders)) {
            $score += 5;
            $reasons[] = "Free email provider";
        }
        
        // Check if name and email don't match
        if (!empty($name) && !empty($email)) {
            $nameParts = explode(' ', strtolower($name));
            $emailPrefix = substr($emailLower, 0, strpos($emailLower, '@'));
            $match = false;
            foreach ($nameParts as $part) {
                if (strlen($part) > 2 && strpos($emailPrefix, $part) !== false) {
                    $match = true;
                    break;
                }
            }
            if (!$match && strlen($name) > 3) {
                $score += 8;
                $reasons[] = "Name-email mismatch";
            }
        }
        
        return [
            'suspicious' => $score > 5,
            'score' => $score,
            'reason' => implode(', ', $reasons) ?: 'Normal sender'
        ];
    }
    
    private function checkUrgency($text) {
        $urgencyWords = ['urgent', 'immediately', 'asap', 'hurry', 'now', 'today', 'expire', 'deadline'];
        $count = 0;
        
        foreach ($urgencyWords as $word) {
            if (stripos($text, $word) !== false) {
                $count++;
            }
        }
        
        if ($count >= 3) {
            return 10;
        } elseif ($count >= 2) {
            return 5;
        }
        
        return 0;
    }
    
    private function checkGrammar($text) {
        // Simple heuristic: check for excessive capitalization or repeated characters
        $score = 0;
        
        // Excessive capitalization
        if (preg_match('/[A-Z]{5,}/', $text)) {
            $score += 8;
        }
        
        // Repeated characters (e.g., "freeee", "clickkkk")
        if (preg_match('/(.)\1{3,}/', $text)) {
            $score += 5;
        }
        
        return $score;
    }
    
    private function checkStructure($content) {
        $score = 0;
        $contentLower = strtolower($content);
        
        // Check for missing greeting
        $greetings = ['dear', 'hello', 'hi', 'greetings', 'good morning', 'good afternoon'];
        $hasGreeting = false;
        foreach ($greetings as $greeting) {
            if (strpos($contentLower, $greeting) !== false) {
                $hasGreeting = true;
                break;
            }
        }
        
        if (!$hasGreeting && strlen($content) > 100) {
            $score += 5;
        }
        
        // Check for missing signature
        $signatureIndicators = ['sincerely', 'regards', 'best', 'thanks', 'thank you'];
        $hasSignature = false;
        foreach ($signatureIndicators as $indicator) {
            if (strpos($contentLower, $indicator) !== false) {
                $hasSignature = true;
                break;
            }
        }
        
        if (!$hasSignature && strlen($content) > 200) {
            $score += 5;
        }
        
        return $score;
    }
    
    private function classify($riskScore) {
        if ($riskScore >= 60) {
            return 'Phishing';
        } elseif ($riskScore >= 30) {
            return 'Suspicious';
        } else {
            return 'Safe';
        }
    }
    
    public function saveAnalysis($emailContent, $senderEmail, $senderName, $subject, $analysis) {
        $keywords = json_encode($analysis['suspicious_keywords'] ?? []);
        $urls = json_encode($analysis['suspicious_urls'] ?? []);
        $details = json_encode($analysis['details'] ?? []);
        
        $aiPowered = isset($analysis['ai_powered']) && $analysis['ai_powered'] ? 1 : 0;
        $aiSummary = $analysis['ai_summary'] ?? null;
        $aiConfidence = isset($analysis['confidence']) ? (int)$analysis['confidence'] : null;
        
        // Note: Tips are generated on-the-fly, not stored in database
        // This keeps the database schema clean and allows tips to be updated
        
        $stmt = $this->conn->prepare("INSERT INTO analyses (email_content, sender_email, sender_name, subject, risk_score, classification, suspicious_keywords, suspicious_urls, analysis_details, ai_powered, ai_summary, ai_confidence) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssssissssiss", 
            $emailContent,
            $senderEmail,
            $senderName,
            $subject,
            $analysis['risk_score'],
            $analysis['classification'],
            $keywords,
            $urls,
            $details,
            $aiPowered,
            $aiSummary,
            $aiConfidence
        );
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        
        return false;
    }
    
    public function getAnalysisHistory($limit = 50) {
        $query = "SELECT * FROM analyses ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $analyses = [];
        while ($row = $result->fetch_assoc()) {
            $analyses[] = $row;
        }
        
        return $analyses;
    }
    
    public function getAnalysisById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM analyses WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
}


