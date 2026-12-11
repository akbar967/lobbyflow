<div class="relative min-h-screen overflow-hidden bg-slate-950 text-slate-800 font-sans flex items-center justify-center p-4 sm:p-6 lg:p-10">
    <!-- Ambient Gradient Mesh & Decorative Grid Background -->
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -top-32 -left-24 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl"></div>
        <div class="absolute top-1/3 -right-24 h-[28rem] w-[28rem] rounded-full bg-purple-600/25 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 h-96 w-96 rounded-full bg-sky-500/20 blur-3xl"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff14_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>

    <!-- Main Split Showcase Container -->
    <div class="relative z-10 w-full max-w-5xl rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl shadow-[0_25px_70px_-15px_rgba(15,23,42,0.85)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Showcase Column (Enterprise Value & Visual Identity) -->
        <div class="hidden lg:flex lg:col-span-6 flex-col justify-between p-10 bg-gradient-to-br from-indigo-950 via-slate-900 to-purple-950 text-white relative overflow-hidden border-r border-white/10">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-indigo-500/20 blur-2xl"></div>
            <div class="pointer-events-none absolute -left-16 bottom-12 h-56 w-56 rounded-full bg-purple-500/20 blur-2xl"></div>

            <div class="relative z-10">
                <!-- Brand Pill -->
                <div class="inline-flex items-center gap-3 bg-white/10 border border-white/15 backdrop-blur-md px-3.5 py-2 rounded-2xl mb-8 shadow-sm">
                    <img src="{{ asset('logo.svg') }}" alt="LobbyFlow Logo" class="w-9 h-9 rounded-xl shadow-md">
                    <div>
                        <span class="block text-sm font-extrabold tracking-tight text-white">LobbyFlow Enterprise</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-indigo-300">Smart Visitor Management</span>
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold tracking-tight leading-tight text-white">
                    Sambut Tamu Lebih <span class="bg-gradient-to-r from-indigo-300 via-sky-300 to-purple-300 bg-clip-text text-transparent">Cepat, Aman & Terintegrasi.</span>
                </h2>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Sistem resepsionis cerdas berbasis AI &amp; pemantauan kunjungan multi-role untuk standar operasional kantor modern.
                </p>

                <!-- Feature Highlights -->
                <div class="mt-8 space-y-3.5">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.06] border border-white/10 hover:bg-white/[0.1] transition">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-500/25 border border-indigo-400/30 flex items-center justify-center text-lg">
                            📷
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-white tracking-wide">AI Smart Scan KTP &amp; Quick Pass</h3>
                            <p class="text-[11px] text-slate-300/90 mt-0.5">Ekstraksi identitas otomatis, cetak badge QR instan, dan check-out 1-detik.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.06] border border-white/10 hover:bg-white/[0.1] transition">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-lg">
                            🛡️
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-white tracking-wide">Audit Keselamatan K3 &amp; VIP Protocol</h3>
                            <p class="text-[11px] text-slate-300/90 mt-0.5">Pantau daftar evakuasi darurat real-time, notifikasi host WhatsApp &amp; VIP pass.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/[0.06] border border-white/10 hover:bg-white/[0.1] transition">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-purple-500/25 border border-purple-400/30 flex items-center justify-center text-lg">
                            📊
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-white tracking-wide">Analitik Eksekutif &amp; Ringkasan AI</h3>
                            <p class="text-[11px] text-slate-300/90 mt-0.5">Visualisasi tren Chart.js, insight Google Gemini, serta ekspor PDF &amp; Excel.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Status Footer -->
            <div class="relative z-10 mt-8 pt-5 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-300">
                <div class="flex items-center gap-2 font-medium">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>
                    </span>
                    <span>Sistem Operasional Aktif</span>
                </div>
                <span class="font-mono text-[10px] text-indigo-200/80 bg-white/10 px-2.5 py-1 rounded-full border border-white/10">
                    Multi-Role Security
                </span>
            </div>
        </div>

        <!-- Right Auth Card Column -->
        <div class="lg:col-span-6 bg-white p-6 sm:p-10 flex flex-col justify-between">
            <div>
                <!-- Mobile Brand Header -->
                <div class="text-center lg:text-left mb-7">
                    <div class="inline-flex lg:hidden items-center justify-center mb-3">
                        <img src="{{ asset('logo.svg') }}" alt="LobbyFlow Logo" class="w-14 h-14 rounded-2xl shadow-lg ring-4 ring-indigo-50">
                    </div>
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-[11px] font-bold text-indigo-700 mb-3">
                        <span>🔐</span>
                        <span>Portal Akses Terautentikasi</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        <span class="lg:hidden">LobbyFlow Enterprise</span>
                        <span class="hidden lg:inline">Masuk ke Dashboard</span>
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Sistem Resepsionis Pintar &amp; Pemantauan Tamu Multi-Role &bull; Powered by Livewire
                    </p>
                </div>

                <!-- Flash Message -->
                @if(session('success'))
                    <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium rounded-xl flex items-center gap-2.5 shadow-sm">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium rounded-xl flex items-center gap-2.5 shadow-sm">
                        <span class="shrink-0">⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Form Login Livewire -->
                <form wire:submit.prevent="login" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login-email-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Pengguna</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </span>
                            <input type="email" id="login-email-input" wire:model="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@lobbyflow.com" class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/80 focus:border-indigo-500 transition @error('email') border-rose-500 ring-1 ring-rose-500 @enderror">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-600 font-medium mt-1.5 flex items-center gap-1">
                                <span>⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="login-password-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input type="password" id="login-password-input" wire:model="password" name="password" required placeholder="••••••••" class="w-full pl-10 pr-10 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/80 focus:border-indigo-500 transition @error('password') border-rose-500 ring-1 ring-rose-500 @enderror">
                            <button type="button" onclick="toggleLoginPassword()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-indigo-600 transition" title="Tampilkan / Sembunyikan Password">
                                <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-600 font-medium mt-1.5 flex items-center gap-1">
                                <span>⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600 pt-0.5">
                        <label for="remember" class="flex items-center gap-2 cursor-pointer select-none">
                            <input id="remember" type="checkbox" wire:model="remember" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                        <span class="text-[11px] font-medium text-emerald-600 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Sesi Terenkripsi
                        </span>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 active:scale-[0.99] text-white font-bold py-3 rounded-xl text-sm shadow-lg shadow-indigo-600/25 transition-all flex items-center justify-center gap-2 disabled:opacity-60">
                        <span wire:loading.remove wire:target="login" class="flex items-center gap-2">
                            <span>Masuk ke Sistem</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                        <span wire:loading wire:target="login" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Memverifikasi...</span>
                        </span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-[10px] uppercase">
                        <span class="bg-white px-3 text-slate-400 font-bold tracking-widest">Atau Masuk Dengan Akun Google</span>
                    </div>
                </div>

                <!-- Tombol Masuk dengan Google (Gmail) -->
                @if(config('services.google.client_id') && config('services.google.client_secret'))
                    <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 text-slate-700 font-bold text-sm shadow-sm hover:shadow transition-all">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 5.04c1.94 0 3.68.67 5.05 1.98l3.77-3.77C18.54 1.19 15.53 0 12 0 7.31 0 3.25 2.69 1.28 6.61l4.39 3.41C6.71 6.91 9.14 5.04 12 5.04z"/>
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58l3.88 3.01c2.26-2.09 3.54-5.17 3.54-8.83z"/>
                            <path fill="#FBBC05" d="M5.67 14.02A7.01 7.01 0 0 1 5.3 12c0-.7.13-1.38.37-2.02L1.28 6.61A11.96 11.96 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4.39-3.37z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.01c-1.08.72-2.45 1.16-4.05 1.16-2.86 0-5.29-1.87-6.33-4.46l-4.39 3.37C3.25 21.31 7.31 24 12 24z"/>
                        </svg>
                        <span>Masuk dengan Google (Gmail)</span>
                    </a>
                @elseif(app()->environment('local', 'testing'))
                    <button type="button" wire:click="openGmailModal" class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 text-slate-700 font-bold text-sm shadow-sm hover:shadow transition-all">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 5.04c1.94 0 3.68.67 5.05 1.98l3.77-3.77C18.54 1.19 15.53 0 12 0 7.31 0 3.25 2.69 1.28 6.61l4.39 3.41C6.71 6.91 9.14 5.04 12 5.04z"/>
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58l3.88 3.01c2.26-2.09 3.54-5.17 3.54-8.83z"/>
                            <path fill="#FBBC05" d="M5.67 14.02A7.01 7.01 0 0 1 5.3 12c0-.7.13-1.38.37-2.02L1.28 6.61A11.96 11.96 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4.39-3.37z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.01c-1.08.72-2.45 1.16-4.05 1.16-2.86 0-5.29-1.87-6.33-4.46l-4.39 3.37C3.25 21.31 7.31 24 12 24z"/>
                        </svg>
                        <span>Masuk dengan Google (Gmail)</span>
                    </button>
                @endif
            </div>

            <div class="mt-7 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
                <span>&copy; {{ date('Y') }} LobbyFlow Enterprise</span>
                <span class="font-medium text-slate-500">v2.0 &bull; Laravel &amp; Livewire</span>
            </div>
        </div>
    </div>

    <!-- Modal Masuk dengan Akun Gmail -->
    @if($showGmailModal)
        <div role="dialog" aria-modal="true" aria-label="Masuk dengan Google Gmail" class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 sm:p-7 border border-slate-200">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335" d="M12 5.04c1.94 0 3.68.67 5.05 1.98l3.77-3.77C18.54 1.19 15.53 0 12 0 7.31 0 3.25 2.69 1.28 6.61l4.39 3.41C6.71 6.91 9.14 5.04 12 5.04z"/>
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58l3.88 3.01c2.26-2.09 3.54-5.17 3.54-8.83z"/>
                                <path fill="#FBBC05" d="M5.67 14.02A7.01 7.01 0 0 1 5.3 12c0-.7.13-1.38.37-2.02L1.28 6.61A11.96 11.96 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4.39-3.37z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.01c-1.08.72-2.45 1.16-4.05 1.16-2.86 0-5.29-1.87-6.33-4.46l-4.39 3.37C3.25 21.31 7.31 24 12 24z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Masuk dengan Gmail</h3>
                            <p class="text-xs text-slate-500">Gunakan akun Google (@gmail.com) Anda</p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeGmailModal" aria-label="Tutup Modal Gmail" class="text-slate-400 hover:text-slate-700 font-bold text-lg px-1">✕</button>
                </div>

                <form wire:submit.prevent="loginWithGmail" class="space-y-4">
                    <div>
                        <label for="gmail-address-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Gmail</label>
                        <input type="email" id="gmail-address-input" wire:model="gmailAddress" required autofocus placeholder="namaanda@gmail.com" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('gmailAddress')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gmail-name-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Tampilan (Opsional)</label>
                        <input type="text" id="gmail-name-input" wire:model="gmailName" placeholder="Contoh: Akbar Pratama" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('gmailName')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" wire:click="closeGmailModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                            <span wire:loading.remove wire:target="loginWithGmail">Lanjutkan dengan Gmail</span>
                            <span wire:loading wire:target="loginWithGmail">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('login-password-input');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            if (!input || !eyeOpen || !eyeClosed) return;
            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>
</div>
