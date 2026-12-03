<template>
  <nav class="navbar" :class="{ 'navbar-scrolled': isScrolled }">
    <div class="container mx-auto px-4">
      <!-- Desktop Navigation -->
      <div class="hidden lg:flex justify-between items-center gap-10">
        <a href="/" class="navbar-brand">
          <img src="/assets/images/logo/apex-logo-vert.png" alt="Apex Digital Solutions Logo" class="navbar-logo" />
        </a>

        <div class="nav-links">
          <a href="/#home" @click.prevent="scrollTo('home')" class="nav-item"><span>Home</span></a>
          <a href="/#about" @click.prevent="scrollTo('about')" class="nav-item"><span>About</span></a>
          <a href="/#services" @click.prevent="scrollTo('services')" class="nav-item"><span>Services</span></a>
          <a href="/#why" @click.prevent="scrollTo('why')" class="nav-item"><span>Why Apex</span></a>
          <a href="/login" class="nav-item nav-item-login">
            <font-awesome-icon :icon="['fas', 'user']" />
            <span>Login</span>
          </a>
          <a href="/#contact" @click.prevent="scrollTo('contact')" class="nav-item nav-item-cta">
            <span>Get a Quote</span>
            <font-awesome-icon :icon="['fas', 'paper-plane']" />
          </a>
        </div>
      </div>

      <!-- Mobile Navigation -->
      <div class="lg:hidden flex justify-between items-center py-3 w-full">
        <a href="/" class="navbar-brand-mobile">
          <img src="/assets/images/logo/apex-logo-vert.png" alt="Apex Digital Solutions Logo" class="navbar-logo-mobile" />
        </a>
        <button @click="toggleMobileMenu" class="mobile-menu-button ml-auto" aria-label="Toggle menu">
          <span class="hamburger-line"></span>
          <span class="hamburger-line"></span>
          <span class="hamburger-line"></span>
        </button>
      </div>
    </div>

    <!-- Mobile Menu Overlay (teleported so the navbar's blur doesn't break fixed positioning) -->
    <Teleport to="body">
      <transition name="mobile-menu">
        <div v-if="isMobileMenuOpen" class="mobile-menu-overlay" @click="closeMobileMenu">
          <div class="mobile-menu" @click.stop>
            <div class="mobile-menu-header">
              <img src="/assets/images/logo/apex-logo-vert.png" alt="Apex Digital Solutions Logo" class="mobile-menu-logo" />
              <button @click="closeMobileMenu" class="mobile-close-button" aria-label="Close menu">&times;</button>
            </div>

            <div class="mobile-menu-content">
              <a href="/#home" @click.prevent="handleMobileClick('home')" class="mobile-nav-item">
                <font-awesome-icon :icon="['fas', 'home']" class="mobile-nav-icon" /><span>Home</span>
              </a>
              <a href="/#about" @click.prevent="handleMobileClick('about')" class="mobile-nav-item">
                <font-awesome-icon :icon="['fas', 'user-tie']" class="mobile-nav-icon" /><span>About Us</span>
              </a>
              <a href="/#services" @click.prevent="handleMobileClick('services')" class="mobile-nav-item">
                <font-awesome-icon :icon="['fas', 'briefcase']" class="mobile-nav-icon" /><span>Our Services</span>
              </a>
              <a href="/#why" @click.prevent="handleMobileClick('why')" class="mobile-nav-item">
                <font-awesome-icon :icon="['fas', 'star']" class="mobile-nav-icon" /><span>Why Apex</span>
              </a>
              <a href="/login" class="mobile-nav-item">
                <font-awesome-icon :icon="['fas', 'user']" class="mobile-nav-icon" /><span>Login</span>
              </a>
              <a href="/#contact" @click.prevent="handleMobileClick('contact')" class="mobile-nav-item mobile-nav-item-highlight">
                <font-awesome-icon :icon="['fas', 'paper-plane']" class="mobile-nav-icon" /><span>Get a Quote</span>
              </a>
            </div>

            <div class="mobile-menu-footer">
              <div class="mobile-contact-item">
                <font-awesome-icon :icon="['fas', 'envelope']" />
                <a href="mailto:info@apexdigitalsolutions.co.za">info@apexdigitalsolutions.co.za</a>
              </div>
              <div class="mobile-contact-item">
                <font-awesome-icon :icon="['fas', 'phone']" />
                <a href="tel:+27115550182">011 555 0182</a>
              </div>
              <div class="mobile-social">
                <a href="https://web.facebook.com" class="mobile-social-link" aria-label="Facebook"><font-awesome-icon :icon="['fab', 'facebook-f']" /></a>
                <a href="https://www.instagram.com" class="mobile-social-link" aria-label="Instagram"><font-awesome-icon :icon="['fab', 'instagram']" /></a>
                <a href="https://www.linkedin.com" class="mobile-social-link" aria-label="LinkedIn"><font-awesome-icon :icon="['fab', 'linkedin-in']" /></a>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </Teleport>
  </nav>
