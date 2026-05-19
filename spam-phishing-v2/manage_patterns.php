<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Suspicious Patterns - Email Security Analyzer</title>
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
                    <a href="history.php" class="text-gray-600 hover:text-gray-800 font-medium transition">History</a>
                    <a href="manage_patterns.php" class="text-indigo-600 hover:text-indigo-800 font-semibold border-b-2 border-indigo-600 pb-1 transition">Patterns</a>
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
                        <i class="fas fa-list-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">Manage Suspicious Patterns</h2>
                        <p class="text-gray-500 text-sm mt-1">Add, edit, or remove patterns used for email analysis</p>
                    </div>
                </div>
                <button 
                    onclick="showAddForm()" 
                    class="px-6 py-3 gradient-bg text-white rounded-xl font-semibold hover:shadow-glow transform hover:scale-105 transition-all duration-200 flex items-center space-x-2"
                >
                    <i class="fas fa-plus"></i>
                    <span>Add Pattern</span>
                </button>
            </div>

            <!-- Patterns Table -->
            <div id="patternsTable" class="overflow-x-auto rounded-2xl border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-indigo-50 to-purple-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Pattern</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Severity</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="patternsBody" class="bg-white divide-y divide-gray-200">
                        <!-- Will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-16">
                <div class="w-24 h-24 gradient-bg rounded-full flex items-center justify-center mx-auto mb-6 shadow-glow">
                    <i class="fas fa-list text-white text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">No Patterns Found</h3>
                <p class="text-gray-600 mb-6">Start by adding your first suspicious pattern.</p>
                <button 
                    onclick="showAddForm()" 
                    class="inline-flex items-center space-x-2 gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-glow transform hover:scale-105 transition-all duration-200"
                >
                    <i class="fas fa-plus"></i>
                    <span>Add Pattern</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="patternModal" class="hidden fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="glass-effect rounded-3xl shadow-2xl max-w-2xl w-full animate-fade-in border border-white/50">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                        <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center mr-4 shadow-glow">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <span id="modalTitle">Add Pattern</span>
                    </h3>
                    <button onclick="closeModal()" class="w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="patternForm" class="space-y-6">
                    <input type="hidden" id="patternId" name="id">
                    
                    <div>
                        <label for="pattern_type" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2"></i>Pattern Type *
                        </label>
                        <select id="pattern_type" name="pattern_type" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            <option value="keyword">Keyword</option>
                            <option value="url_domain">URL Domain</option>
                            <option value="sender_pattern">Sender Pattern</option>
                        </select>
                    </div>

                    <div>
                        <label for="pattern_value" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-key mr-2"></i>Pattern Value *
                        </label>
                        <input type="text" id="pattern_value" name="pattern_value" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                               placeholder="Enter pattern value (e.g., 'urgent action required')">
                    </div>

                    <div>
                        <label for="severity" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Severity *
                        </label>
                        <select id="severity" name="severity" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2"></i>Description (Optional)
                        </label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                  placeholder="Brief description of this pattern"></textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" checked
                               class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="is_active" class="ml-3 text-sm font-medium text-gray-700">
                            Active (Pattern will be used in analysis)
                        </label>
                    </div>

                    <div class="flex space-x-4 pt-4">
                        <button type="submit" 
                                class="flex-1 gradient-bg text-white py-3 px-6 rounded-xl font-semibold hover:shadow-glow transform hover:scale-105 transition-all duration-200">
                            <i class="fas fa-save mr-2"></i>
                            <span id="submitButtonText">Add Pattern</span>
                        </button>
                        <button type="button" onclick="closeModal()"
                                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 px-6 rounded-xl font-semibold transition-all duration-200">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let patterns = [];
        let editingId = null;

        // Load patterns on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadPatterns();
        });

        async function loadPatterns() {
            try {
                const response = await fetch('api/patterns.php');
                const data = await response.json();
                
                if (data.success) {
                    patterns = data.patterns;
                    renderPatterns();
                } else {
                    alert('Error loading patterns: ' + (data.error || 'Unknown error'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        function renderPatterns() {
            const tbody = document.getElementById('patternsBody');
            const emptyState = document.getElementById('emptyState');
            const table = document.getElementById('patternsTable');

            if (patterns.length === 0) {
                table.classList.add('hidden');
                emptyState.classList.remove('hidden');
                return;
            }

            table.classList.remove('hidden');
            emptyState.classList.add('hidden');

            tbody.innerHTML = patterns.map(pattern => {
                const severityColors = {
                    'low': 'bg-blue-100 text-blue-800',
                    'medium': 'bg-yellow-100 text-yellow-800',
                    'high': 'bg-red-100 text-red-800'
                };
                
                const statusColor = pattern.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
                const statusText = pattern.is_active ? 'Active' : 'Inactive';
                
                return `
                    <tr class="hover:bg-indigo-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-700">#${pattern.id}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">
                                ${pattern.pattern_type}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">${escapeHtml(pattern.pattern_value)}</div>
                            ${pattern.description ? `<div class="text-xs text-gray-500 mt-1">${escapeHtml(pattern.description)}</div>` : ''}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold ${severityColors[pattern.severity]}">
                                ${pattern.severity.charAt(0).toUpperCase() + pattern.severity.slice(1)}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${statusColor}">
                                ${statusText}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button onclick="editPattern(${pattern.id})" 
                                        class="px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </button>
                                <button onclick="deletePattern(${pattern.id})" 
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg font-semibold transition-all duration-200 hover:shadow-md transform hover:scale-105">
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function showAddForm() {
            editingId = null;
            document.getElementById('modalTitle').textContent = 'Add Pattern';
            document.getElementById('submitButtonText').textContent = 'Add Pattern';
            document.getElementById('patternForm').reset();
            document.getElementById('patternId').value = '';
            document.getElementById('is_active').checked = true;
            document.getElementById('patternModal').classList.remove('hidden');
        }

        function editPattern(id) {
            const pattern = patterns.find(p => p.id == id);
            if (!pattern) {
                alert('Pattern not found');
                return;
            }

            editingId = parseInt(id);
            document.getElementById('modalTitle').textContent = 'Edit Pattern';
            document.getElementById('submitButtonText').textContent = 'Update Pattern';
            document.getElementById('patternId').value = pattern.id;
            document.getElementById('pattern_type').value = pattern.pattern_type;
            document.getElementById('pattern_value').value = pattern.pattern_value || '';
            document.getElementById('severity').value = pattern.severity;
            document.getElementById('description').value = pattern.description || '';
            document.getElementById('is_active').checked = pattern.is_active == 1 || pattern.is_active === '1' || pattern.is_active === true;
            document.getElementById('patternModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('patternModal').classList.add('hidden');
            editingId = null;
        }

        document.getElementById('patternForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                pattern_type: document.getElementById('pattern_type').value,
                pattern_value: document.getElementById('pattern_value').value.trim(),
                severity: document.getElementById('severity').value,
                description: document.getElementById('description').value.trim() || null,
                is_active: document.getElementById('is_active').checked ? 1 : 0
            };

            if (editingId) {
                formData.id = editingId;
            }

            try {
                const url = 'api/patterns.php';
                let response;
                
                if (editingId) {
                    // Try PUT first, fall back to POST if it fails
                    try {
                        response = await fetch(url, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });
                        
                        // If PUT fails with 405 (Method Not Allowed), use POST instead
                        if (response.status === 405) {
                            response = await fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(formData)
                            });
                        }
                    } catch (putError) {
                        // If PUT fails entirely, use POST
                        response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });
                    }
                } else {
                    // Create new pattern
                    response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    });
                }

                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Response error:', errorText);
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

const responseText = await response.text();

console.log('Server Response:', responseText);

let data;

try {
    data = JSON.parse(responseText);
} catch (jsonError) {

    console.error('Invalid JSON:', responseText);

    alert('Server Error:\n' + responseText);

    return;
}

if (data.success) {

    closeModal();
    loadPatterns();

} else {

    alert('Error: ' + (data.error || 'Operation failed'));
}
            } catch (error) {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            }
        });

        async function deletePattern(id) {
            if (!confirm('Are you sure you want to delete this pattern?')) {
                return;
            }

            try {
                const response = await fetch('api/patterns.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                });

                const data = await response.json();

                if (data.success) {
                    loadPatterns();
                } else {
                    alert('Error: ' + (data.error || 'Delete failed'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close modal on outside click
        document.getElementById('patternModal').addEventListener('click', function(e) {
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

