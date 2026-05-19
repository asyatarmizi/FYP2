<?php
require_once __DIR__ . '/classes/EmailAnalyzer.php';

$analyzer = new EmailAnalyzer();
$history = $analyzer->getAnalysisHistory(100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis History - Email Security Analyzer</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <a href="history.php" class="text-indigo-600 hover:text-indigo-800 font-semibold border-b-2 border-indigo-600 pb-1 transition">History</a>
                    <a href="manage_patterns.php" class="text-gray-600 hover:text-gray-800 font-medium transition">Patterns</a>
                    <a href="statistics.php" class="text-gray-600 hover:text-gray-800 font-medium transition">Statistics</a>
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
                        <i class="fas fa-history text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">Analysis History</h2>
                        <p class="text-gray-500 text-sm mt-1">View all your past email analyses</p>
                    </div>
                </div>
                <div class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-xl font-semibold">
                    <?php echo count($history); ?> Total
                </div>
            </div>

            <?php if (empty($history)): ?>
                <div class="text-center py-16">
                    <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6 shadow-glow">
                        <i class="fas fa-inbox text-white text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">No Analysis History</h3>
                    <p class="text-gray-600 mb-6">You haven't analyzed any emails yet.</p>
                    <a href="index.php" class="inline-flex items-center space-x-2 gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-glow transform hover:scale-105 transition-all duration-200">
                        <i class="fas fa-envelope"></i>
                        <span>Analyze Your First Email</span>
                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto rounded-2xl border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-indigo-50 to-purple-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Risk Score</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Classification</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($history as $analysis): 
                                $keywords = json_decode($analysis['suspicious_keywords'], true) ?? [];
                                $urls = json_decode($analysis['suspicious_urls'], true) ?? [];
                                $details = json_decode($analysis['analysis_details'], true) ?? [];
                                
                                $badgeConfig = [
                                    'Safe' => [
                                        'bg' => 'bg-gradient-to-r from-green-400 to-emerald-500',
                                        'text' => 'text-white'
                                    ],
                                    'Suspicious' => [
                                        'bg' => 'bg-gradient-to-r from-yellow-400 to-orange-500',
                                        'text' => 'text-white'
                                    ],
                                    'Phishing' => [
                                        'bg' => 'bg-gradient-to-r from-red-500 to-pink-600',
                                        'text' => 'text-white'
                                    ]
                                ];
                                
                                $barGradient = 'bg-gradient-to-r from-green-400 to-green-500';
                                if ($analysis['risk_score'] >= 60) {
                                    $barGradient = 'bg-gradient-to-r from-red-500 to-pink-600';
                                } else if ($analysis['risk_score'] >= 30) {
                                    $barGradient = 'bg-gradient-to-r from-yellow-400 to-orange-500';
                                }
                                
                                $config = $badgeConfig[$analysis['classification']] ?? $badgeConfig['Safe'];
                            ?>
                                <tr class="hover:bg-indigo-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-bold text-gray-700">#<?php echo $analysis['id']; ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <span class="text-lg font-bold text-gray-800 w-12"><?php echo $analysis['risk_score']; ?></span>
                                            <div class="w-20 h-2 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                                                <div class="h-full <?php echo $barGradient; ?> transition-all duration-300" style="width: <?php echo $analysis['risk_score']; ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold <?php echo $config['bg'] . ' ' . $config['text']; ?> shadow-sm">
                                            <?php echo $analysis['classification']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-clock text-gray-400"></i>
                                            <span><?php echo date('M d, Y', strtotime($analysis['created_at'])); ?></span>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            <?php echo date('H:i', strtotime($analysis['created_at'])); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button 
                                            onclick="showDetails(<?php echo htmlspecialchars(json_encode($analysis), ENT_QUOTES, 'UTF-8'); ?>)" 
                                            class="inline-flex items-center space-x-2 px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-xl font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105"
                                        >
                                            <i class="fas fa-eye"></i>
                                            <span>View</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal for Details -->
    <div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="glass-effect rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto animate-fade-in border border-white/50">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-gray-800 flex items-center">
                        <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center mr-4 shadow-glow">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                        Analysis Details
                    </h3>
                    <button onclick="closeModal()" class="w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="modalContent" class="space-y-6">
                    <!-- Content will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function generateTips(analysis, keywords, urls) {
            const tips = [];
            const classification = analysis.classification || 'Safe';
            const riskScore = parseInt(analysis.risk_score) || 0;
            
            if (classification === 'Phishing') {
                tips.push({icon: 'fa-exclamation-triangle', color: 'red', title: 'High Risk - Do Not Interact', message: 'This email appears to be a phishing attempt. Do not click any links, download attachments, or provide any personal information.'});
                tips.push({icon: 'fa-trash', color: 'red', title: 'Delete Immediately', message: 'Delete this email immediately and do not reply. Mark it as spam to help filter similar emails in the future.'});
                tips.push({icon: 'fa-shield-alt', color: 'orange', title: 'Report the Threat', message: 'Report this phishing attempt to your email provider and consider reporting to cybersecurity authorities if it involves a known organization.'});
            } else if (classification === 'Suspicious') {
                tips.push({icon: 'fa-eye', color: 'yellow', title: 'Exercise Caution', message: 'This email shows suspicious characteristics. Verify the sender through official channels before taking any action.'});
                tips.push({icon: 'fa-link', color: 'orange', title: 'Avoid Clicking Links', message: 'Do not click links directly. Instead, navigate to the website manually using a trusted bookmark or by typing the URL.'});
            } else {
                tips.push({icon: 'fa-check-circle', color: 'green', title: 'Email Appears Safe', message: 'This email shows no obvious signs of phishing or spam. However, always remain cautious with unsolicited emails.'});
            }
            
            if (keywords && keywords.length > 0) {
                const urgentKeywords = keywords.some(kw => ['urgent', 'immediately', 'act now'].some(u => kw.toLowerCase().includes(u)));
                if (urgentKeywords) {
                    tips.push({icon: 'fa-clock', color: 'orange', title: 'Urgency Warning', message: 'This email uses urgency tactics, which is a common phishing technique. Legitimate organizations rarely require immediate action via email.'});
                }
            }
            
            if (urls && urls.length > 0) {
                tips.push({icon: 'fa-link', color: 'red', title: 'Suspicious Links Detected', message: 'Suspicious URLs were found in this email. Never click on shortened links or URLs from unknown senders.'});
            }
            
            tips.push({icon: 'fa-shield-alt', color: 'blue', title: 'General Security Best Practices', message: 'Always verify sender identity, check URLs before clicking, and never share sensitive information via email.'});
            
            return tips;
        }
        
        function showDetails(analysis) {
            const keywords = JSON.parse(analysis.suspicious_keywords || '[]');
            const urls = JSON.parse(analysis.suspicious_urls || '[]');
            const details = JSON.parse(analysis.analysis_details || '[]');
            
            // Generate tips dynamically (since they're not stored in DB)
            const tips = generateTips(analysis, keywords, urls);
            
            const badgeConfig = {
                'Safe': {
                    bg: 'bg-gradient-to-r from-green-400 to-emerald-500',
                    border: 'border-green-300',
                    icon: 'fa-check-circle',
                    text: 'text-white'
                },
                'Suspicious': {
                    bg: 'bg-gradient-to-r from-yellow-400 to-orange-500',
                    border: 'border-yellow-300',
                    icon: 'fa-exclamation-triangle',
                    text: 'text-white'
                },
                'Phishing': {
                    bg: 'bg-gradient-to-r from-red-500 to-pink-600',
                    border: 'border-red-300',
                    icon: 'fa-exclamation-circle',
                    text: 'text-white'
                }
            };
            
            const config = badgeConfig[analysis.classification] || badgeConfig['Safe'];
            
            let barGradient = 'bg-gradient-to-r from-green-400 to-green-500';
            if (analysis.risk_score >= 60) {
                barGradient = 'bg-gradient-to-r from-red-500 to-pink-600';
            } else if (analysis.risk_score >= 30) {
                barGradient = 'bg-gradient-to-r from-yellow-400 to-orange-500';
            }
            
            document.getElementById('modalContent').innerHTML = `
                <div class="space-y-6">
                    <div class="text-center">
                        <div class="inline-block px-8 py-4 ${config.bg} ${config.border} border-2 rounded-2xl shadow-glow">
                            <div class="flex items-center space-x-3">
                                <i class="fas ${config.icon} text-3xl ${config.text}"></i>
                                <span class="text-3xl font-bold ${config.text}">${analysis.classification}</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                            Risk Score
                        </h4>
                        <div class="flex items-center space-x-4">
                            <span class="text-3xl font-extrabold text-gray-800">${analysis.risk_score}</span>
                            <div class="flex-1 h-4 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                                <div class="h-full ${barGradient} transition-all duration-300" style="width: ${analysis.risk_score}%"></div>
                            </div>
                        </div>
                    </div>
                    
                    ${keywords.length > 0 ? `
                    <div class="bg-red-50 rounded-2xl p-6 border-2 border-red-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-key text-red-500 mr-2"></i>
                            Suspicious Keywords Found
                        </h4>
                        <div class="flex flex-wrap gap-3">
                            ${keywords.map(kw => `<span class="bg-red-100 text-red-800 px-4 py-2 rounded-xl text-sm font-semibold border border-red-200 shadow-sm"><i class="fas fa-exclamation-circle mr-2"></i>${kw}</span>`).join('')}
                        </div>
                    </div>
                    ` : `
                    <div class="bg-green-50 rounded-2xl p-6 border-2 border-green-200 text-center">
                        <i class="fas fa-check-circle text-green-500 text-3xl mb-3"></i>
                        <h4 class="text-lg font-bold text-gray-700 mb-2">No Suspicious Keywords</h4>
                        <p class="text-gray-600 text-sm">No suspicious keywords were detected in this email.</p>
                    </div>
                    `}
                    
                    ${urls.length > 0 ? `
                    <div class="bg-yellow-50 rounded-2xl p-6 border-2 border-yellow-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-link text-yellow-500 mr-2"></i>
                            Suspicious URLs Found
                        </h4>
                        <div class="space-y-3">
                            ${urls.map(url => `
                                <div class="bg-white border-2 border-yellow-200 rounded-xl p-4 hover:shadow-md transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-800 break-all font-mono mb-2">${url.url}</p>
                                            <p class="text-xs text-yellow-700 font-medium flex items-center">
                                                <i class="fas fa-info-circle mr-2"></i>${url.reason}
                                            </p>
                                        </div>
                                        <i class="fas fa-exclamation-triangle text-yellow-500 text-xl ml-4"></i>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : `
                    <div class="bg-green-50 rounded-2xl p-6 border-2 border-green-200 text-center">
                        <i class="fas fa-check-circle text-green-500 text-3xl mb-3"></i>
                        <h4 class="text-lg font-bold text-gray-700 mb-2">No Suspicious URLs</h4>
                        <p class="text-gray-600 text-sm">No suspicious URLs were detected in this email.</p>
                    </div>
                    `}
                    
                    ${details.length > 0 ? `
                    <div class="bg-indigo-50 rounded-2xl p-6 border-2 border-indigo-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-list-ul text-indigo-600 mr-2"></i>
                            Detailed Analysis
                        </h4>
                        <div class="space-y-3">
                            ${details.map(d => `
                                <div class="flex items-start bg-white p-4 rounded-xl border border-gray-200 hover:shadow-sm transition">
                                    <i class="fas fa-chevron-right text-indigo-500 mr-3 mt-1"></i>
                                    <span class="flex-1 text-gray-700">${d}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}
                    
                    ${tips.length > 0 ? `
                    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl p-6 border-2 border-yellow-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>
                            Security Tips & Recommendations
                        </h4>
                        <div class="grid grid-cols-1 gap-3">
                            ${tips.map(tip => {
                                const colorClasses = {
                                    'red': { bg: 'bg-red-50', border: 'border-red-200', icon: 'text-red-600', title: 'text-red-800', text: 'text-red-700' },
                                    'orange': { bg: 'bg-orange-50', border: 'border-orange-200', icon: 'text-orange-600', title: 'text-orange-800', text: 'text-orange-700' },
                                    'yellow': { bg: 'bg-yellow-50', border: 'border-yellow-200', icon: 'text-yellow-600', title: 'text-yellow-800', text: 'text-yellow-700' },
                                    'blue': { bg: 'bg-blue-50', border: 'border-blue-200', icon: 'text-blue-600', title: 'text-blue-800', text: 'text-blue-700' },
                                    'green': { bg: 'bg-green-50', border: 'border-green-200', icon: 'text-green-600', title: 'text-green-800', text: 'text-green-700' }
                                };
                                const colors = colorClasses[tip.color] || colorClasses['blue'];
                                return `
                                    <div class="${colors.bg} ${colors.border} border-2 rounded-xl p-4">
                                        <div class="flex items-start space-x-3">
                                            <i class="fas ${tip.icon} ${colors.icon} mt-1"></i>
                                            <div class="flex-1">
                                                <h5 class="${colors.title} font-bold mb-1">${tip.title}</h5>
                                                <p class="${colors.text} text-sm">${tip.message}</p>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </div>
                    ` : ''}
                    
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-file-alt text-indigo-600 mr-2"></i>
                            Email Content
                        </h4>
                        <div class="bg-white border-2 border-gray-200 rounded-xl p-4 max-h-60 overflow-y-auto">
                            <pre class="text-sm text-gray-700 whitespace-pre-wrap font-mono">${analysis.email_content}</pre>
                        </div>
                    </div>
                    
                    <div class="text-center pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500 flex items-center justify-center space-x-2">
                            <i class="fas fa-clock"></i>
                            <span>Analyzed on: ${new Date(analysis.created_at).toLocaleString()}</span>
                        </p>
                    </div>
                </div>
            `;
            
            document.getElementById('detailModal').classList.remove('hidden');
        }
        
        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }
        
        // Close modal on outside click
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>

