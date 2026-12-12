<script setup>
import { computed } from 'vue'
import HeroImg from '@/components/HeroImg.vue'
import SectionWidget from '@/components/cards/Big.vue'

const props = defineProps({
  badge: {
    type: String,
    default: 'Over ons'
  },
  title: {
    type: String,
    default: 'De personen achter Wibiplein'
  },
  description: {
    type: String,
    default: `Wij zijn Wieger en Bianca. Na de verkoop van de Europa Garage in Coevorden zochten we stalling voor onze eigen voertuigcollectie — en merkten al snel dat veel anderen met hetzelfde vraagstuk zaten.

Naast plek voor campers, caravans en oldtimers zagen we nog een behoefte: snel en zonder gedoe grote hoeveelheden statiegeld inleveren. Met onze opvangmachine voegden we dat gemak toe op hetzelfde plein.

Nu nog een naam... Die heeft u vast al geraden. Samen werken we met veel enthousiasme uw passie veilig onderdak te bieden!`
  }
})

const paragraphs = computed(() =>
  props.description
    .split(/\n\s*\n/)
    .map((p) => p.trim())
    .filter(Boolean)
)
</script>

<template>
  <SectionWidget id="about" :badge="badge" :title="title" description="">
    <div class="description-paragraphs">
      <p v-for="(paragraph, index) in paragraphs" :key="index">
        {{ paragraph }}
      </p>
    </div>
    <HeroImg class="about-hero" height="28dvh" image="/assets/about.jpg" />
  </SectionWidget>
</template>

<style scoped lang="scss">
#about {
  margin: 0 auto;
  scroll-snap-align: start;
  scroll-snap-stop: always;
  scroll-margin-top: 100px;
}

.description-paragraphs {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-bottom: 1.5rem;

  p {
    margin: 0;
  }
}
</style>