<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/EmailAnalyzer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['email_content']) || empty($data['email_content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Email content is required']);
        exit;
    }
    
    $emailContent = $data['email_content'];
    
    $analyzer = new EmailAnalyzer();
    $analysis = $analyzer->analyze($emailContent);
    
    // Extract parsed values for saving
    require_once __DIR__ . '/../classes/EmailParser.php';
    $parsed = EmailParser::parse($emailContent);
    $senderEmail = $parsed['sender_email'];
    $senderName = $parsed['sender_name'];
    $subject = $parsed['subject'];
    
    // Generate security tips
    require_once __DIR__ . '/../classes/SecurityTips.php';
    $tips = SecurityTips::getTips($analysis);
    $analysis['tips'] = $tips;
    
    // Save analysis to database
    $analysisId = $analyzer->saveAnalysis($emailContent, $senderEmail, $senderName, $subject, $analysis);
    $analysis['id'] = $analysisId;
    
    // Update statistics
    require_once __DIR__ . '/../classes/StatisticsManager.php';
    $statsManager = new StatisticsManager();
    $statsManager->updateStats($analysis);
    
    echo json_encode([
        'success' => true,
        'analysis' => $analysis
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Analysis failed: ' . $e->getMessage()
    ]);
}
?>


