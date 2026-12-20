<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import Avatar from "@/Components/Avatar.vue";
import Username from "@/Components/Username.vue";
import {createRelationship, deleteRelationship} from "@/util.js";
import {computed, ref} from "vue";

const props = defineProps({
    accepted: Object,
    unilateral: Object,
    pending: Object,
});

const pages = computed(() => [
    {
        title: 'Friends',
        list: props.accepted,
        relationships: [
            {
                title: 'Friend',
                verb: 'Unfriend',
                type: '1',
            },
        ]
    },
    {
        title: 'Following',
        list: props.unilateral,
        relationships: [
            {
                title: 'Following',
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
                verb: 'Unblock',
                type: '4',
            },
            {
                title: 'Muted',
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
                verb: 'Cancel',
                type: '1',
            },
            {
                title: 'Enemy',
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
                title: 'Friend',
                verb: 'Accept',
                type: '1',
                action: createRelationship,
            },
            {
                title: 'Enemy',
                verb: 'Accept',
                type: '2',
                action: createRelationship,
            },
        ]
    },
]);

const page = ref(0);
</script>
<template>
    <dashboard-layout>
        <p class="pane">You can block/mute/follow users by going to their profile and opening the menu in the top right.</p>
        <p class="pane"><b>Followed</b> users will appear when sorting by 'Following' in review search.</p>
        <p class="pane"><b>Blocked</b> users will not be able to message you or post comments on your profile.</p>
        <p class="pane"><b>Muted</b> users will have their content minimized throughout the site.</p>
        <div class="navbtns flex justify-center flex-wrap gap-2">
            <button v-for="(p, i) in pages" @click="page = i">{{ p.title }}</button>
        </div>
        <div v-for="relationship in pages[page].relationships" class="y">
            <h2 class="font-bold mx-2">{{ relationship.title }} Users</h2>
            <div class="y space-y-2 bg-ui-900 p-2 rounded-lg">
                <span v-if="Object.keys(pages[page].list[relationship.type] ?? {}).length === 0" class="italic text-ui-500">You have not {{ relationship.title }} any users</span>
                <div class="x space-x-2 justify-between items-center p-2 bg-ui-800 rounded-md" v-for="user in pages[page].list[relationship.type]">
                    <div class="x space-x-2 items-center">
                        <Avatar :user="user"/>
                        <Username :card="false" :user="user"/>
                    </div>
                    <div @click="(relationship.action ?? deleteRelationship)(relationship.type, user)" class="px-2 py-1 bg-ui-900 rounded cursor-pointer">{{ relationship.verb }}</div>
                </div>
            </div>
        </div>
    </dashboard-layout>
</template>
<style>
.navbtns > button {
    @apply px-2 py-0.5 rounded-lg border border-ui-700 bg-ui-900;
}
</style>
