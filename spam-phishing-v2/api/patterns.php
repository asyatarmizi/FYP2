<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Read - Get all patterns
    $conn = getDBConnection();
    $query = "SELECT * FROM suspicious_patterns ORDER BY pattern_type, severity, pattern_value";
    $result = $conn->query($query);
    
    $patterns = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $patterns[] = $row;
        }
    }
    
    echo json_encode([
        'success' => true,
        'patterns' => $patterns
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create or Update - Check if this is an update request
    $data = json_decode(file_get_contents('php://input'), true);
    
    // If json_decode failed, try to get from raw input
    if ($data === null) {
        $rawInput = file_get_contents('php://input');
        parse_str($rawInput, $data);
    }
    
    // Check if this is an update (has id) or create (no id)
    if (isset($data['id']) && !empty($data['id'])) {
        // This is an update request via POST
        if (!isset($data['pattern_type']) || !isset($data['pattern_value']) || !isset($data['severity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }
        
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE suspicious_patterns SET pattern_type = ?, pattern_value = ?, severity = ?, description = ?, is_active = ? WHERE id = ?");
        
        $id = (int)$data['id'];
        $patternType = $data['pattern_type'];
        $patternValue = trim($data['pattern_value']);
        $severity = $data['severity'];
        $description = $data['description'] ?? null;
        $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        
        $stmt->bind_param("ssssii", $patternType, $patternValue, $severity, $description, $isActive, $id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Pattern updated successfully'
            ]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to update pattern: ' . $conn->error]);
        }
        exit;
    }
    
    // Create - Add new pattern
    if (!isset($data['pattern_type']) || !isset($data['pattern_value']) || !isset($data['severity'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO suspicious_patterns (pattern_type, pattern_value, severity, description, is_active) VALUES (?, ?, ?, ?, ?)");
    
    $patternType = $data['pattern_type'];
    $patternValue = trim($data['pattern_value']);
    $severity = $data['severity'];
    $description = $data['description'] ?? null;
    $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
    
    $stmt->bind_param("ssssi", $patternType, $patternValue, $severity, $description, $isActive);
    
try {

    $stmt->execute();

    echo json_encode([
        'success' => true,
        'id' => $conn->insert_id,
        'message' => 'Pattern added successfully'
    ]);

} catch (mysqli_sql_exception $e) {

    // Duplicate entry
    if ($e->getCode() == 1062) {

        echo json_encode([
            'success' => false,
            'error' => 'This pattern already exists'
        ]);

    } else {

        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

exit;
}

// Handle PUT requests (some servers don't support PUT directly, so check for method override)
$isPutRequest = $_SERVER['REQUEST_METHOD'] === 'PUT' || 
                ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'PUT');

if ($isPutRequest) {
    // Update - Update existing pattern
    $data = json_decode(file_get_contents('php://input'), true);
    
    // If json_decode failed and we have POST data, use that instead
    if ($data === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST;
    }
    
    if (!isset($data['id']) || !isset($data['pattern_type']) || !isset($data['pattern_value']) || !isset($data['severity'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE suspicious_patterns SET pattern_type = ?, pattern_value = ?, severity = ?, description = ?, is_active = ? WHERE id = ?");
    
    $id = (int)$data['id'];
    $patternType = $data['pattern_type'];
    $patternValue = trim($data['pattern_value']);
    $severity = $data['severity'];
    $description = $data['description'] ?? null;
    $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
    
    $stmt->bind_param("ssssii", $patternType, $patternValue, $severity, $description, $isActive, $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pattern updated successfully'
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to update pattern: ' . $conn->error]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Delete - Delete pattern
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing pattern ID']);
        exit;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM suspicious_patterns WHERE id = ?");
    $id = (int)$data['id'];
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pattern deleted successfully'
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to delete pattern: ' . $conn->error]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
?>

