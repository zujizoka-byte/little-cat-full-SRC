<template>
    <div id="wrapper" class="is-verticle">
        <!-- Header from BaseLayout -->
        <BaseLayout />

        <!-- Main Contents -->
        <div class="main_content">
            <div class="px-4 md:px-6 lg:px-16 md:space-y-10 space-y-5">
                <slot />
            </div>
        </div>

        <!-- Sidebar (static for now) -->
        <div class="sidebar">
            <div class="sidebar_inner" data-simplebar>
                <ul class="side-colored">
                    <li><a href="/">
                            <ion-icon name="compass" class="side-icon"> </ion-icon>
                            <span> Explore</span>
                        </a>
                    </li>
                    <li class="active"><a href="/quizzes">
                            <ion-icon name="play-circle" class="side-icon"> </ion-icon>
                            <span> Courses</span>
                        </a>
                    </li>
                    <li><a href="/quiz-results">
                            <ion-icon name="albums" class="side-icon"> </ion-icon>
                            <span> Results </span>
                        </a>
                    </li>
                </ul>

                <ul class="side_links" data-sub-title="Pages">
                    <li><a href="/page-pricing"> <ion-icon name="card-outline" class="side-icon"></ion-icon> Pricing
                        </a></li>
                    <li><a href="/page-help"> <ion-icon name="information-circle-outline" class="side-icon"></ion-icon>
                            Help </a></li>
                    <li><a href="/page-faq"> <ion-icon name="albums-outline" class="side-icon"></ion-icon> Faq </a></li>
                    <li><a href="/page-forum"> <ion-icon name="chatbubble-ellipses-outline"
                                class="side-icon"></ion-icon> Forum <span class="soon">new</span> </a></li>
                    <li><a href="/pages-cart"> <ion-icon name="receipt-outline" class="side-icon"></ion-icon> Cart list
                        </a></li>
                    <li><a href="/pages-account-info"> <ion-icon name="reader-outline" class="side-icon"></ion-icon>
                            Billing </a></li>
                    <li><a href="/pages-payment-info"> <ion-icon name="wallet-outline" class="side-icon"></ion-icon>
                            Payments</a></li>
                    <li><a href="/page-term"> <ion-icon name="document-outline" class="side-icon"></ion-icon> Term </a>
                    </li>
                    <li><a href="/page-privacy"> <ion-icon name="document-text-outline" class="side-icon"></ion-icon>
                            Privacy </a></li>
                    <li><a href="#"> <ion-icon name="settings-outline" class="side-icon"></ion-icon> Setting </a></li>
                </ul>
            </div>

            <div class="side_overly" uk-toggle="target: #wrapper ; cls: is-collapse is-active"></div>
        </div>
    </div>
</template>

<script setup>
import BaseLayout from './BaseLayout.vue'
</script>
