<script setup>
import Icon from "../../../Components/Icon.vue";
import Input from "../../../Jetstream/Input.vue";
import DashboardLayout from "../../../Layouts/DashboardLayout.vue";
import {useForm} from '@inertiajs/vue3';
import {onBeforeMount, ref} from "vue";

const props = defineProps({
    scripts: Object
});

const parameters = ref({});

onBeforeMount(() => {
    for (let classname in props.scripts) {
        parameters.value[classname] = {};

        for (let method of props.scripts[classname]) {
            parameters.value[classname][method.name] = {};

            for (let parameter of method.parameters) {
                parameters.value[classname][method.name][parameter.name] = '';
            }
        }
    }
});

const query = (script, method) => {
    let url = new URLSearchParams();
    let func = parameters.value[script]?.[method];

    if (!func) return '';

    for (let param in func) {
        url.set(param, func[param]);
    }

    return url;
}

const form = useForm({
    'class': null,
    'method': null,
});

const run = (classname, method) => {
    form.class = classname;
    form.method = method;
    const url = route('system.scripts.run', classname + '::' + method) + '?' + query(classname, method);
    form.post(url, {
        preserveScroll: true,
    });
}
</script>
<template>
    <dashboard-layout>
        <textarea v-if="0" class="textbox font-mono text-sm">{{ scripts }}</textarea>
        <div v-for="(script, classname) in scripts" class="y space-y-2">
            <div class="x items-center space-x-1.5 font-bold text-2xl">
                <span>{{ classname }}</span>
                <span class="font-mono font-normal text-base text-ui-500 bg-ui-900 px-1.5 py-0.5 rounded">::class</span>
            </div>
            <div v-for="method in script" class="y space-y-1 rounded-md bg-ui-900 border border-ui-700">
                <div class="font-bold text-lg border-b border-ui-700 px-2.5 py-1.5">{{ method.attributes.title ?? (method.name + '()') }}</div>
                <div class="y space-y-1 px-2 py-1">
                    <div v-if="method.attributes.description" class="x space-x-1.5 items-center rounded pr-2 bg-ui-800 p-1">
                        <span class="font-mono px-1.5 font-bold tracking-tighter py-0.5 text-sm text-ui-500 bg-ui-900 rounded">//</span>
                        <p>{{ method.attributes.description }}</p>
                    </div>
                    <p v-if="Object.keys(method.parameters).length === 0" class="italic text-ui-500">This script takes no arguments</p>
                    <label v-for="parameter in method.parameters">
                        <span class="text-sm">{{ parameter.attributes.title ?? parameter.name }}</span>
                        <Input v-model="parameters[classname][method.name][parameter.name]" type="text"/>
                        <span v-if="parameter.attributes.description" class="text-sm text-ui-500">{{ parameter.attributes.description }}</span>
                    </label>
                </div>
                <div class="x space-x-2 items-center bg-ui-950 p-1.5 border-t border-ui-700 rounded-b-md">
                    <button @click="run(classname, method.name)" class="x items-center divide-x divide-ui-700 bg-ui-800 rounded">
                        <span class="px-2 py-1">
                            <Icon v-if="form.processing && classname === form.class && method.name === form.method" class="text-blue-500 animate-spin" name="arrow-path"/>
                            <Icon v-else class="text-green-500" name="play"/>
                        </span>
                        <span class="font-mono text-sm px-2 text-ui-500">{{ method.name }}()</span>
                    </button>
                    <span v-if="form.recentlySuccessful && classname === form.class && method.name === form.method" class="text-green-500">Done</span>
                </div>
            </div>
        </div>
    </dashboard-layout>
</template>
