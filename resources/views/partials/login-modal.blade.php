<div
    x-data="{
        show: false,
        tab: 'login',
        loginEmail: '',
        loginPassword: '',
        loginError: '',
        regName: '',
        regEmail: '',
        regPassword: '',
        regConfirm: '',
        regError: '',
        loading: false,

        open()  { this.show = true; document.body.classList.add('overflow-hidden'); },
        close() { this.show = false; document.body.classList.remove('overflow-hidden'); this.reset(); },
        reset() {
            this.tab = 'login';
            this.loginEmail = this.loginPassword = this.loginError = '';
            this.regName = this.regEmail = this.regPassword = this.regConfirm = this.regError = '';
            this.loading = false;
        },

        submitLogin() {
            this.loginError = '';
            if (!this.loginEmail || !this.loginPassword) {
                this.loginError = 'Please fill in all fields.'; return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.loginEmail)) {
                this.loginError = 'Please enter a valid email address.'; return;
            }
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.close();
                this.$dispatch('show-toast', { message: 'Welcome back! You are now signed in.' });
            }, 900);
        },

        submitRegister() {
            this.regError = '';
            if (!this.regName || !this.regEmail || !this.regPassword || !this.regConfirm) {
                this.regError = 'Please fill in all fields.'; return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.regEmail)) {
                this.regError = 'Please enter a valid email address.'; return;
            }
            if (this.regPassword.length < 8) {
                this.regError = 'Password must be at least 8 characters.'; return;
            }
            if (this.regPassword !== this.regConfirm) {
                this.regError = 'Passwords do not match.'; return;
            }
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.close();
                this.$dispatch('show-toast', { message: 'Account created! Welcome to LOCO.' });
            }, 900);
        }
    }"
    @open-login.window="open()"
    @keydown.escape.window="close()"
    x-cloak
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
        class="fixed inset-0 bg-black/50 z-[200] backdrop-blur-sm"
    ></div>

    {{-- Modal panel --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class="fixed inset-0 z-[210] flex items-center justify-center p-4 pointer-events-none"
    >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md pointer-events-auto overflow-hidden" @click.stop>

            {{-- Header --}}
            <div class="relative px-8 pt-8 pb-0">
                <button @click="close()"
                        class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 transition-colors flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="loco-logo text-3xl font-black italic mb-1">LOCO</div>
                <p class="text-gray-500 text-sm mb-6">Your style, your account.</p>

                {{-- Tabs --}}
                <div class="flex border-b border-gray-100">
                    <button @click="tab = 'login'"
                            class="flex-1 pb-3 text-sm font-semibold transition-colors relative"
                            :class="tab === 'login' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
                        Sign In
                        <span x-show="tab === 'login'"
                              class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
                    </button>
                    <button @click="tab = 'register'"
                            class="flex-1 pb-3 text-sm font-semibold transition-colors relative"
                            :class="tab === 'register' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
                        Create Account
                        <span x-show="tab === 'register'"
                              class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-8 py-6">

                {{-- ── Login Form ── --}}
                <div x-show="tab === 'login'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <form @submit.prevent="submitLogin()" class="space-y-4">

                        <div x-show="loginError" class="bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3" x-text="loginError"></div>

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Email</label>
                            <input x-model="loginEmail" type="email" placeholder="your@email.com"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors"
                                   :class="loginError && !loginEmail ? 'border-red-400' : ''">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Password</label>
                                <button type="button" class="text-xs text-gray-400 hover:text-black transition-colors hover:underline">Forgot password?</button>
                            </div>
                            <input x-model="loginPassword" type="password" placeholder="••••••••"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors"
                                   :class="loginError && !loginPassword ? 'border-red-400' : ''">
                        </div>

                        <button type="submit"
                                class="w-full bg-[#111111] text-white rounded-xl py-3.5 text-sm font-semibold hover:bg-gray-800 transition-colors flex items-center justify-center gap-2 mt-2"
                                :disabled="loading">
                            <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <span x-text="loading ? 'Signing in…' : 'Sign In'"></span>
                        </button>
                    </form>

                    {{-- Divider --}}
                    <div class="flex items-center gap-3 my-5">
                        <div class="flex-1 h-px bg-gray-100"></div>
                        <span class="text-xs text-gray-400">or continue with</span>
                        <div class="flex-1 h-px bg-gray-100"></div>
                    </div>

                    {{-- Social buttons --}}
                    <div class="grid grid-cols-2 gap-3">
                        <button @click="close(); $dispatch('show-toast', { message: 'Google sign-in coming soon!' })"
                                class="flex items-center justify-center gap-2 border border-gray-200 rounded-xl py-2.5 text-sm font-medium hover:border-gray-400 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Google
                        </button>
                        <button @click="close(); $dispatch('show-toast', { message: 'Apple sign-in coming soon!' })"
                                class="flex items-center justify-center gap-2 border border-gray-200 rounded-xl py-2.5 text-sm font-medium hover:border-gray-400 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                            </svg>
                            Apple
                        </button>
                    </div>

                    <p class="text-center text-xs text-gray-400 mt-5">
                        Don't have an account?
                        <button @click="tab = 'register'" class="font-semibold text-black hover:underline">Create one</button>
                    </p>
                </div>

                {{-- ── Register Form ── --}}
                <div x-show="tab === 'register'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <form @submit.prevent="submitRegister()" class="space-y-4">

                        <div x-show="regError" class="bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3" x-text="regError"></div>

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Full Name</label>
                            <input x-model="regName" type="text" placeholder="Jane Cooper"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Email</label>
                            <input x-model="regEmail" type="email" placeholder="your@email.com"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Password</label>
                                <input x-model="regPassword" type="password" placeholder="Min. 8 chars"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Confirm</label>
                                <input x-model="regConfirm" type="password" placeholder="Repeat"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors"
                                       :class="regConfirm && regPassword !== regConfirm ? 'border-red-400' : ''">
                            </div>
                        </div>

                        <p class="text-xs text-gray-400">
                            By creating an account you agree to our
                            <a href="#" class="underline hover:text-black">Terms</a> and
                            <a href="#" class="underline hover:text-black">Privacy Policy</a>.
                        </p>

                        <button type="submit"
                                class="w-full bg-[#111111] text-white rounded-xl py-3.5 text-sm font-semibold hover:bg-gray-800 transition-colors flex items-center justify-center gap-2"
                                :disabled="loading">
                            <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <span x-text="loading ? 'Creating account…' : 'Create Account'"></span>
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-400 mt-5">
                        Already have an account?
                        <button @click="tab = 'login'" class="font-semibold text-black hover:underline">Sign in</button>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
