<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import Card from '@/components/cards/Small.vue'
import CardContent from '@/components/SubContent.vue'

const isVisible = ref(false)
const entranceDone = ref(false)
const sectionRef = ref(null)
const stickyRef = ref(null)

const p1 = ref(0)
const p2 = ref(0)
const showcaseProgress = ref(0)

let observer = null
let rafId = null
let entranceTimer = null
let targetProgress = 0
let smoothProgress = 0

const getIconUrl = (name) => `/assets/icon/${name}.png`
const getHeaderUrl = (folder, filename) => `/assets/storage/${folder}/${filename}.jpg`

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
const smoothstep = (t) => t * t * (3 - 2 * t)

const activeIndex = computed(() =>
  clamp(Math.floor(showcaseProgress.value + 0.325), 0, storageTypes.length - 1)
)
const currentStorageType = computed(() => storageTypes[activeIndex.value])
const showHeaderImages = computed(() => p2.value >= 0.95)

const applyProgress = (progress) => {
  if (progress > 0 && !isVisible.value) {
    isVisible.value = true
  }

  p1.value = smoothstep(clamp(progress / 0.12, 0, 1))
  p2.value = smoothstep(clamp((progress - 0.12) / 0.10, 0, 1))

  const maxShowcase = storageTypes.length - 0.325
  showcaseProgress.value = clamp(((progress - 0.22) / 0.76) * maxShowcase, 0, maxShowcase)

  if (p1.value > 0 && !entranceDone.value) {
    entranceDone.value = true
  }
}

const animateProgress = () => {
  const diff = targetProgress - smoothProgress

  if (Math.abs(diff) < 0.0004) {
    smoothProgress = targetProgress
    applyProgress(smoothProgress)
    rafId = null
    return
  }

  smoothProgress += diff * 0.08
  applyProgress(smoothProgress)
  rafId = requestAnimationFrame(animateProgress)
}

const updateScroll = () => {
  if (!sectionRef.value) return

  const rect = sectionRef.value.getBoundingClientRect()
  const windowHeight = window.innerHeight
  const stickyTop = windowHeight * 0.1
  const stickyHeight = windowHeight * 0.86

  const totalStickyTravel = Math.max(rect.height - stickyHeight, 1)
  const stickyScrolled = stickyTop - rect.top
  targetProgress = clamp(stickyScrolled / totalStickyTravel, 0, 1)

  if (!rafId) {
    rafId = requestAnimationFrame(animateProgress)
  }
}

const getCardSlotStyle = (index) => {
  const moveX = (index % 2 === 0 ? 1 : -1) * p1.value * 57.5
  const moveY = (index < 2 ? 1 : -1) * p1.value * 57.5
  const shiftLeft = p2.value * -25

  let slideOutX = 0
  if (p2.value >= 0.95 && index < storageTypes.length - 1) {
    const slotLocal = showcaseProgress.value - index
    if (slotLocal > 0.35) {
      const slideT = clamp((slotLocal - 0.35) / 0.65, 0, 1)
      slideOutX = smoothstep(slideT) * -55
    }
  }

  const totalVw = shiftLeft + slideOutX

  return {
    transitionDelay: !entranceDone.value ? `${index * 0.12}s` : '0s',
    transform: `translate3d(${totalVw}vw, 0, 0) translate3d(${moveX}%, ${moveY}%, 0)`,
    zIndex: storageTypes.length - index
  }
}

const getCardStyle = () => ({
  backgroundColor: `rgba(255, 255, 255, ${0.75 + p1.value * 0.25})`
})

const preloadImages = () => {
  storageTypes.forEach((item) => {
    const topImg = new Image()
    topImg.src = item.headerImgTop
    const bottomImg = new Image()
    bottomImg.src = item.headerImgBottom
  })
}

onMounted(() => {
  preloadImages()
  updateScroll()
  if (rafId) {
    cancelAnimationFrame(rafId)
    rafId = null
  }
  smoothProgress = targetProgress
  applyProgress(smoothProgress)
  window.addEventListener('scroll', updateScroll, { passive: true })
  window.addEventListener('resize', updateScroll, { passive: true })

  observer = new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting && !isVisible.value) {
        isVisible.value = true
        entranceTimer = setTimeout(() => {
          entranceDone.value = true
        }, 850)
      }
    },
    { threshold: 0.05 }
  )

  if (sectionRef.value) observer.observe(sectionRef.value)
})

