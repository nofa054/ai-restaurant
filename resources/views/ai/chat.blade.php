<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight flex items-center">
            <span class="mr-2">💬</span> {{ __('Konsultan AI Asisten') }}
        </h2>
    </x-slot>

    <div class="py-6 h-[calc(100vh-120px)] relative z-10" x-data="chatApp()">
        <div class="max-w-5xl mx-auto h-full sm:px-6 lg:px-8 flex flex-col">
            <div class="glass-panel flex flex-col flex-1 overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-indigo-500 relative">
                
                <!-- Chat Messages Area -->
                <div class="flex-1 p-6 overflow-y-auto" id="chat-messages" style="scroll-behavior: smooth;">
                    
                    <div class="flex gap-4 mb-6">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xl flex-shrink-0 shadow-lg">🤖</div>
                        <div class="glass-panel rounded-2xl rounded-tl-none p-4 text-slate-200 border-indigo-500/30 max-w-[85%]">
                            Halo, {{ Auth::user()->name }}! Saya sudah menganalisis data restoran Anda (penjualan dan review) hari ini.<br><br>
                            Ada yang ingin didiskusikan tentang performa bisnis Anda? Anda bisa bertanya strategi menaikkan penjualan menu tertentu, atau meminta ide promo.
                        </div>
                    </div>

                    <template x-for="(msg, index) in messages" :key="index">
                        <div class="flex gap-4 mb-6" :class="msg.role === 'user' ? 'flex-row-reverse' : ''">
                            
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl flex-shrink-0 shadow-lg"
                                :class="msg.role === 'user' ? 'bg-slate-700 text-white' : 'bg-gradient-to-br from-indigo-500 to-purple-600'">
                                <span x-text="msg.role === 'user' ? '👤' : '🤖'"></span>
                            </div>
                            
                            <div class="rounded-2xl p-4 text-slate-200 max-w-[85%]"
                                :class="msg.role === 'user' ? 'bg-indigo-600 text-white rounded-tr-none' : 'glass-panel border-indigo-500/30 rounded-tl-none prose prose-invert prose-indigo'">
                                <div x-html="formatMessage(msg.text)"></div>
                            </div>
                        </div>
                    </template>

                    <!-- Loading Indicator -->
                    <div class="flex gap-4 mb-6" x-show="loading">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xl flex-shrink-0 shadow-lg">🤖</div>
                        <div class="glass-panel rounded-2xl rounded-tl-none p-4 text-slate-200 border-indigo-500/30">
                            <div class="flex space-x-2 items-center h-5">
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0.2s;"></div>
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0.4s;"></div>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <!-- Input Area -->
                <div class="p-4 border-t border-white/10 bg-slate-900/50">
                    <form @submit.prevent="sendMessage" class="flex gap-4">
                        <input type="text" x-model="inputText" x-ref="chatInput" placeholder="Tanya sesuatu tentang bisnis Anda..." class="flex-1 bg-slate-800 border-slate-700 text-white rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-inner px-5 py-4">
                        
                        <button type="submit" :disabled="loading || inputText.trim() === ''" class="bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-4 rounded-xl font-bold transition-colors disabled:opacity-50 shadow-lg flex items-center gap-2">
                            <span>Kirim</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

    <script>
        function chatApp() {
            return {
                inputText: '',
                messages: [],
                loading: false,
                
                formatMessage(text) {
                    // Simple formatting for bold and newlines
                    let formatted = text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-white">$1</strong>');
                    formatted = formatted.replace(/\n/g, '<br>');
                    // Handle lists
                    formatted = formatted.replace(/^[-*]\s+(.*)$/gm, '<li class="ml-4 mb-1">$1</li>');
                    return formatted;
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('chat-messages');
                        container.scrollTop = container.scrollHeight;
                    }, 50);
                },

                async sendMessage() {
                    if (this.inputText.trim() === '' || this.loading) return;

                    const userText = this.inputText.trim();
                    this.inputText = '';
                    
                    // Add user message to UI
                    this.messages.push({ role: 'user', text: userText });
                    this.scrollToBottom();
                    this.loading = true;

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                        
                        // We send the entire message history to provide context for multi-turn chat
                        const historyForApi = this.messages.slice(0, -1).map(m => ({
                            role: m.role,
                            text: m.text
                        }));

                        const response = await fetch('/ai/chat/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                message: userText,
                                history: historyForApi
                            })
                        });

                        const data = await response.json();
                        
                        if (response.ok) {
                            this.messages.push({ role: 'ai', text: data.reply });
                        } else {
                            this.messages.push({ role: 'ai', text: 'Maaf, terjadi kesalahan saat menghubungi server.' });
                        }
                    } catch (error) {
                        this.messages.push({ role: 'ai', text: 'Koneksi terputus. Silakan coba lagi.' });
                    } finally {
                        this.loading = false;
                        this.scrollToBottom();
                        // Refocus input
                        this.$nextTick(() => {
                            this.$refs.chatInput.focus();
                        });
                    }
                }
            }
        }
    </script>
</x-app-layout>
