<script setup>
import AppLayout from '@/Layouts/Dash.vue'
import {Link, useForm} from '@inertiajs/vue3';
import Username from "@/Components/Username.vue";
import route from 'ziggy-js'
import Pagination from "@/Components/Pagination.vue";
import Button from "@/Jetstream/Button.vue";
import {isAdmin, isAuthenticated, isNotUser, isUser} from "@/util.js";
import Avatar from "@/Components/Avatar.vue";
import UserTitle from "@/Components/UserTitle.vue";
import {useTimeAgo} from "@vueuse/core";
import {onBeforeMount, ref} from "vue";
import Icon from "../../../Components/Icon.vue";
import UserLayout from "@/Pages/Users/Partials/UserLayout.vue";

const props = defineProps({
    profile: Object,
    reps: Object,
    rep: Object,
    filter: String,
})

const form = useForm({
    reputation: props.rep?.reputation ?? 0,
    reason: props.rep?.reason ?? '',
})

const submit = () => {
    form.post(route('reputation.store', props.profile.id))
}

const deleteReputation = (id) => {
    form.delete(route('reputation.destroy', id))
}

const repColor = (rep, positive, negative) => {
    if (rep < 0) return negative;
    if (rep > 0) return positive;
    return '';
}

const hidden = ref([]);

onBeforeMount(() => {
    for (let i = 0; i < props.reps.data.length; i++) {
        hidden.value.push((props.reps.data[i].sender ?? props.reps.data[i].recipient).banned_at !== null)
    }
})
</script>
<template>
    <UserLayout :profile="profile">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex flex-col space-y-2 md:w-3/4">
                <h2 class="font-bold text-2xl">{{ profile.name }}'s {{ filter === 'given' ? 'Given' : 'Received'}} Reputation</h2>
                <div class="x items-center justify-between pane rounded relative">
                    <div class="z-10 x space-x-4">
                        <Avatar width="size-12" :user="profile"/>
                        <div class="y">
                            <Username :card="false" :user="profile"/>
                            <UserTitle class="[text-shadow:black_0_1px_3px]" :user="profile"/>
                        </div>
                    </div>
                    <div v-if="filter !== 'given'" class="z-10 rounded bg-ui-800 px-3 py-1" :class="{'!bg-green-600': profile.reputation > 0, '!bg-red-600': profile.reputation < 0, 'text-white': profile.reputation !== 0}">{{ profile.reputation }}</div>
                    <div class="absolute inset-0 bg-cover bg-bottom opacity-25" :style="`background-image:url(${profile.banner_url});`"></div>
                </div>
                <Link :href="filter === 'given' ? `${route('reputation.show', profile.id)}` : `${route('reputation.show', profile.id)}?filter=given`" class="px-2 py-1 rounded-lg bg-blue-500 text-white font-bold text-center">Show {{ filter !== 'given' ? 'Given' : 'Received'}} Reputation</Link>
                <Pagination :list="reps"/>
                <div v-if="reps.data.length > 0" class="pane !px-0 !py-0 divide-y divide-ui-700">
                    <div v-for="(rep, i) in reps.data" class="x items-center py-4 px-4 relative">
                        <div v-if="hidden[i]" class="x space-x-4 items-center justify-center absolute inset-0 bg-ui-1000/75 backdrop-blur-sm z-30 px-2 py-1 text-sm text-center">
                            <p>This score is from a banned user and does not affect reputation.</p>
                            <button @click="hidden[i] = false" class="px-2 py-1 rounded bg-ui-800">Show</button>
                        </div>
                        <div class="x items-center p-2 w-8 h-8 rounded mr-4 bg-ui-800" :class="{'!bg-red-600': rep.reputation < 0, '!bg-green-600': rep.reputation > 0, 'text-white': rep.reputation !== 0}">
                            <span class="text-center w-full">{{ rep.reputation > 0 ? '+' : '' }}{{ rep.reputation }}</span>
                        </div>
                        <div class="y w-full">
                            <div class="x space-x-2 justify-between">
                                <div class="x items-center space-x-1 grow text-sm">
                                    <span v-if="rep.recipient">Given to:</span>
                                    <Username :user="rep.sender ?? rep.recipient"/>
                                    <span v-if="(rep.sender ?? rep.recipient).banned_at !== null" class="text-ui-600">(banned)</span>
                                </div>
                                <span class="text-sm text-ui-600">{{ useTimeAgo(rep.created_at) }}</span>
                                <button v-if="isAdmin()" @click="deleteReputation(rep.id)" class="bg-ui-800 rounded p-1.5 text-red-500 hover:text-white hover:bg-red-500">
                                    <Icon scale="size-4" name="trash"/>
                                </button>
                            </div>
                            <span class="text-sm">{{ rep.reason ?? 'none' }}</span>
                        </div>
                    </div>
                </div>
                <p v-else class="pane text-center italic text-ui-500">User has no reputation</p>
                <Pagination :list="reps"/>
            </div>
            <div class="flex flex-col space-y-4 md:w-3/4">
                <h2 class="mx-2 font-bold text-2xl">Give Reputation</h2>
                <div class="space-y-2 pane">
                    <p>Giving reputation to a user (negative or positive) helps to distinguish nice or helpful users from unhelpful users.</p>
                    <p>It is highly discouraged to give someone rep because of status or clout (being a moderator or famous player/creator)</p>
                </div>
                <p v-if="!isAuthenticated()" class="pane">You must be logged in to give reputation</p>
                <p v-if="isUser(profile.id)" class="pane">You cannot give yourself reputation</p>
                <div v-if="isNotUser(profile.id)" class="pane !pb-4">
                    <span class="text-sm font-bold">Reputation</span>
                    <select v-model.number="form.reputation" class="mb-1 block rounded p-1 border-ui-700 bg-ui-800 pl-2 pr-8"  :class="repColor(form.reputation, 'text-green-500', 'text-red-500')">
                        <option v-if="isAdmin()" value="3" class="text-green-400">+3</option>
                        <option v-if="isAdmin()" value="2" class="text-green-400">+2</option>
                        <option value="1" class="text-green-400">+1</option>
                        <option class="text-ui-200" value="0">Neutral</option>
                        <option value="-1" class="text-red-400">-1</option>
                        <option v-if="isAdmin()" value="-2" class="text-red-400">-2</option>
                        <option v-if="isAdmin()" value="-3" class="text-red-400">-3</option>
                    </select>
                    <span class="text-sm font-bold">Comment</span>
                    <textarea v-model="form.reason" class="textbox" placeholder="Write something..."></textarea>
                    <span class="block text-sm" :class="{'text-amber-500': form.reason.length > 200, 'text-red-500': form.reason.length > 250}">{{form.reason.length}}/250</span>
                    <div class="x space-x-2 mt-2">
                        <Button @click="submit" :disabled="form.reason.length > 250 || form.reason.length === 0">{{ rep ? 'Edit' : 'Submit' }}</Button>
                        <button v-if="rep" @click="deleteReputation(rep.id)" class="button text-red-500 hover:bg-red-500 hover:text-white">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </UserLayout>
</template>
