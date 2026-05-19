<?php
session_start();
require_once __DIR__ . '/classes/StatisticsManager.php';

try {
    $statsManager = new StatisticsManager();
    
    // Rebuild stats from actual analyses table to ensure accuracy
    // This syncs statistics with the actual analysis history
    if (isset($_GET['rebuild']) && $_GET['rebuild'] === '1') {
        $statsManager->rebuildStats();
        header('Location: statistics.php');
        exit;
    }
    
    $dashboardStats = $statsManager->getDashboardStats();
    $overall = $dashboardStats['overall'] ?? [
        'total_analyses' => 0,
        'total_safe' => 0,
        'total_suspicious' => 0,
        'total_phishing' => 0,
        'total_ai_powered' => 0,
        'overall_avg_risk_score' => 0,
        'days_tracked' => 0
    ];
    $today = $dashboardStats['today'] ?? [
        'total_analyses' => 0,
        'safe_count' => 0,
        'suspicious_count' => 0,
        'phishing_count' => 0,
        'ai_powered_count' => 0,
        'avg_risk_score' => 0
    ];
    $recent = $dashboardStats['recent'] ?? [];
} catch (Exception $e) {
    // Handle errors gracefully
    $overall = [
        'total_analyses' => 0,
        'total_safe' => 0,
        'total_suspicious' => 0,
        'total_phishing' => 0,
        'total_ai_powered' => 0,
        'overall_avg_risk_score' => 0,
        'days_tracked' => 0
    ];
    $today = [
        'total_analyses' => 0,
        'safe_count' => 0,
        'suspicious_count' => 0,
        'phishing_count' => 0,
        'ai_powered_count' => 0,
        'avg_risk_score' => 0
    ];
    $recent = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - Email Security Analyzer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .animate-fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .shadow-glow { box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3); }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">
    <!-- Navigation -->
    <nav class="glass-effect shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center shadow-glow">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Email Security</h1>
                        <p class="text-xs text-gray-500">AI-Powered Detection</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="index.php" class="text-gray-600 hover:text-gray-800 font-medium transition">Analyze</a>
                    <a href="history.php" class="text-gray-600 hover:text-gray-800 font-medium transition">History</a>
                    <a href="manage_patterns.php" class="text-gray-600 hover:text-gray-800 font-medium transition">Patterns</a>
                    <a href="statistics.php" class="text-indigo-600 hover:text-indigo-800 font-semibold border-b-2 border-indigo-600 pb-1 transition">Statistics</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="glass-effect rounded-3xl shadow-2xl p-8 border border-white/50 animate-fade-in">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center shadow-glow">
                        <i class="fas fa-chart-bar text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">Analysis Statistics</h2>
                        <p class="text-gray-500 text-sm mt-1">Overview of email analysis performance and trends</p>
                    </div>
                </div>
                <a href="?rebuild=1" 
                   class="px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-xl font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105 flex items-center space-x-2"
                   title="Refresh statistics from analysis history">
                    <i class="fas fa-sync-alt"></i>
                    <span>Refresh</span>
                </a>
            </div>

            <!-- Today's Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-6 border-2 border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-envelope-open text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-blue-700">Latest</span>
                    </div>
                    <h3 class="text-3xl font-bold text-blue-900 mb-1"><?php echo isset($today['total_analyses']) ? (int)$today['total_analyses'] : 0; ?></h3>
                    <p class="text-sm text-blue-700">Total Analyses</p>
                </div>

                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6 border-2 border-green-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-green-700">Safe</span>
                    </div>
                    <h3 class="text-3xl font-bold text-green-900 mb-1"><?php echo isset($today['safe_count']) ? (int)$today['safe_count'] : 0; ?></h3>
                    <p class="text-sm text-green-700">Safe Emails</p>
                </div>

                <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-2xl p-6 border-2 border-yellow-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-yellow-700">Suspicious</span>
                    </div>
                    <h3 class="text-3xl font-bold text-yellow-900 mb-1"><?php echo isset($today['suspicious_count']) ? (int)$today['suspicious_count'] : 0; ?></h3>
                    <p class="text-sm text-yellow-700">Suspicious Emails</p>
                </div>

                <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-2xl p-6 border-2 border-red-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-circle text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-red-700">Phishing</span>
                    </div>
                    <h3 class="text-3xl font-bold text-red-900 mb-1"><?php echo isset($today['phishing_count']) ? (int)$today['phishing_count'] : 0; ?></h3>
                    <p class="text-sm text-red-700">Phishing Emails</p>
                </div>
            </div>

            <!-- Overall Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="glass-effect rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                        <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                        Overall Statistics
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Analyses</span>
                            <span class="text-2xl font-bold text-gray-800"><?php echo number_format($overall['total_analyses'] ?? 0); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Days Tracked</span>
                            <span class="text-2xl font-bold text-gray-800"><?php echo $overall['days_tracked'] ?? 0; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Avg Risk Score</span>
                            <span class="text-2xl font-bold text-gray-800"><?php echo number_format($overall['overall_avg_risk_score'] ?? 0, 1); ?></span>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                        <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                        Classification Breakdown
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Safe</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold text-green-600"><?php echo number_format($overall['total_safe'] ?? 0); ?></span>
                                <span class="text-sm text-gray-500">
                                    (<?php echo $overall['total_analyses'] > 0 ? number_format(($overall['total_safe'] / $overall['total_analyses']) * 100, 1) : 0; ?>%)
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Suspicious</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold text-yellow-600"><?php echo number_format($overall['total_suspicious'] ?? 0); ?></span>
                                <span class="text-sm text-gray-500">
                                    (<?php echo $overall['total_analyses'] > 0 ? number_format(($overall['total_suspicious'] / $overall['total_analyses']) * 100, 1) : 0; ?>%)
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Phishing</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold text-red-600"><?php echo number_format($overall['total_phishing'] ?? 0); ?></span>
                                <span class="text-sm text-gray-500">
                                    (<?php echo $overall['total_analyses'] > 0 ? number_format(($overall['total_phishing'] / $overall['total_analyses']) * 100, 1) : 0; ?>%)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                        <i class="fas fa-brain text-purple-600 mr-2"></i>
                        AI Usage
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">AI-Powered</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold text-purple-600"><?php echo number_format($overall['total_ai_powered'] ?? 0); ?></span>
                                <span class="text-sm text-gray-500">
                                    (<?php echo $overall['total_analyses'] > 0 ? number_format(($overall['total_ai_powered'] / $overall['total_analyses']) * 100, 1) : 0; ?>%)
                                </span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Rule-Based</span>
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold text-gray-600">
                                    <?php echo number_format(($overall['total_analyses'] ?? 0) - ($overall['total_ai_powered'] ?? 0)); ?>
                                </span>
                                <span class="text-sm text-gray-500">
                                    (<?php echo $overall['total_analyses'] > 0 ? number_format((($overall['total_analyses'] - $overall['total_ai_powered']) / $overall['total_analyses']) * 100, 1) : 0; ?>%)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="glass-effect rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                        <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                        Classification Distribution
                    </h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="classificationChart"></canvas>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                        <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                        Daily Analysis Trend (Last 7 Days)
                    </h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Days Table -->
            <div class="glass-effect rounded-2xl border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 flex items-center">
                        <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                        Recent Statistics (Last 7 Days)
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Safe</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Suspicious</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Phishing</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Avg Risk Score</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">AI-Powered</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($recent)): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        No statistics available yet. Start analyzing emails to see statistics.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent as $stat): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo date('M d, Y', strtotime($stat['date'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="font-semibold"><?php echo $stat['total_analyses']; ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-semibold">
                                            <?php echo $stat['safe_count']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 font-semibold">
                                            <?php echo $stat['suspicious_count']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-semibold">
                                            <?php echo $stat['phishing_count']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="font-semibold"><?php echo number_format($stat['avg_risk_score'], 1); ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-purple-600 font-semibold">
                                            <?php echo $stat['ai_powered_count']; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Classification Pie Chart
        const classificationCtx = document.getElementById('classificationChart');
        if (classificationCtx) {
            new Chart(classificationCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Safe', 'Suspicious', 'Phishing'],
                    datasets: [{
                        data: [
                            <?php echo (int)($overall['total_safe'] ?? 0); ?>,
                            <?php echo (int)($overall['total_suspicious'] ?? 0); ?>,
                            <?php echo (int)($overall['total_phishing'] ?? 0); ?>
                        ],
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(234, 179, 8, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: [
                            'rgb(34, 197, 94)',
                            'rgb(234, 179, 8)',
                            'rgb(239, 68, 68)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Trend Line Chart
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            const recentData = <?php echo json_encode(array_reverse($recent)); ?>;
            
            // Handle empty data - create dummy data for last 7 days if no data exists
            let chartData = [];
            if (recentData.length === 0) {
                for (let i = 6; i >= 0; i--) {
                    const date = new Date();
                    date.setDate(date.getDate() - i);
                    chartData.push({
                        date: date.toISOString().split('T')[0],
                        safe_count: 0,
                        suspicious_count: 0,
                        phishing_count: 0
                    });
                }
            } else {
                chartData = recentData;
            }
            
            new Chart(trendCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: chartData.map(stat => {
                        const date = new Date(stat.date);
                        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    }),
                    datasets: [
                        {
                            label: 'Safe',
                            data: chartData.map(stat => parseInt(stat.safe_count) || 0),
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Suspicious',
                            data: chartData.map(stat => parseInt(stat.suspicious_count) || 0),
                            borderColor: 'rgb(234, 179, 8)',
                            backgroundColor: 'rgba(234, 179, 8, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Phishing',
                            data: chartData.map(stat => parseInt(stat.phishing_count) || 0),
                            borderColor: 'rgb(239, 68, 68)',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>

