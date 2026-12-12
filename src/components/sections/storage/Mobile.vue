<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import SectionWidget from '@/components/cards/Big.vue'

const imgUrl = (folder, side) => `/assets/storage/${folder}/${side}.jpg`

const DEFAULT_ITEMS = [
    {
        id: 'oldtimers',
        title: 'Oldtimers',
        folder: 'oldtimer',
        features: [
            'Behoud van lak en metaal tegen roest',
            'Discreet en veilig ondergebracht',
            'Met liefde en zorg beheerd terrein'
        ]
    },
    {
        id: 'campers',
        title: 'Campers',
        folder: 'camper',
        features: [
            'Extra ruime plekken met hoge doorrijhoogte',
            'Verhard en schoon terrein',
            'Handig voor de winterstalling of vakantie'
        ]
    },
    {
        id: 'caravans',
        title: 'Caravans',
        folder: 'caravan',
        features: [
            'Ruime overdekte parkeerplaatsen',
            'Beschermd tegen alle weersomstandigheden',
            'Goed beveiligd terrein met cameratoezicht'
        ]
    },
    {
        id: 'motoren',
        title: 'Motoren',
        folder: 'motorcycle',
        features: [
            'Veilige en vorstvrije overdekte stalling',
            'Optie voor druppellader aansluiting',
            'Gemakkelijk en snel toegankelijk'
        ]
    }
]

const props = defineProps({
    badge: { type: String, default: 'Stalling Service' },
    title: { type: String, default: 'Voertuigstalling' },
    description: { type: String, default: 'Overdekte en beveiligde ruimte voor uiteenlopende voertuigen op Wibi Plein.' },
    items: { type: Array, default: () => [] }
})

const storageItems = computed(() =>
    (props.items.length ? props.items : DEFAULT_ITEMS).map(item => ({
        ...item,
        headerImgTop: item.headerImgTop || imgUrl(item.folder, 'left'),
        headerImgBottom: item.headerImgBottom || imgUrl(item.folder, 'right')
    }))
)

const stackContainer = ref(null)
const scrollProgress = ref(0)
const hasLanded = ref(false)

let rafId = null
let targetProgress = 0
let stableViewportHeight = 0
let lastWidth = 0

const updateViewportMetrics = () => {
    if (window.innerWidth !== lastWidth || stableViewportHeight === 0) {
        lastWidth = window.innerWidth
        stableViewportHeight = window.innerHeight
    }
}

const animateProgress = () => {
    const diff = targetProgress - scrollProgress.value

    if (Math.abs(diff) < 0.0004) {
        scrollProgress.value = targetProgress
        rafId = null
        return
    }

    scrollProgress.value += diff * 0.08
    rafId = requestAnimationFrame(animateProgress)
}

const updateScroll = () => {
    if (!stackContainer.value) return

    const rect = stackContainer.value.getBoundingClientRect()
    const totalScrollable = rect.height - stableViewportHeight
    if (totalScrollable <= 0) return

    hasLanded.value = rect.top <= 100

    const offset = stableViewportHeight * 0.4
    const progress = (-rect.top - offset) / (totalScrollable - offset)
    targetProgress = Math.min(1, Math.max(0, progress))

    if (!rafId) {
        rafId = requestAnimationFrame(animateProgress)
    }
}

const handleResize = () => {
    updateViewportMetrics()
    updateScroll()
}

const preloadImages = () => {
    storageItems.value.forEach((item) => {
        const topImg = new Image()
        topImg.src = item.headerImgTop
        const bottomImg = new Image()
        bottomImg.src = item.headerImgBottom
    })
}

onMounted(() => {
    preloadImages()
    updateViewportMetrics()
    updateScroll()
    if (rafId) {
        cancelAnimationFrame(rafId)
        rafId = null
    }
    scrollProgress.value = targetProgress
    window.addEventListener('scroll', updateScroll, { passive: true })
    window.addEventListener('resize', handleResize, { passive: true })
})