onUnmounted(() => {
  window.removeEventListener('scroll', updateScroll)
  window.removeEventListener('resize', updateScroll)
  if (rafId) cancelAnimationFrame(rafId)
  if (entranceTimer) clearTimeout(entranceTimer)
  observer?.disconnect()
})
</script>

<template>
  <section ref="sectionRef" id="storage">
    <div ref="stickyRef" class="sticky-wrapper">
      <Transition name="fly-left">
        <div v-if="showHeaderImages" id="header-img-top" class="header-img">
          <Transition name="img-fade">
            <div :key="currentStorageType.id" class="header-img-bg"
              :style="{ backgroundImage: `url(${currentStorageType.headerImgTop})` }" />
          </Transition>
        </div>
      </Transition>

      <div class="content-container">
        <div class="section-header">
          <h2>Onze Stalling &amp; Mogelijkheden</h2>
          <p>Overdekte en beveiligde ruimte voor uiteenlopende voertuigen op Wibi Plein.</p>
        </div>

        <div class="cards-grid" :class="{ 'is-visible': isVisible, 'entrance-done': entranceDone }">
          <div v-for="(item, index) in storageTypes" :key="item.id" class="card-slot" :style="getCardSlotStyle(index)">
            <Card :badge="item.icon" :title="item.title" :features="item.features" :iconSrc="item.icon"
              :style="getCardStyle()" />
          </div>
        </div>

        <div v-if="isVisible && p2 > 0.65" id="card-content">
          <Transition name="content-swap">
            <CardContent :key="currentStorageType.id" :title="currentStorageType.title"
              :description="currentStorageType.longDescription" />
          </Transition>
        </div>
      </div>

      <Transition name="fly-right">
        <div v-if="showHeaderImages" id="header-img-bottom" class="header-img">
          <Transition name="img-fade">
            <div :key="currentStorageType.id" class="header-img-bg"
              :style="{ backgroundImage: `url(${currentStorageType.headerImgBottom})` }" />
          </Transition>
        </div>
      </Transition>
    </div>
  </section>
</template>

<style scoped lang="scss">
#storage {
  position: relative;
  width: 100%;
  height: 750vh;
  margin: 3rem 0 23vh;
  padding: 0;

  #header-img-bottom {
    top: 58vh;
  }
}

.sticky-wrapper {
  position: -webkit-sticky;
  position: sticky;
  top: 10vh;
  height: 86vh;
  overflow: visible;
}

.header-img {
  position: absolute;
  width: 100%;
  height: 28vh;
  border: 2px solid #1B3b5b;
  border-radius: 8px;
  overflow: hidden;
  isolation: isolate;
  -webkit-backface-visibility: hidden;
  backface-visibility: hidden;
}

.header-img-bg {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

#card-content {
  position: absolute;
  top: 35.5vh;
  right: 12.5%;
  width: 50%;
}

.section-header {
  text-align: center;
  padding-top: 9vh;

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
}

.card-slot {
  position: relative;
  display: flex;
  opacity: 0;
  transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
  will-change: transform;
  -webkit-backface-visibility: hidden;
  backface-visibility: hidden;

  >* {
    width: 100%;
  }
}

.cards-grid.is-visible .card-slot {
  opacity: 1;
}

.cards-grid.entrance-done .card-slot {
  transition: none;
}

.fly-left-enter-active,
.fly-left-leave-active,
.fly-right-enter-active,
.fly-right-leave-active {
  transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1),
    transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
}

.fly-left-enter-from,
.fly-left-leave-to {
  opacity: 0;
  transform: translate3d(-40px, 0, 0);
}

.fly-right-enter-from,
.fly-right-leave-to {
  opacity: 0;
  transform: translate3d(40px, 0, 0);
}

.img-fade-enter-active,
.img-fade-leave-active {
  transition: opacity 0.35s ease;
}

.img-fade-enter-from,
.img-fade-leave-to {
  opacity: 0;
}

.content-swap-enter-active,
.content-swap-leave-active {
  transition: opacity 0.28s ease, transform 0.28s ease;
}

.content-swap-leave-active {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
}

.content-swap-enter-from {
  opacity: 0;
  transform: translateY(8px);
}

.content-swap-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

@media (max-width: 800px) {
  .cards-grid {
    grid-template-columns: 1fr;
  }
}
</style>