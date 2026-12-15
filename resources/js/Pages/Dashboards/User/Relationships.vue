<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import {router} from "@inertiajs/vue3";
import Avatar from "@/Components/Avatar.vue";
import Username from "@/Components/Username.vue";
import route from "ziggy-js";

const props = defineProps({
    sent: Object
});

const relationships = {
    '4': {
        title: 'Blocked',
        verb: 'Unblock',
    },
    '3': {
        title: 'Muted',
        verb: 'Unmute',
    }
};
</script>
<template>
    <dashboard-layout>
        <p class="pane">You can block/mute users by going to their profile and opening the menu in the top right. Blocked users will not be able to message you or post comments on your profile. Muted users will have their content minimized throughout the site.</p>
        <div v-for="(relationship, type) in $page.props.user.relationships" class="y">
            <h2 class="font-bold mx-2">{{ relationships[type].title }} Users</h2>
            <div class="y space-y-2 bg-ui-900 p-2 rounded-lg">
                <span v-if="relationship.length === 0" class="italic text-ui-500">You have no {{ relationships[type].title }} users</span>
                <div class="x space-x-2 justify-between items-center p-2 bg-ui-800 rounded-md" v-for="user in relationship">
                    <div class="x space-x-2 items-center">
                        <Avatar :user="user"/>
                        <Username :card="false" :user="user"/>
                    </div>
                    <div @click="router.delete(route('relationships.destroy', user.id), {type})" class="px-2 py-1 bg-ui-900 rounded cursor-pointer">{{ relationships[type].verb }}</div>
                </div>
            </div>
        </div>
    </dashboard-layout>
</template>