</template>

<script>
export default {
  name: 'Navbar',
  props: { seo: Object },
  data() {
    return { isMobileMenuOpen: false, isScrolled: false };
  },
  methods: {
    toggleMobileMenu() {
      this.isMobileMenuOpen = !this.isMobileMenuOpen;
      document.body.style.overflow = this.isMobileMenuOpen ? 'hidden' : '';
    },
    closeMobileMenu() {
      this.isMobileMenuOpen = false;
      document.body.style.overflow = '';
    },
    handleMobileClick(section) {
      this.closeMobileMenu();
      setTimeout(() => this.scrollTo(section), 300);
    },
    scrollTo(section) {
      const element = document.getElementById(section);
      if (element) {
        const offset = 80; // fixed navbar height
        const top = element.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      } else {
        // Not on the home page (e.g. /faq) - go home, then to the section
        window.location.href = `/#${section}`;
      }
    },
    handleScroll() {
      this.isScrolled = window.scrollY > 20;
    },
  },
  mounted() {
    window.addEventListener('scroll', this.handleScroll);
    this.handleScroll();
  },
  beforeUnmount() {
    window.removeEventListener('scroll', this.handleScroll);
    document.body.style.overflow = '';
  },
};
</script>

<style scoped>
.navbar {
  --navy: #0a1730;
  --blue: #2563eb;
  --blue-dark: #1d4ed8;
  --cyan: #22d3ee;
  --ink: #0f1b33;
  --line: #e3e9f4;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid transparent;
  position: sticky;
  top: 0;
  z-index: 1000;
  transition: all 0.3s ease;
}

.navbar-scrolled {
  background: rgba(255, 255, 255, 0.97);
  border-bottom-color: var(--line);
  box-shadow: 0 6px 24px rgba(10, 23, 48, 0.08);
}

.navbar-brand { display: flex; align-items: center; text-decoration: none; }
.navbar-logo { height: 64px; width: auto; }

.nav-links { display: flex; align-items: center; gap: 4px; }

.nav-item {
  padding: 10px 16px;
  color: var(--ink);
  text-decoration: none;
  font-weight: 600;
  font-size: 0.92rem;
  border-radius: 10px;
  transition: all 0.25s ease;
  position: relative;
  display: flex;
  align-items: center;
  gap: 8px;
}

.nav-item::after {
  content: '';
  position: absolute;
  bottom: 4px;
  left: 16px;
  right: 16px;
  height: 2px;
  background: linear-gradient(90deg, var(--blue), var(--cyan));
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s ease;
}

.nav-item:hover { color: var(--blue); }
.nav-item:hover::after { transform: scaleX(1); }

.nav-item-login {
  margin-left: 8px;
  border: 1.5px solid var(--line);
}
.nav-item-login::after { display: none; }
.nav-item-login:hover { border-color: var(--blue); background: rgba(37, 99, 235, 0.05); }

