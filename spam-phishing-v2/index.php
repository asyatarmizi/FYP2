<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Email Security Analyzer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass-effect { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .glass-card { background: rgba(255, 255, 255, 0.65); backdrop-filter: blur(10px); }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .shadow-glow { box-shadow: 0 10px 40px rgba(102, 126, 234, 0.25); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen text-gray-800">
    
    <div class="pt-6 px-4 sm:px-6 lg:px-8 sticky top-0 z-40">
        <nav class="glass-effect shadow-sm border border-white/60 rounded-2xl max-w-7xl mx-auto transition-all">
            <div class="px-6">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <div class="w-9 h-9 gradient-bg rounded-lg flex items-center justify-center shadow-md">
                            <i class="fas fa-shield-alt text-white text-sm"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-extrabold gradient-text tracking-tight">Email Security</h1>
                        </div>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="index.php" class="text-sm font-bold text-indigo-700 relative after:content-[''] after:absolute after:-bottom-5 after:left-0 after:w-full after:h-0.5 after:bg-indigo-600 after:rounded-t-md">Analyze</a>
                        <a href="history.php" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition">History</a>
                        <a href="manage_patterns.php" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition">Patterns</a>
                        <a href="statistics.php" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition">Statistics</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-10 animate-fade-in flex flex-col items-center">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-indigo-50 mb-5 relative">
                <div class="absolute inset-0 gradient-bg opacity-10 rounded-2xl"></div>
                <i class="fas fa-envelope-open-text text-indigo-600 text-2xl relative z-10"></i>
            </div>
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">
                Spam & Phishing Detection
            </h2>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto font-medium">
                Powered by AI to analyze and detect suspicious emails instantly. <br class="hidden md:block">Simply paste your email content below.
            </p>
        </div>

        <div class="glass-card rounded-3xl shadow-xl p-6 md:p-8 mb-8 animate-fade-in border border-white/80">
            <form id="emailForm" class="space-y-5">
                <div class="relative">
                    <label for="email_content" class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-file-alt text-indigo-400 mr-2"></i>
                        Email Content
                    </label>
                    <div class="relative group">
                        <textarea 
                            id="email_content" 
                            name="email_content" 
                            rows="14" 
                            required
                            class="w-full px-5 py-4 bg-white/60 border border-gray-200/80 rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition-all duration-300 resize-none text-gray-700 placeholder-gray-400 custom-scrollbar shadow-inner"
                            placeholder="Paste your email content here... Include headers, subject, sender, and body for the most accurate AI analysis."
                        ></textarea>
                        <div class="absolute bottom-4 right-4 flex items-center space-x-2 text-xs font-semibold text-indigo-400/80 bg-white/80 backdrop-blur-sm px-3 py-1.5 rounded-lg border border-indigo-50 transition-opacity opacity-70 group-hover:opacity-100">
                            <i class="fas fa-sparkles"></i>
                            <span>AI-Powered Extraction</span>
                        </div>
                    </div>
                </div>

                <button 
                    type="submit" 
                    id="analyzeBtn"
                    class="w-full gradient-bg text-white py-4 px-8 rounded-2xl font-bold text-lg hover:shadow-glow transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-3 focus:outline-none focus:ring-4 focus:ring-indigo-300/50"
                >
                    <i class="fas fa-shield-check text-xl"></i>
                    <span>Scan & Analyze Email</span>
                </button>
            </form>
        </div>

        <div id="resultsSection" class="hidden animate-fade-in">
            <div class="glass-card rounded-3xl shadow-xl p-6 md:p-8 border border-white/80">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center">
                        <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center mr-4 shadow-md">
                            <i class="fas fa-chart-pie text-white text-sm"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-900">Analysis Report</h3>
                    </div>
                    <div id="aiBadge" class="hidden mt-4 md:mt-0 px-3 py-1.5 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-xs font-bold flex items-center space-x-1.5">
                        <i class="fas fa-brain"></i>
                        <span>AI Engine Active</span>
                    </div>
                </div>
                
                <div id="classificationBadge" class="mb-10 text-center">
                    </div>

                <div class="mb-10 bg-white/50 rounded-2xl p-6 border border-gray-100/50">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide">Threat Level</h4>
                        <div class="flex items-baseline space-x-1">
                            <span id="riskScoreValue" class="text-3xl font-extrabold text-gray-900">0</span>
                            <span class="text-sm font-medium text-gray-400">/ 100</span>
                        </div>
                    </div>
                    <div class="relative pt-1">
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden shadow-inner">
                            <div id="riskScoreBar" style="width: 0%" class="h-full transition-all duration-1000 ease-out rounded-full relative">
                                <div class="absolute inset-0 bg-white/20"></div>
                            </div>
                        </div>
                        <div class="flex justify-between mt-3 text-xs font-bold text-gray-400">
                            <span>Safe (0-29)</span>
                            <span>Suspicious (30-59)</span>
                            <span>Phishing (60-100)</span>
                        </div>
                    </div>
                </div>

                <div id="aiSummarySection" class="hidden mb-8">
                    </div>

                <div id="keywordsSection" class="mb-8">
                    </div>

                <div id="urlsSection" class="mb-8">
                    </div>

                <div id="detailsSection" class="mb-8">
                    </div>

                <div id="tipsSection" class="mb-10">
                    </div>

                <button 
                    onclick="resetForm()" 
                    class="w-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 py-3.5 px-8 rounded-xl font-bold text-base transition-all duration-200 flex items-center justify-center space-x-2 focus:outline-none focus:ring-4 focus:ring-gray-100"
                >
                    <i class="fas fa-redo-alt text-sm"></i>
                    <span>Analyze Another Email</span>
                </button>
            </div>
        </div>
    </div>

    <div id="loadingOverlay" class="hidden fixed inset-0 bg-gray-900/40 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity">
        <div class="bg-white rounded-3xl p-8 flex flex-col items-center shadow-2xl animate-fade-in border border-gray-100 max-w-sm w-full mx-4">
            <div class="relative w-16 h-16 mb-6">
                <div class="absolute inset-0 border-4 border-indigo-50 rounded-full"></div>
                <div class="absolute inset-0 border-4 border-indigo-500 rounded-full border-t-transparent animate-spin"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-indigo-500 text-lg"></i>
                </div>
            </div>
            <p class="text-gray-800 font-bold text-lg mb-1">Scanning Email</p>
            <p class="text-gray-500 text-sm text-center">AI is analyzing headers, links, and content patterns...</p>
        </div>
    </div>

    <script>
        document.getElementById('emailForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const emailContent = document.getElementById('email_content').value.trim();
            
            if (!emailContent) {
                alert('Please paste email content to analyze');
                return;
            }

            const formData = {
                email_content: emailContent
            };

            // Show loading
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('analyzeBtn').disabled = true;

            try {
                const response = await fetch('api/analyze.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    displayResults(data.analysis);
                } else {
                    alert('Error: ' + (data.error || 'Analysis failed'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                document.getElementById('loadingOverlay').classList.add('hidden');
                document.getElementById('analyzeBtn').disabled = false;
            }
        });

        function displayResults(analysis) {
            const resultsSection = document.getElementById('resultsSection');
            resultsSection.classList.remove('hidden');

            // Show AI badge if AI-powered
            if (analysis.ai_powered) {
                document.getElementById('aiBadge').classList.remove('hidden');
            }

            // Classification badge
            const badgeConfig = {
                'Safe': {
                    bg: 'bg-emerald-50',
                    border: 'border-emerald-200',
                    icon: 'fa-shield-check text-emerald-500',
                    text: 'text-emerald-700'
                },
                'Suspicious': {
                    bg: 'bg-amber-50',
                    border: 'border-amber-200',
                    icon: 'fa-exclamation-triangle text-amber-500',
                    text: 'text-amber-700'
                },
                'Phishing': {
                    bg: 'bg-rose-50',
                    border: 'border-rose-200',
                    icon: 'fa-skull-crossbones text-rose-500',
                    text: 'text-rose-700'
                }
            };
            
            const config = badgeConfig[analysis.classification] || badgeConfig['Safe'];
            document.getElementById('classificationBadge').innerHTML = `
                <div class="inline-flex flex-col items-center justify-center p-6 ${config.bg} ${config.border} border rounded-3xl min-w-[240px]">
                    <i class="fas ${config.icon} text-4xl mb-3"></i>
                    <span class="text-2xl font-extrabold tracking-tight ${config.text}">${analysis.classification}</span>
                    <span class="text-xs font-semibold mt-1 opacity-70 ${config.text}">Final Verdict</span>
                </div>
            `;

            // Risk score
            const riskScore = analysis.risk_score;
            document.getElementById('riskScoreValue').textContent = riskScore;
            const riskBar = document.getElementById('riskScoreBar');
            
            let barGradient = 'bg-emerald-400';
            let valueColor = 'text-emerald-600';
            if (riskScore >= 60) {
                barGradient = 'bg-rose-500';
                valueColor = 'text-rose-600';
            } else if (riskScore >= 30) {
                barGradient = 'bg-amber-400';
                valueColor = 'text-amber-500';
            }
            
            document.getElementById('riskScoreValue').className = `text-4xl font-extrabold ${valueColor}`;
            riskBar.className = `h-full transition-all duration-1000 ease-out rounded-full relative ${barGradient}`;
            setTimeout(() => {
                riskBar.style.width = riskScore + '%';
            }, 100);

            // AI Summary
            if (analysis.ai_summary) {
                document.getElementById('aiSummarySection').classList.remove('hidden');
                document.getElementById('aiSummarySection').innerHTML = `
                    <div class="bg-indigo-50/50 border border-indigo-100 rounded-2xl p-5">
                        <h4 class="text-sm font-bold text-indigo-800 mb-2 flex items-center uppercase tracking-wide">
                            <i class="fas fa-robot text-indigo-500 mr-2 text-xs"></i>
                            AI Insight
                        </h4>
                        <p class="text-gray-700 text-sm leading-relaxed">${analysis.ai_summary}</p>
                        ${analysis.confidence ? `<p class="text-xs font-medium text-indigo-400 mt-3 flex items-center"><i class="fas fa-check-circle mr-1.5"></i>Confidence Score: ${analysis.confidence}%</p>` : ''}
                    </div>
                `;
            } else {
                document.getElementById('aiSummarySection').classList.add('hidden');
            }

            // Keywords
            if (analysis.suspicious_keywords && analysis.suspicious_keywords.length > 0) {
                document.getElementById('keywordsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center">
                        <i class="fas fa-tag text-rose-400 mr-2"></i>
                        Flagged Keywords
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        ${analysis.suspicious_keywords.map(kw => `
                            <span class="bg-white border border-rose-100 text-rose-600 px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm">
                                ${kw}
                            </span>
                        `).join('')}
                    </div>
                `;
            } else {
                document.getElementById('keywordsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center">
                        <i class="fas fa-tag text-emerald-400 mr-2"></i>
                        Flagged Keywords
                    </h4>
                    <p class="text-sm text-gray-500 bg-gray-50 rounded-xl p-3 border border-gray-100">No suspicious keywords detected.</p>
                `;
            }

            // URLs
            if (analysis.suspicious_urls && analysis.suspicious_urls.length > 0) {
                document.getElementById('urlsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center mt-6">
                        <i class="fas fa-link text-amber-400 mr-2"></i>
                        Suspicious Links
                    </h4>
                    <div class="space-y-2">
                        ${analysis.suspicious_urls.map(urlData => `
                            <div class="bg-white border border-amber-100 rounded-xl p-4 shadow-sm flex items-start">
                                <i class="fas fa-exclamation-circle text-amber-400 mt-0.5 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-800 break-all font-mono mb-1 bg-gray-50 px-2 py-1 rounded inline-block">${urlData.url}</p>
                                    <p class="text-xs text-amber-600 font-medium">${urlData.reason}</p>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                `;
            } else {
                document.getElementById('urlsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center mt-6">
                        <i class="fas fa-link text-emerald-400 mr-2"></i>
                        Suspicious Links
                    </h4>
                    <p class="text-sm text-gray-500 bg-gray-50 rounded-xl p-3 border border-gray-100">All links appear safe or no links found.</p>
                `;
            }

            // Details
            if (analysis.details && analysis.details.length > 0) {
                document.getElementById('detailsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center mt-6">
                        <i class="fas fa-list-ul text-indigo-400 mr-2"></i>
                        Technical Analysis
                    </h4>
                    <ul class="space-y-2 bg-gray-50/50 rounded-xl p-4 border border-gray-100">
                        ${analysis.details.map(detail => `
                            <li class="flex items-start text-sm text-gray-600">
                                <i class="fas fa-check text-indigo-300 mt-1 mr-2 text-xs"></i>
                                <span>${detail}</span>
                            </li>
                        `).join('')}
                    </ul>
                `;
            } else {
                document.getElementById('detailsSection').innerHTML = '';
            }

            // Security Tips
            if (analysis.tips && analysis.tips.length > 0) {
                const colorClasses = {
                    'red': { bg: 'bg-rose-50/50', border: 'border-rose-100', icon: 'text-rose-500', title: 'text-rose-800', text: 'text-rose-600' },
                    'orange': { bg: 'bg-orange-50/50', border: 'border-orange-100', icon: 'text-orange-500', title: 'text-orange-800', text: 'text-orange-600' },
                    'yellow': { bg: 'bg-amber-50/50', border: 'border-amber-100', icon: 'text-amber-500', title: 'text-amber-800', text: 'text-amber-600' },
                    'blue': { bg: 'bg-blue-50/50', border: 'border-blue-100', icon: 'text-blue-500', title: 'text-blue-800', text: 'text-blue-600' },
                    'green': { bg: 'bg-emerald-50/50', border: 'border-emerald-100', icon: 'text-emerald-500', title: 'text-emerald-800', text: 'text-emerald-600' }
                };

                document.getElementById('tipsSection').innerHTML = `
                    <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wide mb-3 flex items-center mt-8 pt-6 border-t border-gray-100">
                        <i class="fas fa-shield-alt text-gray-400 mr-2"></i>
                        Recommended Actions
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        ${analysis.tips.map(tip => {
                            const colors = colorClasses[tip.color] || colorClasses['blue'];
                            return `
                                <div class="${colors.bg} ${colors.border} border rounded-xl p-4 flex items-start space-x-3">
                                    <i class="fas ${tip.icon} ${colors.icon} mt-0.5"></i>
                                    <div>
                                        <h5 class="${colors.title} font-bold text-sm mb-1">${tip.title}</h5>
                                        <p class="${colors.text} text-xs leading-relaxed">${tip.message}</p>
                                    </div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            } else {
                document.getElementById('tipsSection').innerHTML = '';
            }

            // Scroll to results gently
            setTimeout(() => {
                resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }

        function resetForm() {
            document.getElementById('emailForm').reset();
            document.getElementById('resultsSection').classList.add('hidden');
            document.getElementById('aiBadge').classList.add('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>