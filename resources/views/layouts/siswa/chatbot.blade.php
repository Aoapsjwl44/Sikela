<!-- ================= FLOATING CHATBOT WIDGET ================= -->
<div x-data="{ 
    isOpen: false, 
    messages: [
        { sender: 'bot', text: 'Halo! Ada yang ingin ditanyakan seputar tagihan atau layanan keuangan sekolah hari ini?' }
    ],
    userInput: '',
    isTyping: false,
    isEnded: false,
    needsHandoff: false,
    quickQuestions: [
        { id: 'tagihan', pertanyaan: 'Bagaimana cara melihat tagihan SPP?' },
        { id: 'verifikasi', pertanyaan: 'Kenapa pembayaran saya masih menunggu verifikasi?' },
        { id: 'pengajuan-surat', pertanyaan: 'Bagaimana cara mengajukan surat?' },
        { id: 'riwayat', pertanyaan: 'Bagaimana cara melihat riwayat pembayaran?' }
    ],

    // Ambil data FAQ dari database saat komponen dimuat
    init() {
        fetch('{{ url('/chatbot/knowledge') }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
            .then(res => {
                if (!res.ok) throw new Error('FAQ chatbot tidak dapat dimuat.');
                return res.json().catch(() => null);
            })
            .then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    this.quickQuestions = data;
                }
            })
            .catch(() => {
                // Quick questions already have a built-in fallback, so the chat stays usable.
            });
    },
    
    // Kirim pesan, simpan ke log, dan dapatkan balasan
    sendMessage(text) {
        text = text.trim();
        if (!text.trim() || this.isEnded) return;

        this.messages.push({ sender: 'user', text: text });
        this.userInput = '';
        this.isTyping = true;

        fetch('{{ url('/chatbot/store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
            },
            credentials: 'same-origin',
            body: JSON.stringify({ message: text })
        })
        .then(async (res) => {
            if (res.redirected && res.url.includes('/login')) {
                throw new Error('Sesi loginmu sudah berakhir. Muat ulang halaman lalu coba lagi.');
            }

            const data = await res.json().catch(() => null);

            if (!res.ok) {
                if (res.status === 419) {
                    throw new Error('Sesi loginmu sudah berakhir. Muat ulang halaman lalu coba lagi.');
                }
                throw new Error('Balasan chatbot sementara belum dapat dimuat.');
            }

            if (!data || typeof data.reply !== 'string') {
                throw new Error('Balasan chatbot tidak terbaca. Muat ulang halaman lalu coba kirim lagi.');
            }

            return data;
        })
        .then(data => {
            this.messages.push({ sender: 'bot', text: data.reply });
            this.isTyping = false;
            this.isEnded = data.ended === true;
            this.needsHandoff = data.handoff === true;
            if (this.isEnded) {
                this.quickQuestions = [];
            }
        })
        .catch((error) => {
            this.messages.push({
                sender: 'bot',
                text: error.message || 'Balasan chatbot sementara belum dapat dimuat.'
            });
            this.isTyping = false;
        });
    }
}" class="fixed bottom-6 right-6 z-50">
    
    <!-- Tombol Mengambang -->
    <button @click="isOpen = !isOpen" 
            class="w-14 h-14 bg-[#0B5D47] hover:bg-[#084B39] text-white rounded-full shadow-2xl flex items-center justify-center transition-transform hover:scale-105 focus:outline-none border-2 border-white/25 relative group">
        <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-400 rounded-full border-2 border-white flex items-center justify-center text-[9px] font-bold text-slate-900 animate-bounce">1</span>
        <svg x-show="!isOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <svg x-show="isOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Kotak Jendela Pop-up Chatbot -->
    <div x-show="isOpen" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-20 right-0 w-[360px] sm:w-[380px] bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden flex flex-col h-[520px]">
        
        <!-- Header Chatbot -->
        <div class="bg-[#0B5D47] p-4 text-white flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-lg">🤖</div>
                <div>
                    <h3 class="text-sm font-bold tracking-wide">Asisten SIKELA</h3>
                    <p class="text-[10px] text-emerald-200 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Online • Siap Membantu
                    </p>
                </div>
            </div>
            <button @click="isOpen = false" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Ruang Riwayat Percakapan (Chat Body) -->
        <div class="flex-1 p-4 overflow-y-auto space-y-3 bg-slate-50/60 text-sm flex flex-col">
            <template x-for="msg in messages">
                <div class="flex items-start gap-2.5" :class="msg.sender === 'user' ? 'flex-row-reverse' : ''">
                    <div class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0 text-xs shadow-sm"
                         :class="msg.sender === 'user' ? 'bg-amber-500 text-white' : 'bg-[#0B5D47] text-white'"
                         x-text="msg.sender === 'user' ? '👤' : '🤖'"></div>
                    <div class="border rounded-2xl p-3 text-xs shadow-sm max-w-[80%] leading-relaxed"
                         :class="msg.sender === 'user' ? 'bg-[#0B5D47] text-white border-[#0B5D47]' : 'bg-white border-slate-200/80 text-slate-700'"
                         x-text="msg.text">
                    </div>
                </div>
            </template>

            <!-- Indikator Mengetik -->
            <div x-show="isTyping" class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-xl bg-[#0B5D47] text-white flex items-center justify-center shrink-0 text-xs shadow-sm">🤖</div>
                <div class="bg-white border border-slate-200/80 rounded-2xl p-3 text-xs text-slate-500 shadow-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                </div>
            </div>

            <!-- Pertanyaan Cepat dari database chatbot_knowledge (Menggunakan atribut 'pertanyaan') -->
            <div x-show="quickQuestions.length > 0" class="pt-2 pb-1 border-t border-slate-200/60">
                <p class="text-[10px] font-semibold text-slate-500 mb-2">Pilih pertanyaan atau ketik kata kunci:</p>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="item in quickQuestions">
                        <button @click="sendMessage(item.pertanyaan)" 
                                class="text-[11px] bg-emerald-50 hover:bg-emerald-100 text-[#0B5D47] border border-emerald-200/60 rounded-lg px-2.5 py-1 text-left transition-colors font-medium">
                            <span x-text="item.pertanyaan"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Input Ketik Pesan (Footer Chat) -->
        <div class="p-3 bg-white border-t border-slate-200/80">
            <a x-show="needsHandoff"
               href="https://wa.me/6281234567890?text=Halo%20Bendahara,%20saya%20butuh%20bantuan%20mengenai%20layanan%20sekolah."
               target="_blank"
               class="mb-2 block w-full text-center rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-[#0B5D47] hover:bg-emerald-100">
                Hubungi Bendahara via WhatsApp
            </a>
            <div x-show="isEnded" class="mb-2 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 text-center">
                Percakapan dihentikan
            </div>
            <form @submit.prevent="sendMessage(userInput)" class="flex gap-2">
                <input type="text"
                       x-model="userInput"
                       :disabled="isEnded"
                       placeholder="Ketik pesan atau pilih pertanyaan..."
                       class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700 focus:outline-none focus:border-[#0B5D47] disabled:bg-slate-100 disabled:text-slate-400">
                <button type="submit"
                        :disabled="isEnded"
                        class="px-4 py-2 bg-[#0B5D47] hover:bg-[#084B39] text-white text-xs font-bold rounded-xl transition-colors shadow-sm disabled:bg-slate-300 disabled:cursor-not-allowed">
                    Kirim
                </button>
            </form>
        </div>
    </div>
</div>
<!-- ================= END FLOATING CHATBOT ================= -->