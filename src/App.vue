<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue';
import { useSeoMeta, useHead } from '@unhead/vue';
import NavBarDesktop from '@/components/base/nav/Desktop.vue';
import NavBarMobile from '@/components/base/nav/Mobile.vue';
import IntroDesktop from '@/components/sections/intro/Desktop.vue';
import IntroMobile from '@/components/sections/intro/Mobile.vue';
import StorageDesktop from '@/components/sections/storage/Desktop.vue';
import StorageMobile from '@/components/sections/storage/Mobile.vue';
import Deposits from '@/components/sections/Deposits.vue';
import ContactForm from '@/components/sections/ContactForm.vue';
import Footer from '@/components/base/Footer.vue';
import About from '@/components/sections/About.vue';
import PackageDepot from './components/sections/PackageDepot.vue';

useSeoMeta({
  titleTemplate: '%s | Wibiplein',
  title: 'Opslag, Pakketpunt & Meer',
  description:
    'Alles over Wibiplein op één overzichtelijke pagina: opslag, pakketpunt, informatie en contact.',
  ogSiteName: 'Wibiplein',
  ogType: 'website'
});

useHead({
  htmlAttrs: {
    lang: 'nl'
  },
  link: [
    { rel: 'icon', type: 'image/png', href: '/assets/logo.png' },
    { rel: 'apple-touch-icon', href: '/assets/logo.png' }
  ]
});

const windowWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1200);
const isMobile = computed(() => windowWidth.value < 768);

const handleResize = () => {
  windowWidth.value = window.innerWidth;
};

const visible = reactive({
  about: false,
  contact: false
});

const sectionRefs = ref([]);
let observer = null;

onMounted(() => {
  window.addEventListener('resize', handleResize, { passive: true });

  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const key = entry.target.dataset.section;
          if (key) visible[key] = true;
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0,
      rootMargin: '0px 0px -80px 0px'
    }
  );

  sectionRefs.value.forEach((el) => {
    if (el) observer.observe(el);
  });
});

onUnmounted(() => {
  window.removeEventListener('resize', handleResize);
  if (observer) observer.disconnect();
});
</script>

<template>
  <component :is="isMobile ? NavBarMobile : NavBarDesktop" />
  <main id="content">
    <component :is="isMobile ? IntroMobile : IntroDesktop" />

    <div class="section-trigger">
      <component :is="isMobile ? StorageMobile : StorageDesktop" />
    </div>

    <div class="section-trigger">
      <Deposits />
    </div>

    <div class="section-trigger">
      <PackageDepot />
    </div>

    <div :ref="(el) => (sectionRefs[0] = el)" data-section="about" class="section-trigger reveal-section"
      :class="{ 'is-visible': visible.about }">
      <About />
    </div>

    <div :ref="(el) => (sectionRefs[1] = el)" data-section="contact" class="section-trigger reveal-section"
      :class="{ 'is-visible': visible.contact }">
      <ContactForm />
    </div>
  </main>
  <Footer id="footer" />
</template>

<style scoped lang="scss">
@use '@/assets/transitions.scss';

#content {
  max-width: 1280px;
  margin: 0 auto;
  position: relative;
  padding: 176px 0 0 24px;
}

.reveal-section {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.reveal-section.is-visible {
  opacity: 1;
  transform: translateY(0);
}

.section-trigger {
  margin: 0 auto 8rem;

  &:last-child {
    margin-bottom: 6rem;
  }
}

@media (max-width: 768px) {
  #content {
    padding: 16dvh 0 0 0;
    margin: 0 24px;
  }

  .section-trigger {
    margin-bottom: 5rem;
    /* 80px tussen secties op mobiel */

    &:last-child {
      margin-bottom: 4rem;
      /* 64px vóór de footer */
    }
  }
}
</style>