<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';

const props = defineProps({
  /** Phần tiêu đề trước suffix " - Tên app" (theo createInertiaApp title callback). */
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    default: '',
  },
});

const page = usePage();

const siteName = computed(
  () => page.props.app?.name || import.meta.env.VITE_APP_NAME || ''
);

const fullTitle = computed(() =>
  siteName.value ? `${props.title} - ${siteName.value}` : props.title
);

const canonicalUrl = computed(() => {
  const base = (page.props.app?.url || '').replace(/\/$/, '');
  const path = page.url || '';
  if (!base) {
    return path || '';
  }
  return `${base}${path.startsWith('/') ? path : `/${path}`}`;
});
</script>

<template>
  <Head :title="title">
    <meta
      v-if="description"
      head-key="description"
      name="description"
      :content="description"
    />
    <meta head-key="og:title" property="og:title" :content="fullTitle" />
    <meta
      v-if="description"
      head-key="og:description"
      property="og:description"
      :content="description"
    />
    <meta head-key="og:type" property="og:type" content="website" />
    <meta
      v-if="canonicalUrl"
      head-key="og:url"
      property="og:url"
      :content="canonicalUrl"
    />
    <meta
      head-key="twitter:card"
      name="twitter:card"
      content="summary_large_image"
    />
  </Head>
</template>
