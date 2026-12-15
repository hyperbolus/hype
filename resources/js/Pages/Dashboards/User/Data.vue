<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import Button from "@/Jetstream/Button.vue";
import Toggle from "@/Components/Toggle.vue";
import {useForm} from "@inertiajs/vue3";
import Errors from "@/Components/Errors.vue";

const props = defineProps({
    reviews: Number,
});

const request = useForm({
    model: 'review',
    options: {
        review: false
    },
});

const get = () => {
    window.location.href = route('settings.data.export', request.data());
    alert('Your download has started!');
}
</script>
<template>
    <dashboard-layout>
        <div class="y items-start gap-2 pane">
            <h2 class="font-bold text-xl">Export Reviews & Ratings</h2>
            <p>You have {{ reviews }} reviews/ratings.</p>
            <div class="x items-center gap-2">
                <Toggle v-model="request.options.review"/>
                <span>Include review text</span>
            </div>
            <div>
                <Button @click="get()" :disabled="request.processing">Export as .csv</Button>
            </div>
            <Errors/>
        </div>
    </dashboard-layout>
</template>
