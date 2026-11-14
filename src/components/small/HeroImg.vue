<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import defaultHeroImg from '@/assets/hero.jpg'

const props = defineProps({
    height: {
        type: String,
        default: '19dvh'
    },
    image: {
        type: String,
        default: ''
    },
    show: {
        type: Boolean,
        default: true
    }
})

const heroRef = ref(null)
const isInView = ref(false)
const borderReady = ref(false)

let observer = null
let initTimeout = null

onMounted(() => {
    initTimeout = setTimeout(() => {
        observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    isInView.value = true
                    observer.disconnect()
                }
            },
            {
                rootMargin: '0px 0px -15% 0px',
                threshold: 0.2
            }
        )

        if (heroRef.value) {
            observer.observe(heroRef.value)
        }
    }, 100)
})

onUnmounted(() => {
    if (initTimeout) clearTimeout(initTimeout)
    if (observer) observer.disconnect()
})

const isActive = computed(() => props.show && isInView.value)

const onBorderFinished = () => {
    borderReady.value = true
}

const wrapperStyle = computed(() => ({
    '--hero-height': props.height
}))

const imageStyle = computed(() => ({
    backgroundImage: `url('${props.image || defaultHeroImg}')`
}))
</script>

<template>
    <div ref="heroRef" class="hero-wrapper" :style="wrapperStyle">
        <div v-if="isActive" class="hero-content">
            <div class="industrial-square" @animationend.self="onBorderFinished">
                <div class="image-reveal-wrapper" :class="{ 'is-revealed': borderReady }">
                    <div class="hero-image-inner" :style="imageStyle"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">
.hero-wrapper {
    width: 100%;
    height: var(--hero-height, 19dvh);
    min-height: var(--hero-height, 19dvh);
    max-height: var(--hero-height, 19dvh);
    flex-shrink: 0;
    box-sizing: border-box;
    overflow: hidden;
}

.hero-content {
    width: 100%;
    height: 100%;
    animation: fadeInHero 0.6s ease forwards;
}

.industrial-square {
    width: 100%;
    height: 100%;
    overflow: hidden;
    position: relative;
    box-shadow: 0 15px 35px rgba(27, 59, 91, 0.08);
    border-radius: 8px;

    &::after {
        content: '';
        position: absolute;
        inset: 0;
        border: 2px solid #1B3b5b;
        border-radius: 8px;
        pointer-events: none;
        animation: drawBorder 1.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
}

.image-reveal-wrapper {
    width: 100%;
    height: 100%;
    transform: scaleX(0);
    transform-origin: left;
    opacity: 0;

    &.is-revealed {
        animation: revealImage 1.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;

        .hero-image-inner {
            animation: scaleImage 1.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    }
}

.hero-image-inner {
    width: 100%;
    height: 100%;
    background-repeat: no-repeat;
    background-position: center center;
    background-size: cover;
    transform: scaleX(1.5);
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
    0% {
        transform: scaleX(0);
        opacity: 0;
    }

    100% {
        transform: scaleX(1);
        opacity: 1;
    }
}

@keyframes scaleImage {
    0% {
        transform: scaleX(1.5);
    }

    100% {
        transform: scaleX(1);
    }
}
</style>