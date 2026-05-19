<?php

class SecurityTips {
    
    /**
     * Get security tips based on analysis results
     */
    public static function getTips($analysis) {
        $tips = [];
        $classification = $analysis['classification'] ?? 'Safe';
        $riskScore = $analysis['risk_score'] ?? 0;
        
        // General tips based on classification
        if ($classification === 'Phishing') {
            $tips[] = [
                'icon' => 'fa-exclamation-triangle',
                'color' => 'red',
                'title' => 'High Risk - Do Not Interact',
                'message' => 'This email appears to be a phishing attempt. Do not click any links, download attachments, or provide any personal information.'
            ];
            $tips[] = [
                'icon' => 'fa-trash',
                'color' => 'red',
                'title' => 'Delete Immediately',
                'message' => 'Delete this email immediately and do not reply. Mark it as spam to help filter similar emails in the future.'
            ];
            $tips[] = [
                'icon' => 'fa-shield-alt',
                'color' => 'orange',
                'title' => 'Report the Threat',
                'message' => 'Report this phishing attempt to your email provider and consider reporting to cybersecurity authorities if it involves a known organization.'
            ];
            $tips[] = [
                'icon' => 'fa-key',
                'color' => 'blue',
                'title' => 'Check Your Accounts',
                'message' => 'If you clicked any links or provided information, immediately change passwords for any affected accounts and enable two-factor authentication.'
            ];
        } elseif ($classification === 'Suspicious') {
            $tips[] = [
                'icon' => 'fa-eye',
                'color' => 'yellow',
                'title' => 'Exercise Caution',
                'message' => 'This email shows suspicious characteristics. Verify the sender through official channels before taking any action.'
            ];
            $tips[] = [
                'icon' => 'fa-link',
                'color' => 'orange',
                'title' => 'Avoid Clicking Links',
                'message' => 'Do not click links directly. Instead, navigate to the website manually using a trusted bookmark or by typing the URL.'
            ];
            $tips[] = [
                'icon' => 'fa-phone',
                'color' => 'blue',
                'title' => 'Verify with the Source',
                'message' => 'Contact the organization directly using official contact information from their website to verify the email\'s legitimacy.'
            ];
        } else {
            $tips[] = [
                'icon' => 'fa-check-circle',
                'color' => 'green',
                'title' => 'Email Appears Safe',
                'message' => 'This email shows no obvious signs of phishing or spam. However, always remain cautious with unsolicited emails.'
            ];
            $tips[] = [
                'icon' => 'fa-shield-alt',
                'color' => 'blue',
                'title' => 'General Security Best Practices',
                'message' => 'Always verify sender identity, check URLs before clicking, and never share sensitive information via email.'
            ];
        }
        
        // Add tips based on detected threats
        if (!empty($analysis['suspicious_urls'])) {
            $tips[] = [
                'icon' => 'fa-link',
                'color' => 'red',
                'title' => 'Suspicious Links Detected',
                'message' => 'Suspicious URLs were found in this email. Never click on shortened links or URLs from unknown senders. Hover over links to see the actual destination.'
            ];
        }
        
        if (!empty($analysis['suspicious_keywords'])) {
            $urgentKeywords = ['urgent', 'immediately', 'act now', 'limited time'];
            $hasUrgency = false;
            foreach ($analysis['suspicious_keywords'] as $keyword) {
                foreach ($urgentKeywords as $urgent) {
                    if (stripos($keyword, $urgent) !== false) {
                        $hasUrgency = true;
                        break 2;
                    }
                }
            }
            
            if ($hasUrgency) {
                $tips[] = [
                    'icon' => 'fa-clock',
                    'color' => 'orange',
                    'title' => 'Urgency Warning',
                    'message' => 'This email uses urgency tactics, which is a common phishing technique. Legitimate organizations rarely require immediate action via email.'
                ];
            }
        }
        
        // Tips for free email providers
        if (isset($analysis['sender_analysis']['reason']) && 
            strpos($analysis['sender_analysis']['reason'], 'Free email provider') !== false) {
            $tips[] = [
                'icon' => 'fa-envelope',
                'color' => 'blue',
                'title' => 'Free Email Provider',
                'message' => 'The sender uses a free email service. While not necessarily malicious, be extra cautious as these are commonly used in phishing attempts.'
            ];
        }
        
        // General security tips (always include at least one)
        if (count($tips) < 3) {
            $tips[] = [
                'icon' => 'fa-lock',
                'color' => 'blue',
                'title' => 'Protect Your Information',
                'message' => 'Never share passwords, credit card numbers, or personal identification numbers via email, even if the request appears legitimate.'
            ];
            $tips[] = [
                'icon' => 'fa-user-shield',
                'color' => 'green',
                'title' => 'Enable Security Features',
                'message' => 'Enable two-factor authentication on all important accounts and use strong, unique passwords for each service.'
            ];
        }
        
        return $tips;
    }
    
    /**
     * Get tip color classes for Tailwind CSS
     */
    public static function getColorClasses($color) {
        $colors = [
            'red' => [
                'bg' => 'bg-red-50',
                'border' => 'border-red-200',
                'icon' => 'text-red-600',
                'title' => 'text-red-800',
                'text' => 'text-red-700'
            ],
            'orange' => [
                'bg' => 'bg-orange-50',
                'border' => 'border-orange-200',
                'icon' => 'text-orange-600',
                'title' => 'text-orange-800',
                'text' => 'text-orange-700'
            ],
            'yellow' => [
                'bg' => 'bg-yellow-50',
                'border' => 'border-yellow-200',
                'icon' => 'text-yellow-600',
                'title' => 'text-yellow-800',
                'text' => 'text-yellow-700'
            ],
            'blue' => [
                'bg' => 'bg-blue-50',
                'border' => 'border-blue-200',
                'icon' => 'text-blue-600',
                'title' => 'text-blue-800',
                'text' => 'text-blue-700'
            ],
            'green' => [
                'bg' => 'bg-green-50',
                'border' => 'border-green-200',
                'icon' => 'text-green-600',
                'title' => 'text-green-800',
                'text' => 'text-green-700'
            ]
        ];
        
        return $colors[$color] ?? $colors['blue'];
    }
}

