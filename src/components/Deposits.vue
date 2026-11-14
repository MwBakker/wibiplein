<script setup>
import HeroImg from './small/HeroImg.vue'
import statiegeldImg from '../assets/deposits/deposits.png'

defineProps({
  title: {
    type: String,
    default: 'Statiegeld Inleveren op Wibi Plein'
  },
  description: {
    type: String,
    default: 'Snel, eenvoudig en zonder gedoe grote hoeveelheden blikjes en flessen inleveren. Onze opvangmachine verwerkt hele zakken tegelijk!'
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
</script>

<template>
  <section id="deposits" class="container-tile">
    <div class="badge">Statiegeld Service</div>
    <h2>{{ title }}</h2>
    <p>{{ description }}</p>
    <HeroImg class="deposit-hero" height="28dvh" :image="statiegeldImg" />
    <div class="sub-container-tile">
      <h3>Hoe werkt de automaat?</h3>
      <ul v-if="features.length" class="feature-list">
        <li v-for="(feature, index) in features" :key="index">
          <span class="bullet">•</span>
          <span>{{ feature }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>

<style scoped lang="scss">
#deposits {
  max-width: 1100px;
}

.deposit-hero {
  margin-bottom: 2rem;
}

.badge {
  display: inline-block;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-size: var(--font-size-xs);
  font-weight: var(--font-weight-semibold);
  color: #2E8B57;
  background-color: rgba(46, 139, 87, 0.1);
  padding: 0.3rem 0.75rem;
  border-radius: 8px;
  margin-bottom: 1rem;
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
  }
}

.bullet {
  color: #2E8B57;
  font-weight: var(--font-weight-bold);
}

@media (max-width: 768px) {
  .widget-card {
    padding: 1.5rem;
  }

  .info-box {
    padding: 1.25rem;
  }
}
</style>