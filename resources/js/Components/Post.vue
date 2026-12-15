<script setup>
import {Link, useForm, usePage} from "@inertiajs/vue3";
import Username from "@/Components/Username.vue";
import route from "ziggy-js";
import Avatar from "@/Components/Avatar.vue";
import TipTap from "@/Components/TipTap.vue";
import Timestamp from "@/Components/Timestamp.vue";
import {computed, onBeforeMount, onUpdated, ref} from "vue";
import prettyBytes from "pretty-bytes";
import Lightbox from "@/Components/Lightbox.vue";
import ReportModal from "@/Components/ReportModal.vue";
import {getPrefs, hasRelationship, isAuthenticated, isGuest, readonly} from "@/util.js";
import Tooltip from "@/Components/Tooltip.vue";
import UserTitle from "@/Components/UserTitle.vue";
import {isAdmin, isUser} from "../util";
import Icon from "./Icon.vue";

const props = defineProps({
    post: {
        reactions: Array
    },
    preview: Boolean,
    postbit: {
        type: Boolean,
        default: true
    },
    user: Object,
    op: Number
})

const user = props.post.author ?? props.user

const repColor = (rep) => {
    if (rep > 0) {
        return 'text-green-500'
    } else if (rep < 0) {
        return 'text-red-500'
    }
}

const searchLikes = () => {
    let found = false
    if (usePage().props.auth && props.post.reactions) {
        props.post.reactions.forEach((l) => {
            if (l.reacter_id === usePage().props.user.id) {
                found = true
            }
        })
    }
    liked.value = found
}

onBeforeMount(searchLikes)
onUpdated(searchLikes)

const liked = ref(false)

const like = useForm({})

const sendLike = () => {
    like.post(route('likes.store', props.post), {
        preserveScroll: true
    })
};

const highlighted = ref(false);

