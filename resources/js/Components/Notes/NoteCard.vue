<template>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-sky-blue transition-all hover:shadow-md cursor-pointer"
         :style="{ borderLeftColor: note.color || '#82C0CC', borderLeftWidth: '4px' }">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-stormy-teal truncate">{{ note.title }}</h3>
                    <span v-if="note.pinned" class="text-amber-glow">
                        📌
                    </span>
                </div>
                <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ note.content }}</p>
                
                <!-- Tags -->
                <div v-if="note.tags && note.tags.length" class="flex gap-1 mt-3 flex-wrap">
                    <span v-for="tag in note.tags" :key="tag"
                          class="px-2 py-1 text-xs rounded-full bg-sky-blue bg-opacity-30 text-pacific-blue">
                        {{ tag }}
                    </span>
                </div>
            </div>
            
            <!-- Menu Aksi -->
            <button class="text-gray-400 hover:text-stormy-teal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                </svg>
            </button>
        </div>
        
        <!-- Footer -->
        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-500">
                {{ formatDate(note.updated_at) }}
            </span>
            <div class="flex gap-2">
                <button @click.stop="pinNote"
                        class="text-xs px-3 py-1 rounded-lg border border-gray-200 hover:bg-gray-50">
                    {{ note.pinned ? 'Unpin' : 'Pin' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    note: Object
});

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short' 
    });
};

const pinNote = () => {
    // Aksi untuk pin/unpin note
    console.log('Pin note:', props.note.id);
};
</script>