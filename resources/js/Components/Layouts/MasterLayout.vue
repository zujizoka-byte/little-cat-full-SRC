<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Header from BaseLayout -->
        <BaseLayout />
        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-lg min-h-screen">
                <div class="p-4">
                    <!-- Navigation Links -->
                    <div class="space-y-2 mb-8">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Lớp học</h3>
                        <a href="/" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="compass" class="mr-3 h-5 w-5"></ion-icon>
                            Tất cả
                        </a>
                        <a href="/quizzes" class="flex items-center px-3 py-2 text-sm font-medium bg-blue-50 text-blue-700 rounded-md">
                            <ion-icon name="play-circle" class="mr-3 h-5 w-5"></ion-icon>
                            Lớp 1
                        </a>
                        <a href="/quiz-results" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="albums" class="mr-3 h-5 w-5"></ion-icon>
                            Lớp 2
                        </a>
                    </div>

                    <!-- Subject Links -->
                    <div class="space-y-2">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Chủ đề</h3>
                        <a href="/page-pricing" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="card-outline" class="mr-3 h-5 w-5"></ion-icon>
                            Môn toán
                        </a>
                        <a href="/page-faq" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="albums-outline" class="mr-3 h-5 w-5"></ion-icon>
                            Tiếng Việt
                        </a>
                        <a href="/pages-cart" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="receipt-outline" class="mr-3 h-5 w-5"></ion-icon>
                            Tiếng Anh
                        </a>
                        <a href="/pages-payment-info" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors">
                            <ion-icon name="wallet-outline" class="mr-3 h-5 w-5"></ion-icon>
                            Trạng nguyên tiếng việt
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="px-4 md:px-6 lg:px-16 md:space-y-10 space-y-5 py-6">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import BaseLayout from "./BaseLayout.vue";
</script>
