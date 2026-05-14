<script setup lang="ts">
import { initTheme, toggleTheme, isDark } from '../composables/useTheme'
import { onMounted } from 'vue'

onMounted(() => {
  initTheme()
})

const products = [
  {
    id: 1,
    title: 'SSO',
    description: 'Sistema de autenticación Single Sign-On para inicio de sesión seguro y centralizado.',
    icon: 'shield'
  },
  {
    id: 2,
    title: 'OneSpend',
    description: 'Aplicación de finanzas personales para gestión de presupuestos y control de gastos.',
    icon: 'wallet'
  },
  {
    id: 3,
    title: 'OneClick',
    description: 'Sistema de punto de venta rápido e intuitivo para negocios minoristas.',
    icon: 'cart'
  },
  {
    id: 4,
    title: 'LifeLine',
    description: 'Herramienta de productividad y organización para gestión de tareas y proyectos.',
    icon: 'tasks'
  }
]

const stats = [
  { value: '4', label: 'Productos' },
  { value: '100%', label: 'Compromiso' },
  { value: '<>', label: 'Código elevado' },
  { value: '24/7', label: 'Disponibilidad' }
]

const scrollTo = (id: string) => {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <div class="landing">
    <!-- NAVBAR -->
    <nav class="navbar" role="navigation" aria-label="Navegación principal">
      <div class="nav-inner">
        <a class="nav-logo" href="#" @click.prevent="scrollTo('hero')">
          <img src="/src/assets/lambda_soft_v1.svg" alt="Lambda Software" class="logo-img" />
        </a>
        <div class="nav-links">
          <button @click="scrollTo('products')">Productos</button>
          <button @click="scrollTo('about')">Nosotros</button>
          <button @click="scrollTo('contact')">Contacto</button>
        </div>
        <div class="nav-actions">
          <button class="cta-nav" @click="scrollTo('contact')">Hablemos</button>
          <button class="theme-btn" @click="toggleTheme" :aria-label="isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'">
            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          </button>
        </div>
      </div>
    </nav>

    <!-- HERO -->
    <section id="hero" class="hero">
      <div class="hero-bg">
        <div class="hero-grid"></div>
        <div class="hero-glow"></div>
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
      </div>
      <div class="hero-inner">
        <div class="hero-badge">
          <span class="badge-lambda">λ</span>
          Desarrollo de Software
        </div>
        <h1 class="hero-title">
          Código que<br>
          <span class="accent">eleva</span> tu negocio
        </h1>
        <p class="hero-sub">Transformamos ideas en productos digitales de alta calidad con tecnologías modernas y metodologías ágiles.</p>
        <div class="hero-actions">
          <button class="btn-primary" @click="scrollTo('products')">
            Ver Productos
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
          <button class="btn-ghost" @click="scrollTo('contact')">Contactar</button>
        </div>
        <div class="hero-code">
          <div class="code-window">
            <div class="code-header">
              <span class="code-dot code-dot-red"></span>
              <span class="code-dot code-dot-yellow"></span>
              <span class="code-dot code-dot-green"></span>
              <span class="code-filename">lambda.ts</span>
            </div>
            <pre class="code-body"><code><span class="code-kw">const</span> <span class="code-fn">lambda</span> = {
  nombre: <span class="code-str">"Lambda Software"</span>,
  slogan: <span class="code-str">"Código elevado"</span>,
  productos: [<span class="code-str">"SSO"</span>, <span class="code-str">"OneSpend"</span>, <span class="code-str">"OneClick"</span>, <span class="code-str">"LifeLine"</span>],
  <span class="code-fn">construir</span>() { <span class="code-kw">return</span> <span class="code-str">"excelencia"</span> }
}</code></pre>
          </div>
        </div>
      </div>
    </section>

    <!-- STATS -->
    <section class="stats">
      <div class="stats-inner">
        <div v-for="stat in stats" :key="stat.label" class="stat-item">
          <span class="stat-value">{{ stat.value }}</span>
          <span class="stat-label">{{ stat.label }}</span>
        </div>
      </div>
    </section>

    <!-- PRODUCTS -->
    <section id="products" class="products">
      <div class="products-inner">
        <div class="section-header">
          <span class="section-tag">Productos</span>
          <h2>Soluciones para cada necesidad</h2>
          <p>Cada producto está diseñado para resolver un problema real con tecnología moderna.</p>
        </div>
        <div class="products-grid">
          <div v-for="product in products" :key="product.id" class="product-card">
            <div class="product-icon-wrap">
              <svg v-if="product.icon === 'shield'" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <svg v-if="product.icon === 'wallet'" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><circle cx="18" cy="12" r="2"/></svg>
              <svg v-if="product.icon === 'cart'" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <svg v-if="product.icon === 'tasks'" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <h3>{{ product.title }}</h3>
            <p>{{ product.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="about">
      <div class="about-inner">
        <div class="about-text">
          <span class="section-tag">Nosotros</span>
          <h2>Software con propósito</h2>
          <p>Lambda Software es una empresa desarrolladora de software especializada en crear soluciones tecnológicas innovadoras. Nuestro equipo de expertos desarrolla aplicaciones modernas y escalables para ayudar a las empresas a optimizar sus procesos.</p>
          <p>Nos dedicamos a transformar ideas en productos digitales de alta calidad, utilizando tecnologías de vanguardia y metodologías ágiles para garantizar resultados excepcionales.</p>
        </div>
        <div class="about-visual">
          <div class="code-window">
            <div class="code-header">
              <span class="code-dot code-dot-red"></span>
              <span class="code-dot code-dot-yellow"></span>
              <span class="code-dot code-dot-green"></span>
              <span class="code-filename">filosofía.ts</span>
            </div>
            <pre class="code-body"><code><span class="code-kw">interface</span> <span class="code-fn">Principio</span> {
  calidad: <span class="code-str">"alta"</span>
  enfoque: <span class="code-str">"usuario"</span>
  método: <span class="code-str">"ágil"</span>
  resultado: <span class="code-str">"excelencia"</span>
}</code></pre>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="contact">
      <div class="contact-inner">
        <div class="section-header">
          <span class="section-tag">Contacto</span>
          <h2>Hablemos de tu proyecto</h2>
          <p>Cuéntanos tu idea y descubramos juntos cómo podemos ayudarte.</p>
        </div>
        <form class="contact-form" @submit.prevent>
          <div class="form-row">
            <div class="form-group">
              <label for="name">Nombre</label>
              <input type="text" id="name" placeholder="Tu nombre" required>
            </div>
            <div class="form-group">
              <label for="email">Correo Electrónico</label>
              <input type="email" id="email" placeholder="tu@email.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="message">Mensaje</label>
            <textarea id="message" placeholder="¿En qué podemos ayudarte?" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn-primary btn-full">
            Enviar Mensaje
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="footer-inner">
        <div class="footer-top">
          <div class="footer-brand">
            <img src="/src/assets/lambda_soft_v1.svg" alt="Lambda Software" class="footer-logo" />
            <p>Código elevado</p>
          </div>
          <div class="footer-nav">
            <h4>Navegación</h4>
            <a @click.prevent="scrollTo('hero')">Inicio</a>
            <a @click.prevent="scrollTo('products')">Productos</a>
            <a @click.prevent="scrollTo('about')">Nosotros</a>
            <a @click.prevent="scrollTo('contact')">Contacto</a>
          </div>
          <div class="footer-nav">
            <h4>Productos</h4>
            <a href="#">SSO</a>
            <a href="#">OneSpend</a>
            <a href="#">OneClick</a>
            <a href="#">LifeLine</a>
          </div>
          <div class="footer-social-col">
            <h4>Síguenos</h4>
            <div class="footer-social">
              <a href="#" aria-label="GitHub">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
              </a>
              <a href="#" aria-label="X">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
              </a>
              <a href="#" aria-label="LinkedIn">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <span>© 2026 Lambda Software. Todos los derechos reservados.</span>
        </div>
      </div>
    </footer>
  </div>
</template>

<style scoped>
.landing {
  min-height: 100vh;
  font-family: 'Work Sans', sans-serif;
  background-color: var(--ctp-bg);
  color: var(--ctp-text);
  overflow-x: hidden;
}

/* ===== NAVBAR ===== */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 100;
  background: rgba(var(--ctp-bg-rgb), 0.8);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--ctp-surface0);
}

.nav-inner {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0.875rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-img {
  height: 32px;
  width: auto;
}

.nav-links {
  display: flex;
  gap: 2rem;
}

.nav-links button {
  background: none;
  border: none;
  color: var(--ctp-subtext1);
  font-family: 'Work Sans', sans-serif;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: color 0.2s ease;
}

.nav-links button:hover {
  color: var(--ctp-text);
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.cta-nav {
  padding: 0.5rem 1.25rem;
  border: none;
  border-radius: 6px;
  background: var(--ctp-text);
  color: var(--ctp-bg);
  font-family: 'Work Sans', sans-serif;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.2s ease;
}

.cta-nav:hover {
  opacity: 0.85;
}

.theme-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border: 1px solid var(--ctp-surface2);
  border-radius: 6px;
  background: transparent;
  color: var(--ctp-subtext1);
  cursor: pointer;
  transition: all 0.2s ease;
}

.theme-btn:hover {
  color: var(--ctp-text);
  border-color: var(--ctp-subtext1);
}

/* ===== HERO ===== */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 8rem 2rem 4rem;
  overflow: hidden;
}

.hero-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.hero-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(var(--ctp-surface0) 1px, transparent 1px),
    linear-gradient(90deg, var(--ctp-surface0) 1px, transparent 1px);
  background-size: 60px 60px;
  opacity: 0.3;
  mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, black 20%, transparent 100%);
  -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, black 20%, transparent 100%);
}

