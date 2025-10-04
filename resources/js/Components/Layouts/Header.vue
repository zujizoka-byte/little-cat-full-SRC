<template>
    <!-- Header -->
    <header
        class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center">
                            <div
                                class="h-8 w-32 flex items-center justify-center"
                            >
                                <span class="font-bold text-lg"
                                    >Little Cat</span
                                >
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a
                        href="/"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors"
                        >Luyện thi</a
                    >
                    <a
                        href="/quizzes"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors"
                        >Tài liệu</a
                    >
                    <a
                        href="/subjects"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors"
                        >Môn học</a
                    >
                    <a
                        href="/about"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors"
                        >Bảng xếp hạng</a
                    >
                    <a
                        href="/contact"
                        class="text-gray-700 hover:text-blue-600 font-medium transition-colors"
                        >Góc học tập</a
                    >
                </nav>

                <div class="flex items-center space-x-4">
                    <!-- Authenticated User Profile -->
                    <div v-if="user" class="relative">
                        <button
                            @click="toggleProfileDropdown"
                            class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors"
                        >
                            <span>{{ user.name }}</span>
                            <div
                                class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center"
                            >
                                <span
                                    class="text-gray-600 font-medium text-sm"
                                    >{{
                                        user.name.charAt(0).toUpperCase()
                                    }}</span
                                >
                            </div>
                        </button>

                        <!-- Profile Dropdown -->
                        <div
                            v-if="showProfileDropdown"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
                        >
                            <a
                                href="#"
                                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                            >
                                <ion-icon
                                    name="person-circle-outline"
                                    class="mr-3 h-4 w-4"
                                ></ion-icon>
                                Thông tin cá nhân
                            </a>
                            <a
                                href="#"
                                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                            >
                                <ion-icon
                                    name="settings-outline"
                                    class="mr-3 h-4 w-4"
                                ></ion-icon>
                                Đổi mật khẩu
                            </a>
                            <hr class="my-1" />
                            <a
                                href="#"
                                @click.prevent="logout"
                                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                            >
                                <ion-icon
                                    name="log-out-outline"
                                    class="mr-3 h-4 w-4"
                                ></ion-icon>
                                Đăng xuất
                            </a>
                        </div>
                    </div>

                    <!-- Guest User - Login/Register Buttons -->
                    <div v-else class="flex items-center space-x-3">
                        <a
                            :href="route('login')"
                            class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            Đăng nhập
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;

// Profile dropdown state
const showProfileDropdown = ref(false);

// Toggle profile dropdown
const toggleProfileDropdown = () => {
    showProfileDropdown.value = !showProfileDropdown.value;
};

// Close dropdown when clicking outside
const closeDropdown = event => {
    if (!event.target.closest('.relative')) {
        showProfileDropdown.value = false;
    }
};

// Logout function
const logout = () => {
    router.post(route('logout'));
};

// Add event listeners
onMounted(() => {
    document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown);
});
</script>
