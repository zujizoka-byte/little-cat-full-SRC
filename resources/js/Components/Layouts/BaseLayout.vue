<template>
  <div class="hero">
    <!-- Header -->
    <header uk-sticky>
      <div class="header_inner">
        <div class="left-side">
          <!-- Logo -->
          <div id="logo">
            <a href="/">
              <img src="/courseplus/assets/images/logo.png" alt="">
              <img src="/courseplus/assets/images/logo-light.png" class="logo_inverse" alt="">
              <img src="/courseplus/assets/images/logo-mobile.png" class="logo_mobile" alt="">
            </a>
          </div>

          <!-- icon menu for mobile -->
          <div class="triger" uk-toggle="target: #wrapper ; cls: is-active">
          </div>
        </div>

        <div class="right-side">
          <div class="flex items-center justify-end space-x-4">
            <!-- Notifications Icon and Dropdown -->
            <div class="relative">
              <a href="#" class="header_widgets" uk-toggle="target: #notifications-dropdown">
                <ion-icon name="notifications-outline" class="is-icon"></ion-icon>
                <span> 2 </span>
              </a>
              <div id="notifications-dropdown" uk-drop="mode: click" class="header_dropdown">
                <div class="drop_headline">
                  <h4>Notifications </h4>
                  <div class="btn_action">
                    <div class="btn_action">
                      <a href="#">
                        <ion-icon name="settings-outline" uk-tooltip="title: Notifications settings ; pos: left"></ion-icon>
                      </a>
                      <a href="#">
                        <ion-icon name="checkbox-outline" uk-tooltip="title: Mark as read all ; pos: left"></ion-icon>
                      </a>
                    </div>
                  </div>
                </div>
                <ul class="dropdown_scrollbar" data-simplebar>
                  <li>
                    <a href="#">
                      <div class="drop_avatar"> <img src="/courseplus/assets/images/avatars/avatar-1.jpg" alt=""></div>
                      <div class="drop_content">
                        <p> <strong>Adrian Mohani</strong> Like Your Comment On Course
                          <span class="text-link">Javascript Introduction </span>
                        </p>
                        <span class="time-ago"> 2 hours ago </span>
                      </div>
                    </a>
                  </li>
                  <li>
                    <a href="#">
                      <div class="drop_avatar"> <img src="/courseplus/assets/images/avatars/avatar-2.jpg" alt=""></div>
                      <div class="drop_content">
                        <p>
                          <strong>Stella Johnson</strong> Replay Your Comments in
                          <span class="text-link">Programming for Games</span>
                        </p>
                        <span class="time-ago"> 9 hours ago </span>
                      </div>
                    </a>
                  </li>
                </ul>
                <a href="#" class="see-all">See all</a>
              </div>
            </div>

            <!-- Messages Icon and Dropdown -->
            <div class="relative">
              <a href="#" class="header_widgets" uk-toggle="target: #messages-dropdown">
                <ion-icon name="chatbubble-outline" class="is-icon"></ion-icon>
                <span> 3 </span>
              </a>
              <div id="messages-dropdown" uk-drop="mode: click" class="header_dropdown">
                <div class="drop_headline">
                  <h4>Messages </h4>
                  <div class="btn_action">
                    <a href="#">
                      <ion-icon name="settings-outline" uk-tooltip="title: Message settings ; pos: left"></ion-icon>
                    </a>
                    <a href="#">
                      <ion-icon name="checkbox-outline" uk-tooltip="title: Mark as read all ; pos: left"></ion-icon>
                    </a>
                  </div>
                </div>
                <ul class="dropdown_scrollbar" data-simplebar>
                  <li>
                    <a href="#">
                      <div class="drop_avatar"> <img src="/courseplus/assets/images/avatars/avatar-1.jpg" alt=""></div>
                      <div class="drop_content">
                        <strong> John menathon </strong> <span class="time"> 6:43 PM</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                      </div>
                    </a>
                  </li>
                  <li>
                    <a href="#">
                      <div class="drop_avatar"> <img src="/courseplus/assets/images/avatars/avatar-2.jpg" alt=""></div>
                      <div class="drop_content">
                        <strong> Zara Ali </strong> <span class="time">12:43 PM</span>
                        <p> Lorem ipsum dolor sit amet, consectetur </p>
                      </div>
                    </a>
                  </li>
                </ul>
                <a href="#" class="see-all">See all</a>
              </div>
            </div>

            <!-- Profile Avatar and Dropdown -->
            <div class="relative">
              <a href="#" uk-toggle="target: #profile-dropdown">
                <img src="/courseplus/assets/images/avatars/placeholder.png" class="header_widgets_avatar" alt="">
              </a>
              <div id="profile-dropdown" uk-drop="mode: click;offset:5" class="header_dropdown profile_dropdown">
                <ul>
                  <li>
                    <a href="#" class="user">
                      <div class="user_avatar">
                        <img src="/courseplus/assets/images/avatars/avatar-2.jpg" alt="">
                      </div>
                      <div class="user_name">
                        <div> Stella Johnson </div>
                        <span> @Johnson </span>
                      </div>
                    </a>
                  </li>
                  <li><hr></li>
                  <li>
                    <a href="#" class="is-link">
                      <ion-icon name="rocket-outline" class="is-icon"></ion-icon> <span>  Upgrade Membership  </span>
                    </a>
                  </li>
                  <li><hr></li>
                  <li><a href="#"><ion-icon name="person-circle-outline" class="is-icon"></ion-icon> My Account</a></li>
                  <li><a href="#"><ion-icon name="card-outline" class="is-icon"></ion-icon> Subscriptions</a></li>
                  <li><a href="#"><ion-icon name="color-wand-outline" class="is-icon"></ion-icon> My Billing</a></li>
                  <li><a href="#"><ion-icon name="settings-outline" class="is-icon"></ion-icon> Account Settings</a></li>
                  <li><hr></li>
                  <li>
                    <a href="#" id="night-mode" class="btn-night-mode">
                      <ion-icon name="moon-outline" class="is-icon"></ion-icon>
                      Night mode
                      <span class="btn-night-mode-switch">
                        <span class="uk-switch-button"></span>
                      </span>
                    </a>
                  </li>
                  <li><a href="#"><ion-icon name="log-out-outline" class="is-icon"></ion-icon> Log Out</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
// Base layout for Courseplus styles
</script>

<style scoped>
.hero {
  background: white;
}

.container {
  max-width: 1000px;
}

@media (min-width: 960px) {
  .view-on-mobile { display: none; }
}
@media (max-width: 960px) {
  .hide-on-mobile { display: none; }
}
</style>


