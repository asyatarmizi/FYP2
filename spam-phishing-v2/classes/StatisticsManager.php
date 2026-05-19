<?php
require_once __DIR__ . '/../config/database.php';

class StatisticsManager {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    /**
     * Update statistics for a given date
     */
    public function updateStats($analysis) {
        $date = date('Y-m-d');
        $classification = $analysis['classification'];
        $riskScore = $analysis['risk_score'];
        $aiPowered = isset($analysis['ai_powered']) && $analysis['ai_powered'] ? 1 : 0;
        
        // Check if stats exist for today
        $stmt = $this->conn->prepare("SELECT * FROM analysis_stats WHERE date = ?");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $existing = $result->fetch_assoc();
        
        if ($existing) {
            // Update existing stats
            $totalAnalyses = $existing['total_analyses'] + 1;
            $safeCount = $existing['safe_count'] + ($classification === 'Safe' ? 1 : 0);
            $suspiciousCount = $existing['suspicious_count'] + ($classification === 'Suspicious' ? 1 : 0);
            $phishingCount = $existing['phishing_count'] + ($classification === 'Phishing' ? 1 : 0);
            $aiPoweredCount = $existing['ai_powered_count'] + $aiPowered;
            
            // Calculate new average risk score
            $currentTotal = $existing['total_analyses'];
            $currentAvg = $existing['avg_risk_score'];
            $newAvg = (($currentAvg * $currentTotal) + $riskScore) / $totalAnalyses;
            
            $stmt = $this->conn->prepare("UPDATE analysis_stats SET 
                total_analyses = ?, 
                safe_count = ?, 
                suspicious_count = ?, 
                phishing_count = ?, 
                ai_powered_count = ?, 
                avg_risk_score = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE date = ?");
            
            $stmt->bind_param("iiiiids", 
                $totalAnalyses,
                $safeCount,
                $suspiciousCount,
                $phishingCount,
                $aiPoweredCount,
                $newAvg,
                $date
            );
            
            $stmt->execute();
        } else {
            // Insert new stats
            $safeCount = $classification === 'Safe' ? 1 : 0;
            $suspiciousCount = $classification === 'Suspicious' ? 1 : 0;
            $phishingCount = $classification === 'Phishing' ? 1 : 0;
            
            $stmt = $this->conn->prepare("INSERT INTO analysis_stats 
                (date, total_analyses, safe_count, suspicious_count, phishing_count, ai_powered_count, avg_risk_score) 
                VALUES (?, 1, ?, ?, ?, ?, ?)");
            
            $stmt->bind_param("siiiid", 
                $date,
                $safeCount,
                $suspiciousCount,
                $phishingCount,
                $aiPowered,
                $riskScore
            );
            
            $stmt->execute();
        }
    }
    
    /**
     * Get statistics for a date range
     */
    public function getStats($startDate = null, $endDate = null, $limit = 30) {
        if ($startDate && $endDate) {
            // If both dates are provided, use them as-is
            $stmt = $this->conn->prepare("SELECT * FROM analysis_stats 
                WHERE date BETWEEN ? AND ? 
                ORDER BY date DESC");
            $stmt->bind_param("ss", $startDate, $endDate);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $stats = [];
            while ($row = $result->fetch_assoc()) {
                $stats[] = $row;
            }
            
            return $stats;
        }
        
        // Get the latest date with data first
        $latestStmt = $this->conn->prepare("SELECT MAX(date) as latest_date FROM analysis_stats");
        $latestStmt->execute();
        $latestResult = $latestStmt->get_result();
        $latestRow = $latestResult->fetch_assoc();
        
        if (!$latestRow || !$latestRow['latest_date']) {
            // No data found, return empty array
            return [];
        }
        
        $latestDate = $latestRow['latest_date'];
        
        // Get the last N records (limit) starting from the latest date
        $stmt = $this->conn->prepare("SELECT * FROM analysis_stats 
            WHERE date <= ?
            ORDER BY date DESC 
            LIMIT ?");
        $stmt->bind_param("si", $latestDate, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        
        return $stats;
    }
    
    /**
     * Get overall/total statistics
     */
    public function getOverallStats() {
        $stmt = $this->conn->query("SELECT 
            COALESCE(SUM(total_analyses), 0) as total_analyses,
            COALESCE(SUM(safe_count), 0) as total_safe,
            COALESCE(SUM(suspicious_count), 0) as total_suspicious,
            COALESCE(SUM(phishing_count), 0) as total_phishing,
            COALESCE(SUM(ai_powered_count), 0) as total_ai_powered,
            COALESCE(AVG(avg_risk_score), 0) as overall_avg_risk_score,
            COUNT(*) as days_tracked
            FROM analysis_stats");
        
        $result = $stmt->fetch_assoc();
        
        // Ensure all values are set
        if (!$result) {
            return [
                'total_analyses' => 0,
                'total_safe' => 0,
                'total_suspicious' => 0,
                'total_phishing' => 0,
                'total_ai_powered' => 0,
                'overall_avg_risk_score' => 0,
                'days_tracked' => 0
            ];
        }
        
        return $result;
    }
    
    /**
     * Get statistics summary for dashboard
     */
    public function getDashboardStats() {
        $overall = $this->getOverallStats();
        $recent = $this->getStats(null, null, 7); // Last 7 days
        
        return [
            'overall' => $overall,
            'recent' => $recent,
            'today' => $this->getTodayStats()
        ];
    }
    
    /**
     * Get latest/last date statistics (used for "Today" cards)
     */
    public function getTodayStats() {
        // Get the latest date with data
        $latestStmt = $this->conn->prepare("SELECT MAX(date) as latest_date FROM analysis_stats");
        $latestStmt->execute();
        $latestResult = $latestStmt->get_result();
        $latestRow = $latestResult->fetch_assoc();
        
        if (!$latestRow || !$latestRow['latest_date']) {
            // No data found
            return [
                'date' => date('Y-m-d'),
                'total_analyses' => 0,
                'safe_count' => 0,
                'suspicious_count' => 0,
                'phishing_count' => 0,
                'ai_powered_count' => 0,
                'avg_risk_score' => 0
            ];
        }
        
        $latestDate = $latestRow['latest_date'];
        
        // Get statistics for the latest date
        $stmt = $this->conn->prepare("SELECT * FROM analysis_stats WHERE date = ?");
        $stmt->bind_param("s", $latestDate);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $today = $result->fetch_assoc();
        
        if (!$today) {
            return [
                'date' => $latestDate,
                'total_analyses' => 0,
                'safe_count' => 0,
                'suspicious_count' => 0,
                'phishing_count' => 0,
                'ai_powered_count' => 0,
                'avg_risk_score' => 0
            ];
        }
        
        return $today;
    }
    
    /**
     * Rebuild statistics from all analyses (sync function)
     * This recalculates stats from the actual analyses table
     */
    public function rebuildStats() {
        // Get all analyses grouped by date
        $query = "SELECT 
            DATE(created_at) as analysis_date,
            COUNT(*) as total_analyses,
            SUM(CASE WHEN classification = 'Safe' THEN 1 ELSE 0 END) as safe_count,
            SUM(CASE WHEN classification = 'Suspicious' THEN 1 ELSE 0 END) as suspicious_count,
            SUM(CASE WHEN classification = 'Phishing' THEN 1 ELSE 0 END) as phishing_count,
            SUM(CASE WHEN ai_powered = 1 THEN 1 ELSE 0 END) as ai_powered_count,
            AVG(risk_score) as avg_risk_score
            FROM analyses
            GROUP BY DATE(created_at)
            ORDER BY analysis_date DESC";
        
        $result = $this->conn->query($query);
        
        if (!$result) {
            return false;
        }
        
        // Delete existing stats
        $this->conn->query("DELETE FROM analysis_stats");
        
        // Insert recalculated stats
        $stmt = $this->conn->prepare("INSERT INTO analysis_stats 
            (date, total_analyses, safe_count, suspicious_count, phishing_count, ai_powered_count, avg_risk_score) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $count = 0;
        while ($row = $result->fetch_assoc()) {
            $stmt->bind_param("siiiidd",
                $row['analysis_date'],
                $row['total_analyses'],
                $row['safe_count'],
                $row['suspicious_count'],
                $row['phishing_count'],
                $row['ai_powered_count'],
                $row['avg_risk_score']
            );
            $stmt->execute();
            $count++;
        }
        
        return $count;
    }
}

