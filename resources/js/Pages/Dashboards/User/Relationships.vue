<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import Avatar from "@/Components/Avatar.vue";
import Username from "@/Components/Username.vue";
import {createRelationship, deleteRelationship} from "@/util.js";
import {computed, ref} from "vue";
import Accordion from "@/Components/Accordion.vue";

const props = defineProps({
    accepted: Object,
    unilateral: Object,
    pending: Object,
});

const pages = computed(() => [
    {
        title: 'Friends & Foes',
        list: props.accepted,
        relationships: [
            {
                title: 'Friend',
                heading: 'Friends',
                empty: 'You have no friends :(',
                verb: 'Unfriend',
                type: '1',
            },
            {
                title: 'Enemy',
                heading: 'Enemies',
                empty: 'You have no enemies >:)',
                verb: 'Un... enemy?',
                type: '2',
            },
        ]
    },
    {
        title: 'Following',
        list: props.unilateral,
        relationships: [
            {
                title: 'Following',
                heading: 'Following',
                empty: 'You are not following any users',
                verb: 'Unfollow',
                type: '5',
            },
        ]
    },
    {
        title: 'Blocked & Muted',
        list: props.unilateral,
        relationships: [
            {
                title: 'Blocked',
                heading: 'Blocked Users',
                empty: 'You have not blocked any users',
                verb: 'Unblock',
                type: '4',
            },
            {
                title: 'Muted',
                heading: 'Muted Users',
                empty: 'You have not muted any users',
                verb: 'Unmute',
                type: '3',
            },
        ]
    },
    {
        title: 'Pending (outgoing)',
        list: props.pending.sent,
        relationships: [
            {
                title: 'Friend',
                heading: 'Friend Requests',
                empty: 'You have not sent any friend requests',
                verb: 'Cancel',
                type: '1',
            },
            {
                title: 'Enemy',
                heading: 'Enemy Requests',
                empty: 'You have not sent any enemy requests',
                verb: 'Cancel',
                type: '2',
            },
        ]
    },
    {
        title: 'Pending (incoming)',
        list: props.pending.received,
        relationships: [
            {
                title: 'Friend Requests',
                heading: 'Friend Requests',
                empty: 'You have not received any friend requests',
                verb: 'Ignore',
                type: '1',
                actions: {
                    'Accept': createRelationship,
                },
            },
            {
                title: 'Enemy Requests',
                heading: 'Enemy Requests',
                empty: 'You have not received any enemy requests',
                verb: 'Ignore',
                type: '2',
                actions: {
                    'Accept': createRelationship,
                },
            },
        ]
    },
]);

const page = ref(0);

const sumRelationships = (page) => {
    let out = 0;
    const list = pages.value[page].list;

    for (let r of pages.value[page].relationships) {
        out += Object.keys(list[r.type] ?? []).length;
    }

    return out;
}
</script>
<template>
    <dashboard-layout>
        <p class="pane">You can block/mute/follow users by going to their profile and opening the menu in the top right.</p>
        <Accordion title="About">
            <p><b>Followed</b> users will appear when sorting by 'Following' in review search.</p>
            <p><b>Blocked</b> users will not be able to message you or post comments on your profile.</p>
            <p><b>Muted</b> users will have their content minimized throughout the site.</p>
            <p><b>Friends</b> let you hide some info from users you aren't friends with.</p>
            <p><b>Enemies</b> are your enemies. They serve no special purpose on-site. But look out for them...</p>
        </Accordion>
        <div class="navbtns flex justify-center flex-wrap gap-2">
            <button v-for="(p, i) in pages" @click="page = i" :class="{'!border-blue-500': i === page}">{{ p.title }}<span class="text-sm font-bold rounded-md ml-2 px-1.5 py-0.5 bg-ui-700">{{ sumRelationships(i) }}</span></button>
        </div>
        <div v-for="relationship in pages[page].relationships" class="y">
            <h2 class="font-bold mx-2">{{ relationship.heading }}</h2>
            <div class="y space-y-2 bg-ui-900 p-2 rounded-lg">
                <span v-if="Object.keys(pages[page].list[relationship.type] ?? {}).length === 0" class="italic text-ui-500">{{ relationship.empty }}</span>
                <div class="x space-x-2 justify-between items-center p-2 bg-ui-800 rounded-md" v-for="user in pages[page].list[relationship.type]" :key="`${user.id}_${relationship.type}_${user.pivot.id}`">
                    <div class="x space-x-2 items-center">
                        <Avatar :user="user"/>
                        <Username :card="false" :user="user"/>
                    </div>
                    <div class="flex gap-2">
                        <div @click="deleteRelationship(relationship.type, user)" class="px-2 py-1 bg-ui-900 rounded cursor-pointer">{{ relationship.verb }}</div>
                        <div v-for="(action, key) in relationship.actions ?? []" @click="action(relationship.type, user)" class="px-2 py-1 bg-ui-900 rounded cursor-pointer">{{ key }}</div>
                    </div>
                </div>
            </div>
        </div>
    </dashboard-layout>
</template>
<style>
.navbtns > button {
    @apply px-2 py-1 rounded-lg border border-ui-700 bg-ui-900;
}
</style>
