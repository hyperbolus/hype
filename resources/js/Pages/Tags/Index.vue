<script setup>
import {Link, useForm} from '@inertiajs/vue3';
import AppLayout from "@/Layouts/Dash.vue";
import route from 'ziggy-js'
import Input from "@/Jetstream/Input.vue";
import Button from "@/Jetstream/Button.vue";
import {onBeforeMount, ref, watch} from "vue";
import {isAdmin} from "@/util.js";
import Icon from "@/Components/Icon.vue";
import Tooltip from "@/Components/Tooltip.vue";

const props = defineProps({
    tags: Array,
});

const form = useForm({
    tag: '',
});

const submit = () => {
    form.post(route('tags.store'), {
        onSuccess: () => form.reset(),
    });
};

const buckets = ref({});
const directory = ref([]);
const chronological = ref(false);

onBeforeMount(() => {
    sort();
});

watch(chronological, () => sort(chronological));

const sort = (chronological = false) => {
    const sorted = Object.keys(props.tags).sort((a, b) => {
        if (chronological) {
            return props.tags[a].name.localeCompare(props.tags[b].name);
        }

        if (props.tags[a].created_at < props.tags[b].created_at) {
            return -1;
        } else if (props.tags[a].created_at > props.tags[b].created_at) {
            return 1;
        }

        return 0;
    });

    let _buckets = {};

    for (let tag in sorted) {
        let key = '';

        if (!chronological.value) {
            key = props.tags[tag].name.substring(0, 1).toUpperCase()
            if (!/[a-zA-Z]/g.test(key)) key = '#';
        }

        if (!_buckets.hasOwnProperty(key)) {
            _buckets[key] = [];
        }

        _buckets[key].push(tag);
    }

    buckets.value = _buckets;
    directory.value = Object.keys(buckets.value).sort();
}

const format = Intl.NumberFormat('en-US', {
    notation: "compact",
    maximumFractionDigits: 1
});

const tiny = n => format.format(n);
</script>
<template>
    <app-layout>
        <div class="flex flex-col space-y-2" :class="isAdmin() ? 'md:w-3/4' : 'w-full'">
            <div class="flex justify-between items-center gap-2">
                <h1 class="font-bold text-2xl capitalize">Level Tags</h1>
                <button @click="chronological = !chronological" class="px-2 py-1 rounded-lg bg-blue-500 text-white font-bold">Sort {{ chronological ? 'Alphabetically' : 'By Date Added' }}</button>
            </div>
            <div :class="{'xl:columns-4': !isAdmin() && !chronological, 'columns-1 sm:columns-2 lg:columns-3': !chronological}">
                <div v-for="bucket in directory" class="pb-2" :class="{'xl:columns-4': !isAdmin() && chronological, 'columns-1 sm:columns-2 lg:columns-3 gap-4': chronological, 'flex flex-col break-inside-avoid-column gap-1': !chronological}">
                    <h2 class="text-4xl font-bold text-center">{{ bucket }}</h2>
                    <Link v-for="tag in buckets[bucket]" :href="route('tags.show', tags[tag].id)" class="flex justify-between bg-ui-900 rounded-lg px-2 py-1" :class="{'mb-1 break-inside-avoid-column': chronological}">
                        <div class="flex items-center gap-1">
                            <span class="grow">{{ tags[tag].name }}</span>
                            <Tooltip message="Wiki Article">
                                <Icon v-if="tags[tag].wiki_page_count" name="document-text" size="16" scale="size-4 text-ui-500"/>
                            </Tooltip>
                            <Tooltip message="Deprecated">
                                <Icon v-if="tags[tag].deprecated_at" name="exclamation-triangle" size="16" scale="size-4 text-amber-500"/>
                            </Tooltip>
                        </div>
                        <span class="text-ui-500">{{ tiny(tags[tag].levels_count) }}</span>
                    </Link>
                </div>
            </div>
        </div>
        <div v-if="isAdmin()" class="flex flex-col space-y-2 md:w-1/4">
            <h2 class="font-bold text-2xl capitalize">Add Tag</h2>
            <div class="rounded-lg bg-ui-900 p-3 space-y-2">
                <label>
                    <Input type="text" placeholder="Tag Name" v-model="form.tag"/>
                </label>
                <Button @click="submit()">Add</Button>
            </div>
        </div>
    </app-layout>
</template>