.nav-item-cta {
  margin-left: 6px;
  background: linear-gradient(135deg, var(--blue), var(--blue-dark));
  color: #fff;
  box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
}
.nav-item-cta::after { display: none; }
.nav-item-cta:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 24px rgba(37, 99, 235, 0.4); }

/* Mobile bar */
.navbar-brand-mobile { display: flex; align-items: center; text-decoration: none; }
.navbar-logo-mobile { height: 40px; width: auto; }

.mobile-menu-button {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  width: 30px;
  height: 22px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
}
.hamburger-line { width: 100%; height: 3px; background: var(--ink); border-radius: 2px; }
.hamburger-line:nth-child(2) { width: 70%; margin-left: auto; background: var(--blue); }

/* Mobile menu */
.mobile-menu-overlay {
  position: fixed;
  inset: 0;
  background: rgba(10, 23, 48, 0.55);
  z-index: 2000;
  backdrop-filter: blur(4px);
}

.mobile-menu {
  position: fixed;
  top: 0;
  right: 0;
  width: 85%;
  max-width: 400px;
  height: 100vh;
  background: #fff;
  box-shadow: -8px 0 30px rgba(0, 0, 0, 0.25);
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.mobile-menu-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 24px;
  border-bottom: 3px solid #22d3ee;
}
.mobile-menu-logo { height: 40px; width: auto; }

.mobile-close-button {
  width: 40px;
  height: 40px;
  border: none;
  border-radius: 10px;
  background: #f4f7fc;
  color: #0f1b33;
  font-size: 1.6rem;
  line-height: 1;
  cursor: pointer;
  transition: all 0.25s ease;
}
.mobile-close-button:hover { background: #2563eb; color: #fff; transform: rotate(90deg); }

.mobile-menu-content { flex: 1; padding: 16px 0; }

.mobile-nav-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 15px 24px;
  color: #0f1b33;
  text-decoration: none;
  font-weight: 600;
  border-left: 4px solid transparent;
  transition: all 0.25s ease;
}
.mobile-nav-item:hover { background: rgba(37, 99, 235, 0.06); border-left-color: #2563eb; padding-left: 30px; }
.mobile-nav-icon { width: 22px; color: #2563eb; }

.mobile-nav-item-highlight {
  margin: 14px 24px;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  border-radius: 12px;
  border-left: none;
  justify-content: center;
}
.mobile-nav-item-highlight:hover { background: #1d4ed8; padding-left: 24px; }
.mobile-nav-item-highlight .mobile-nav-icon { color: #fff; width: auto; }

.mobile-menu-footer { padding: 24px; background: #0a1730; }
.mobile-contact-item { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; font-size: 0.9rem; color: #fff; }
.mobile-contact-item svg { color: #22d3ee; width: 16px; }
.mobile-contact-item a { color: rgba(255, 255, 255, 0.85); text-decoration: none; }
.mobile-contact-item a:hover { color: #22d3ee; }

.mobile-social { display: flex; gap: 10px; margin-top: 18px; }
.mobile-social-link {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.08);
  color: #22d3ee;
  border-radius: 10px;
  transition: all 0.25s ease;
}
.mobile-social-link:hover { background: #2563eb; color: #fff; transform: translateY(-3px); }

/* Animations */
.mobile-menu-enter-active, .mobile-menu-leave-active { transition: opacity 0.3s ease; }
.mobile-menu-enter-active .mobile-menu, .mobile-menu-leave-active .mobile-menu { transition: transform 0.3s ease; }
.mobile-menu-enter-from, .mobile-menu-leave-to { opacity: 0; }
.mobile-menu-enter-from .mobile-menu, .mobile-menu-leave-to .mobile-menu { transform: translateX(100%); }

@media (max-width: 640px) {
  .mobile-menu { width: 100%; max-width: none; }
  .navbar-logo-mobile { height: 36px; }
}
</style>