.hero-glow {
  position: absolute;
  top: -20%;
  left: 50%;
  transform: translateX(-50%);
  width: 800px;
  height: 600px;
  background: radial-gradient(ellipse at center, rgba(var(--ctp-accent-rgb), 0.12), transparent 70%);
  pointer-events: none;
}

.hero-circle {
  position: absolute;
  border-radius: 50%;
  border: 1px solid var(--ctp-surface1);
  opacity: 0.4;
}

.hero-circle-1 {
  width: 500px;
  height: 500px;
  top: 10%;
  right: -10%;
}

.hero-circle-2 {
  width: 300px;
  height: 300px;
  bottom: 10%;
  left: -5%;
}

.hero-inner {
  position: relative;
  z-index: 1;
  max-width: 800px;
  text-align: center;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.4rem 1rem;
  border: 1px solid var(--ctp-surface2);
  border-radius: 100px;
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--ctp-subtext1);
  margin-bottom: 2rem;
  background: rgba(var(--ctp-surface-rgb), 0.5);
}

.badge-lambda {
  font-family: 'Montserrat', sans-serif;
  font-size: 0.9rem;
  font-weight: 700;
  color: var(--ctp-accent);
  line-height: 1;
}

.hero-title {
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(3rem, 8vw, 5.5rem);
  font-weight: 700;
  line-height: 1.05;
  letter-spacing: -0.03em;
  margin-bottom: 1.5rem;
}

