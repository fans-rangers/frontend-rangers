<script setup>
import { pageData, reloadPage } from '@/composables/pageData';
</script>

<template>
    <RouterView v-slot="{ Component, route }">
        <div v-if="pageData.error" class="min-h-screen flex flex-col items-center justify-center gap-4 p-6 text-center">
            <p class="text-error">{{ pageData.error }}</p>
            <button type="button" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-bold" @click="reloadPage">Tentar de novo</button>
        </div>
        <component :is="Component" v-else-if="Component" :key="route.path" v-bind="pageData.props" />
    </RouterView>
</template>
