<script setup>
import {difficulty, getGame} from "@/util.js";
import DifficultyFace from "@/Components/DifficultyFace.vue";
import Tooltip from "@/Components/Tooltip.vue";
import patternBG from "@/../images/card_background_outline.svg?no-inline"
import Icon from "@/Components/Icon.vue";
import {computed, ref} from "vue";
import VideoLightbox from "@/Components/VideoLightbox.vue";
import route from "ziggy-js";
import PaneTable from "@/Components/PaneTable.vue";

const props = defineProps({
    level: Object,
    pointercrate: Object,
    gddl: Object,
});

const video = computed(() => {
    if (props.level.videos.length > 1) return props.level.videos[0];

    if (props.pointercrate[0]?.video) return props.pointercrate[0].video;

    if (props.gddl && props.gddl.showcase) return props.gddl.showcase;

    return null;
});

const levelData = ref({
    'ID': props.level.id,
    'Title': props.level.name,
    'Creator': props.level.creator,
    'Downloads': props.level.downloads,
    'Likes': props.level.likes,
});

const songData = ref({
    'ID': props.level.song_id,
    'Song': props.level.song_name,
    'Artist': props.level.song_author,
});
// getYoutubeId()
</script>
<template>
    <div class="relative bg-ui-1000 min-h-screen">
        <div class="absolute inset-0 bg-ui-900" style="mask-size: 8rem;" :style="`mask-image: url('${patternBG}?');`"></div>
