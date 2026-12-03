<template>
  <footer class="footer-main">
    <div class="container px-4">

      <!-- Main Footer Content -->
      <div class="row footer-content">

        <!-- Column 1: Logo & About -->
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
          <div class="footer-brand">
            <div class="footer-logo-wrap">
              <img src="/assets/images/logo/apex-logo-vert.png" alt="Apex Digital Solutions Logo" class="footer-logo" />
            </div>
            <h5 class="footer-tagline">Smart Solutions. <span>Better Business.</span></h5>
            <p class="footer-description">
              A Benoni-based digital agency delivering website development, graphic design,
              digital marketing and IT support for small and medium-sized businesses.
            </p>
          </div>

          <div class="owner-info">
            <h6 class="owner-name">Muziwake Cele</h6>
            <p class="owner-title">Founder &amp; CEO</p>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
          <h5 class="footer-heading">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="/#about" @click.prevent="scrollTo('about')">About Us</a></li>
            <li><a href="/#services" @click.prevent="scrollTo('services')">Services</a></li>
            <li><a href="/#why" @click.prevent="scrollTo('why')">Why Apex</a></li>
            <li><a href="/#contact" @click.prevent="scrollTo('contact')">Contact</a></li>
            <li><a href="/faq">FAQ</a></li>
          </ul>
        </div>

        <!-- Column 3: Services -->
        <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
          <h5 class="footer-heading">Our Services</h5>
          <ul class="footer-links">
            <li><a href="/#services" @click.prevent="scrollTo('services')">Website Development</a></li>
            <li><a href="/#services" @click.prevent="scrollTo('services')">Graphic Design &amp; Branding</a></li>
            <li><a href="/#services" @click.prevent="scrollTo('services')">Digital Marketing &amp; SEO</a></li>
            <li><a href="/#services" @click.prevent="scrollTo('services')">IT &amp; Business Support</a></li>
          </ul>
        </div>

        <!-- Column 4: Contact & Social -->
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading">Get In Touch</h5>
          <ul class="ft-contact-list">
            <li class="ft-contact-item">
              <div class="ft-contact-icon"><font-awesome-icon :icon="['fas', 'location-dot']" /></div>
              <span>Benoni, Gauteng, South Africa</span>
            </li>
            <li class="ft-contact-item">
              <div class="ft-contact-icon"><font-awesome-icon :icon="['fas', 'phone']" /></div>
              <span><a href="tel:+27115550182">011 555 0182</a></span>
            </li>
            <li class="ft-contact-item">
              <div class="ft-contact-icon"><font-awesome-icon :icon="['fas', 'envelope']" /></div>
              <span><a href="mailto:info@apexdigitalsolutions.co.za">info@apexdigitalsolutions.co.za</a></span>
            </li>
          </ul>

          <div class="social-section">
            <h6 class="social-heading">Follow Us</h6>
            <div class="social-links">
              <a href="https://web.facebook.com" class="social-link" aria-label="Facebook"><font-awesome-icon :icon="['fab', 'facebook-f']" /></a>
              <a href="https://www.instagram.com" class="social-link" aria-label="Instagram"><font-awesome-icon :icon="['fab', 'instagram']" /></a>
              <a href="https://www.linkedin.com" class="social-link" aria-label="LinkedIn"><font-awesome-icon :icon="['fab', 'linkedin-in']" /></a>
            </div>
          </div>
        </div>

      </div>

      <!-- Newsletter -->
      <div class="newsletter-section">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-3 mb-lg-0">
            <h5 class="newsletter-title">Stay Ahead Online</h5>
            <p class="newsletter-description">Get practical tips on websites, marketing and technology for your business, straight to your inbox.</p>
          </div>
          <div class="col-lg-6">
            <form @submit.prevent="subscribe" class="newsletter-form">
              <div class="input-wrapper">
                <input type="email" v-model="form.email" class="newsletter-input" placeholder="Enter your email address" required />
                <button class="newsletter-btn" type="submit">
                  <span>Subscribe</span>
                  <font-awesome-icon :icon="['fas', 'paper-plane']" />
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
      <div class="container px-4">
        <div class="row align-items-center">
          <div class="col-md-7 text-center text-md-start mb-2 mb-md-0">
            <p class="copyright-text">&copy; {{ currentYear }} Apex Digital Solutions. All rights reserved.</p>
          </div>
          <div class="col-md-5 text-center text-md-end">
            <div class="footer-links-bottom">
              <a href="#" class="bottom-link">Privacy Policy</a>
              <span class="separator">|</span>
              <a href="#" class="bottom-link">Terms of Service</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({ seo: Object });

const form = ref({ email: '' });
const currentYear = ref(new Date().getFullYear());

const subscribe = async () => {
  try {
    await axios.post('/newsletter', form.value);
    alert('Thank you for subscribing! You will receive tips and updates from Apex Digital Solutions.');
    form.value = { email: '' };
  } catch (error) {
    console.error('Form submission error:', error);
    alert('There was an error subscribing. Please try again.');
  }
};

const scrollTo = (id) => {
  const element = document.getElementById(id);
  if (element) {
    element.scrollIntoView({ behavior: 'smooth' });
  } else {
    // Not on the home page (e.g. /faq) - go home, then to the section
    window.location.href = `/#${id}`;
  }
};
</script>

<style scoped>
.footer-main {
  --blue: #2563eb;
  --cyan: #22d3ee;
  background: linear-gradient(160deg, #0a1730 0%, #0d1f45 100%);
  color: #ffffff;
  padding-top: 80px;
  position: relative;
  overflow: hidden;
}

.footer-main::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--blue), var(--cyan), var(--blue));
}