.accent {
  color: var(--ctp-accent);
}

.hero-sub {
  font-size: 1.15rem;
  line-height: 1.7;
  color: var(--ctp-subtext1);
  max-width: 560px;
  margin: 0 auto 2.5rem;
}

.hero-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 4rem;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.875rem 1.75rem;
  border: none;
  border-radius: 8px;
  background: var(--ctp-accent);
  color: #fff;
  font-family: 'Work Sans', sans-serif;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-primary:hover {
  background: var(--ctp-accent-hover);
  transform: translateY(-1px);
  box-shadow: 0 4px 16px rgba(var(--ctp-accent-rgb), 0.3);
}

.btn-ghost {
  padding: 0.875rem 1.75rem;
  border: 1px solid var(--ctp-surface2);
  border-radius: 8px;
  background: transparent;
  color: var(--ctp-text);
  font-family: 'Work Sans', sans-serif;
  font-size: 0.95rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-ghost:hover {
  border-color: var(--ctp-subtext1);
  background: rgba(var(--ctp-surface-rgb), 0.3);
}

.btn-full {
  width: 100%;
  justify-content: center;
}

/* ===== CODE WINDOW ===== */
.code-window {
  border-radius: 12px;
  border: 1px solid var(--ctp-surface1);
  overflow: hidden;
  background: var(--ctp-mantle);
  text-align: left;
}

.code-header {
  display: flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.75rem 1rem;
  background: var(--ctp-crust);
  border-bottom: 1px solid var(--ctp-surface0);
}

.code-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.code-dot-red { background: var(--ctp-accent); }
.code-dot-yellow { background: var(--ctp-mauve); }
.code-dot-green { background: var(--ctp-green); }

.code-filename {
  margin-left: 0.75rem;
  font-size: 0.75rem;
  color: var(--ctp-subtext0);
  font-family: 'Work Sans', monospace;
}

.code-body {
  padding: 1.25rem 1.5rem;
  margin: 0;
  font-family: 'Work Sans', monospace;
  font-size: 0.85rem;
  line-height: 1.8;
  color: var(--ctp-text);
  overflow-x: auto;
}

.code-kw { color: var(--ctp-mauve); }
.code-fn { color: var(--ctp-accent); }
.code-str { color: var(--ctp-green); }

/* ===== STATS ===== */
.stats {
  background: var(--ctp-mantle);
  border-top: 1px solid var(--ctp-surface0);
  border-bottom: 1px solid var(--ctp-surface0);
  padding: 3rem 2rem;
}

.stats-inner {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 2rem;
}

.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.stat-value {
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(1.75rem, 3vw, 2.5rem);
  font-weight: 700;
  color: var(--ctp-accent);
  letter-spacing: -0.02em;
}

.stat-label {
  font-size: 0.85rem;
  color: var(--ctp-subtext1);
  margin-top: 0.25rem;
  font-weight: 500;
}

/* ===== PRODUCTS ===== */
.products {
  padding: 6rem 2rem;
  background: var(--ctp-bg);
}

.products-inner {
  max-width: 1200px;
  margin: 0 auto;
}

.section-header {
  text-align: center;
  margin-bottom: 4rem;
}

.section-tag {
  display: inline-block;
  padding: 0.3rem 0.875rem;
  border: 1px solid var(--ctp-accent);
  border-radius: 100px;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  color: var(--ctp-accent);
  margin-bottom: 1.25rem;
}

.section-header h2 {
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 700;
  letter-spacing: -0.02em;
  margin-bottom: 1rem;
}

.section-header p {
  color: var(--ctp-subtext1);
  font-size: 1.1rem;
  max-width: 500px;
  margin: 0 auto;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

.product-card {
  padding: 2.5rem;
  border-radius: 12px;
  border: 1px solid var(--ctp-surface0);
  background: rgba(var(--ctp-surface-rgb), 0.3);
  transition: all 0.3s ease;
}

.product-card:hover {
  border-color: var(--ctp-surface2);
  background: rgba(var(--ctp-surface-rgb), 0.6);
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(var(--ctp-bg-rgb), 0.15);
}

.product-icon-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  border-radius: 10px;
  background: rgba(var(--ctp-accent-rgb), 0.1);
  color: var(--ctp-accent);
  margin-bottom: 1.5rem;
}

.product-card h3 {
  font-family: 'Montserrat', sans-serif;
  font-size: 1.35rem;
  font-weight: 600;
  margin-bottom: 0.75rem;
}

.product-card p {
  color: var(--ctp-subtext1);
  line-height: 1.7;
  font-size: 0.95rem;
}

/* ===== ABOUT ===== */
.about {
  padding: 6rem 2rem;
  background: var(--ctp-mantle);
}

.about-inner {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}

.about-text .section-tag {
  margin-bottom: 1.25rem;
}

.about-text h2 {
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 700;
  letter-spacing: -0.02em;
  margin-bottom: 1.5rem;
}

.about-text p {
  color: var(--ctp-subtext1);
  line-height: 1.8;
  font-size: 1.05rem;
  margin-bottom: 1.5rem;
}

.about-text p:last-child {
  margin-bottom: 0;
}

/* ===== CONTACT ===== */
.contact {
  padding: 6rem 2rem;
  background: var(--ctp-bg);
}

.contact-inner {
  max-width: 700px;
  margin: 0 auto;
}

.contact-form {
  margin-top: 2rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--ctp-text);
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 0.875rem 0;
  border: none;
  border-bottom: 1px solid var(--ctp-surface2);
  border-radius: 0;
  background: transparent;
  color: var(--ctp-text);
  font-family: 'Work Sans', sans-serif;
  font-size: 1rem;
  transition: border-color 0.2s ease;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-bottom-color: var(--ctp-accent);
}

