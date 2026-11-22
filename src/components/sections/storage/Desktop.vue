<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import Card from '@/components/cards/Big.vue'
import CardContent from '@/components/SubContent.vue'

const isVisible = ref(false)
const sectionRef = ref(null)

const p1 = ref(0)
const p2 = ref(0)
const p3 = ref(0)

let observer = null

const getIconUrl = (name) => new URL(`../../../assets/icon/${name}.png`, import.meta.url).href
const getHeaderUrl = (folder, filename) => new URL(`../../../assets/storage/${folder}/${filename}.jpg`, import.meta.url).href

const storageTypes = [
  {
    id: 'oldtimers',
    title: 'Oldtimers',
    icon: getIconUrl('car'),
    headerImgTop: getHeaderUrl('oldtimer', 'left'),
    headerImgBottom: getHeaderUrl('oldtimer', 'right'),
    description: 'Constante en geventileerde omgeving om uw klassieker in topconditie te houden.',
    longDescription: 'Klassiekers vragen om speciale zorg en liefde. In onze afgesloten, constante omgeving blijft jouw waardevolle auto geventileerd en perfect geconditioneerd bewaard.',
    features: [
      'Behoud van lak en metaal tegen roest',
      'Discreet en veilig ondergebracht',
      'Met liefde en zorg beheerd terrein'
    ]
  },
  {
    id: 'campers',
    title: 'Campers',
    icon: getIconUrl('camper'),
    headerImgTop: getHeaderUrl('camper', 'left'),
    headerImgBottom: getHeaderUrl('camper', 'right'),
    description: 'Geschikt voor zowel compacte buscampers als grote integraalcampers.',
    features: [
      'Royaal bemeten inrijhoogte',
      'Ruimte om op uw gemak in en uit te pakken',
      'Goede beveiliging van het terrein'
    ],
    longDescription: 'Een camper is een kostbaar bezit dat veel te lijden heeft onder weersinvloeden. Onze ruime, vorstvrije stalling biedt een geconditioneerde omgeving waar je camper schoon, droog en direct klaar voor vertrek blijft.'
  },
  {
    id: 'motoren',
    title: 'Motoren',
    icon: getIconUrl('motorcycle'),
    headerImgTop: getHeaderUrl('motorcycle', 'left'),
    headerImgBottom: getHeaderUrl('motorcycle', 'right'),
    description: 'Veilige en droge plek voor de winterstop of het hele jaar door.',
    longDescription: 'Je motor is kwetsbaar voor vocht en temperatuurschommelingen. Vocht veroorzaakt roestvorming op de ketting en krammen, terwijl de accu langzaam leegloopt in de kou. Onze geventileerde en droge binnenruimte beschermt jouw tweewieler optimaal, met laadmogelijkheden zodat je in het voorjaar direct weer op pad kunt.',
    features: [
      'Mogelijkheid tot aansluiten druppellader',
      'Eenvoudig in- en uitrijden voor een rit',
      'Optimaal geventileerde ruimte'
    ]
  },
  {
    id: 'caravans',
    title: 'Caravans',
    icon: getIconUrl('caravan'),
    headerImgTop: getHeaderUrl('caravan', 'left'),
    headerImgBottom: getHeaderUrl('caravan', 'right'),
    description: 'Ruime plekken met voldoende manoeuvreerruimte bij het halen en brengen.',
    longDescription: 'Buitenstalling zorgt al snel voor vuil op het dak, groene aanslag en vochtschade aan naden en kitranden. Door je caravan overdekt en vorstvrij te parkeren blijft de carrosserie spik en span en verleng je de levensduur van de afdichtingen.',
    features: [
      'Beschermd tegen UV-straling en vocht',
      'Schoon en droog voor het kampeerseizoen',
      'Brede doorgangen voor gemakkelijk parkeren'
    ]
  }
]

const clamp = (value, min, max) => Math.min(Math.max(value, min), max)

const activeIndex = computed(() => clamp(Math.round(p3.value), 0, storageTypes.length - 1))
const currentStorageType = computed(() => storageTypes[activeIndex.value])
const showHeaderImages = computed(() => p2.value === 1)

