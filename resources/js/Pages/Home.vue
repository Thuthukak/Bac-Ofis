<template>
  <Layout :seo="seo">
    <Head>
      <title>{{ seo.title }}</title>
      <meta name="description" :content="seo.description" />
      <meta name="keywords" :content="seo.keywords" />
      <link rel="canonical" :href="seo.canonical_url" />

      <!-- Open Graph -->
      <meta property="og:title" :content="seo.og_title" />
      <meta property="og:description" :content="seo.og_description" />
      <meta property="og:image" :content="seo.og_image" />
      <meta property="og:url" :content="seo.og_url" />
      <meta property="og:type" content="website" />
      <meta property="og:site_name" content="Apex Digital Solutions" />

      <!-- Twitter Card -->
      <meta name="twitter:card" :content="seo.twitter_card" />
      <meta name="twitter:title" :content="seo.og_title" />
      <meta name="twitter:description" :content="seo.og_description" />
      <meta name="twitter:image" :content="seo.og_image" />

      <!-- Additional SEO -->
      <meta name="robots" content="index, follow" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta name="theme-color" content="#0a1730" />
    </Head>

    <div class="apex-home">
      <!-- Hero -->
      <section id="home" class="hero-section">
        <div class="hero-glow hero-glow-1"></div>
        <div class="hero-glow hero-glow-2"></div>

        <div class="container hero-grid">
          <div class="hero-content">
            <p class="hero-eyebrow"><span class="pulse-dot"></span> Digital agency &middot; Benoni, Gauteng</p>
            <h1 class="hero-title">
              Smart Solutions.<br />
              <span class="hero-title-accent">Better Business.</span>
            </h1>
            <p class="hero-description">
              We build websites, brands, marketing and IT systems that help small and
              medium-sized businesses look sharper, work smarter and grow faster.
            </p>
            <div class="hero-buttons">
              <button class="btn-primary" @click="scrollTo('contact')">
                Get a Free Quote
                <font-awesome-icon :icon="['fas', 'paper-plane']" />
              </button>
              <button class="btn-ghost" @click="scrollTo('services')">Explore Services</button>
            </div>
            <div class="hero-trust">
              <span><font-awesome-icon :icon="['fas', 'star']" /> 4.8/5 client rating</span>
              <span><font-awesome-icon :icon="['fas', 'user-check']" /> 48+ happy clients</span>
            </div>
          </div>

          <!-- Dashboard mock visual -->
          <div class="hero-visual" aria-hidden="true">
            <div class="mock-window">
              <div class="mock-bar"><i></i><i></i><i></i><span>apexdigitalsolutions.co.za</span></div>
              <div class="mock-body">
                <div class="mock-stats">
                  <div><small>Website visits</small><strong>12.4k</strong></div>
                  <div><small>Leads</small><strong>+248</strong></div>
                  <div><small>Conversion</small><strong>6.2%</strong></div>
                </div>
                <div class="mock-chart">
                  <span v-for="(h, i) in bars" :key="i" :style="{ height: h + '%' }"></span>
                </div>
              </div>
            </div>
            <div class="float-chip chip-1"><font-awesome-icon :icon="['fas', 'chart-line']" /> Traffic +24%</div>
            <div class="float-chip chip-2"><font-awesome-icon :icon="['fas', 'shield-halved']" /> Secure &amp; backed up</div>
          </div>
        </div>
      </section>

      <!-- Stats strip -->
      <section class="stats-strip">
        <div class="container stats-grid">
          <div v-for="s in stats" :key="s.label" class="stat">
            <strong>{{ s.value }}</strong>
            <span>{{ s.label }}</span>
          </div>
        </div>
      </section>

      <!-- About -->
      <section class="about-section" id="about">
        <div class="container about-grid">
          <div class="about-image">
            <div class="image-wrapper">
              <img :src="ownerImage" alt="Muziwake Cele - Founder of Apex Digital Solutions" class="owner-img" />
              <div class="image-decoration"></div>
              <div class="founder-caption">
                <h4>Muziwake Cele</h4>
                <p>Founder &amp; CEO</p>
              </div>
            </div>
          </div>
          <div class="about-content">
            <div class="section-label">About Us</div>
            <h2 class="section-title">A Digital Partner That Grows With Your Business</h2>
            <p class="about-text">
              Apex Digital Solutions is a Benoni-based digital agency offering website development,
              graphic design, digital marketing and IT support under one roof, so you don't have to
              juggle multiple suppliers to get online and stay there.
            </p>
            <p class="about-text">
              Led by <strong>Muziwake Cele</strong>, we combine creative design with practical technology
              to deliver solutions that are affordable, reliable and built around your goals.
            </p>
            <div class="about-values">
              <div class="value-item">
                <div class="value-icon"><font-awesome-icon :icon="['fas', 'rocket']" /></div>
                <div><h4>Our Mission</h4><p>Helping small and medium-sized businesses grow through smart digital solutions.</p></div>
              </div>
              <div class="value-item">
                <div class="value-icon"><font-awesome-icon :icon="['fas', 'chart-line']" /></div>
                <div><h4>Our Vision</h4><p>To be the most trusted digital partner for growing businesses in South Africa.</p></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Services -->
      <section class="services-section" id="services">
        <div class="container">
          <div class="section-header">
            <div class="section-label">What We Offer</div>
            <h2 class="section-title">Services Built for Your Business</h2>
            <p class="section-description">From your first website to ongoing IT support, everything you need in one place.</p>
          </div>

          <div class="service-tabs">
            <button
              v-for="c in categories"
              :key="c.key"
              class="tab"
              :class="{ active: activeCategory === c.key }"
              @click="activeCategory = c.key"
            >{{ c.label }}</button>
          </div>

          <div class="services-grid">
            <div v-for="s in filteredServices" :key="s.title" class="service-card">
              <div class="service-icon"><font-awesome-icon :icon="['fas', s.icon]" /></div>
              <h3>{{ s.title }}</h3>
              <p class="service-description">{{ s.description }}</p>
              <a href="#contact" class="service-link" @click.prevent="chooseService(s.title)">
                Request a quote <font-awesome-icon :icon="['fas', 'paper-plane']" />
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Why Choose Us -->
      <section class="why-section" id="why">
        <div class="container why-grid">
          <div class="why-content">
            <div class="section-label">Why Choose Apex</div>
            <h2 class="section-title">Practical Tech, Real Results</h2>
            <p class="why-description">
              We focus on what moves the needle for your business, with clear pricing, honest advice
              and quick turnarounds.
            </p>
            <div class="why-features">
              <div v-for="f in features" :key="f.title" class="feature-item">
                <div class="feature-icon"><font-awesome-icon :icon="['fas', f.icon]" /></div>
                <div><h4>{{ f.title }}</h4><p>{{ f.text }}</p></div>
              </div>
            </div>
          </div>
          <div class="why-visual">
            <div class="values-card">
              <h3 class="values-card-title">Our Core Values</h3>
              <div v-for="(v, i) in values" :key="v" class="value-stat">
                <div class="value-stat-num">0{{ i + 1 }}</div>
                <div class="value-stat-label">{{ v }}</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Process -->
      <section class="process-section">
        <div class="container">
          <div class="section-header">
            <div class="section-label">How It Works</div>
            <h2 class="section-title">From Idea to Launch in 4 Steps</h2>
          </div>
          <div class="process-grid">
            <div v-for="(p, i) in steps" :key="p.title" class="process-step">
              <div class="process-num">{{ i + 1 }}</div>
              <h4>{{ p.title }}</h4>
              <p>{{ p.text }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Reviews -->
      <section>
        <ReviewsSection :reviews="reviews" />
      </section>

      <!-- CTA -->
      <section class="cta-section">
        <div class="container">
          <div class="cta-content">
            <h2>Ready to Grow Your Business Online?</h2>
            <p>Tell us what you need and we'll send you a tailored quotation, no strings attached.</p>
            <div class="cta-buttons">
              <button class="btn-white" @click="scrollTo('contact')">
                Get a Free Quote <font-awesome-icon :icon="['fas', 'paper-plane']" />
              </button>
              <a class="btn-outline-light" href="tel:+27115550182">
                <font-awesome-icon :icon="['fas', 'phone']" /> 011 555 0182
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact -->
      <section class="contact-section" id="contact">
        <div class="container">
          <div class="section-header">
            <div class="section-label">Get In Touch</div>
            <h2 class="section-title">Let's Build Something Great</h2>
            <p class="section-description">Send us a message and we'll get back to you with next steps.</p>
          </div>
          <div class="contact-grid">
            <div class="contact-info">
              <h3>Contact Information</h3>
              <div class="contact-info-item">
                <div class="contact-icon"><font-awesome-icon :icon="['fas', 'phone']" /></div>
                <div><h4>Phone</h4><a href="tel:+27115550182">011 555 0182</a></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-icon"><font-awesome-icon :icon="['fas', 'envelope']" /></div>
                <div><h4>Email</h4><a href="mailto:info@apexdigitalsolutions.co.za">info@apexdigitalsolutions.co.za</a></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-icon"><font-awesome-icon :icon="['fas', 'location-dot']" /></div>
                <div><h4>Location</h4><p>Benoni, Gauteng, South Africa</p></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-icon"><font-awesome-icon :icon="['fas', 'clock']" /></div>
                <div><h4>Business Hours</h4><p>Monday to Friday, 08:00 - 17:00</p></div>
              </div>
            </div>

            <div class="contact-form-wrapper">
              <form @submit.prevent="submitForm" class="contact-form">
                <div class="form-row">
                  <div class="form-group">
                    <label>Your Name *</label>
                    <input v-model="form.name" type="text" placeholder="Full name" required />
                  </div>
                  <div class="form-group">
                    <label>Phone Number *</label>
                    <input v-model="form.phone" type="tel" placeholder="Contact number" required />
                  </div>
                </div>
                <div class="form-group">
                  <label>Email Address</label>
                  <input v-model="form.email" type="email" placeholder="you@company.co.za" />
                </div>
                <div class="form-group">
                  <label>Service Interested In *</label>
                  <select v-model="form.service" required :disabled="servicesLoading">
                    <option value="">{{ servicesLoading ? 'Loading services…' : 'Select a service' }}</option>
                    <option v-for="opt in serviceOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    <option value="consultation">General Enquiry</option>
                  </select>
                  <p v-if="servicesError" class="field-hint field-hint-error">
                    Couldn't load services.
                    <button type="button" class="field-hint-retry" @click="fetchServices">Retry</button>
                  </p>
                </div>
                <div class="form-group">
                  <label>Your Message *</label>
                  <textarea v-model="form.message" placeholder="Tell us about your project..." rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                  <span>Send Message</span>
                  <font-awesome-icon :icon="['fas', 'paper-plane']" />
                </button>
              </form>
            </div>
          </div>
        </div>
      </section>
    </div>
  </Layout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import Layout from "../Layouts/HomeLayout.vue";
import ReviewsSection from "../components/Home/ReviewsSection.vue";
import { ref, computed, onMounted } from "vue";
import axios from "axios";

const props = defineProps({
  seo: Object,
  structuredData: String,
  ownerImage: String,
  services: { type: Array, default: () => [] },
  reviews: { type: Array, default: () => [] },
});

/* ---------- Static content ---------- */
const bars = [38, 52, 44, 66, 58, 78, 70, 92];

const stats = [
  { value: '48+', label: 'Happy clients' },
  { value: '20', label: 'Digital & IT services' },
  { value: '4.8/5', label: 'Average rating' },
  { value: '100%', label: 'South African' },
];

const features = [
  { icon: 'rocket', title: 'Built for Small Business', text: 'Packages sized and priced for growing businesses, not corporate budgets.' },
  { icon: 'layer-group', title: 'Everything Under One Roof', text: 'Web, design, marketing and IT support from one accountable team.' },
  { icon: 'shield-halved', title: 'Reliable & Secure', text: 'Backups, monitoring and maintenance keep your business online.' },
  { icon: 'headset', title: 'Local, Responsive Support', text: 'Based in Benoni, with real people who pick up the phone.' },
];

const values = ['Innovation', 'Integrity', 'Quality', 'Reliability', 'Customer Focus'];

const steps = [
  { title: 'Discover', text: 'We learn about your business, goals and budget.' },
  { title: 'Design', text: 'We create concepts and a clear plan for approval.' },
  { title: 'Deliver', text: 'We build, test and launch your solution on time.' },
  { title: 'Support', text: 'We maintain, optimise and grow it with you.' },
];

/* ---------- Services tabs ---------- */
const categories = [
  { key: 'all', label: 'All Services' },
  { key: 'web', label: 'Websites' },
  { key: 'design', label: 'Graphic Design' },
  { key: 'marketing', label: 'Digital Marketing' },
  { key: 'it', label: 'IT & Support' },
];

const categoryMap = {
  'Basic Website Design': 'web', 'E-commerce Website': 'web', 'Corporate Website': 'web',
  'Landing Page Design': 'web', 'Website Maintenance': 'web',
  'Logo Design': 'design', 'Corporate Branding': 'design', 'Social Media Graphics': 'design',
  'Flyer Design': 'design', 'Company Profile Design': 'design',
  'Social Media Management': 'marketing', 'Google Ads Management': 'marketing',
  'SEO Optimisation': 'marketing', 'Email Marketing Campaign': 'marketing', 'Product Photography': 'marketing',
  'Computer Repair & Support': 'it', 'Network Installation': 'it',
  'Business Email Setup': 'it', 'Cloud Backup Setup': 'it', 'IT Consultation': 'it',
};

const activeCategory = ref('all');
const filteredServices = computed(() =>
  activeCategory.value === 'all'
    ? props.services
    : props.services.filter(s => categoryMap[s.title] === activeCategory.value)
);

/* ---------- Contact form ---------- */
const form = ref({ name: '', email: '', phone: '', service: '', message: '' });

// Dropdown options come from the API, falling back to the services prop
const apiServices = ref([]);
const servicesLoading = ref(false);
const servicesError = ref(false);

const serviceOptions = computed(() =>
  apiServices.value.length
    ? apiServices.value.map(s => ({ value: s.name, label: s.name }))
    : props.services.map(s => ({ value: s.title, label: s.title }))
);

const fetchServices = async () => {
  servicesLoading.value = true;
  servicesError.value = false;
  try {
    const response = await axios.get('/api/services', { params: { status: 'active' } });
    const data = response.data;
    apiServices.value = Array.isArray(data) ? data : (data.data || []);
  } catch (error) {
    console.error('Error fetching services:', error);
    apiServices.value = [];
    servicesError.value = true;
  } finally {
    servicesLoading.value = false;
  }
};

onMounted(() => {
  if (props.structuredData) {
    const script = document.createElement('script');
    script.type = 'application/ld+json';
    script.textContent = props.structuredData;
    document.head.appendChild(script);
  }
  fetchServices();
});

const scrollTo = (id) => {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
};

// "Request a quote" on a service card: preselect it and jump to the form
const chooseService = (title) => {
  form.value.service = title;
  scrollTo('contact');
};

const submitForm = async () => {
  try {
    await axios.post('/api/contacts', form.value);
    form.value = { name: '', phone: '', email: '', service: '', message: '' };
    alert('Thank you for reaching out. We will contact you soon.');
  } catch (error) {
    console.error('Form submission error:', error);
    alert('There was an error sending your message. Please try again.');
  }
};
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
</style>

<style scoped>
.apex-home {
  --navy: #0a1730;
  --navy-2: #10224a;
  --blue: #2563eb;
  --blue-dark: #1d4ed8;
  --cyan: #22d3ee;
  --bg: #f4f7fc;
  --white: #ffffff;
  --ink: #0f1b33;
  --muted: #5b6b86;
  --line: #e3e9f4;
  font-family: 'Plus Jakarta Sans', sans-serif;
  color: var(--ink);
}

.apex-home h1, .apex-home h2, .apex-home h3, .apex-home h4 {
  font-family: 'Sora', sans-serif;
  line-height: 1.2;
}

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

/* ---------- Hero ---------- */
.hero-section {
  position: relative;
  overflow: hidden;
  background: linear-gradient(150deg, var(--navy) 0%, var(--navy-2) 60%, #0b2a5e 100%);
  color: var(--white);
  padding: 110px 0 100px;
}
.hero-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse at 70% 40%, #000 20%, transparent 75%);
}
.hero-glow { position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.45; }
.hero-glow-1 { width: 380px; height: 380px; background: var(--blue); top: -120px; right: 8%; }
.hero-glow-2 { width: 300px; height: 300px; background: var(--cyan); bottom: -140px; left: 5%; opacity: 0.25; }

.hero-grid {
  position: relative;
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 60px;
  align-items: center;
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 8px 16px;
  border: 1px solid rgba(255,255,255,0.18);
  background: rgba(255,255,255,0.06);
  border-radius: 50px;
  font-size: 0.85rem;
  font-weight: 600;
  color: #cfe3ff;
  margin-bottom: 24px;
}
.pulse-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--cyan); box-shadow: 0 0 0 0 rgba(34,211,238,0.7); animation: pulse 2s infinite; }
@keyframes pulse { 70% { box-shadow: 0 0 0 10px rgba(34,211,238,0); } 100% { box-shadow: 0 0 0 0 rgba(34,211,238,0); } }

