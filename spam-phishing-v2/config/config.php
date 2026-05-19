<?php
// Application Configuration
// Date and Time Configuration
date_default_timezone_set('Asia/Kuala_Lumpur');

// Ollama Configuration
define('OLLAMA_URL', 'http://localhost:11434'); // Default Ollama API URL
define('OLLAMA_MODEL', 'llama3.2'); // or 'mistral', 'gemma', etc.

// Database Configuration
require_once __DIR__ . '/database.php';
?>

