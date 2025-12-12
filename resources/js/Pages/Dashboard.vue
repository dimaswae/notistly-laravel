<template>
    <AuthenticatedLayout>
        <!-- Header -->
        <div class="mb-8 p-6 rounded-2xl bg-gradient-to-r from-stormy-teal to-pacific-blue text-white">
            <h1 class="text-3xl font-bold">Selamat datang, {{ $page.props.auth.user.name }}!</h1>
            <p class="opacity-90">Kamu punya {{ stats.total_notes }} catatan dan {{ stats.pending_tasks }} tugas menunggu.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-blue">
                <h3 class="font-semibold text-stormy-teal mb-2">Total Catatan</h3>
                <p class="text-4xl font-bold text-amber-glow">{{ stats.total_notes }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-blue">
                <h3 class="font-semibold text-stormy-teal mb-2">Tugas Selesai</h3>
                <p class="text-4xl font-bold text-amber-glow">{{ stats.completed_tasks }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-sky-blue">
                <h3 class="font-semibold text-stormy-teal mb-2">Produktivitas</h3>
                <p class="text-4xl font-bold text-amber-glow">{{ stats.productivity_rate }}%</p>
            </div>
        </div>

        <!-- Catatan yang Disematkan -->
        <section class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-stormy-teal">Disematkan</h2>
                <PrimaryButton @click="$inertia.visit(route('notes.create'))">
                    + Catatan Baru
                </PrimaryButton>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <NoteCard v-for="note in pinnedNotes" :key="note.id" :note="note" />
            </div>
        </section>

        <!-- Tugas Terdekat -->
        <section>
            <h2 class="text-2xl font-bold text-stormy-teal mb-4">Tugas Mendatang</h2>
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <TaskItem v-for="task in upcomingTasks" :key="task.id" :task="task" />
            </div>
        </section>

        <!-- PWA Install Prompt (akan muncul jika belum diinstall) -->
        <PwaInstallPrompt />
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import NoteCard from '@/Components/Notes/NoteCard.vue';
import TaskItem from '@/Components/Tasks/TaskItem.vue';
import PwaInstallPrompt from '@/Components/Pwa/PwaInstallPrompt.vue';

defineProps({
    stats: Object,
    pinnedNotes: Array,
    upcomingTasks: Array,
});
</script>