.hero-title { font-size: 3.6rem; font-weight: 800; margin-bottom: 22px; letter-spacing: -1px; }
.hero-title-accent { background: linear-gradient(90deg, #60a5fa, var(--cyan)); -webkit-background-clip: text; background-clip: text; color: transparent; }
.hero-description { font-size: 1.12rem; line-height: 1.8; color: #b8c7e3; max-width: 560px; margin-bottom: 34px; }

.hero-buttons { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 36px; }

.btn-primary, .btn-ghost {
  padding: 15px 30px;
  border-radius: 12px;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  border: 1.5px solid transparent;
}
.btn-primary { background: linear-gradient(135deg, var(--blue), #3b82f6); color: #fff; box-shadow: 0 12px 28px rgba(37,99,235,0.45); }
.btn-primary:hover { transform: translateY(-3px); box-shadow: 0 16px 36px rgba(37,99,235,0.55); }
.btn-ghost { background: transparent; color: #fff; border-color: rgba(255,255,255,0.3); }
.btn-ghost:hover { background: rgba(255,255,255,0.1); border-color: var(--cyan); transform: translateY(-3px); }

.hero-trust { display: flex; gap: 28px; flex-wrap: wrap; color: #b8c7e3; font-size: 0.9rem; font-weight: 600; }
.hero-trust svg { color: var(--cyan); margin-right: 6px; }

/* Hero visual */
.hero-visual { position: relative; }
.mock-window {
  background: #0d1b3a;
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 18px;
  box-shadow: 0 30px 70px rgba(0,0,0,0.45);
  overflow: hidden;
  transform: perspective(1200px) rotateY(-8deg) rotateX(3deg);
}
.mock-bar { display: flex; align-items: center; gap: 7px; padding: 14px 16px; background: rgba(255,255,255,0.05); }
.mock-bar i { width: 10px; height: 10px; border-radius: 50%; background: #3b4a6b; }
.mock-bar i:first-child { background: #ff5f57; }
.mock-bar i:nth-child(2) { background: #febc2e; }
.mock-bar i:nth-child(3) { background: #28c840; }
.mock-bar span { margin-left: 12px; font-size: 0.75rem; color: #8aa0c8; background: rgba(255,255,255,0.06); padding: 4px 12px; border-radius: 50px; }
.mock-body { padding: 22px; }
.mock-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 22px; }
.mock-stats div { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 14px; }
.mock-stats small { display: block; font-size: 0.7rem; color: #8aa0c8; margin-bottom: 6px; }
.mock-stats strong { font-family: 'Sora', sans-serif; font-size: 1.3rem; color: #fff; }
.mock-chart { display: flex; align-items: flex-end; gap: 10px; height: 150px; }
.mock-chart span { flex: 1; border-radius: 6px 6px 0 0; background: linear-gradient(180deg, var(--cyan), var(--blue)); opacity: 0.9; }

.float-chip {
  position: absolute;
  background: #fff;
  color: var(--ink);
  padding: 10px 16px;
  border-radius: 12px;
  font-size: 0.82rem;
  font-weight: 700;
  box-shadow: 0 14px 30px rgba(0,0,0,0.3);
  display: flex;
  align-items: center;
  gap: 8px;
  animation: floaty 4s ease-in-out infinite;
}
.float-chip svg { color: var(--blue); }
.chip-1 { top: -18px; right: -10px; }
.chip-2 { bottom: -18px; left: -14px; animation-delay: 1.5s; }
@keyframes floaty { 50% { transform: translateY(-8px); } }

/* ---------- Stats strip ---------- */
.stats-strip { background: var(--white); border-bottom: 1px solid var(--line); }
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); }
.stat { padding: 34px 10px; text-align: center; border-right: 1px solid var(--line); }
.stat:last-child { border-right: none; }
.stat strong { display: block; font-family: 'Sora', sans-serif; font-size: 2rem; color: var(--blue); margin-bottom: 4px; }
.stat span { font-size: 0.9rem; color: var(--muted); font-weight: 600; }

/* ---------- Common ---------- */
.section-label {
  display: inline-block;
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--blue);
  background: rgba(37,99,235,0.08);
  padding: 6px 14px;
  border-radius: 50px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  margin-bottom: 16px;
}
.section-title { font-size: 2.4rem; font-weight: 700; color: var(--navy); margin-bottom: 18px; letter-spacing: -0.5px; }
.section-header { text-align: center; margin-bottom: 44px; }
.section-description { font-size: 1.1rem; color: var(--muted); max-width: 600px; margin: 0 auto; }

/* ---------- About ---------- */
.about-section { padding: 100px 0; background: var(--white); }
.about-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: center; }
.image-wrapper { position: relative; z-index: 1; }
.owner-img { width: 100%; height: auto; border-radius: 20px; box-shadow: 0 24px 60px rgba(10,23,48,0.2); }
.image-decoration {
  position: absolute; top: -18px; right: -18px; width: 70%; height: 70%;
  border: 2px solid var(--cyan); border-radius: 20px; z-index: -1; opacity: 0.6;
}
.founder-caption { margin-top: 22px; text-align: center; }
.founder-caption h4 { font-size: 1.15rem; color: var(--navy); margin-bottom: 4px; }
.founder-caption p { color: var(--muted); font-size: 0.95rem; }
.about-text { font-size: 1.05rem; line-height: 1.8; color: var(--muted); margin-bottom: 18px; }
.about-text strong { color: var(--navy); }
.about-values { margin-top: 32px; display: flex; flex-direction: column; gap: 18px; }
.value-item { display: flex; gap: 18px; padding: 20px; background: var(--bg); border-radius: 16px; border: 1px solid var(--line); }
.value-icon {
  width: 46px; height: 46px; flex-shrink: 0; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, var(--blue), var(--cyan)); color: #fff;
}
.value-item h4 { color: var(--navy); margin-bottom: 4px; }
.value-item p { color: var(--muted); font-size: 0.95rem; line-height: 1.6; }

/* ---------- Services ---------- */
.services-section { padding: 100px 0; background: var(--bg); }
.service-tabs { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-bottom: 44px; }
.tab {
  padding: 10px 22px; border-radius: 50px; border: 1.5px solid var(--line);
  background: var(--white); color: var(--muted); font-weight: 700; font-size: 0.9rem;
  cursor: pointer; transition: all 0.25s ease; font-family: inherit;
}
.tab:hover { border-color: var(--blue); color: var(--blue); }
.tab.active { background: var(--navy); color: #fff; border-color: var(--navy); }

.services-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 24px; }
.service-card {
  background: var(--white); padding: 30px 26px; border-radius: 18px;
  border: 1px solid var(--line); transition: all 0.3s ease;
  display: flex; flex-direction: column; position: relative; overflow: hidden;
}
.service-card::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
  background: linear-gradient(90deg, var(--blue), var(--cyan)); transform: scaleX(0);
  transform-origin: left; transition: transform 0.35s ease;
}
.service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 44px rgba(37,99,235,0.14); border-color: transparent; }
.service-card:hover::before { transform: scaleX(1); }
.service-icon {
  width: 52px; height: 52px; border-radius: 14px; margin-bottom: 20px;
  display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
  color: var(--blue); background: rgba(37,99,235,0.1); transition: all 0.3s ease;
}
.service-card:hover .service-icon { background: linear-gradient(135deg, var(--blue), var(--cyan)); color: #fff; }
.service-card h3 { font-size: 1.12rem; color: var(--navy); margin-bottom: 10px; }
.service-description { color: var(--muted); line-height: 1.65; font-size: 0.94rem; flex: 1; margin-bottom: 18px; }
.service-link { color: var(--blue); font-weight: 700; font-size: 0.88rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
.service-link:hover { gap: 12px; color: var(--blue-dark); }

/* ---------- Why ---------- */
.why-section { padding: 100px 0; background: var(--white); }
.why-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 80px; align-items: center; }
.why-description { font-size: 1.05rem; line-height: 1.8; color: var(--muted); margin-bottom: 36px; }
.why-features { display: flex; flex-direction: column; gap: 26px; }
.feature-item { display: flex; gap: 18px; align-items: flex-start; }
.feature-icon {
  width: 54px; height: 54px; flex-shrink: 0; border-radius: 14px;
  display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
  background: var(--navy); color: var(--cyan);
}
.feature-item h4 { font-size: 1.1rem; color: var(--navy); margin-bottom: 6px; }
.feature-item p { color: var(--muted); line-height: 1.6; font-size: 0.95rem; }

.values-card {
  background: linear-gradient(145deg, var(--navy) 0%, var(--navy-2) 100%);
  padding: 44px 36px; border-radius: 22px; box-shadow: 0 24px 60px rgba(10,23,48,0.3);
  position: relative; overflow: hidden;
}
.values-card::after { content: ''; position: absolute; width: 220px; height: 220px; border-radius: 50%; background: var(--blue); filter: blur(80px); opacity: 0.35; top: -80px; right: -60px; }
.values-card-title { position: relative; color: #fff; font-size: 1.3rem; margin-bottom: 20px; }
.value-stat { position: relative; display: flex; align-items: center; gap: 18px; padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,0.1); }
.value-stat:last-child { border-bottom: none; }
.value-stat-num { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 0.95rem; color: var(--cyan); width: 36px; }
.value-stat-label { font-size: 1.08rem; color: #fff; font-weight: 600; }

/* ---------- Process ---------- */
.process-section { padding: 100px 0; background: var(--bg); }
.process-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; }
.process-step { background: var(--white); border: 1px solid var(--line); border-radius: 18px; padding: 32px 26px; text-align: center; }
.process-num {
  width: 52px; height: 52px; margin: 0 auto 18px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.2rem; color: #fff;
  background: linear-gradient(135deg, var(--blue), var(--cyan)); box-shadow: 0 10px 22px rgba(37,99,235,0.3);
}
.process-step h4 { color: var(--navy); margin-bottom: 8px; }
.process-step p { color: var(--muted); font-size: 0.94rem; line-height: 1.6; }

/* ---------- CTA ---------- */
.cta-section {
  padding: 90px 0; text-align: center; color: #fff;
  background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue) 50%, #0ea5e9 100%);
  position: relative; overflow: hidden;
}
.cta-section::before {
  content: ''; position: absolute; inset: 0; opacity: 0.12;
  background-image: radial-gradient(#fff 1.5px, transparent 1.5px); background-size: 26px 26px;
}
.cta-content { position: relative; }
.cta-content h2 { font-size: 2.5rem; font-weight: 700; margin-bottom: 16px; }
.cta-content p { font-size: 1.15rem; opacity: 0.92; max-width: 600px; margin: 0 auto 34px; }
.cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
.btn-white, .btn-outline-light {
  padding: 16px 32px; border-radius: 12px; font-weight: 700; font-size: 1rem;
  display: inline-flex; align-items: center; gap: 10px; cursor: pointer;
  text-decoration: none; transition: all 0.3s ease; font-family: inherit;
}
.btn-white { background: #fff; color: var(--blue-dark); border: none; }
.btn-white:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(0,0,0,0.25); }
.btn-outline-light { color: #fff; border: 1.5px solid rgba(255,255,255,0.6); background: transparent; }
.btn-outline-light:hover { background: rgba(255,255,255,0.15); transform: translateY(-3px); }

/* ---------- Contact ---------- */
.contact-section { padding: 100px 0; background: var(--bg); }
.contact-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 56px; }
.contact-info h3 { font-size: 1.6rem; color: var(--navy); margin-bottom: 32px; }
.contact-info-item { display: flex; gap: 18px; margin-bottom: 26px; align-items: flex-start; }
.contact-icon {
  width: 48px; height: 48px; flex-shrink: 0; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  background: var(--navy); color: var(--cyan);
}
.contact-info-item h4 { font-size: 1.02rem; color: var(--navy); margin-bottom: 4px; }
.contact-info-item p, .contact-info-item a { color: var(--muted); text-decoration: none; line-height: 1.6; }
.contact-info-item a:hover { color: var(--blue); }

.contact-form-wrapper { background: var(--white); padding: 44px; border-radius: 22px; border: 1px solid var(--line); box-shadow: 0 16px 44px rgba(10,23,48,0.07); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.form-group { margin-bottom: 22px; }
.contact-form label { display: block; font-weight: 700; color: var(--navy); margin-bottom: 8px; font-size: 0.9rem; }
.contact-form input, .contact-form select, .contact-form textarea {
  width: 100%; padding: 13px 16px; border: 1.5px solid var(--line); border-radius: 12px;
  font-size: 0.98rem; font-family: inherit; background: #fbfcff; color: var(--ink); transition: all 0.25s ease;
}
.contact-form input:focus, .contact-form select:focus, .contact-form textarea:focus {
  outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,0.12);
}
.contact-form select:disabled { opacity: 0.6; cursor: not-allowed; }
.contact-form textarea { resize: vertical; min-height: 140px; }
.field-hint { font-size: 0.85rem; color: var(--muted); margin-top: 8px; }
.field-hint-error { color: #c0392b; }
.field-hint-retry { background: none; border: none; padding: 0; margin-left: 4px; color: var(--blue); font-weight: 700; text-decoration: underline; cursor: pointer; }

.btn-submit {
  width: 100%; padding: 16px; border: none; border-radius: 12px; cursor: pointer;
  background: linear-gradient(135deg, var(--blue), var(--blue-dark)); color: #fff;
  font-size: 1.02rem; font-weight: 700; font-family: inherit;
  display: flex; align-items: center; justify-content: center; gap: 12px; transition: all 0.3s ease;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(37,99,235,0.35); }

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
  .hero-grid, .about-grid, .why-grid { grid-template-columns: 1fr; gap: 56px; }
  .hero-title { font-size: 3rem; }
  .mock-window { transform: none; }
  .process-grid { grid-template-columns: repeat(2, 1fr); }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .stat:nth-child(2) { border-right: none; }
  .stat:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
}

@media (max-width: 768px) {
  .hero-section { padding: 80px 0 70px; }
  .hero-title { font-size: 2.4rem; }
  .section-title { font-size: 1.9rem; }
  .cta-content h2 { font-size: 1.9rem; }
  .contact-grid { grid-template-columns: 1fr; gap: 40px; }
  .contact-form-wrapper { padding: 28px 22px; }
  .form-row { grid-template-columns: 1fr; gap: 0; }
  .chip-1 { right: 0; }
  .chip-2 { left: 0; }
}

@media (max-width: 480px) {
  .hero-title { font-size: 2rem; }
  .hero-buttons { flex-direction: column; }
  .btn-primary, .btn-ghost { width: 100%; justify-content: center; }
  .process-grid { grid-template-columns: 1fr; }
  .mock-stats strong { font-size: 1.05rem; }
}
</style>