onUnmounted(() => {
    window.removeEventListener('scroll', updateScroll)
    window.removeEventListener('resize', handleResize)
    if (rafId) cancelAnimationFrame(rafId)
})

const currentStorageType = computed(() => {
    const lastIndex = storageItems.value.length - 1
    const index = Math.min(Math.floor(scrollProgress.value * lastIndex + 0.35), lastIndex)
    return storageItems.value[Math.max(0, index)]
})

const getCardStyle = (index) => {
    const lastIndex = storageItems.value.length - 1
    const t = index === lastIndex
        ? 0
        : Math.min(1, Math.max(0, scrollProgress.value * lastIndex - index))

    return {
        transform: `translate3d(${t * 100}vw, 0, 0) scale(${1 - t * 0.05})`,
        zIndex: storageItems.value.length - index
    }
}
</script>

<template>
    <section id="storage">
        <div ref="stackContainer" class="scroll-runway">
            <div class="sticky-wrapper">
                <SectionWidget class="storage-widget" :badge="badge" :title="title" :description="description">
                    <div class="widget-body">
                        <div class="header-img-slot">
                            <Transition name="fade-up">
                                <div v-if="hasLanded" class="header-img-wrapper">
                                    <Transition name="img-fade">
                                        <div :key="currentStorageType.id" class="header-img"
                                            :style="{ backgroundImage: `url(${currentStorageType.headerImgTop})` }" />
                                    </Transition>
                                </div>
                            </Transition>
                        </div>

                        <div class="card-stack">
                            <div v-for="(item, index) in storageItems" :key="item.id || index"
                                class="sub-container-tile" :style="getCardStyle(index)">
                                <h3>{{ item.title }}</h3>
                                <ul v-if="item.features?.length" class="feature-list">
                                    <li v-for="(feature, fIndex) in item.features" :key="fIndex">
                                        <span class="bullet">•</span>
                                        <span>{{ feature }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="header-img-slot">
                            <Transition name="fade-down">
                                <div v-if="hasLanded" class="header-img-wrapper">
                                    <Transition name="img-fade">
                                        <div :key="currentStorageType.id" class="header-img"
                                            :style="{ backgroundImage: `url(${currentStorageType.headerImgBottom})` }" />
                                    </Transition>
                                </div>
                            </Transition>
                        </div>
                    </div>
                </SectionWidget>
            </div>
        </div>
    </section>
</template>

<style scoped lang="scss">
#storage {
    overflow-x: clip;
}

.scroll-runway {
    position: relative;
    height: 350vh;
}

.sticky-wrapper {
    position: -webkit-sticky;
    position: sticky;
    top: 16vh;
}

.storage-widget {
    position: relative;
    overflow: visible;
    isolation: isolate;
}

.widget-body {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.header-img-slot {
    width: 100%;
    height: clamp(100px, 14vh, 170px);
}

.header-img-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    border: 2px solid rgba(27, 59, 91, 0.2);
    border-radius: 8px;
    overflow: hidden;
    isolation: isolate;
}

.header-img {
    position: absolute;
    inset: 0;
    background: center / cover no-repeat;
}

.card-stack {
    display: grid;
    grid-template-areas: "stack";

    .sub-container-tile {
        grid-area: stack;
        will-change: transform;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
    }
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;

    li {
        font-size: var(--font-size-sm);
        color: #2d3748;
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        line-height: 1.4;
    }

    .bullet {
        color: #2E8B57;
        font-weight: var(--font-weight-bold);
        font-size: var(--font-size-lg);
        line-height: 1;
    }
}

.img-fade-enter-active,
.img-fade-leave-active {
    transition: opacity 0.35s ease;
}

.img-fade-enter-from,
.img-fade-leave-to {
    opacity: 0;
}

@each $dir, $y in (up: 30px, down: -30px) {
    .fade-#{$dir} {

        &-enter-active,
        &-leave-active {
            transition: opacity 0.9s ease-out, transform 0.9s ease-out;
        }

        &-enter-from,
        &-leave-to {
            opacity: 0;
            transform: translate3d(0, $y, 0);
        }
    }
}
</style>