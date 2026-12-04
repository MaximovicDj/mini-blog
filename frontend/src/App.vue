<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue'

type ConnectionState = 'loading' | 'connected' | 'database-error' | 'api-error'

const state = ref<ConnectionState>('loading')
let activeRequest: AbortController | undefined

async function checkConnection() {
  activeRequest?.abort()
  const request = new AbortController()
  activeRequest = request
  state.value = 'loading'
  const timeout = window.setTimeout(() => request.abort(), 10000)

  try {
    const response = await fetch('/api/health', {
      headers: { Accept: 'application/json' },
      signal: request.signal,
    })
    const health: unknown = await response.json()

    if (typeof health !== 'object' || health === null) {
      throw new Error('Unexpected health response')
    }

    if (response.ok && 'status' in health && health.status === 'ok'
      && 'database' in health && health.database === 'connected') {
      state.value = 'connected'
    } else if (response.status === 503 && 'database' in health
      && health.database === 'unavailable') {
      state.value = 'database-error'
    } else {
      throw new Error('Health check failed')
    }
  } catch {
    if (activeRequest === request) state.value = 'api-error'
  } finally {
    window.clearTimeout(timeout)
    if (activeRequest === request) activeRequest = undefined
  }
}

onMounted(checkConnection)
onBeforeUnmount(() => {
  activeRequest?.abort()
  activeRequest = undefined
})
</script>

<template>
  <main>
    <p class="eyebrow">MINI BLOG / LOKALNI RAZVOJ</p>
    <h1>Počinjemo od dobre osnove.</h1>
    <p class="intro">Vue 3 + Laravel API + MySQL</p>

    <section aria-labelledby="connection-heading">
      <h2 id="connection-heading">Provera povezivanja</h2>
      <div role="status" aria-live="polite" :aria-busy="state === 'loading'">
        <p v-if="state === 'loading'">Proveravam vezu sa API-jem i bazom…</p>
        <p v-else-if="state === 'connected'" class="success">
          Sve je povezano. API odgovara i MySQL baza je dostupna.
        </p>
        <p v-else-if="state === 'database-error'" class="error">
          API odgovara, ali MySQL baza trenutno nije dostupna.
        </p>
        <p v-else class="error">
          Ne mogu da proverim vezu sa API-jem. Proveri da li je backend pokrenut.
        </p>
      </div>
      <button :disabled="state === 'loading'" @click="checkConnection">
        {{ state === 'loading' ? 'Provera u toku…' : 'Proveri ponovo' }}
      </button>
    </section>

    <nav aria-label="Lokalni servisi">
      <a href="http://localhost:8080" target="_blank" rel="noopener noreferrer">phpMyAdmin ↗</a>
      <a href="http://localhost:8025" target="_blank" rel="noopener noreferrer">Mailpit ↗</a>
    </nav>
  </main>
</template>

<style>
:root {
  font-family: system-ui, sans-serif;
  color: #202d34;
  background: #f3f5f2;
  font-synthesis: none;
  line-height: 1.6;
}
* { box-sizing: border-box; }
body { margin: 0; }
main { max-width: 760px; margin: 10vh auto; padding: 32px 24px; }
.eyebrow { color: #49655c; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.12em; }
h1 { max-width: 600px; font-size: clamp(2rem, 6vw, 3.5rem); line-height: 1.15; margin: 24px 0; }
.intro { color: #53616a; margin-bottom: 36px; }
section { padding: 28px; background: #fff; border: 1px solid #dce3dc; border-radius: 16px; }
h2 { font-size: 1.1rem; margin-top: 0; }
.success { color: #22603f; }
.error { color: #a13232; }
button { font: inherit; padding: 10px 18px; border: 0; border-radius: 8px; color: #fff; background: #245545; cursor: pointer; }
button:disabled { opacity: 0.6; cursor: wait; }
button:focus-visible, a:focus-visible { outline: 3px solid #9b7023; outline-offset: 4px; }
nav { display: flex; gap: 24px; flex-wrap: wrap; margin-top: 24px; }
a { color: #245545; }
</style>
