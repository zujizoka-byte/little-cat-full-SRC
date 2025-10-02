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

        <div class="flex right-side">
          <div class="flex items-center justify-end space-x-4">
            <!-- Authenticated User Profile -->
            <div v-if="user" class="relative">
              <a href="#" uk-toggle="target: #profile-dropdown" class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-700">{{ user.name }}</span>
                <img src="/courseplus/assets/images/avatars/avatar-2.jpg" class="header_widgets_avatar" alt="">
              </a>
              <div id="profile-dropdown" uk-drop="mode: click;offset:5" class="header_dropdown profile_dropdown">
                <ul>
                  <li><a href="#"><ion-icon name="person-circle-outline" class="is-icon"></ion-icon>Thông tin cá nhân</a></li>
                  <li><a href="#"><ion-icon name="settings-outline" class="is-icon"></ion-icon>Đổi mật khẩu</a></li>
                  <li><hr></li>
                  <li><a href="#" @click.prevent="logout"><ion-icon name="log-out-outline" class="is-icon"></ion-icon> Đăng xuất</a></li>
                </ul>
              </div>
            </div>

            <!-- Guest User - Login/Register Buttons -->
            <div v-else class="flex items-center space-x-3">
              <a :href="route('register')" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                Đăng ký
              </a>
              <a :href="route('login')" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Đăng nhập
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

// Get auth data from Inertia
const page = usePage()
const user = page.props.auth?.user || null

// Logout function
const logout = () => {
  router.post(route('logout'))
}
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


