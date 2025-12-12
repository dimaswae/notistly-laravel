<template>
    <div v-if="showInstallPrompt" 
         class="fixed bottom-6 right-6 w-80 bg-white rounded-xl shadow-xl border border-sky-blue animate-fade-in-up z-50">
        <!-- Header -->
        <div class="p-4 border-b border-alabaster-grey">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-stormy-teal to-pacific-blue 
                            flex items-center justify-center">
                    <span class="text-white font-bold text-lg">N</span>
                </div>
                <div>
                    <h3 class="font-bold text-stormy-teal">Install Notistly</h3>
                    <p class="text-sm text-gray-600">For better experience</p>
                </div>
            </div>
        </div>
        
        <!-- Body -->
        <div class="p-4">
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-glow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Works offline</span>
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-glow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Fast loading</span>
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-glow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Home screen access</span>
                </li>
            </ul>
            
            <!-- Install Button -->
            <div class="mt-4 flex gap-2">
                <button @click="installApp"
                        class="flex-1 bg-stormy-teal text-white py-2.5 rounded-lg font-medium 
                               hover:bg-opacity-90 transition active:scale-[0.98]">
                    Install App
                </button>
                <button @click="dismissPrompt"
                        class="px-4 py-2.5 text-gray-600 hover:text-stormy-teal 
                               hover:bg-gray-50 rounded-lg transition">
                    Later
                </button>
            </div>
        </div>
        
        <!-- Close Button -->
        <button @click="dismissPrompt"
                class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const deferredPrompt = ref(null);
const showInstallPrompt = ref(false);

onMounted(() => {
    // Check if app is already installed
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches;
    const isInWebApp = window.navigator.standalone;
    
    if (!isStandalone && !isInWebApp) {
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt.value = e;
            // Show prompt after 3 seconds
            setTimeout(() => {
                showInstallPrompt.value = true;
            }, 3000);
        });
    }
});

const installApp = async () => {
    if (!deferredPrompt.value) return;
    
    deferredPrompt.value.prompt();
    const { outcome } = await deferredPrompt.value.userChoice;
    
    if (outcome === 'accepted') {
        console.log('User accepted install');
    } else {
        console.log('User dismissed install');
    }
    
    deferredPrompt.value = null;
    showInstallPrompt.value = false;
};

const dismissPrompt = () => {
    showInstallPrompt.value = false;
    // Store in localStorage so we don't show again soon
    localStorage.setItem('pwaPromptDismissed', Date.now().toString());
};
</script>

<style scoped>
.animate-fade-in-up {
    animation: fadeInUp 0.3s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>