.form-group textarea {
  min-height: 100px;
  resize: vertical;
}

/* ===== FOOTER ===== */
.footer {
  padding: 4rem 2rem 2rem;
  background: var(--ctp-crust);
  border-top: 1px solid var(--ctp-surface0);
}

.footer-inner {
  max-width: 1200px;
  margin: 0 auto;
}

.footer-top {
  display: grid;
  grid-template-columns: 1.5fr 1fr 1fr 1fr;
  gap: 3rem;
  padding-bottom: 3rem;
  border-bottom: 1px solid var(--ctp-surface0);
}

.footer-brand p {
  margin-top: 0.75rem;
  color: var(--ctp-subtext1);
  font-size: 0.9rem;
}

.footer-logo {
  height: 28px;
  width: auto;
  opacity: 0.7;
}

.footer-nav h4,
.footer-social-col h4 {
  font-family: 'Montserrat', sans-serif;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--ctp-text);
  margin-bottom: 1rem;
}

.footer-nav a {
  display: block;
  color: var(--ctp-subtext1);
  text-decoration: none;
  font-size: 0.9rem;
  padding: 0.25rem 0;
  cursor: pointer;
  transition: color 0.2s ease;
}

.footer-nav a:hover {
  color: var(--ctp-text);
}

.footer-social {
  display: flex;
  gap: 0.5rem;
}

