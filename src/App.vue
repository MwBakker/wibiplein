<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue';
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

const windowWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1200);
const isMobile = computed(() => windowWidth.value < 768);

const handleResize = () => {
  windowWidth.value = window.innerWidth;
};

// Houdt per sectie bij of deze al in beeld is geweest
const visible = reactive({
  storage: false,
  deposit: false,
  package: false,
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
      threshold: 0.15,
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
  <div id="content">
    <component :is="isMobile ? IntroMobile : IntroDesktop" />

    <div :ref="(el) => (sectionRefs[0] = el)" data-section="storage" class="section-trigger">
      <Transition name="fade-up">
        <component v-if="visible.storage" :is="isMobile ? StorageMobile : StorageDesktop" id="storage" />
      </Transition>
    </div>

    <div :ref="(el) => (sectionRefs[1] = el)" data-section="deposit" class="section-trigger">
      <Transition name="fade-up">
        <Deposits v-if="visible.deposit" id="deposit" />
      </Transition>
    </div>

    <div :ref="(el) => (sectionRefs[2] = el)" data-section="package" class="section-trigger">
      <Transition name="fade-up">
        <PackageDepot v-if="visible.package" id="package" />
      </Transition>
    </div>

    <div :ref="(el) => (sectionRefs[3] = el)" data-section="about" class="section-trigger">
      <Transition name="fade-up">
        <About v-if="visible.about" id="about" />
      </Transition>
    </div>

    <div :ref="(el) => (sectionRefs[4] = el)" data-section="contact" class="section-trigger">
      <Transition name="fade-up">
        <ContactForm v-if="visible.contact" />
      </Transition>
    </div>
  </div>
  <Footer id="footer" />
</template>

<style scoped lang="scss">
@use '@/assets/transitions.scss';

#content {
  max-width: 1280px;
  margin: 0 auto;
  position: relative;
  padding: 176px 24px 240px 24px;
}

.section-trigger {
  min-height: 120px;
}

#storage,
#deposit,
#package,
#about,
#contact {
  margin-bottom: 20dvh;
}

#storage {
  margin-bottom: 40dvh;
}

.fade-up-enter-active {
  transition: all 0.8s ease-out;
}

.fade-up-enter-from {
  opacity: 0;
  transform: translateY(40px);
}

.fade-up-enter-to {
  opacity: 1;
  transform: translateY(0);
}

@media (max-width: 768px) {
  #content {
    padding: 16dvh 0 0 0;
    margin: 0 24px;
  }
}
</style>