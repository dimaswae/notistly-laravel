<template>
    <div class="flex items-center gap-4 p-4 hover:bg-alabaster-grey transition rounded-lg group">
        <!-- Checkbox -->
        <div class="flex items-center">
            <input type="checkbox" 
                   :checked="task.completed"
                   @change="toggleTask"
                   class="h-5 w-5 rounded border-gray-300 text-amber-glow focus:ring-amber-glow focus:ring-offset-0">
        </div>
        
        <!-- Konten Task -->
        <div class="flex-1 min-w-0">
            <h4 :class="{ 
                'line-through text-gray-400': task.completed,
                'font-medium text-stormy-teal': !task.completed
            }" class="truncate">
                {{ task.title }}
            </h4>
            
            <!-- Checklist Items -->
            <div v-if="task.checklist && task.checklist.length" class="mt-2 space-y-1">
                <div v-for="(item, index) in task.checklist" :key="index"
                     class="flex items-center gap-2">
                    <input type="checkbox" 
                           :checked="item.completed"
                           @change="toggleChecklistItem(index)"
                           class="h-3 w-3 rounded border-gray-300 text-pacific-blue">
                    <span :class="{ 
                        'line-through text-gray-400': item.completed,
                        'text-sm text-gray-600': !item.completed
                    }">
                        {{ item.text }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Metadata -->
        <div class="flex items-center gap-3">
            <!-- Priority Badge -->
            <span class="px-2 py-1 text-xs rounded-full capitalize"
                  :class="priorityClasses[task.priority || 'medium']">
                {{ task.priority || 'Medium' }}
            </span>
            
            <!-- Due Date -->
            <span v-if="task.due_date" 
                  class="text-xs px-2 py-1 rounded border"
                  :class="dueDateClass">
                {{ formatDueDate(task.due_date) }}
            </span>
            
            <!-- Menu Aksi -->
            <button class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-stormy-teal transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                </svg>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    task: Object
});

// Priority styling
const priorityClasses = {
    high: 'bg-red-100 text-red-800',
    medium: 'bg-amber-100 text-amber-800',
    low: 'bg-green-100 text-green-800'
};

// Due date logic
const dueDateClass = computed(() => {
    if (!props.task.due_date) return '';
    
    const dueDate = new Date(props.task.due_date);
    const today = new Date();
    const diffDays = Math.ceil((dueDate - today) / (1000 * 60 * 60 * 24));
    
    if (diffDays < 0) return 'bg-red-50 border-red-200 text-red-700';
    if (diffDays === 0) return 'bg-amber-50 border-amber-200 text-amber-700';
    if (diffDays <= 2) return 'bg-yellow-50 border-yellow-200 text-yellow-700';
    return 'bg-gray-50 border-gray-200 text-gray-700';
});

const formatDueDate = (dateString) => {
    const date = new Date(dateString);
    const today = new Date();
    const diffDays = Math.ceil((date - today) / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Tomorrow';
    if (diffDays === -1) return 'Yesterday';
    if (diffDays < 0) return `${Math.abs(diffDays)}d ago`;
    return `in ${diffDays}d`;
};

const toggleTask = () => {
    console.log('Toggle task:', props.task.id);
};

const toggleChecklistItem = (index) => {
    console.log('Toggle checklist item:', index);
};
</script>