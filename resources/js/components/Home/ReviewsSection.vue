<template>
  <section v-if="reviews.length" id="reviews" class="reviews-section" aria-labelledby="reviews-heading">
    <div class="container">
      <div class="section-header reviews-header">
        <h2 id="reviews-heading" class="section-title">Kind Words from Our Clients</h2>
        <p class="reviews-summary">
          <span class="stars" aria-hidden="true">
            <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" :class="{ on: n <= Math.round(average) }">
              <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z" />
            </svg>
          </span>
          <span>
            Rated {{ average.toFixed(1) }} out of 5 from {{ reviews.length }}
            {{ reviews.length === 1 ? 'review' : 'reviews' }}
          </span>
        </p>
      </div>

      <div class="quote-stage">
        <button v-if="reviews.length > 1" class="nav-btn nav-prev" type="button" aria-label="Previous review" @click="go(-1)">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" /></svg>
        </button>

        <Transition name="swap" mode="out-in">
          <figure :key="current.id" class="quote-card" aria-live="polite">
            <span class="quote-mark" aria-hidden="true">&ldquo;</span>
            <div class="stars stars-lg" :aria-label="`${current.rating} out of 5 stars`" role="img">
              <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" :class="{ on: n <= current.rating }">
                <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z" />
              </svg>
            </div>
            <blockquote class="quote-text">{{ current.comment }}</blockquote>
            <figcaption class="quote-author">
              <strong>{{ current.client_name }}</strong>
              <span v-if="current.service">{{ current.service }}</span>
            </figcaption>
          </figure>
        </Transition>

        <button v-if="reviews.length > 1" class="nav-btn nav-next" type="button" aria-label="Next review" @click="go(1)">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" /></svg>
        </button>
      </div>

      <div v-if="reviews.length > 1" class="quote-dots" role="tablist" aria-label="Choose a review">
        <button
          v-for="(r, i) in reviews"
          :key="r.id"
          type="button"
          role="tab"
          :aria-selected="i === index"
          :aria-label="`Review from ${r.client_name}`"
          :class="['dot', { active: i === index }]"
          @click="index = i"
        ></button>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  reviews: { type: Array, default: () => [] },
})

const index = ref(0)

// Keep the index valid if the list changes
watch(() => props.reviews.length, (len) => {
  if (index.value >= len) index.value = 0
})

const current = computed(() => props.reviews[index.value])

const average = computed(() =>
  props.reviews.length
    ? props.reviews.reduce((sum, r) => sum + r.rating, 0) / props.reviews.length
    : 0
)

const go = (step) => {
  const len = props.reviews.length
  index.value = (index.value + step + len) % len
}
</script>

<style scoped>
.reviews-section {
  padding: 100px 0;
  background: var(--light-bg);
}

.reviews-header {
  margin-bottom: 40px;
}

.reviews-summary {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  color: var(--text-light);
  font-size: 1rem;
}

/* Stars */
.stars {
  display: inline-flex;
  gap: 2px;
}

.stars svg {
  width: 18px;
  height: 18px;
  fill: #e3dccd;
}

.stars svg.on {
  fill: var(--brand-tertiary);
}

.stars-lg svg {
  width: 24px;
  height: 24px;
}

/* Quote */
.quote-stage {
  position: relative;
  max-width: 820px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 20px;
}

.quote-card {
  flex: 1;
  position: relative;
  background: var(--white);
  border-radius: 20px;
  padding: 64px 56px 44px;
  text-align: center;
  box-shadow: 0 10px 40px rgba(23, 143, 124, 0.1);
  border-top: 4px solid var(--brand-tertiary);
}

.quote-mark {
  position: absolute;
  top: 6px;
  left: 50%;
  transform: translateX(-50%);
  font-family: 'Lora', serif;
  font-size: 6rem;
  line-height: 1;
  color: var(--brand-tertiary);
  opacity: 0.55;
  pointer-events: none;
}

.quote-card .stars {
  margin-bottom: 20px;
}

.quote-text {
  font-family: 'Lora', serif;
  font-style: italic;
  font-size: 1.35rem;
  line-height: 1.8;
  color: var(--text-dark);
  white-space: pre-line;
  margin: 0 auto 28px;
  max-width: 62ch;
}

.quote-author {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.quote-author strong {
  color: var(--brand-primary);
  font-size: 1.05rem;
}

.quote-author span {
  color: var(--text-light);
  font-size: 0.9rem;
}

/* Arrows */
.nav-btn {
  flex-shrink: 0;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 2px solid var(--brand-primary);
  background: var(--white);
  color: var(--brand-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}

.nav-btn svg {
  width: 20px;
  height: 20px;
  fill: none;
  stroke: currentColor;
  stroke-width: 2.5;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.nav-btn:hover {
  background: var(--brand-primary);
  color: var(--white);
}

.nav-btn:focus-visible,
.dot:focus-visible {
  outline: 3px solid var(--brand-secondary);
  outline-offset: 3px;
}

/* Dots */
.quote-dots {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 28px;
}

.dot {
  width: 10px;
  height: 10px;
  padding: 0;
  border: none;
  border-radius: 50%;
  background: #cfd8d3;
  cursor: pointer;
  transition: background 0.2s, transform 0.2s;
}

.dot.active {
  background: var(--brand-primary);
  transform: scale(1.35);
}

/* Change of review (triggered by the visitor) */
.swap-enter-active,
.swap-leave-active {
  transition: opacity 0.25s ease, transform 0.25s ease;
}

.swap-enter-from {
  opacity: 0;
  transform: translateY(8px);
}

.swap-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

@media (prefers-reduced-motion: reduce) {
  .swap-enter-active,
  .swap-leave-active {
    transition: none;
  }
}

@media (max-width: 768px) {
  .reviews-section {
    padding: 70px 0;
  }

  .reviews-summary {
    flex-direction: column;
    gap: 6px;
  }

  .quote-stage {
    flex-wrap: wrap;
    justify-content: center;
  }

  .quote-card {
    order: 1;
    width: 100%;
    flex-basis: 100%;
    padding: 60px 24px 32px;
  }

  .quote-text {
    font-size: 1.1rem;
  }

  .nav-prev,
  .nav-next {
    order: 2;
    margin-top: 8px;
  }
}
</style>