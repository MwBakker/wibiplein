<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import SectionWidget from '@/components/cards/Big.vue'

const imgUrl = (folder, side) =>
    new URL(`../../../assets/storage/${folder}/${side}.jpg`, import.meta.url).href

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

const handleScroll = () => {
    if (!stackContainer.value) return

    const { top } = stackContainer.value.getBoundingClientRect()
    const totalScrollable = stackContainer.value.offsetHeight - window.innerHeight
    if (totalScrollable <= 0) return

    hasLanded.value = top <= 100

    const offset = window.innerHeight * 0.4
    const progress = (-top - offset) / (totalScrollable - offset)
    scrollProgress.value = Math.min(1, Math.max(0, progress))
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true })
    handleScroll()
})

onUnmounted(() => window.removeEventListener('scroll', handleScroll))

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
        transform: `translateX(${t * 110}%) scale(${1 - t * 0.05})`,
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
                                <div v-if="hasLanded" class="header-img"
                                    :style="{ backgroundImage: `url(${currentStorageType.headerImgTop})` }" />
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
                                <div v-if="hasLanded" class="header-img"
                                    :style="{ backgroundImage: `url(${currentStorageType.headerImgBottom})` }" />
                            </Transition>
                        </div>
                    </div>
                </SectionWidget>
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
    top: 16dvh;
}

.storage-widget {
    position: relative;
    overflow: hidden;
}

.widget-body {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.header-img-slot {
    width: 100%;
    height: clamp(100px, 14dvh, 170px);
}

.header-img {
    width: 100%;
    height: 100%;
    border: 1px solid rgba(27, 59, 91, 0.2);
    border-radius: 8px;
    background: center / cover no-repeat;
    transition: background-image 0.4s ease-in-out;
}

.card-stack {
    display: grid;
    grid-template-areas: "stack";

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