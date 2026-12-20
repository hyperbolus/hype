<script setup>
import UserLayout from "@/Pages/Users/Partials/UserLayout.vue";
import QueryResults from "@/Components/QueryResults.vue";
import route from "ziggy-js";
import Avatar from "@/Components/Avatar.vue";
import Username from "@/Components/Username.vue";
import {Link} from '@inertiajs/vue3'
import {capitalize} from "@/util.js";

const props = defineProps({
    profile: Object,
    users: Object,
    sorting: Object,
    type: String,
    available: Object,
});
</script>
<template>
    <UserLayout :profile="profile">
        <div class="x gap-2 justify-center items-center mb-2">
            <Link v-if="available.includes('friends')" :href="route('users.relationships', {user: profile.id, relationship: 'friends'})" class="rounded-lg bg-ui-900 border border-ui-700 px-2 py-0.5" :class="{'!border-blue-500': type === 'friends'}">Friends</Link>
            <Link v-if="available.includes('enemies')" :href="route('users.relationships', {user: profile.id, relationship: 'enemies'})" class="rounded-lg bg-ui-900 border border-ui-700 px-2 py-0.5" :class="{'!border-blue-500': type === 'enemies'}">Enemies</Link>
            <Link v-if="available.includes('followers')" :href="route('users.relationships', {user: profile.id, relationship: 'followers'})" class="rounded-lg bg-ui-900 border border-ui-700 px-2 py-0.5" :class="{'!border-blue-500': type === 'followers'}">Followers</Link>
            <Link v-if="available.includes('following')" :href="route('users.relationships', {user: profile.id, relationship: 'following'})" class="rounded-lg bg-ui-900 border border-ui-700 px-2 py-0.5" :class="{'!border-blue-500': type === 'following'}">Following</Link>
        </div>
        <QueryResults :url="route('users.index')" :sorting="sorting" :results="users" v-slot="{ item }" :title="capitalize(type)" container-classes="flex flex-wrap grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="x pane transition shadow hover:shadow-lg hover:bg-opacity-75 justify-between items-center px-4 py-2">
                <div class="x items-center">
                    <Avatar width="w-10" class="mr-4" :user="item"/>
                    <div class="y space-y-1">
                        <span><Username class="font-bold text-lg" :user="item"/> <span class="hidden text-ui-400 text-sm">({{ item.pronouns }})</span></span>
                    </div>
                </div>
            </div>
        </QueryResults>
    </UserLayout>
</template>
