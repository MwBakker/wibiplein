<script setup>
defineProps({
    badge: {
        type: String,
        default: ''
    },
    title: {
        type: String,
        default: ''
    },
    description: {
        type: String,
        default: ''
    }
})
</script>

<template>
    <section class="deposit-widget">
        <div v-if="badge" class="badge">{{ badge }}</div>
        <h2 v-if="title">{{ title }}</h2>
        <p v-if="description">{{ description }}</p>
        <slot />
    </section>
</template>

<style scoped lang="scss">
.deposit-widget {
    max-width: 1100px;
    background-color: #ffffff;
    border: 1.5px solid rgba(46, 139, 87, 0.25);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 10px 30px rgba(27, 59, 91, 0.08);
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

h2 {
    font-size: var(--font-size-3xl, 2rem);
    font-weight: var(--font-weight-bold);
    color: #1B3b5b;
    line-height: 1.2;
    margin: 0 0 0.75rem 0;
}

p {
    font-size: var(--font-size-base);
    color: #2d3748;
    line-height: 1.6;
    margin: 0 0 1.5rem 0;
}

@media (max-width: 768px) {
    .deposit-widget {
        padding: 1.5rem;
    }
}
</style>