.footer-social a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  border: 1px solid var(--ctp-surface1);
  color: var(--ctp-subtext1);
  transition: all 0.2s ease;
}

.footer-social a:hover {
  color: var(--ctp-accent);
  border-color: var(--ctp-accent);
}

.footer-bottom {
  padding-top: 2rem;
  font-size: 0.8rem;
  color: var(--ctp-subtext0);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .nav-links {
    display: none;
  }

  .hero {
    padding: 7rem 1.5rem 3rem;
  }

  .hero-code {
    display: none;
  }

  .stats-inner {
    grid-template-columns: repeat(2, 1fr);
  }

  .products-grid {
    grid-template-columns: 1fr;
  }

  .about-inner {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }

  .about-visual {
    display: none;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .footer-top {
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
  }

  .footer-brand {
    grid-column: 1 / -1;
  }

  .hero-actions {
    flex-direction: column;
    align-items: center;
  }
}

@media (max-width: 480px) {
  .stats-inner {
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
  }

  .footer-top {
    grid-template-columns: 1fr;
  }
}

/* ===== A11Y ===== */
button:focus-visible,
a:focus-visible,
input:focus-visible,
textarea:focus-visible {
  outline: 2px solid var(--ctp-accent);
  outline-offset: 2px;
}

@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
  html {
    scroll-behavior: auto;
  }
}
</style>