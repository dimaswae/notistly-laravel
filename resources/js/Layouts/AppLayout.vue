<template>
  <div class="min-h-screen bg-[#F6F3EB] text-[#1D1614]">
    <header class="p-4 border-b border-black/10 bg-white flex justify-between items-center">
      <h1 class="font-[600] text-xl tracking-tight">Notistly</h1>
      <slot name="actions"></slot>
    </header>

    <main class="p-4">
      <slot />
    </main>
  </div>
</template>
