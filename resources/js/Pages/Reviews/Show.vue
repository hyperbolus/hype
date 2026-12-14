<script setup>
import AppLayout from "@/Layouts/Dash.vue";
import Username from "@/Components/Username.vue";
import LevelReview from "@/Components/LevelReview.vue";

defineProps({
    review: Object
});
</script>
<template>
    <app-layout>
        <div class="y w-full space-y-4">
            <div>
                <h2 class="font-bold text-2xl">Review of {{ review.level.name }}</h2>
                <span class="text-sm">by <Username :pop-under="true" :user="review.author"/>, {{ new Date(review.created_at).toISOString().replace('T', ', ').replace('.000Z', '') }}, Level ID: {{ review.level_id }}</span>
            </div>
            <LevelReview :review="review" :expanded="true"/>
        </div>
    </app-layout>
</template>
