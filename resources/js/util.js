import {useDark, useStorage, useToggle} from "@vueuse/core";
import {ref, watch} from "vue";
import {router, useForm, usePage} from "@inertiajs/vue3";
import route from "ziggy-js";
import {useSettingsStore} from "@/stores/settings.ts";

// export const isDark = ref(useDark({
//     selector: '#body'
// }));
export const isDark = ref(true);


export const GDPR_VERSION = 1;
export const GDPR_KEY = 'HYPE::GDPR_ACK';
export const getGDPR = () => {
    let consent = useStorage(GDPR_KEY, {
        version: GDPR_VERSION,
        data: {
            tracking: false,
            targeting: false
        },
        dismissed: false
    });

    if (window.gtag) {
        let tracking = consent.value.data.tracking ? 'granted' : 'denied';
        let targeting = consent.value.data.targeting ? 'granted' : 'denied';
        window.gtag('consent', 'update', {
            'ad_personalization': targeting,
            'ad_user_data': tracking,
            'ad_storage': tracking,
            'analytics_storage': tracking,
        });

        console.log('consent', 'update', {
            'ad_personalization': targeting,
            'ad_user_data': tracking,
            'ad_storage': tracking,
            'analytics_storage': tracking,
        });

        // Updated consents, we need to ask again
        if (consent.value.version < GDPR_VERSION) consent.value.dismissed = false;

        watch(consent, (v, old) => {
            let tracking = v.data.tracking ? 'granted' : 'denied';
            let targeting = v.data.targeting ? 'granted' : 'denied';

            if (v.data.tracking !== old.data.tracking) window.gtag('consent', 'update', {
                'ad_user_data': tracking,
                'ad_storage': tracking,
                'analytics_storage': tracking,
            });

            if (v.data.targeting !== old.data.targeting) window.gtag('consent', 'update', {
                'ad_personalization': targeting,
            });
        })
    }

    return consent;
}

export const impersonating = () => {
    return getUser()?.impersonating ?? false;
}

export const impersonate = (id) => {
    router.post(route('system.users'), {
        action: 'impersonate',
        user: id,
    })
}

export const stopImpersonating = () => {
    router.get(route('impersonate.leave'));
}

export const PREFS_VERSION = 1;
export const PREFS_KEY = 'HYPE::PREFS';
export const PREFS_DEFAULT = {
    version: PREFS_VERSION,
    open: false,
    data: {
        zen: false,
        zen_reputation: false,
        rating_comparators: true,
        extra_ratings: true,
    },
    dismissals: [],
};
export const getPrefs = () => {
    let prefs = useStorage(PREFS_KEY, PREFS_DEFAULT);

    // Backfill new defaults the current preferences don't have yet
    for (let key in PREFS_DEFAULT.data) {
        if (!prefs.value.data.hasOwnProperty(key)) prefs.value.data[key] = PREFS_DEFAULT.data[key];
    }

    // Migrate more drastic format changes
    if (prefs.value.version < PREFS_VERSION) {
        // future schema migration code
    }

    return prefs;
}

export const togglePrefs = () => {
    getPrefs().value.open = !getPrefs().value.open;
}

export const promptGDPR = () => {
    getGDPR().value.dismissed = false;
}

export const getGame = () => {
    return useSettingsStore().settings['game'] ? useSettingsStore().settings['game']['value'] : '';
}

export const hasRelationship = (type, user) => {
    if (isGuest()) return false;

    if (typeof user === 'object') user = user?.id ?? '';

    return usePage().props.user.relationships[type]?.hasOwnProperty(user);
}

export const relationship = (type, user) => {
    if (!hasRelationship(type, user)) return null;

    if (typeof user === 'object') user = user?.id ?? '';

    return usePage().props.user.relationships[type][user];
}

export const createRelationship = (type, user) => {
    if (typeof user === 'object') user = user?.id ?? '';
    useForm({type, user_id: user}).post(route('relationships.store'));
}

export const deleteRelationship = (type, user) => {
    if (typeof user === 'object') user = user?.id ?? '';
    useForm({type}).delete(route('relationships.destroy', user));
}

export const siteName = () => {
    if (settings('_subsite') === 'wiki') return 'Wiki';

    switch (getGame()) {
        case 'geometrydash': return 'Hyperbolus';
        case 'soundodger': return 'Hyperdodger';
    }
}
export const toggleDark = () => {
    useToggle(isDark.value)
}

export const logout = () => {
    router.post('/auth/logout');
}

export const cdn = (path) => (usePage().props.app.asset_url ?? '') + path

export const isSameDay = (date) => {
    if (!(date instanceof Date)) date = new Date(date);
    let today = new Date();
    return today.getMonth() === date.getMonth() && today.getDate() === date.getDate();
}

export const capitalize = (str = '') => str.split(' ').map(str => str.charAt(0).toUpperCase() + str.slice(1)).join(' ');

export const ordinal = (n) => {
    const category = new Intl.PluralRules("en", {type: "ordinal"}).select(n);
    return n + {
        one: "st",
        two: "nd",
        few: "rd",
        other: "th"
    }[category];
}

export const writtenNumber = (n = 0) => ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve'][n]

export const yearsSince = (date) => Math.floor((new Date() - new Date(date)) / (1000 * 60 * 60 * 24 * 365.25));

