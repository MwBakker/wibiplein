<script>
const getHeaderUrl = (folder, filename) => new URL(`../../assets/storage/${folder}/${filename}.jpg`, import.meta.url).href

const defaultStorageItems = [
    {
        id: 'oldtimers',
        title: 'Oldtimers',
        headerImgTop: getHeaderUrl('oldtimer', 'left'),
        headerImgBottom: getHeaderUrl('oldtimer', 'right'),
        features: [
            'Behoud van lak en metaal tegen roest',
            'Discreet en veilig ondergebracht',
            'Met liefde en zorg beheerd terrein'
        ]
    },
    {
        id: 'campers',
        title: 'Campers',
        headerImgTop: getHeaderUrl('camper', 'left'),
        headerImgBottom: getHeaderUrl('camper', 'right'),
        features: [
            'Extra ruime plekken met hoge doorrijhoogte',
            'Verhard en schoon terrein',
            'Handig voor de winterstalling of vakantie',
        ]
    },
    {
        id: 'caravans',
        title: 'Caravans',
        headerImgTop: getHeaderUrl('caravan', 'left'),
        headerImgBottom: getHeaderUrl('caravan', 'right'),
        features: [
            'Ruime overdekte parkeerplaatsen',
            'Beschermd tegen alle weersomstandigheden',
            'Goed beveiligd terrein met cameratoezicht',
        ]
    },
    {
        id: 'motoren',
        title: 'Motoren',
        headerImgTop: getHeaderUrl('motorcycle', 'left'),
        headerImgBottom: getHeaderUrl('motorcycle', 'right'),
        features: [
            'Veilige en vorstvrije overdekte stalling',
            'Optie voor druppellader aansluiting',
            'Gemakkelijk en snel toegankelijk',
        ]
    }
]
</script>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'

const props = defineProps({
    title: {
        type: String,
        default: 'Voertuigstalling'
    },
    description: {
        type: String,
        default: 'Overdekte en beveiligde ruimte voor uiteenlopende voertuigen op Wibi Plein.'
    },
    items: {
        type: Array,
        default: () => defaultStorageItems
    }
})

const stackContainer = ref(null)
const scrollProgress = ref(0)
const hasLanded = ref(false)
const rawPhase3Scroll = ref(0)

const handleScroll = () => {
    if (!stackContainer.value) return
    const rect = stackContainer.value.getBoundingClientRect()
    hasLanded.value = rect.top <= 100

    const windowHeight = window.innerHeight
    const totalScrollable = stackContainer.value.offsetHeight - windowHeight
    if (totalScrollable <= 0) return

    const currentScroll = -rect.top

    // Voeg een vertraging (delay) toe aan het starten van het swipen van de kaarten
    // 0.4 * windowHeight zorgt ervoor dat je eerst 40% van een schermhoogte moet scrollen
    const cardSwipeOffset = windowHeight * 0.4
    const adjustedScrollForCards = Math.max(0, currentScroll - cardSwipeOffset)
    const cardScrollableRange = totalScrollable - cardSwipeOffset

    let progress = adjustedScrollForCards / cardScrollableRange
    scrollProgress.value = Math.max(0, Math.min(1, progress))

    rawPhase3Scroll.value = Math.max(adjustedScrollForCards - (totalScrollable * 0.1), 0)
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true })
    handleScroll()
})

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
})

const currentActiveIndex = computed(() => {
    const scrollPerCard = 300
    const index = Math.floor(rawPhase3Scroll.value / scrollPerCard)
    return Math.min(Math.max(index, 0), props.items.length - 1)
})

const currentStorageType = computed(() => {
    return props.items[currentActiveIndex.value] || props.items[0]
})

const getCardTransform = (index) => {
    if (index === props.items.length - 1) {
        return 'translateX(0) scale(1)'
    }

    const stepSize = 1 / (props.items.length - 1)
    const cardStart = index * stepSize
    const cardEnd = (index + 1) * stepSize

    if (scrollProgress.value <= cardStart) {
        return 'translateX(0) scale(1)'
    } else if (scrollProgress.value >= cardEnd) {
        return 'translateX(110%) scale(0.95)'
    } else {
        const localProgress = (scrollProgress.value - cardStart) / stepSize
        const translateX = localProgress * 110
        const scale = 1 - (localProgress * 0.05)
        return `translateX(${translateX}%) scale(${scale})`
    }
}
</script>

<template>
    <section id="storage">
        <div ref="stackContainer" class="scroll-runway">
            <div class="sticky-wrapper">
                <div class="container-tile">
                    <Transition name="fade-up">
                        <div v-if="hasLanded" class="header-img header-img-top"
                            :style="{ backgroundImage: `url(${currentStorageType.headerImgTop})` }">
                        </div>
                    </Transition>
                    <div class="card-content-inner">
                        <h2>{{ title }}</h2>
                        <p class="description">{{ description }}</p>
                        <div class="card-stack-area">
                            <div class="card-stack">
                                <div v-for="(item, index) in items" :key="index" class="sub-container-tile" :style="{
                                    transform: getCardTransform(index),
                                    zIndex: items.length - index
                                }">
                                    <h3>{{ item.title }}</h3>
                                    <ul v-if="item.features?.length" class="feature-list">
                                        <li v-for="(feature, fIndex) in item.features" :key="fIndex">
                                            <span class="bullet">•</span>
                                            <span>{{ feature }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <Transition name="fade-down">
                        <div v-if="hasLanded" class="header-img header-img-bottom"
                            :style="{ backgroundImage: `url(${currentStorageType.headerImgBottom})` }">
                        </div>
                    </Transition>

                </div>
            </div>
        </div>
    </section>
</template>

<style scoped lang="scss">
.scroll-runway {
    position: relative;
    height: 350vh;
}

.sticky-wrapper {
    position: sticky;
    top: 14dvh;
}

.header-img {
    position: absolute;
    left: 18px;
    right: 18px;
    height: 17dvh;
    border: 1px solid rgba(27, 59, 91, 0.2);
    border-radius: 12px;
    background: center / cover no-repeat;
    z-index: 10;
    transition: background-image 0.4s ease-in-out;

    &-top {
        top: 18dvh;
    }

    &-bottom {
        bottom: 2dvh;
    }
}

.card-content-inner {
    display: flex;
    flex-direction: column;
    justify-content: center;

    .description {
        font-size: var(--font-size-base);
        color: #4a5568;
        line-height: var(--line-height-base);
        margin: 0;
    }
}

.card-stack-area {
    position: relative;
    flex: 1;
    display: flex;
    align-items: flex-start;

    .card-stack {
        width: 100%;
        margin: 21dvh 0 18.25dvh;
        display: grid;
        grid-template-areas: "stack";
        position: relative;
    }

    .sub-container-tile {
        grid-area: stack;
        will-change: transform;
        transition: transform 0.05s linear;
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

@each $dir, $y in (up: 30px, down: -30px) {
    .fade-#{$dir} {

        &-enter-active,
        &-leave-active {
            transition: opacity 0.9s ease-out, transform 0.9s ease-out;
        }

        &-enter-from,
        &-leave-to {
            opacity: 0;
            transform: translateY($y);
        }
    }
}
</style>