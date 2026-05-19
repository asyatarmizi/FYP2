<?php

class EmailParser {
    /**
     * Parse raw email content to extract subject, sender, and body
     */
    public static function parse($rawEmail) {
        $result = [
            'subject' => '',
            'sender_email' => '',
            'sender_name' => '',
            'body' => '',
            'headers' => []
        ];
        
        // Split headers and body
        $parts = preg_split('/\r?\n\r?\n/', $rawEmail, 2);
        $headers = $parts[0] ?? '';
        $body = $parts[1] ?? $rawEmail;
        
        // Parse headers
        $headerLines = explode("\n", $headers);
        foreach ($headerLines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            if (preg_match('/^Subject:\s*(.+)$/i', $line, $matches)) {
                $result['subject'] = self::decodeHeader($matches[1]);
            }
            
            if (preg_match('/^From:\s*(.+)$/i', $line, $matches)) {
                $from = self::decodeHeader($matches[1]);
                $parsed = self::parseEmailAddress($from);
                $result['sender_name'] = $parsed['name'];
                $result['sender_email'] = $parsed['email'];
            }
        }
        
        // If no headers found, try to extract from body (for pasted emails)
        if (empty($result['subject']) && empty($result['sender_email'])) {
            // Try to find subject in body
            if (preg_match('/Subject:\s*(.+?)(?:\n|$)/i', $body, $matches)) {
                $result['subject'] = trim($matches[1]);
                $body = preg_replace('/Subject:\s*.+?(?:\n|$)/i', '', $body, 1);
            }
            
            // Try to find From in body
            if (preg_match('/From:\s*(.+?)(?:\n|$)/i', $body, $matches)) {
                $from = trim($matches[1]);
                $parsed = self::parseEmailAddress($from);
                $result['sender_name'] = $parsed['name'];
                $result['sender_email'] = $parsed['email'];
                $body = preg_replace('/From:\s*.+?(?:\n|$)/i', '', $body, 1);
            }
        }
        
        // Clean up body (remove quoted text, signatures, etc.)
        $result['body'] = self::cleanBody($body);
        
        // If still no subject, extract first line or use default
        if (empty($result['subject'])) {
            $firstLine = trim(explode("\n", $body)[0]);
            $result['subject'] = !empty($firstLine) && strlen($firstLine) < 100 
                ? $firstLine 
                : 'No Subject';
        }
        
        return $result;
    }
    
    private static function decodeHeader($header) {
        // Decode MIME encoded headers (e.g., =?UTF-8?B?...?=)
        if (preg_match_all('/=\?([^?]+)\?([BQ])\?([^?]+)\?=/', $header, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $charset = $match[1];
                $encoding = $match[2];
                $text = $match[3];
                
                if ($encoding === 'B') {
                    $decoded = base64_decode($text);
                } else {
                    $decoded = quoted_printable_decode(str_replace('_', ' ', $text));
                }
                
                $header = str_replace($match[0], $decoded, $header);
            }
        }
        return trim($header);
    }
    
    private static function parseEmailAddress($address) {
        $result = ['name' => '', 'email' => ''];
        
        // Format: "Name" <email@domain.com> or email@domain.com
        if (preg_match('/^(.+?)\s*<(.+?)>$/', $address, $matches)) {
            $result['name'] = trim(trim($matches[1], '"\''));
            $result['email'] = trim($matches[2]);
        } elseif (preg_match('/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/', $address, $matches)) {
            $result['email'] = $matches[1];
        }
        
        return $result;
    }
    
    private static function cleanBody($body) {
        // Remove email headers if present in body
        $body = preg_replace('/^(From|To|Subject|Date|Reply-To|CC|BCC):\s*.+$/mi', '', $body);
        
        // Remove quoted text (lines starting with >)
        $lines = explode("\n", $body);
        $cleaned = [];
        foreach ($lines as $line) {
            if (!preg_match('/^>\s*/', $line)) {
                $cleaned[] = $line;
            }
        }
        $body = implode("\n", $cleaned);
        
        // Remove common email signatures
        $body = preg_replace('/--\s*$.*/ms', '', $body);
        $body = preg_replace('/^Sent from.*$/mi', '', $body);
        
        return trim($body);
    }
}