const handleScroll = () => {
  if (!sectionRef.value) return

  const rect = sectionRef.value.getBoundingClientRect()
  const windowHeight = window.innerHeight
  const scrollOffset = windowHeight - rect.top - (windowHeight * 0.3) - 850

  p1.value = clamp(scrollOffset / 350, 0, 1)
  p2.value = clamp((scrollOffset - 350) / 300, 0, 1)
  p3.value = clamp(
    ((scrollOffset - 1350) / 1000) * (storageTypes.length - 1),
    0,
    storageTypes.length - 1
  )
}

const getCardStyle = (index) => {
  if (!isVisible.value) return {}

  const moveX = (index % 2 === 0 ? 1 : -1) * p1.value * 57.5
  const moveY = (index < 2 ? 1 : -1) * p1.value * 57.5
  const shiftLeft = p2.value * -25
  const slideOutX = p2.value === 1 && p3.value > index
    ? clamp(p3.value - index, 0, 1) * -100
    : 0

  return {
    transitionDelay: p1.value === 0 ? `${index * 0.12}s` : '0s',
    transform: `translate(calc(${moveX}% + ${shiftLeft}vw + ${slideOutX}vw), ${moveY}%)`,
    zIndex: storageTypes.length - index,
    backgroundColor: `rgba(255, 255, 255, ${0.75 + p1.value * 0.25})`
  }
}

onMounted(() => {
  handleScroll()
  window.addEventListener('scroll', handleScroll, { passive: true })

  observer = new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting) isVisible.value = true
    },
    { threshold: 0.05 }
  )

  if (sectionRef.value) observer.observe(sectionRef.value)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
  observer?.disconnect()
})
</script>

<template>
  <section ref="sectionRef" id="storage">
    <div class="sticky-wrapper">
      <Transition name="fly-left">
        <div v-if="showHeaderImages" id="header-img-top" class="header-img"
          :style="{ backgroundImage: `url(${currentStorageType.headerImgTop})` }" />
      </Transition>

      <div class="content-container">
        <div class="section-header">
          <h2>Onze Stalling &amp; Mogelijkheden</h2>
          <p>Overdekte en beveiligde ruimte voor uiteenlopende voertuigen op Wibi Plein.</p>
        </div>

        <TransitionGroup name="fly-up" tag="div" class="cards-grid">
          <Card v-for="(item, index) in storageTypes" v-show="isVisible" :key="item.id" :title="item.title"
            :description="item.description" :features="item.features" :icon-src="item.icon"
            :style="getCardStyle(index)" />
        </TransitionGroup>

        <Transition name="fade" mode="out-in">
          <CardContent v-if="isVisible && p2 > 0" :key="currentStorageType.id" id="card-content"
            :title="currentStorageType.title" :description="currentStorageType.longDescription" />
        </Transition>
      </div>

      <Transition name="fly-right">
        <div v-if="showHeaderImages" id="header-img-bottom" class="header-img"
          :style="{ backgroundImage: `url(${currentStorageType.headerImgBottom})` }" />
      </Transition>
    </div>
  </section>
</template>

<style scoped lang="scss">
#storage {
  position: relative;
  width: 100%;
  height: 4000px;
  margin: 3rem 0 720px;
  padding: 0;

  #header-img-bottom {
    top: 58dvh;
  }
}

.sticky-wrapper {
  position: sticky;
  top: 10dvh;
}

.header-img {
  position: absolute;
  width: 100%;
  height: 28dvh;
  border: 1px solid #1B3b5b;
  border-radius: 8px;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: background-image 0.4s ease-in-out;
}

#card-content {
  position: absolute;
  top: 35.5dvh;
  right: 12.5%;
  width: 50%;
}

.section-header {
  text-align: center;
  padding-top: 9dvh;

  h2 {
    font-size: var(--font-size-3xl);
    color: #1B3b5b;
    margin-bottom: 0.4rem;
    font-weight: var(--font-weight-bold);
  }

  p {
    font-size: var(--font-size-base);
    color: rgba(27, 59, 91, 0.8);
  }
}

.cards-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 48px;
  margin-top: 6dvh;
}

.fly-left-enter-active,
.fly-left-leave-active,
.fly-right-enter-active,
.fly-right-leave-active {
  transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.fly-left-enter-from,
.fly-left-leave-to {
  opacity: 0;
  transform: translateX(-50px);
}

.fly-right-enter-from,
.fly-right-leave-to {
  opacity: 0;
  transform: translateX(50px);
}

@media (max-width: 800px) {
  .cards-grid {
    grid-template-columns: 1fr;
  }
}
</style>