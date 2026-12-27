<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage, usePoll } from '@inertiajs/vue3';

const programMenu = [
    { route: 'backend.programs.index', pattern: 'backend.programs.*', label: 'Programs' },
    { route: 'backend.divisions.index', pattern: 'backend.divisions.*', label: 'Divisions' },
    { route: 'backend.programme-groups.index', pattern: 'backend.programme-groups.*', label: 'Programme Groups' },
    { route: 'backend.training-enquiries.index', pattern: 'backend.training-enquiries.*', label: 'Training Enquiries' },
];
const seoPatterns = ['backend.sitemap.*', 'backend.basic-seo.*', 'backend.global-settings.*', 'backend.url-redirects.*'];
const accessMenu = [
    { label: 'Create User', icon: 'fa-user-plus', route: 'backend.users.index', pattern: 'backend.users.*' },
    { label: 'Create Role', icon: 'fa-user-shield', route: 'backend.roles.index', pattern: 'backend.roles.*' },
    { label: 'Permission', icon: 'fa-key', route: 'backend.permissions.index', pattern: 'backend.permissions.*' },
];
const openDropdown = ref(accessMenu.some(item => item.pattern && route().current(item.pattern)) ? 'access' : programMenu.some(item => route().current(item.pattern)) ? 'programs' : seoPatterns.some(pattern => route().current(pattern)) ? 'seo' : route().current('backend.pages.*') ? 'content' : null);

const toggleDropdown = (key) => {
    openDropdown.value = openDropdown.value === key ? null : key;
};

const isOpen = (key) => openDropdown.value === key;

const showNotifications = ref(false);
const notificationRef = ref(null);

const toggleNotifications = () => {
    showNotifications.value = !showNotifications.value;
};

const closeNotifications = () => {
    showNotifications.value = false;
};


const handleClickOutside = (event) => {
    if (
        showNotifications.value &&
        notificationRef.value &&
        !notificationRef.value.contains(event.target)
    ) {
        closeNotifications();
    }
};


const handleEscape = (event) => {
    if (event.key === 'Escape') closeNotifications();
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleEscape);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleEscape);
});


const page = usePage();
const can = name => page.props.auth?.cmsRoutes?.includes(name) ?? false;
const allowed = item => can(item.route);
const currentUser = computed(() => page.props.auth?.user);
const userInitials = computed(() => {
    const names = (currentUser.value?.name || '').trim().split(/\s+/).filter(Boolean);
    return (names.length > 1 ? [names[0], names[names.length - 1]] : names)
        .map(name => Array.from(name)[0]).join('').toUpperCase() || 'U';
});
const notifications = computed(() => page.props.notificationFeed?.items ?? []);
const unreadCount = computed(() => page.props.notificationFeed?.unreadCount ?? 0);
usePoll(30000, { only: ['notificationFeed', 'auth'] });

const markAllAsRead = () => {
    router.patch(route('backend.notifications.read-all'), {}, { preserveScroll: true });
};
</script>

