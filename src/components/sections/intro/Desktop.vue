<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import IntroBar from '@/components/sections/intro/IntroBar.vue'
import HeroImg from '@/components/HeroImg.vue'

const scrolled = ref(false)

const handleScroll = () => {
    scrolled.value = window.scrollY > 50
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true })
})

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
    <div id="intro">
        <section class="hero-section">
            <div class="hero-left">
                <Transition name="fade-up" appear>
                    <div class="hero-logo-wrapper">
                        <img src="/assets/logo.png" alt="Wibi Plein Logo" id="hero-logo"
                            :class="{ 'scrolled': scrolled }" />
                    </div>
                </Transition>
                <Transition name="fade-down" appear>
                    <div class="hero-text">
                        <h1>Professionele stalling voor campers, caravans &amp; oldtimers</h1>
                    </div>
                </Transition>
            </div>
            <Transition name="slide-right" appear>
                <HeroImg id="hero-intro" height="63dvh"></HeroImg>
            </Transition>
        </section>
        <Transition name="fade-up" appear>
            <IntroBar class="intro-bar-delayed" />
        </Transition>
    </div>
</template>

<style scoped lang="scss">
@use '@/assets/transitions.scss';

#intro {
    margin-bottom: 480px;
}

#hero-intro {
    width: 50%;

    :deep(.hero-frame),
    :deep(.hero-frame::after) {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
}

.hero-logo-wrapper {
    height: 36dvh;
}

.hero-section {
    display: flex;
    gap: 4rem;
    width: 100vw;
    position: relative;
    margin-bottom: 10dvh;
    left: 48.45%;
    transform: translateX(-50%);
}

.hero-left {
    padding-left: max(2rem, calc((100vw - 1280px) / 2 + 2rem));
}

#hero-logo {
    height: 36dvh;
    transition: height 0.4s cubic-bezier(0.16, 1, 0.3, 1);

    &.scrolled {
        height: 80px;
    }
}

.hero-text {
    h1 {
        margin-top: 64px;
        margin-right: 30%;
        font-size: var(--font-size-4xl);
        font-weight: var(--font-weight-bold);
        color: #1B3b5b;
        line-height: 1.2;
        margin-bottom: 1rem;
    }
}

.intro-bar-delayed.fade-up-enter-active {
    transition-delay: 0s;
}
</style>
