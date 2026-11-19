<script setup>
import HeroImg from '@/components/HeroImg.vue'
import SectionWidget from '@/components/cards/Big.vue'
import lockerImg from '@/assets/package/locker.png'

defineProps({
  badge: {
    type: String,
    default: 'Pakketpunt'
  },
  title: {
    type: String,
    default: 'Mondial Relay Pakketkluis op Wibi Plein'
  },
  description: {
    type: String,
    default: 'Eenvoudig en op uw eigen moment pakketten ophalen, versturen of retourneren via onze Mondial Relay pakketkluis. Gelegen op ons ruime en goed bereikbare terrein, zodat u direct voor de deur kunt parkeren en zonder wachttijd uw zending regelt.'
  }
})
</script>

<template>
  <SectionWidget
    id="parcel-locker"
    :badge="badge"
    :title="title"
    :description="description"
  >
    <HeroImg class="locker-hero" height="28dvh" :image="lockerImg" />
  </SectionWidget>
</template>

<style scoped lang="scss">
.locker-hero {
  margin-top: 0.5rem;
}
</style>