<template>
    <div class="fixed inset-0 flex overflow-hidden">

        <aside class="sidebar w-64 flex-shrink-0 overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center">
                        <i class="text-white text-xl">G</i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg">Gage CMS</h1>
                        <p class="text-gray-400 text-xs">v2.0.0</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-1">
                 
                
                 <Link v-if="can('dashboard')" :href="route('dashboard')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </Link>
                <div v-if="accessMenu.some(allowed)">
                    <button type="button"
                        class="dropdown-trigger sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors"
                        :aria-expanded="isOpen('access')" aria-controls="role-permission-menu"
                        :class="{ 'is-open': isOpen('access') }" @click="toggleDropdown('access')">
                        <i class="fas fa-user-shield w-5" aria-hidden="true"></i>
                        <span>Role &amp; permission</span>
                        <i class="fas fa-chevron-right chevron ml-auto text-xs text-gray-500 transition-transform"
                            :class="{ 'rotate-90': isOpen('access') }" aria-hidden="true"></i>
                    </button>
                    <div v-show="isOpen('access')" id="role-permission-menu" class="dropdown-panel open">
                        <template v-for="item in accessMenu" :key="item.label">
                            <Link v-if="allowed(item)" :href="route(item.route)"
                                :aria-current="route().current(item.pattern) ? 'page' : undefined"
                                class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm"
                                :class="{ 'bg-blue-500/10 text-blue-400': route().current(item.pattern) }">
                                <i class="fas w-4" :class="item.icon" aria-hidden="true"></i>
                                <span>{{ item.label }}</span>
                            </Link>
                        </template>
                    </div>
                </div>
                 <Link v-if="can('backend.news-category.index')" :href="route('backend.news-category.index')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-newspaper w-5"></i>
                    <span>News Category</span>
                </Link>
                 <Link v-if="can('backend.news.index')" :href="route('backend.news.index')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-newspaper w-5"></i>
                    <span>News</span>
                </Link>
                <Link v-if="can('backend.entities.index')" :href="route('backend.entities.index')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-building w-5" aria-hidden="true"></i>
                    <span>Entity</span>
                </Link>
                <Link v-if="can('backend.services.index')" :href="route('backend.services.index')" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-concierge-bell w-5" aria-hidden="true"></i><span>Service</span>
                </Link>
                <Link v-if="can('backend.solutions.index')" :href="route('backend.solutions.index')" class="flex items-center gap-3 rounded-lg px-4 py-3 text-gray-200 hover:bg-gray-700" :class="{ 'bg-gray-700': route().current('backend.solutions.*') }"><i class="fas fa-layer-group w-5" aria-hidden="true"></i><span>Solutions</span></Link>
                <Link v-if="can('backend.industries.index')" :href="route('backend.industries.index')" class="flex items-center gap-3 rounded-lg px-4 py-3 text-gray-200 hover:bg-gray-700" :class="{ 'bg-gray-700': route().current('backend.industries.*') }"><i class="fas fa-industry w-5" aria-hidden="true"></i><span>Industries</span></Link>
                <div v-if="programMenu.some(allowed)">
                    <button type="button" class="dropdown-trigger sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors"
                        :aria-expanded="isOpen('programs')" aria-controls="program-settings-menu"
                        :class="{ 'is-open': isOpen('programs') }" @click="toggleDropdown('programs')">
                        <i class="fas fa-graduation-cap w-5" aria-hidden="true"></i>
                        <span>Program Settings</span>
                        <i class="fas fa-chevron-right chevron ml-auto text-xs text-gray-500 transition-transform" :class="{ 'rotate-90': isOpen('programs') }" aria-hidden="true"></i>
                    </button>
                    <div v-show="isOpen('programs')" id="program-settings-menu" class="dropdown-panel open">
                        <Link v-for="item in programMenu.filter(allowed)" :key="item.route" :href="route(item.route)"
                            :aria-current="route().current(item.pattern) ? 'page' : undefined"
                            class="sub-item flex items-center px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors"
                            :class="{ 'bg-blue-500/10 text-blue-400': route().current(item.pattern) }">
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
                <Link v-if="can('backend.contact-submissions.index')" :href="route('backend.contact-submissions.index')" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-envelope w-5" aria-hidden="true"></i><span>Contact Form</span>
                </Link>
                 <!-- <Link v-if="can('backend.island-reach-location.index')" :href="route('backend.island-reach-location.index')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-building w-5" aria-hidden="true"></i>
                    <span>Island Settings</span>
                </Link> -->

                <Link v-if="can('backend.social-link.index')" :href="route('backend.social-link.index')"
                    class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-building w-5" aria-hidden="true"></i>
                    <span>Social Link</span>
                </Link> 
                <div v-if="can('backend.pages.index')">
                    <button type="button"
                        class="dropdown-trigger sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors"
                        :class="{ 'is-open': isOpen('content') }" @click="toggleDropdown('content')">
                        <i class="fas fa-layer-group w-5"></i>
                        <span>Content</span>
                        <i class="fas fa-chevron-right chevron ml-auto text-xs text-gray-500 transition-transform"
                            :class="{ 'rotate-90': isOpen('content') }"></i>
                    </button>
                    <div class="dropdown-panel" :class="{ 'open': isOpen('content') }">
                        <Link v-if="can('backend.pages.index')" :href="route('backend.pages.index')"
                            class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <i class="fas fa-file-alt w-4"></i>
                            <span>All Pages</span>
                        </Link>
                    </div>
                </div>

                <div v-if="seoPatterns.some(pattern => can(pattern.replace('*', 'index')))">
                    <button type="button"
                        class="dropdown-trigger sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors"
                        :class="{ 'is-open': isOpen('seo') }" @click="toggleDropdown('seo')">
                        <i class="fas fa-toolbox w-5"></i>
                        <span>SEO Tools</span>
                        <i class="fas fa-chevron-right chevron ml-auto text-xs text-gray-500 transition-transform"
                            :class="{ 'rotate-90': isOpen('seo') }"></i>
                    </button>
                    <div class="dropdown-panel" :class="{ 'open': isOpen('seo') }">
                       <Link v-if="can('backend.global-settings.index')" :href="route('backend.global-settings.index')"
                            class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <i class="fas fa-globe w-4"></i>
                            <span>Global Settings</span>
                        </Link>
                       
                        <Link v-if="can('backend.basic-seo.index')" :href="route('backend.basic-seo.index')"
                            class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <i class="fas fa-search w-4"></i>
                            <span>Basic SEO</span>
                        </Link>
                        <Link v-if="can('backend.sitemap.index')" :href="route('backend.sitemap.index')"
                            :aria-current="route().current('backend.sitemap.*') ? 'page' : undefined"
                            :class="{ 'bg-blue-600 text-white': route().current('backend.sitemap.*') }"
                            class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <i class="fas fa-sitemap w-4"></i>
                            <span>Sitemap</span>
                        </Link>
                        <Link v-if="can('backend.url-redirects.index')" :href="route('backend.url-redirects.index')"
                            :aria-current="route().current('backend.url-redirects.*') ? 'page' : undefined"
                            :class="{ 'bg-blue-600 text-white': route().current('backend.url-redirects.*') }"
                            class="sub-item flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <i class="fas fa-random w-4" aria-hidden="true"></i><span>URL Redirects</span>
                        </Link>
                        <!-- <a href="#redirects"
                            class="sub-item flex items-center justify-between px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <span class="flex items-center space-x-3">
                                <i class="fas fa-random w-4"></i>
                                <span>Redirects</span>
                            </span>
                            <span class="bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full">8</span>
                        </a>
                        <a href="#analysis"
                            class="sub-item flex items-center justify-between px-4 py-2.5 rounded-lg text-gray-400 text-sm transition-colors">
                            <span class="flex items-center space-x-3">
                                <i class="fas fa-search w-4"></i>
                                <span>SEO Analysis</span>
                            </span>
                            <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full animate-pulse">3</span>
                        </a> -->
                    </div>
                </div>
                
                <hr class="border-gray-700 my-4" />
                <Link v-if="can('backend.profile.edit')" :href="route('backend.profile.edit')"
                    class="sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Settings</span>
                </Link>
                <Link :href="route('logout')" method="post" as="button"
                    class="sidebar-item w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 transition-colors">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </Link>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 overflow-y-auto bg-gray-200" scroll-region>

            <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <button class="text-gray-500 hover:text-gray-700 lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-gray-800">Gage CMS</h2>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Live</span>
                    </div>
                    <div class="flex items-center space-x-6">

                        <div v-if="can('backend.notifications.index')" class="relative" ref="notificationRef">
                            <button type="button" class="text-gray-400 hover:text-gray-600 transition-colors relative"
                                :class="{ 'text-blue-600': showNotifications }" @click.stop="toggleNotifications"
                                aria-haspopup="true" :aria-expanded="showNotifications">
                                <i class="fas fa-bell text-xl"></i>
                                <span v-if="unreadCount > 0"
                                    class="absolute -top-0.5 -right-0.5 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>

                            <transition enter-active-class="transition ease-out duration-200"
                                enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition ease-in duration-150"
                                leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-1">
                                <div v-if="showNotifications"
                                    class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                                        <h3 class="text-sm font-semibold text-gray-800">
                                            Notifications
                                            <span v-if="unreadCount > 0" class="ml-1 text-xs text-blue-600">
                                                ({{ unreadCount }} new)
                                            </span>
                                        </h3>
                                        <button v-if="unreadCount > 0 && can('backend.notifications.read-all')" type="button"
                                            class="text-xs text-blue-600 hover:text-blue-800 font-medium"
                                            @click="markAllAsRead">
                                            Mark all read
                                        </button>
                                    </div>

                                    <div class="max-h-96 overflow-y-auto">
                                        <template v-if="notifications.length">
                                            <Link v-for="n in notifications" :key="n.id" :href="route('backend.notifications.open', n.id)" method="post" as="button" @click="closeNotifications"
                                                class="flex w-full text-left items-start space-x-3 px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-b-0"
                                                :class="{ 'bg-blue-50/50': n.unread }">
                                                <div class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center text-white bg-indigo-600">
                                                    <i class="fas fa-envelope text-sm"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-semibold text-gray-800 truncate">
                                                        {{ n.title }}
                                                    </p>
                                                    <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">
                                                        {{ n.message }}
                                                    </p>
                                                    <p class="text-xs text-gray-400 mt-1">{{ n.time }}</p>
                                                </div>
                                                <span v-if="n.unread"
                                                    class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></span>
                                            </Link>
                                        </template>
                                        <div v-else class="px-4 py-8 text-center text-sm text-gray-500">
                                            No notifications
                                        </div>
                                    </div>

                                    <div class="px-4 py-2 border-t border-gray-100 text-center">
                                        <Link v-if="can('backend.notifications.index')" :href="route('backend.notifications.index')" @click="closeNotifications" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                            View all notifications
                                        </Link>
                                    </div>
                                </div>
                            </transition>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                {{ userInitials }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ currentUser?.name || 'Account' }}</p>
                                <p class="text-xs text-gray-500">{{ currentUser?.email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
         <!-- This is where the main content will be rendered -->
            <slot/>
        </main>
    </div>
</template>

<style scoped>
.dropdown-panel {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.3s ease, opacity 0.2s ease;
    padding-left: 0.5rem;
    padding-right: 0.5rem;
}

.dropdown-panel.open {
    max-height: 500px;
    opacity: 1;
}

.chevron.rotate-90 {
    transform: rotate(90deg);
}

.dropdown-trigger.is-open {
    color: #fff;
    background-color: rgba(59, 130, 246, 0.15);
}
</style>
