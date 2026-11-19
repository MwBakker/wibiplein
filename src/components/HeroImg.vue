<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import defaultHeroImg from '@/assets/hero.jpg'

defineProps({
    height: { type: String, default: '19dvh' },
    image: { type: String, default: '' },
    show: { type: Boolean, default: true }
})

const heroRef = ref(null)
const isInView = ref(false)
let observer = null

onMounted(() => {
    observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                isInView.value = true
                observer.disconnect()
            }
        },
        { rootMargin: '0px 0px -15% 0px', threshold: 0.2 }
    )
    if (heroRef.value) observer.observe(heroRef.value)
})

onUnmounted(() => observer?.disconnect())
</script>

<template>
    <div ref="heroRef" class="hero-wrapper" :style="{ height }">
        <div v-if="show && isInView" class="hero-frame">
            <div class="hero-reveal">
                <div class="hero-image" :style="{ backgroundImage: `url('${image || defaultHeroImg}')` }" />
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">
.hero-wrapper {
    width: 100%;
    flex-shrink: 0;
    overflow: hidden;
}

.hero-frame {
    width: 100%;
    height: 100%;
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(27, 59, 91, 0.08);
    animation: fadeInHero 0.35s ease forwards;

    &::after {
        content: '';
        position: absolute;
        inset: 0;
        border: 3px solid #1B3b5b;
        border-radius: 8px;
        pointer-events: none;
        animation: drawBorder 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
}

.hero-reveal {
    width: 100%;
    height: 100%;
    transform: scaleX(0);
    transform-origin: left;
    opacity: 0;
    animation: revealImage 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.55s forwards;
}

.hero-image {
    width: 100%;
    height: 100%;
    background: center / cover no-repeat;
    transform: scaleX(1.5);
    animation: scaleImage 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.55s forwards;
}

@keyframes fadeInHero {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes drawBorder {
    0% {
        opacity: 0;
        clip-path: inset(0 100% 100% 0);
    }

    30% {
        opacity: 0.4;
    }

    100% {
        opacity: 1;
        clip-path: inset(0 0 0 0);
    }
}

@keyframes revealImage {
    to {
        transform: scaleX(1);
        opacity: 1;
    }
}

@keyframes scaleImage {
    to {
        transform: scaleX(1);
    }
}
</style>