export const hasRole = (role) => {
    return isAuthenticated() && usePage().props.user.roles.includes(role)
}

export const isAdmin = () => {
    return hasRole('admin')
}

export const isModerator = () => {
    return hasRole('moderator')
}
export const isAuthenticated = () => {
    return usePage().props.auth;
}

export const isGuest = () => {
    return !usePage().props.auth;
}

export const isPremium = (user = null) => {
    if (user === null) {
        if (!isAuthenticated()) return false;
        if (getUser().premium_expires_at === null) return false;

        return new Date(getUser().premium_expires_at) > new Date();
    } else {
        if (user.premium_expires_at === null) return false;

        return new Date(user.premium_expires_at) > new Date();
    }

}

export const getUser = () => {
    return usePage().props.user;
}

export const isUser = (id) => {
    return isAuthenticated() && getUser().id === id;
}

export const isNotUser = (id) => {
    return isAuthenticated() && getUser().id !== id;
}

export const displayRating = (rating, digits = 1) => {
    return rating === null ? '-' : rating.toFixed(digits);
}

const hexToRgb = (hex = '#000000') => {
    // Remove the '#' if it exists
    hex = hex.replace("#", "");

    // Handle short form hex (e.g., "abc")
    if (hex.length === 3) {
        hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
    }

    // Convert hex to RGB
    const r = parseInt(hex.substring(0, 2), 16);
    const g = parseInt(hex.substring(2, 4), 16);
    const b = parseInt(hex.substring(4, 6), 16);

    return `rgb(${r}, ${g}, ${b})`;
}

export const xor = (str, key) => {
    return str.split('').map((char, index) => {
        String.fromCharCode(str.charCodeAt(index) ^ key.charCodeAt(index % key.toString().length))
    }).join()
}

export const saveDecrypt = () => {

}

export const saveEncrypt = () => {

}

export const settings = (key = null) => {
    const obj = useSettingsStore().settings;

    if (key === null) return obj;

    return obj[key];
}

export const wikiNamespaceName = (ns, asPrefix = false) => {
    let namespaces = settings('_wiki').namespaces;

    if (namespaces.hasOwnProperty(ns)) return ns;

    let name = objKeyOf(namespaces, ns);

    if (asPrefix) {
        if (name === settings('_wiki').defaultNamespace) return '';

        return name + ':';
    }

    return name;
}

export const wiki = (destination = null, language = 'en') => {
    let routePrefix = settings('_subsite') === 'wiki' ? 'wiki$' : '';

    if (typeof(destination) === 'object') {
        destination = wikiNamespaceName(destination.namespace, true) + destination.title;
    }

    if (settings('_subsite') !== 'wiki') destination = language + '/' + destination;

    return route(routePrefix + 'wiki', destination)
}

export const difficulties = [
    "Unrated",
    "Auto",
    "Easy",
    "Normal",
    "Hard",
    "Harder",
    "Insane",
    "Easy Demon",
    "Medium Demon",
    "Hard Demon",
    "Insane Demon",
    "Extreme Demon",
];

export const difficulty = (level) => {
    let difficulty = '';

    if (level.epic > 2) {
        difficulty += 'Mythic ';
    } else if (level.epic > 1) {
        difficulty += 'Legendary ';
    } else if (level.epic > 0) {
        difficulty += 'Epic ';
    } else if (level.featured) {
        difficulty += 'Featured ';
    }

    difficulty += difficulties[level.difficulty];

    difficulty += level.stars > 0 ? ` ${level.stars} ★` : ' (unrated)';

    return difficulty;
};

export const trimAtWord = (string, max) => {
    // No need to trim
    if (string.length <= max) return string;

    // We hard trim at length, then trim further
    let trimmed = string.substring(0, max);
    // Heuristics are based on position of the last
    // space vs position of last character in string
    let lastSpace = trimmed.lastIndexOf(" ");

    // If the word cut isn't less than 2/3 of the text,
    // then forget about it and just split the word
    if (lastSpace > (trimmed.length / 3) * 2) {
        trimmed = trimmed.substring(0, Math.min(trimmed.length, lastSpace));
    }

    return trimmed + '...';
}

export const readingTime = (text, wpm = 200) => Math.ceil(text.split(/\s+/).length / wpm);

export const toHHMMSS = (n) => {
    n = n | 0;
    let hours = Math.floor(n / 3600);
    let minutes = Math.floor((n - (hours * 3600)) / 60);
    let seconds = n - (hours * 3600) - (minutes * 60);

    let time = '';
    if (hours > 0) time += `${hours}:`.padStart(3, '0')
    time += `${minutes}:`.padStart(hours > 0 ? 3 : 2, '0')
    time += `${seconds}`.padStart(2, '0')

    return time;
}

export const objFirst = (obj, fallback = null) => Object.keys(obj)[0] ?? fallback;

export const objKeyOf = (obj, value) => {
    for (const key in obj) if (obj[key] === value) return key;

    return null;
}

export const objKeyBy = (obj, property) => {
    let out = {};

    for (const key in obj) if (obj[key].hasOwnProperty(property)) out[obj[key][property]] = obj[key];

    return out;
}

export const readonly = (e, reset) => {
    e.currentTarget.value = reset;
    return true;
}
export const invisiblePixel = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';
