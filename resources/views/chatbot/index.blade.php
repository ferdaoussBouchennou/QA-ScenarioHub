<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-lg text-gray-800 leading-tight flex items-center">
                <i class="fas fa-robot text-blue-500 mr-2 text-sm"></i>
                Assistant QA - {{ ucfirst(auth()->user()->role) }}
            </h2>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5 animate-pulse"></span>
                    En ligne
                </span>
                <button id="clearChat" class="text-gray-500 hover:text-red-600 transition-colors text-sm" title="Vider l'historique">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-4">
            
            <!-- Sidebar d'aide -->
            <div class="xl:col-span-1 order-2 xl:order-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 sticky top-4 max-h-[calc(100vh-120px)] overflow-y-auto">
                    <div class="p-3 border-b border-gray-200">
                        <h3 class="font-medium text-sm text-gray-900 flex items-center">
                            <i class="fas fa-lightbulb text-yellow-500 mr-1.5 text-xs"></i>
                            Aide rapide
                        </h3>
                    </div>
                    <div class="p-3 space-y-3">
                        <div class="space-y-2">
                            <h4 class="text-xs font-medium text-gray-700">Exemples de questions :</h4>
                            <div class="space-y-1">
                                @if(auth()->user()->role === 'admin')
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Comment créer un nouveau projet ?</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Gérer les permissions utilisateur</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Analyser les métriques QA</div>
                                @elseif(auth()->user()->role === 'manager')
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Assigner des tests à l'équipe</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Suivre les campagnes de test</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Générer des rapports</div>
                                @else
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Créer un scénario de test</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Signaler un bug</div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-2 rounded text-xs">• Bonnes pratiques QA</div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="border-t pt-2">
                            <h4 class="text-xs font-medium text-gray-700 mb-1.5">Raccourcis :</h4>
                            <div class="text-xs text-gray-600 space-y-0.5">
                                <div><kbd class="px-1 py-0.5 bg-gray-100 rounded text-xs">Enter</kbd> Envoyer</div>
                                <div><kbd class="px-1 py-0.5 bg-gray-100 rounded text-xs">Shift+Enter</kbd> Nouvelle ligne</div>
                                <div><kbd class="px-1 py-0.5 bg-gray-100 rounded text-xs">Esc</kbd> Vider le champ</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat principal -->
            <div class="xl:col-span-4 order-1 xl:order-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 h-[calc(100vh-100px)] flex flex-col">
                    
                    <!-- Header du chat -->
                    <div class="flex items-center justify-between p-3 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-800 to-purple-800 text-white flex items-center justify-center mr-2">
                                <i class="fas fa-robot text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-sm text-gray-900">Assistant QA</h4>
                                <p class="text-xs text-gray-600" id="typingIndicator">Prêt à vous aider</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-500" id="messageCount">0 messages</span>
                            <button id="exportChat" class="text-gray-400 hover:text-blue-600 transition-colors text-sm" title="Exporter la conversation">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Messages Container -->
                    <div class="flex-1 overflow-y-auto p-3 bg-gradient-to-b from-gray-50/50 to-white min-h-[300px]" id="chatMessages">
                        <!-- Message de bienvenue -->
                        <div class="flex mb-4 animate-fade-in" id="welcomeMessage">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-800 to-purple-800 text-white flex items-center justify-center mr-2 shadow-lg">
                                <i class="fas fa-robot text-xs"></i>
                            </div>
                            <div class="max-w-[80%]">
                                <div class="bg-white border border-gray-200 text-gray-800 p-3 rounded-2xl rounded-tl-md shadow-sm">
                                    <div class="flex items-start">
                                        <div class="flex-1">
                                            <p class="font-medium text-purple-500 mb-2 text-sm">👋 Bonjour {{ auth()->user()->name }} !</p>
                                            <p class="mb-2 text-sm">Je suis votre assistant QA pour QA-ScenarioHub.</p>
                                            @if(auth()->user()->role === 'admin')
                                                <p class="text-xs text-gray-600">🔧 En tant qu'administrateur, je peux vous aider avec l'administration de la plateforme, l'organisation des projets et la gestion des utilisateurs.</p>
                                            @elseif(auth()->user()->role === 'manager')
                                                <p class="text-xs text-gray-600">📊 En tant que manager, je peux vous aider à assigner des tests, suivre vos campagnes et gérer votre équipe de testeurs.</p>
                                            @else
                                                <p class="text-xs text-gray-600">🧪 Je peux vous aider avec l'exécution des tests, la création de scénarios et les bonnes pratiques QA.</p>
                                            @endif
                                            <p class="mt-2 font-medium text-gray-700 text-sm">Comment puis-je vous aider aujourd'hui ?</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 mt-1.5 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ now()->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Suggestions rapides -->
                    <div class="border-t border-gray-100 p-2 bg-gray-50/50" id="suggestionsContainer">
                        <div class="flex items-center mb-1.5">
                            <i class="fas fa-magic text-purple-500 mr-1.5 text-xs"></i>
                            <small class="text-gray-600 font-medium text-xs">Suggestions rapides :</small>
                        </div>
                        <div id="suggestions" class="flex flex-wrap gap-1.5">
                            @foreach($suggestions as $suggestion)
                                <button class="inline-flex items-center px-2 py-1 text-xs border border-blue-300 text-blue-700 rounded-full hover:bg-blue-50 hover:border-blue-400 transition-all hover:-translate-y-0.5 hover:shadow-md suggestion-btn" 
                                        data-question="{{ $suggestion }}">
                                    <i class="fas fa-comment-dots mr-1 text-blue-500 text-xs"></i>
                                    {{ $suggestion }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Zone de saisie -->
                    <div class="border-t border-gray-200 p-3 bg-white">
                        <form id="chatForm" class="space-y-2">
                            <div class="flex items-end space-x-2">
                                <div class="flex-1 relative">
                                    <textarea id="questionInput" 
                                           name="question"
                                           rows="1"
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none transition-all text-sm" 
                                           placeholder="Tapez votre question ici... (Shift+Enter pour une nouvelle ligne)"
                                           maxlength="1000"></textarea>
                                    <div class="absolute right-2 bottom-2 flex items-center space-x-1">
                                        <span id="charCount" class="text-xs text-gray-400">0/1000</span>
                                        <button type="button" id="clearInput" class="text-gray-400 hover:text-red-500 transition-colors hidden text-xs">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" 
                                        class="bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white p-2.5 rounded-lg transition-all transform hover:scale-105 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none" 
                                        id="sendBtn"
                                        title="Envoyer le message (Enter)">
                                    <i class="fas fa-paper-plane text-sm"></i>
                                </button>
                            </div>
                            
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <div class="flex items-center space-x-3">
                                    <span class="flex items-center">
                                        <i class="fas fa-keyboard mr-1 text-xs"></i>
                                        Press Enter to send
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-shield-alt mr-1 text-green-500 text-xs"></i>
                                        Conversation sécurisée
                                    </span>
                                </div>
                                <div id="connectionStatus" class="flex items-center text-green-600">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1 animate-pulse"></span>
                                    Connecté
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chatForm');
        const questionInput = document.getElementById('questionInput');
        const chatMessages = document.getElementById('chatMessages');
        const sendBtn = document.getElementById('sendBtn');
        const suggestionBtns = document.querySelectorAll('.suggestion-btn');
        const clearChatBtn = document.getElementById('clearChat');
        const exportChatBtn = document.getElementById('exportChat');
        const clearInputBtn = document.getElementById('clearInput');
        const charCount = document.getElementById('charCount');
        const messageCount = document.getElementById('messageCount');
        const typingIndicator = document.getElementById('typingIndicator');
        const suggestionsContainer = document.getElementById('suggestionsContainer');
        
        let messageCounter = 0;
        let conversationHistory = [];

        // Auto-resize textarea
        questionInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
            
            // Update character count
            const count = this.value.length;
            charCount.textContent = `${count}/1000`;
            charCount.className = count > 800 ? 'text-xs text-red-500' : 'text-xs text-gray-400';
            
            // Show/hide clear button
            clearInputBtn.classList.toggle('hidden', count === 0);
        });

        // Handle keyboard shortcuts
        questionInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const question = this.value.trim();
                if (question) {
                    sendMessage(question);
                }
            } else if (e.key === 'Escape') {
                this.value = '';
                this.style.height = 'auto';
                charCount.textContent = '0/1000';
                clearInputBtn.classList.add('hidden');
            }
        });

        // Clear input button
        clearInputBtn.addEventListener('click', function() {
            questionInput.value = '';
            questionInput.style.height = 'auto';
            charCount.textContent = '0/1000';
            this.classList.add('hidden');
            questionInput.focus();
        });

        // Handle suggestions
        suggestionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const question = this.getAttribute('data-question');
                questionInput.value = question;
                sendMessage(question);
            });
        });

        // Clear chat
        clearChatBtn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir vider l\'historique de conversation ?')) {
                chatMessages.innerHTML = '';
                messageCounter = 0;
                conversationHistory = [];
                updateMessageCount();
                suggestionsContainer.style.display = 'block';
                
                // Re-add welcome message
                location.reload();
            }
        });

        // Export chat
        exportChatBtn.addEventListener('click', function() {
            if (conversationHistory.length === 0) {
                alert('Aucune conversation à exporter.');
                return;
            }
            
            const exportData = {
                timestamp: new Date().toISOString(),
                user: '{{ auth()->user()->name }}',
                role: '{{ auth()->user()->role }}',
                messages: conversationHistory
            };
            
            const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `qa-chat-${new Date().toISOString().slice(0, 19)}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });

        // Form submission
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const question = questionInput.value.trim();
            if (question) {
                sendMessage(question);
            }
        });

        function sendMessage(question) {
            // Hide suggestions after first message
            if (messageCounter === 0) {
                suggestionsContainer.style.display = 'none';
            }

            // Disable interface
            sendBtn.disabled = true;
            questionInput.disabled = true;
            updateConnectionStatus('Envoi...');

            // Add user message
            addMessage(question, 'user');
            conversationHistory.push({ type: 'user', message: question, timestamp: new Date().toISOString() });
            
            // Clear input
            questionInput.value = '';
            questionInput.style.height = 'auto';
            charCount.textContent = '0/1000';
            clearInputBtn.classList.add('hidden');

            // Add typing indicator
            showTypingIndicator();
            const loadingId = addLoadingMessage();

            // Send request
            fetch('{{ route("chatbot.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    question: question,
                    context: getCurrentContext(),
                    history: conversationHistory.slice(-5) // Send last 5 messages for context
                })
            })
            .then(response => response.json())
            .then(data => {
                // Remove loading indicator
                removeMessage(loadingId);
                hideTypingIndicator();

                if (data.success) {
                    addMessage(data.response, 'bot', data.timestamp);
                    conversationHistory.push({ type: 'bot', message: data.response, timestamp: data.timestamp || new Date().toISOString() });
                    
                    // Add follow-up suggestions if provided
                    if (data.suggestions && data.suggestions.length > 0) {
                        addFollowUpSuggestions(data.suggestions);
                    }
                } else {
                    addMessage('Désolé, je ne peux pas répondre pour le moment. Veuillez réessayer.', 'bot');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                removeMessage(loadingId);
                hideTypingIndicator();
                addMessage('Une erreur est survenue. Veuillez réessayer.', 'bot');
                updateConnectionStatus('Erreur de connexion', 'error');
                
                setTimeout(() => updateConnectionStatus('Connecté'), 3000);
            })
            .finally(() => {
                // Re-enable interface
                sendBtn.disabled = false;
                questionInput.disabled = false;
                questionInput.focus();
                updateConnectionStatus('Connecté');
            });
        }

        function addMessage(text, type, timestamp = null) {
            const messageId = 'msg_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            const time = timestamp ? new Date(timestamp).toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'}) 
                                   : new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});
            
            const isUser = type === 'user';
            const messageHtml = `
                <div class="flex mb-4 ${isUser ? 'flex-row-reverse' : ''} animate-fade-in" id="${messageId}">
                    <div class="w-8 h-8 rounded-full ${isUser ? 'bg-gradient-to-r from-blue-500 to-blue-800' : 'bg-gradient-to-r from-blue-800 to-purple-800'} text-white flex items-center justify-center ${isUser ? 'ml-2' : 'mr-2'} shadow-lg flex-shrink-0">
                        <i class="fas fa-${isUser ? 'user' : 'robot'} text-xs"></i>
                    </div>
                    <div class="max-w-[80%] flex-1">
                        <div class="${isUser ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-800'} p-3 rounded-2xl ${isUser ? 'rounded-tr-md' : 'rounded-tl-md'} shadow-sm">
                            ${formatMessage(text)}
                        </div>
                        <div class="text-xs text-gray-500 mt-1.5 flex items-center ${isUser ? 'justify-end' : 'justify-start'}">
                            <i class="fas fa-clock mr-1"></i>
                            ${time}
                            ${isUser ? '<i class="fas fa-check ml-1.5 text-green-500"></i>' : ''}
                        </div>
                    </div>
                </div>
            `;
            
            chatMessages.insertAdjacentHTML('beforeend', messageHtml);
            chatMessages.scrollTo({ top: chatMessages.scrollHeight, behavior: 'smooth' });
            
            messageCounter++;
            updateMessageCount();
            
            return messageId;
        }

        function formatMessage(text) {
            // Simple formatting for bot responses
            return text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`(.*?)`/g, '<code class="bg-gray-100 px-1 py-0.5 rounded text-sm">$1</code>')
                .replace(/\n/g, '<br>');
        }

        function addLoadingMessage() {
            return addMessage(`
                <div class="flex items-center space-x-2">
                    <div class="flex space-x-1">
                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-bounce"></div>
                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                    <span class="text-xs text-gray-600">Assistant en train d'écrire...</span>
                </div>
            `, 'bot');
        }

        function addFollowUpSuggestions(suggestions) {
            const suggestionsHtml = suggestions.map(suggestion => 
                `<button class="inline-flex items-center px-2 py-1 text-xs border border-blue-300 text-blue-700 rounded-full hover:bg-blue-50 transition-all follow-up-btn" 
                         data-question="${suggestion}">
                    <i class="fas fa-arrow-right mr-1 text-blue-500 text-xs"></i>
                    ${suggestion}
                 </button>`
            ).join('');

            const followUpId = 'followup_' + Date.now();
            const followUpHtml = `
                <div class="flex mb-3" id="${followUpId}">
                    <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mr-2">
                        <i class="fas fa-magic text-xs"></i>
                    </div>
                    <div class="max-w-[80%]">
                        <div class="bg-purple-50 border border-purple-200 p-2.5 rounded-lg">
                            <p class="text-xs text-purple-800 mb-1.5">Questions connexes :</p>
                            <div class="flex flex-wrap gap-1.5">${suggestionsHtml}</div>
                        </div>
                    </div>
                </div>
            `;

            chatMessages.insertAdjacentHTML('beforeend', followUpHtml);
            
            // Add event listeners to follow-up suggestions
            document.querySelectorAll('.follow-up-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const question = this.getAttribute('data-question');
                    questionInput.value = question;
                    sendMessage(question);
                    document.getElementById(followUpId).remove();
                });
            });
        }

        function removeMessage(messageId) {
            const message = document.getElementById(messageId);
            if (message) {
                message.style.opacity = '0';
                message.style.transform = 'translateY(-10px)';
                setTimeout(() => message.remove(), 200);
            }
        }

        function showTypingIndicator() {
            typingIndicator.textContent = 'Assistant en train d\'écrire...';
            typingIndicator.className = 'text-xs text-blue-600 animate-pulse';
        }

        function hideTypingIndicator() {
            typingIndicator.textContent = 'Prêt à vous aider';
            typingIndicator.className = 'text-xs text-gray-600';
        }

        function updateMessageCount() {
            messageCount.textContent = `${messageCounter} message${messageCounter > 1 ? 's' : ''}`;
        }

        function updateConnectionStatus(status, type = 'success') {
            const statusEl = document.getElementById('connectionStatus');
            const colors = {
                success: 'text-green-600',
                error: 'text-red-600',
                warning: 'text-yellow-600'
            };
            
            statusEl.className = `flex items-center ${colors[type]}`;
            statusEl.innerHTML = `
                <span class="w-1.5 h-1.5 bg-current rounded-full mr-1 ${type === 'success' ? 'animate-pulse' : ''}"></span>
                ${status}
            `;
        }

        function getCurrentContext() {
            return {
                path: window.location.pathname,
                userAgent: navigator.userAgent,
                timestamp: new Date().toISOString(),
                role: '{{ auth()->user()->role }}',
                userId: '{{ auth()->user()->id }}'
            };
        }

        // Auto-focus input on load
        questionInput.focus();
        
        // Update connection status periodically
        setInterval(() => {
            if (navigator.onLine) {
                updateConnectionStatus('Connecté');
            } else {
                updateConnectionStatus('Hors ligne', 'error');
            }
        }, 30000);
    });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @endpush
</x-app-layout>