<!--        <img class="absolute top-0 left-0 right-0 w-full max-h-screen object-cover h-full" alt="" :src="level.banner_url ?? ('https://levelthumbs.prevter.me/thumbnail/' + level.id + '/small')"/>-->
        <div class="y items-center h-screen overflow-x-hidden overflow-y-auto relative pt-8 p-2 lg:p-8">
            <div class="fade-screen absolute top-0 w-full h-[125dvh]">
                <img class="fade-angle absolute inset-0 w-full object-cover h-full" alt="" :src="level.banner_url ?? ('https://levelthumbs.prevter.me/thumbnail/' + level.id + '/high')"/>
            </div>
            <div class="x items-end w-full max-w-6xl z-20 px-6">
                <div class="w-fit mb-2 mr-6">
                    <Tooltip :message="difficulty(level)" class="">
                        <DifficultyFace v-bind="level" class="w-20 md:w-36"/>
                    </Tooltip>
                </div>
                <div class="mb-3 md:mb-5">
                    <h1 class="font-bold text-4xl md:text-5xl text-white [text-shadow:black_0_0_20px,black_0_0_5px]">{{ level.name }}</h1>
                    <a class="text-white text-xl [text-shadow:black_0_0_20px,black_0_0_5px]">{{ level.creator }}</a>
                </div>
            </div>
            <div class="y gap-4 relative z-10 bg-ui-950/75 backdrop-blur border border-ui-700 rounded-lg p-6 w-full max-w-6xl shadow-xl">
                <div class="x items-center gap-2">
                    <div class="x items-center gap-1 bg-ui-900/75 px-2 py-1 rounded-lg">
                        <Icon name="clipboard" scale="size-4"/>
                        <span>{{ level.id }}</span>
                    </div>
                    <div class="x items-center gap-1 bg-ui-900/75 px-2 py-1 rounded-lg">
                        <Icon name="star" scale="size-4"/>
                        <span>{{ level.stars }}</span>
                    </div>
                    <div class="x items-center gap-1 bg-ui-900/75 px-2 py-1 rounded-lg">
                        <Icon name="clock" scale="size-4"/>
                        <span>{{ level.length }}</span>
                    </div>
                    <div class="x items-center gap-1 bg-ui-900/75 px-2 py-1 rounded-lg">
                        <Icon name="arrow-down-circle" scale="size-4"/>
                        <span>{{ level.downloads }}</span>
                    </div>
                    <div class="x items-center gap-1 bg-ui-900/75 px-2 py-1 rounded-lg">
                        <Icon name="hand-thumb-up" scale="size-4"/>
                        <span>{{ level.likes }}</span>
                    </div>
                </div>
                <div v-if="0" class="flex gap-2 overflow-x-auto">
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                    <div class="aspect-video h-32 bg-ui-900/50 rounded-lg"></div>
                </div>
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="y gap-2 md:w-1/2 lg:w-2/3 shrink-0">
                        <div class="flex flex-wrap gap-1 text-sm">
                            <button class="px-2 py-0.5 bg-ui-900/75 rounded-md">Descrption</button>
                            <button v-if="0" class="px-2 py-0.5 bg-ui-900/75 rounded-md">Extended</button>
                        </div>
                        <p class="glasspane">{{ level.description }}</p>
                        <h2>Other Sites</h2>
                        <div class="flex flex-wrap gap-2 links">
                            <a :href="`https://hyperbolus.net/level/${level.id}`"><span v-if="level.rating_overall" class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">{{ level.rating_overall.toFixed(2) }}</span>Hyperbolus</a>
                            <a :href="`https://gdbrowser.com/${level.id}`">GD Browser</a>
                            <a :href="`https://history.geometrydash.eu/level/${level.id}`">GD History</a>
                        </div>
                        <h2>Lists</h2>
                        <div class="flex flex-wrap gap-2 links">
                            <a :href="`https://globalstatsviewer.com/levels/${level.id}`">Global Stats Viewer</a>
                            <a v-if="pointercrate[0]?.position" :href="`https://pointercrate.com/ratedplus/permalink/${pointercrate[0].id}`"><span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">#{{ pointercrate[0].position }}</span>Pointercrate Rated+</a>
                            <a v-if="pointercrate[0]?.rated_position" :href="`https://pointercrate.com/demonlist/permalink/${pointercrate[0].id}`"><span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">#{{ pointercrate[0].rated_position }}</span>Pointercrate</a>
                            <a v-if="gddl" :href="`https://gdladder.com/level/${level.id}`">GDDL</a>
                            <a v-if="level.stars > 0 && level.difficulty == 11" :href="`https://aredl.net/list/${level.id}${level.length == 5 ? '?list=platformer' : ''}`">AREDL</a>
                            <a v-if="level.length == 5" :href="`https://pemonlist.com/level/${level.id}`">Pemonlist</a>

                            <span v-if="!pointercrate[0]?.position" class="opacity-50">Pointercrate Rated+</span>
                            <span v-if="!pointercrate[0]?.position" class="opacity-50">Pointercrate</span>
                            <span v-if="gddl" class="opacity-50">GDDL</span>
                            <span v-if="!(level.stars > 0 && level.difficulty == 11)" class="opacity-50">AREDL</span>
                            <span v-if="level.length != 5" class="opacity-50">Pemonlist</span>
                        </div>
                        <template v-if="gddl">
                            <h2>GDDL</h2>
                            <div class="flex flex-wrap gap-x-2 gap-y-1">
                                <span class="px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/80">
                                    <span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">{{ gddl.Rating?.toFixed(1) ?? '-' }}</span>
                                    <span>Tier</span>
                                </span>
                                <span class="px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/80">
                                    <span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">{{ gddl.Enjoyment?.toFixed(1) ?? '-' }}</span>
                                    <span>Enjoyment</span>
                                </span>
                                <span class="px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/80">
                                    <span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">#{{ gddl.DifficultyIndex }}</span>
                                    <span>Position</span>
                                </span>
                                <span class="px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/80">
                                    <span class="mr-1.5 text-sm bg-ui-700 px-1.5 py-0.5 font-bold rounded-lg">#{{ gddl.PopularityIndex }}</span>
                                    <span>Popularity</span>
                                </span>
                            </div>
                        </template>
                        <div class="grow"></div>
                        <p class="text-ui-500 text-sm">Data collected from GD Servers, GDDL, Pointercrate and Hyperbolus</p>
                    </div>
                    <div class="y gap-2 md:w-1/2 lg:w-1/3">
                        <p v-if="0" class="bg-blue-500/25 border border-blue-500/75 px-2 py-1 rounded-lg text-sm"><span class="text-white font-bold">Is this your level?</span> Claim this page to edit credits, screenshots, videos, extended rich-text description and more!</p>
                        <h2 class="font-bold text-lg">Video</h2>
                        <VideoLightbox v-if="video" :video="video"/>
                        <PaneTable title="Level Info" pane-classes="y gap-2 glasspane !px-3 !py-2" :data="levelData" :copyables="['ID']" :links="{'Creator': route('profiles.show', level.creator)}"/>
                        <PaneTable title="Song Info" pane-classes="y gap-2 glasspane !px-3 !py-2" :data="songData" :copyables="['ID']" :links="{'Artist': `//${level.song_author}.newgrounds.com`, 'Song': `//newgrounds.com/audio/listen/${level.song_id}`}"/>
                        <div v-if="0" class="glasspane">
                            <h2 class="font-bold text-ui-500">Publisher</h2>
                            <div class="flex flex-wrap gap-x-2 gap-y-0 text-sm text-white">
                                <span>{{ level.creator }}</span>
                            </div>
                            <h2 v-if="0" class="font-bold text-ui-500">Creators</h2>
                            <div v-if="0" class="flex flex-wrap gap-x-2 gap-y-0 text-sm text-white">
                                <span>ViPRiN</span>
                                <span>Etzer</span>
                                <span>Michigun</span>
                                <span>ZenthicAlpha</span>
                                <span>SaRy</span>
                                <span>Darnoc</span>
                                <span>Subwoofer</span>
                                <span>Serponge</span>
                            </div>
                            <h2 v-if="0" class="font-bold text-ui-500">Playtesters</h2>
                            <div v-if="0" class="flex flex-wrap gap-x-2 gap-y-0 text-sm text-white">
                                <span>ViPRiN</span>
                                <span>Etzer</span>
                                <span>Michigun</span>
                                <span>ZenthicAlpha</span>
                                <span>SaRy</span>
                                <span>Darnoc</span>
                                <span>Subwoofer</span>
                                <span>Serponge</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style>
.glasspane {
    @apply px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/50;
}

.links > a, .links > span {
    @apply px-2 py-1 rounded-lg border border-ui-700/75 bg-ui-900/80;
}

.fade-screen {
    mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 85%, rgba(0,0,0,0) 100%);
}

.fade-angle {
    mask-image: linear-gradient(-15deg, rgba(0,0,0,0.1) 10%, rgba(0,0,0,1) 55%);
}
</style>