.footer-main::after {
  content: '';
  position: absolute;
  width: 360px;
  height: 360px;
  border-radius: 50%;
  background: var(--blue);
  filter: blur(120px);
  opacity: 0.18;
  top: -140px;
  right: -80px;
  pointer-events: none;
}

.footer-content { padding-bottom: 50px; position: relative; z-index: 1; }

/* Brand */
.footer-brand { margin-bottom: 26px; }
.footer-logo-wrap {
  display: inline-block;
  background: #ffffff;
  padding: 10px 16px;
  border-radius: 12px;
  margin-bottom: 18px;
}
.footer-logo { max-width: 150px; height: auto; display: block; }

.footer-tagline {
  font-family: 'Sora', sans-serif;
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 12px;
}
.footer-tagline span { color: var(--cyan); }

.footer-description { color: rgba(255, 255, 255, 0.7); line-height: 1.7; font-size: 0.95rem; }

.owner-info {
  padding: 16px 20px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  border-left: 3px solid var(--cyan);
}
.owner-name { font-size: 1.05rem; font-weight: 700; color: #fff; margin-bottom: 2px; }
.owner-title { font-size: 0.9rem; color: rgba(255, 255, 255, 0.65); margin-bottom: 0; }

/* Headings */
.footer-heading {
  font-family: 'Sora', sans-serif;
  font-size: 1.05rem;
  font-weight: 700;
  color: #fff;
  margin-bottom: 22px;
  padding-bottom: 12px;
  position: relative;
}
.footer-heading::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 36px;
  height: 3px;
  border-radius: 2px;
  background: linear-gradient(90deg, var(--blue), var(--cyan));
}

/* Links */
.footer-links { list-style: none; padding: 0; margin: 0; }
.footer-links li { margin-bottom: 12px; }
.footer-links a {
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  font-size: 0.95rem;
  transition: all 0.25s ease;
  display: inline-block;
}
.footer-links a:hover { color: var(--cyan); transform: translateX(6px); }

/* Contact */
.ft-contact-list { list-style: none; padding: 0; margin: 0 0 26px 0; }
.ft-contact-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 16px;
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.95rem;
  word-break: break-word;
}
.ft-contact-icon {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: rgba(34, 211, 238, 0.12);
  color: var(--cyan);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  font-size: 0.9rem;
}
.ft-contact-item a { color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.25s ease; }
.ft-contact-item a:hover { color: var(--cyan); }

/* Social */
.social-heading { font-size: 0.95rem; font-weight: 700; color: #fff; margin-bottom: 14px; }
.social-links { display: flex; gap: 10px; flex-wrap: wrap; }
.social-link {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: var(--cyan);
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.25s ease;
}
.social-link:hover { background: var(--blue); border-color: var(--blue); color: #fff; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4); }

/* Newsletter */
.newsletter-section {
  position: relative;
  z-index: 1;
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.22), rgba(34, 211, 238, 0.1));
  border: 1px solid rgba(255, 255, 255, 0.12);
  padding: 36px 40px;
  border-radius: 18px;
  margin-bottom: 56px;
}
.newsletter-title { font-family: 'Sora', sans-serif; font-size: 1.3rem; font-weight: 700; color: #fff; margin-bottom: 8px; }
.newsletter-description { color: rgba(255, 255, 255, 0.72); margin-bottom: 0; font-size: 0.95rem; }

.input-wrapper {
  display: flex;
  gap: 10px;
  background: rgba(255, 255, 255, 0.08);
  padding: 6px;
  border-radius: 50px;
  border: 1px solid rgba(255, 255, 255, 0.18);
}
.newsletter-input {
  flex: 1;
  min-width: 0;
  padding: 12px 22px;
  background: transparent;
  border: none;
  color: #fff;
  font-size: 0.95rem;
  outline: none;
}
.newsletter-input::placeholder { color: rgba(255, 255, 255, 0.5); }
.newsletter-btn {
  padding: 12px 28px;
  background: linear-gradient(135deg, var(--blue), #3b82f6);
  color: #fff;
  border: none;
  border-radius: 50px;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.95rem;
  white-space: nowrap;
  transition: all 0.25s ease;
}
.newsletter-btn:hover { transform: translateX(3px); box-shadow: 0 8px 22px rgba(37, 99, 235, 0.5); }

/* Bottom */
.footer-bottom {
  position: relative;
  z-index: 1;
  background: rgba(0, 0, 0, 0.25);
  padding: 22px 0;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.copyright-text { color: rgba(255, 255, 255, 0.6); margin-bottom: 0; font-size: 0.9rem; }
.footer-links-bottom { display: flex; align-items: center; justify-content: center; gap: 12px; }
.bottom-link { color: rgba(255, 255, 255, 0.6); text-decoration: none; font-size: 0.9rem; transition: color 0.25s ease; }
.bottom-link:hover { color: var(--cyan); }
.separator { color: rgba(255, 255, 255, 0.25); font-size: 0.9rem; }

/* Responsive */
@media (max-width: 991px) {
  .footer-main { padding-top: 60px; }
  .footer-content { padding-bottom: 36px; }
  .newsletter-section { padding: 28px 22px; margin-bottom: 40px; }
}

@media (max-width: 767px) {
  .footer-tagline { font-size: 1.1rem; }
  .input-wrapper { flex-direction: column; border-radius: 16px; padding: 12px; }
  .newsletter-input { padding: 14px 18px; }
  .newsletter-btn { width: 100%; justify-content: center; padding: 14px 24px; border-radius: 12px; }
  .footer-links-bottom { flex-direction: column; gap: 8px; }
  .separator { display: none; }
}

@media (max-width: 575px) {
  .footer-main { padding-top: 50px; }
  .newsletter-section { padding: 24px 16px; }
}
</style>