onBeforeMount(() => {
    let hash = [...window.location.hash.matchAll(/^#~post\/(\d+)$/g)];

    if (hash.length > 0 && hash[0].length > 1 && hash[0][1] === `${props.post?.id}`) {
        highlighted.value = true;
        setTimeout(() => highlighted.value = false, 1500)
    }
});

const prefs = getPrefs();

const forceUnmute = ref(false);

const muted = computed(() => {
    if (isGuest() || forceUnmute.value) return false;

    return hasRelationship(3, props.post.author_id);
});
</script>
<template>
    <div :id="`~post/${post.id}`" class="y pane !p-0 border border-ui-700 outline transition-[outline-color] duration-1000" :class="{'outline-blue-500': highlighted, 'outline-transparent': !highlighted}">
        <div class="flex flex-col md:flex-row">
            <div v-if="postbit" class="relative rounded-tl-lg bg-ui-800 !bg-opacity-50 shrink-0 items-center md:border-r border-r-ui-700">
                <div v-if="muted" class="x items-center gap-2 px-2 py-2 h-full">
                    <Avatar :user="user" size="size-6"/>
                    <Username :user="user"/>
                </div>
                <div v-else class="flex md:flex-col md:items-center z-10 gap-4 p-4 sticky top-0 md:w-48">
                    <div v-if="user.postbit_url" class="absolute rounded-tl-lg -z-10 top-0 left-0 w-full h-full opacity-50" :style="'-webkit-mask:linear-gradient(rgba(255, 255, 255, 0.65) 50%, transparent 100%);background-image: url(\'' + user.postbit_url + '\');background-size:cover;background-position:top;'"></div>
                    <div class="hidden md:flex flex-col gap-1 text-center items-center py-1">
                        <span class="x items-center gap-1.5 z-50"><Username :flag="true" :class="{'glass px-2 backdrop-blur-sm': user.postbit_url}" :user="user"/></span>
                        <UserTitle class="text-sm" :class="{'glass px-2 py-0.5 backdrop-blur-sm': user.postbit_url}" :user="user"/>
                    </div>
                    <div class="flex place-center">
                        <Avatar width="w-32 md:w-40" :user="user"/>
                    </div>
                    <div class="y grow gap-4 items-start md:w-full">
                        <div class="flex flex-col md:hidden gap-1 text-center py-1">
                            <span class="x items-center gap-2"><Username :flag="true" :class="{'glass px-2 backdrop-blur-sm': user.postbit_url}" :user="user"/></span>
                            <UserTitle class="text-sm" :class="{'glass px-2 py-0.5 backdrop-blur-sm': user.postbit_url}" :user="user"/>
                        </div>
                        <div class="pane !px-3 space-y-1 w-full h-fit text-xs backdrop-blur-sm">
                            <div v-if="!prefs.data.zen_reputation" class="flex justify-between">
                                <span>Reputation:</span>
                                <Link :href="route('reputation.show', user.id)" :class="repColor(user.reputation)">{{ user.reputation }}</Link>
                            </div>
                            <div class="flex justify-between">
                                <span>Posts:</span>
                                <span>{{ user.posts_count }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Credits:</span>
                                <span>{{ user.credits }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="y w-full min-w-0">
                <div class="x justify-between items-center text-xs" :class="muted ? 'p-2' : 'px-2 pt-2'">
                    <div class="x gap-1 items-center " :class="preview ? 'text-amber-500' : 'text-ui-400'">
                        <Icon v-if="preview" size="16" name="exclamation-triangle" scale="size-3"/>
                        <template v-else>
                            <span v-if="user.id === op" class="text-xs bg-ui-800 rounded-lg px-2 py-0.5 font-bold">OP</span>
                            <Icon size="16" name="clock" scale="size-3"/>
                        </template>
                        <span v-if="!preview">{{ new Date(post.created_at).toLocaleString([], {day: '2-digit', month: '2-digit', year:'2-digit', hour: '2-digit', minute: '2-digit'}) }}</span>
                        <span v-else>THIS JUST A PREVIEW, YOU STILL NEED TO POST YOUR MESSAGE</span>
                    </div>
                    <div v-if="!preview && postbit" class="x items-center space-x-2">
                        <span class="opacity-50">ID: {{ post.id }}</span>
                        <div v-if="hasRelationship(3, user)" @click="forceUnmute = !forceUnmute" class="x gap-1.5 items-center cursor-pointer px-2 py-1 rounded-lg border border-ui-700 bg-ui-800 text-ui-400">
                            <Icon v-if="forceUnmute" name="speaker-wave" scale="size-5"/>
                            <Icon v-else name="speaker-x-mark" scale="size-5"/>
                            <span>{{ forceUnmute ? 'Hide' : 'Show' }}</span>
                        </div>
                    </div>
                </div>
                <div v-if="!muted" class="y h-full w-full justify-between px-2 pb-2 gap-2">
                    <p v-if="!post.body" class="text-ui-800 text-3xl text-center h-1/2">This post is empty... Like your soul...</p>
                    <div v-else class="h-full w-full p-2">
                        <div class="y justify-between">
                            <TipTap :editable="false" v-model="post.body"/>
                            <details class="text-xs" v-if="isAdmin()">
                                <summary class="opacity-50 cursor-pointer">Raw Message</summary>
                                <pre class="w-full overflow-x-auto">{{ post.body }}</pre>
                            </details>
                        </div>
                    </div>
                    <template v-if="post.media && post.media.length > 0">
                        <span class="text-sm tracking-widest uppercase opacity-50 mt-2">Attachments</span>
                        <span v-if="!isAuthenticated()" class="text-sm">(You must log in to download)</span>
                        <div v-for="(media, index) in post.media" :key="index" class="y gap-2 my-2">
                            <div class="x justify-between items-center rounded box !px-2 !py-1">
                                <div class="x gap-2 items-center">
                                    <!--
                                    Proposed Types:
                                    - File/Paperclip
                                    - Archive
                                    - Image
                                    - Gif
                                    - Film
                                    -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                        <path d="M3 3.5A1.5 1.5 0 014.5 2h6.879a1.5 1.5 0 011.06.44l4.122 4.12A1.5 1.5 0 0117 7.622V16.5a1.5 1.5 0 01-1.5 1.5h-11A1.5 1.5 0 013 16.5v-13z" />
                                    </svg>
                                    <a class="text-sm text-blue-500 hover:underline" href="/download/X3D76GqO">{{ media.filename }}</a>
                                    <span class="text-xs">({{ prettyBytes(media.bytes) }})</span>
                                </div>
                                <div class="x gap-2">
                                    <span class="text-xs">{{ media.downloads }} Downloads</span>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-if="!preview && (post.created_at !== post.updated_at)" class="x mb-2 items-center space-x-1 text-xs text-ui-400">
                        <Icon name="pencil" scale="size-3"/>
                        <span>This post last modified <Timestamp :time="post.updated_at"/>, by <Username :user="user"/></span>
                    </div>
                    <div v-if="!preview" class="x justify-between">
                        <Lightbox v-if="isAuthenticated()">
                            <div class="p-1.5 cursor-pointer bg-ui-800 text-ui-400 hover:text-white hover:bg-red-500 transition rounded">
                                <Icon name="flag" scale="size-4"/>
                            </div>
                            <template #content>
                                <ReportModal :reportable_id="post.id" :reportable_type="21" @click.stop class="cursor-auto"/>
                            </template>
                        </Lightbox>
                        <div class="x space-x-2">
                            <div @click="sendLike" class="p-1.5 cursor-pointer bg-ui-800 hover:text-white transition rounded" :class="liked ? 'text-red-500 hover:bg-red-500' : 'text-green-500 hover:bg-green-500'">
                                <Icon name="heart" scale="size-4"/>
                            </div>
                            <Tooltip container-class="!right-0">
                                <div class="p-1.5 cursor-pointer bg-ui-800 text-ui-400 hover:text-white transition rounded">
                                    <Icon name="share" scale="size-4"/>
                                </div>
                                <template #content>
                                    <div class="p-2 w-fit">
                                        Permalink
                                        <input @input="e => readonly(e, route('posts.show', post))" type="text" class="bg-ui-800 rounded !py-1 !px-2 border-0" :value="route('posts.show', post)"/>
                                    </div>
                                </template>
                            </Tooltip>
                            <Link v-if="isUser(post.author_id)" :href="route('posts.edit', post.id)" class="p-1.5 uppercase tracking-widest text-xs cursor-pointer bg-ui-800 rounded">Edit</Link>
                        </div>
                    </div>
                </div>
                <div v-if="user.signature ? post.signature ?? user.signature_visibility : false" class="px-4 py-2 border-t border-t-ui-700">
                    <p class="whitespace-pre-wrap">{{ user.signature }}</p>
                </div>
            </div>
        </div>
        <div v-if="!preview && post.reactions && post.reactions.length > 0 && !muted" class="x z-10 items-center border-t p-2 space-x-2 border-t-ui-700">
            <div class="x items-center space-x-1 text-green-500">
                <Icon name="heart" scale="size-4"/>
                <span>{{ post.reactions.length }}</span>
            </div>
            <Username class="!text-sm" v-for="reaction in post.reactions" :key="reaction.id" :user="reaction.reacter"/>
        </div>
    </div>
</template>
