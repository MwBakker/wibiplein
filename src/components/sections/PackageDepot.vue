<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import HeroImg from '@/components/HeroImg.vue'
import SectionWidget from '@/components/cards/Big.vue'

const props = defineProps({
    badge: { type: String, default: 'Pakketpunt' },
    title: { type: String, default: 'Mondial Relay Pakketkluis op Wibi Plein' },
    description: {
        type: String,
        default: 'Eenvoudig en op uw eigen moment pakketten ophalen, versturen of retourneren via onze Mondial Relay pakketkluis. Gelegen op ons ruime en goed bereikbare terrein, zodat u direct voor de deur kunt parkeren en zonder wachttijd uw zending regelt.'
    },
    features: {
        type: Array,
        default: () => [
            'Kies Wibi Plein als afhaalpunt of maak online een verzendlabel aan',
            'Scan uw pincode of QR-code op het scherm van de pakketkluis',
            'Het kluisje opent direct om uw pakket op te halen of te plaatsen'
        ]
    }
})

const scrollTrackRef = ref(null)
const visibleCount = ref(0)
let rafId = null

const updateScroll = () => {
    rafId = null
    if (!scrollTrackRef.value) return

    const rect = scrollTrackRef.value.getBoundingClientRect()
    const totalScrollable = rect.height - window.innerHeight
    const total = props.features.length

    if (totalScrollable <= 0) {
        visibleCount.value = total
        return
    }

    const progress = Math.min(1, Math.max(0, -rect.top / totalScrollable))

    if (progress < 0.05) {
        visibleCount.value = 0
    } else if (total <= 1) {
        visibleCount.value = total
    } else {
        const step = 0.60 / (total - 1)
        visibleCount.value = Math.min(total, 1 + Math.floor((progress - 0.05) / step))
    }
}

const handleScroll = () => {
    if (!rafId) rafId = requestAnimationFrame(updateScroll)
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true })
    updateScroll()
})

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
    if (rafId) cancelAnimationFrame(rafId)
})
</script>

<template>
    <div ref="scrollTrackRef" class="scroll-track">
        <div class="sticky-center">
            <SectionWidget id="deposits" :badge="badge" :title="title" :description="description">
                <HeroImg class="deposit-hero" height="clamp(150px, 22vh, 260px)" image="/assets/package/package.png" />
                <div class="sub-container-tile">
                    <h3>Hoe werkt het pakketpunt?</h3>
                    <ul v-if="features.length" class="feature-list">
                        <li v-for="(feature, index) in features" :key="index"
                            :class="{ 'is-visible': index < visibleCount }">
                            <span class="bullet">•</span>
                            <span>{{ feature }}</span>
                        </li>
                    </ul>
                </div>
            </SectionWidget>
        </div>
    </div>
</template>

<style scoped lang="scss">
.scroll-track {
    min-height: 220vh;
    position: relative;
    scroll-snap-align: start;
    scroll-snap-stop: always;
}

.sticky-center {
    position: sticky;
    top: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

#deposits {
    width: 100%;
    max-width: 1100px;
}

.deposit-hero {
    margin-bottom: 1.5rem;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;

    li {
        font-size: var(--font-size-base);
        color: #2d3748;
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;

        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);

        &.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    }
}

.bullet {
    color: #2E8B57;
    font-weight: var(--font-weight-bold);
}
</style>