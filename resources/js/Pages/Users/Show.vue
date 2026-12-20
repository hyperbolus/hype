<script setup>
import AppLayout from '@/Layouts/Dash.vue'
import route from 'ziggy-js'
import ProfileComments from "@/Pages/Users/Partials/ProfileComments.vue";
import Header from "@/Pages/Users/Partials/Header.vue";
import RatingsCurve from "@/Components/RatingsCurve.vue";
import {capitalize, getPrefs, isSameDay, writtenNumber, yearsSince} from "@/util.js";
import TipTap from "@/Components/TipTap.vue";
import {computed} from "vue";
import PaneTable from "@/Components/PaneTable.vue";

const props = defineProps({
    profile: Object,
    comments: Object,
    reviews: Object,
    curve: Object
});

const profileAge = yearsSince(props.profile.created_at);

const prefs = getPrefs();

const serviceColor = [
    'text-white',
    'text-cyan-300',
    'text-fuchsia-300',
    'text-amber-400',
    'text-red-400',

    'text-green-400',
    'text-orange-500',
    'text-indigo-500'
][profileAge - 1];

const infoData = computed(() => {
    let out = {
        reputation: props.profile.reputation,
        credits: props.profile.credits,
        'Name Changes': props.profile.names_count,
        'Member Since': new Date(props.profile.created_at).toLocaleDateString(),
    };

    if (prefs.value.data.zen_reputation) delete out['reputation'];
    if (props.profile.birthday) out['birthday'] = `${new Date(props.profile.birthday).toLocaleDateString()} (${yearsSince(props.profile.birthday)}yo)`;

    return out;
});

const infoLinks = {
    reputation: route('reputation.show', props.profile.id),
    'Name Changes': route('names.show', props.profile.id),
};

const relationshipData = computed(() => {
    let out = {
        followers: props.profile.followers_count,
        following: props.profile.following_count,
        friends: props.profile.friends_count,
        enemies: props.profile.enemies_count
    };

    if (!props.profile.hasOwnProperty('followers_count')) delete out['followers'];
    if (!props.profile.hasOwnProperty('followers_count')) delete out['following'];
    if (!props.profile.hasOwnProperty('friends_count')) delete out['friends'];
    if (!props.profile.hasOwnProperty('enemies_count')) delete out['enemies'];

    return out;
});

const relationshipLinks = computed(() => {
    let out = {
        followers: route('users.relationships', {user: props.profile.id, relationship: 'followers'}),
        following: route('users.relationships', {user: props.profile.id, relationship: 'following'}),
        friends: route('users.relationships', {user: props.profile.id, relationship: 'friends'}),
        enemies: route('users.relationships', {user: props.profile.id, relationship: 'enemies'}),
    };

    if (props.profile.followers_visibility === 3) delete out['followers'];
    if (props.profile.following_visibility === 3) delete out['following'];
    if (props.profile.friends_visibility === 3) delete out['friends'];
    if (props.profile.enemies_visibility === 3) delete out['enemies'];

    return out;
});
</script>
<template>
    <app-layout :fullwidth="true" title="Profile" :decorations="false">
        <Header :profile="profile" :reviews="reviews"/>
        <div class="y md:flex-row lg:max-w-5xl xl:max-w-6xl 2xl:max-w-7xl w-full space-y-4 md:space-y-0 md:space-x-4 py-4 md:px-4">
            <div class="y space-y-4 md:w-1/2 lg:w-1/4">
                <PaneTable title="Account Info" :data="infoData" :links="infoLinks"/>
                <p v-if="profile.birthday && isSameDay(profile.birthday)" class="pane font-bold text-center !mt-2 text-fuchsia-300">Happy Birthday!!!</p>
                <p v-if="profileAge > 0" class="pane font-bold text-center !mt-2" :class="serviceColor">{{ capitalize(writtenNumber(profileAge)) }} Years of Service</p>
                <PaneTable v-if="Object.keys(relationshipData).length > 0" title="Social Stats" :data="relationshipData" :links="relationshipLinks"/>
                <RatingsCurve :model="profile" :curve="curve" type="user"/>
            </div>
            <div class="flex flex-col lg:flex-row space-y-4 lg:space-y-0 lg:space-x-4 md:w-1/2 lg:w-3/4">
                <div class="y space-y-4 lg:w-1/2">
                    <div class="y md:rounded-lg bg-ui-900 divide-y divide-ui-700">
                        <div class="md:rounded-t-lg bg-ui-800 px-2 py-1">Bio</div>
                        <TipTap class="px-2 py-1" v-if="profile.bio && profile.bio !== '<p></p>'" :editable="false" v-model="profile.bio"/>
                        <span v-else class="opacity-50 italic px-4 py-2">This user didn't write anything</span>
                    </div>
                    <div v-if="profile.signature" class="y md:rounded-lg bg-ui-900 divide-y divide-ui-700">
                        <div class="md:rounded-t-lg bg-ui-800 px-2 py-1">Signature</div>
                        <p class="px-4 py-2 whitespace-pre-wrap">{{ profile.signature }}</p>
                    </div>
                    <img v-if="0" alt="" src="https://i.profile.gd/AmoungPequeno.png">
                    <div v-if="0" class="x space-x-2 items-center rounded-md bg-ui-900">
                        <div class="aspect-square bg-ui-700 rounded-l-md p-4 x justify-center items-center">
                            <img class="w-12" alt="" src="https://img.ngfiles.com/defaults/icon-audio.png?f1707337412">
                        </div>
                        <div class="y w-full p-2">
                            <div class="y leading-tight">
                                <div class="x justify-between">
                                    <span class="text-xl font-bold">Chaoz Fantasy</span>
                                    <span class="text-xs underline">Newgrounds</span>
                                </div>
                                <span>ParagonX9</span>
                            </div>
                        </div>
                    </div>
                </div>
                <ProfileComments :profile="profile" :comments="comments"/>
            </div>
        </div>
    </app-layout>
</template>
