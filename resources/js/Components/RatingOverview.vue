<script setup>
import {displayRating, getPrefs} from "../util.js";
import {ref} from "vue";
import Icon from "@/Components/Icon.vue";

const props = defineProps({
    level: Object
});

const prefs = getPrefs();
const forceRating = ref(false);
</script>
<template>
    <div class="y items-end gap-1">
        <div v-if="!prefs.data.zen || forceRating" class="x pane justify-between space-x-8">
            <div class="y">
                <span class="text-xs uppercase">Overall</span>
                <span class="text-xl font-bold">{{ displayRating(level.rating_overall, 2) }}<span class="text-xs text-ui-600">/10</span></span>
            </div>
            <div class="y">
                <span class="text-xs uppercase">Gameplay</span>
                <span class="text-xl font-bold">{{ displayRating(level.rating_gameplay, 2) }}<span class="text-xs text-ui-600">/10</span></span>
            </div>
            <div class="y">
                <span class="text-xs uppercase">Visuals</span>
                <span class="text-xl font-bold">{{ displayRating(level.rating_visuals, 2) }}<span class="text-xs text-ui-600">/10</span></span>
            </div>
        </div>
        <div @click="forceRating = !forceRating" v-if="prefs.data.zen" class="x items-center gap-1 text-ui-500 bg-ui-950/50 backdrop-blur border border-ui-700/50 px-2 py-1 rounded-lg cursor-pointer">
            <Icon v-if="forceRating" name="signal" scale="size-5"/>
            <Icon v-else name="signal-slash" scale="size-5"/>
            <span class="text-xs">Zen Mode</span>
        </div>
    </div>
</template>
