<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import {router} from "@inertiajs/vue3";
import Avatar from "@/Components/Avatar.vue";
import Username from "@/Components/Username.vue";
import route from "ziggy-js";

const props = defineProps({
    sent: Object
});

const relationships = [
    {
        title: 'Following',
        verb: 'Unfollow',
        type: '5',
    },
    {
        title: 'Muted',
        verb: 'Unmute',
        type: '3',
    },
    {
        title: 'Blocked',
        verb: 'Unblock',
        type: '4',
    },
];
</script>
<template>
    <dashboard-layout>
        <p class="pane">You can block/mute/follow users by going to their profile and opening the menu in the top right.</p>
        <p class="pane"><b>Followed</b> users will appear when sorting by 'Following' in review search.</p>
        <p class="pane"><b>Blocked</b> users will not be able to message you or post comments on your profile.</p>
        <p class="pane"><b>Muted</b> users will have their content minimized throughout the site.</p>
        <div v-for="(relationship) in relationships" class="y">
            <h2 class="font-bold mx-2">{{ relationship.title }} Users</h2>
            <div class="y space-y-2 bg-ui-900 p-2 rounded-lg">
                <span v-if="$page.props.user.relationships[relationship.type].length === 0" class="italic text-ui-500">You have no {{ relationship.title }} users</span>
                <div class="x space-x-2 justify-between items-center p-2 bg-ui-800 rounded-md" v-for="user in $page.props.user.relationships[relationship.type]">
                    <div class="x space-x-2 items-center">
                        <Avatar :user="user"/>
                        <Username :card="false" :user="user"/>
                    </div>
                    <div @click="router.delete(route('relationships.destroy', user.id), {type: relationship.type})" class="px-2 py-1 bg-ui-900 rounded cursor-pointer">{{ relationship.verb }}</div>
                </div>
            </div>
        </div>
    </dashboard-layout>
</template>
