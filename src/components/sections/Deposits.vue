<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import HeroImg from '@/components/HeroImg.vue'
import SectionWidget from '@/components/cards/Big.vue'
import statiegeldImg from '@/assets/deposits/deposits.png'

const props = defineProps({
  badge: { type: String, default: 'Statiegeld Service' },
  title: { type: String, default: 'Statiegeld Inleveren op Wibi Plein' },
  description: {
    type: String,
    default: 'U kunt bij ons terecht voor stalling van elk soort blik, maar ook voor flesjes. Onze machine verwerkt gehele zakken tegelijk zodat u veel tijd bespaart!'
  },
  features: {
    type: Array,
    default: () => [
      'Stort hele zakken met blikjes en plastic flessen in één keer',
      'Geen gedoe met stuk voor stuk invoeren',
      'Directe en snelle verwerking van uw statiegeld',
      'Ruim terrein en goed bereikbaar met de auto en aanhanger'
    ]
  }
})

const scrollTrackRef = ref(null)
const visibleCount = ref(0)

const handleScroll = () => {
  if (!scrollTrackRef.value) return

  const { top } = scrollTrackRef.value.getBoundingClientRect()
  const totalScrollable = scrollTrackRef.value.offsetHeight - window.innerHeight
  const total = props.features.length

  if (totalScrollable <= 0) {
    visibleCount.value = total
    return
  }

  const progress = Math.min(1, Math.max(0, -top / totalScrollable))
  visibleCount.value = Math.min(total, Math.floor(progress * (total + 0.5)))
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll, { passive: true })
  handleScroll()
})

onUnmounted(() => window.removeEventListener('scroll', handleScroll))
</script>

<template>
  <div ref="scrollTrackRef" class="scroll-track">
    <div class="sticky-center">
      <SectionWidget id="deposits" :badge="badge" :title="title" :description="description">
        <HeroImg class="deposit-hero" height="clamp(150px, 22dvh, 260px)" :image="statiegeldImg" />
        <div class="sub-container-tile">
          <h3>Hoe werkt de automaat?</h3>
          <ul v-if="features.length" class="feature-list">
            <li v-for="(feature, index) in features" :key="index" :class="{ 'is-visible': index < visibleCount }">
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
}

.sticky-center {
  position: sticky;
  top: 0;
  min-height: 100dvh;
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
    transform: translateY(20px);
    transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1),
      transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);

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