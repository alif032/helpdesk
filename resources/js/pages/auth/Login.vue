<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { store } from '@/routes/login';
import { Loader2 } from 'lucide-vue-next';
import { onMounted } from 'vue'; 

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();

// 2. PAKSA CLOUDFLARE RENDER ULANG SAAT HALAMAN DIBUKA
onMounted(() => {
    // Memeriksa apakah script Cloudflare sudah siap di browser
    if ((window as any).turnstile) {
        (window as any).turnstile.render('#captcha-container', {
            sitekey: '0x4AAAAAADTgRJLxVx8TgFGH',
            theme: 'dark',
        });
    }
});

// LOGIKA TAMBAHAN POIN 2: Menangkap token dari Cloudflare Turnstile sebelum dikirim ke backend
const handleLoginSubmit = (event: Event) => {
    const turnstileResponse = (document.getElementsByName('cf-turnstile-response')[0] as HTMLInputElement)?.value;
    (store.form() as any).data.captcha_token = turnstileResponse;
};
</script>

<template>
    <Head title="Login Portal" />

    <div class="relative flex min-h-screen items-center justify-center bg-slate-900 bg-cover bg-center p-6" 
         style="background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=2070');">
        
        <div class="absolute inset-0 bg-black/30"></div>

        <div class="relative z-10 w-full max-w-sm">
            
            <div class="overflow-hidden rounded-3xl border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-lg sm:p-10">
                
                <h1 class="mb-10 text-center text-4xl font-light tracking-widest text-white">login</h1>

                <div v-if="status" class="mb-6 rounded-lg bg-emerald-500/20 p-3 text-center text-xs text-white">
                    {{ status }}
                </div>

                <Form 
                    v-bind="store.form()" 
                    v-slot="{ errors, processing }" 
                    @submit="handleLoginSubmit"
                    class="space-y-8"
                >
                    <div class="relative border-b border-white/50 pb-1 focus-within:border-white transition-colors">
                        <label class="block text-xs uppercase tracking-widest text-white/70">Email</label>
                        <input
                            type="email"
                            name="email"
                            required
                            class="w-full bg-transparent py-2 text-sm text-white outline-none placeholder:text-white/30"
                            placeholder="Enter your email"
                            :class="{ 'text-red-300': errors.email }"
                        />
                    </div>

                    <div class="relative border-b border-white/50 pb-1 focus-within:border-white transition-colors">
                        <label class="block text-xs uppercase tracking-widest text-white/70">Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                            class="w-full bg-transparent py-2 text-sm text-white outline-none placeholder:text-white/30"
                            placeholder="••••••••"
                            :class="{ 'text-red-300': errors.password }"
                        />
                    </div>

                    <div class="flex items-center justify-between text-[11px] font-medium text-white/90">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="h-3 w-3 rounded border-white/30 bg-white/10 accent-white" />
                            <span>Remember me</span>
                        </label>
                        <Link v-if="canResetPassword" href="/forgot-password" class="hover:text-white hover:underline">
                            Forgot Password?
                        </Link>
                    </div>

                    <div class="flex justify-center my-4">
                        <div id="captcha-container"></div>
                    </div>

                    <button 
                        type="submit" 
                        :disabled="processing"
                        class="flex w-full items-center justify-center rounded-lg bg-white py-3 text-sm font-bold text-slate-900 transition-transform hover:bg-slate-100 active:scale-95 disabled:opacity-70"
                    >
                        <Loader2 v-if="processing" class="mr-2 h-4 w-4 animate-spin" />
                        <span>Login</span>
                    </button>

                    <p class="text-center text-xs text-white/80">
                        Don't have an account? 
                        <Link v-if="canRegister" href="/register" class="font-bold text-white hover:underline">Register</Link>
                    </p>
                </Form>
            </div>
            
            <p class="mt-8 text-center text-[10px] font-medium uppercase tracking-widest text-white/50">
                &copy; 2026 Kemkominfo RI
            </p>
        </div>
    </div>
</template>