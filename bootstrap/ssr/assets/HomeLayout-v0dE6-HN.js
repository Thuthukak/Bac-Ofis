import { resolveComponent, mergeProps, useSSRContext, ref } from "vue";
import { ssrRenderAttrs, ssrRenderComponent, ssrRenderClass, ssrRenderAttr, ssrInterpolate, ssrRenderSlot } from "vue/server-renderer";
import { _ as _export_sfc } from "./_plugin-vue_export-helper-1tPrXgE0.js";
const _sfc_main$2 = {
  name: "Navbar",
  props: {
    seo: Object
  },
  data() {
    return {
      isMobileMenuOpen: false,
      isScrolled: false
    };
  },
  methods: {
    toggleMobileMenu() {
      this.isMobileMenuOpen = !this.isMobileMenuOpen;
      if (this.isMobileMenuOpen) {
        document.body.style.overflow = "hidden";
      } else {
        document.body.style.overflow = "";
      }
    },
    closeMobileMenu() {
      this.isMobileMenuOpen = false;
      document.body.style.overflow = "";
    },
    handleMobileClick(section) {
      this.closeMobileMenu();
      setTimeout(() => {
        this.scrollTo(section);
      }, 300);
    },
    scrollTo(section) {
      const element = document.getElementById(section);
      if (element) {
        const offset = 80;
        const elementPosition = element.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - offset;
        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth"
        });
      }
    },
    handleScroll() {
      this.isScrolled = window.scrollY > 50;
    }
  },
  mounted() {
    window.addEventListener("scroll", this.handleScroll);
  },
  beforeUnmount() {
    window.removeEventListener("scroll", this.handleScroll);
    document.body.style.overflow = "";
  }
};
function _sfc_ssrRender$1(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
  const _component_font_awesome_icon = resolveComponent("font-awesome-icon");
  _push(`<nav${ssrRenderAttrs(mergeProps({
    class: ["navbar", { "navbar-scrolled": $data.isScrolled }]
  }, _attrs))} data-v-4b4d9fe7><div class="container mx-auto px-4" data-v-4b4d9fe7><div class="hidden lg:flex justify-content-between align-items-center gap-10" data-v-4b4d9fe7><a href="/" class="navbar-brand" data-v-4b4d9fe7><img src="/assets/images/logo/apex-logo.png" alt="Neema Tradings Logo" class="navbar-logo" data-v-4b4d9fe7></a><div class="nav-links" data-v-4b4d9fe7><a href="#home" class="nav-item" data-v-4b4d9fe7><span data-v-4b4d9fe7>Home</span></a><a href="#about" class="nav-item" data-v-4b4d9fe7><span data-v-4b4d9fe7>About</span></a><a href="#services" class="nav-item" data-v-4b4d9fe7><span data-v-4b4d9fe7>Services</span></a><a href="#why" class="nav-item" data-v-4b4d9fe7><span data-v-4b4d9fe7>Why Choose Us</span></a><a href="#contact" class="nav-item nav-item-cta" data-v-4b4d9fe7>`);
  _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "envelope"] }, null, _parent));
  _push(`<span data-v-4b4d9fe7>Contact Us</span></a></div></div><div class="lg:hidden flex justify-between items-center py-3 w-full" data-v-4b4d9fe7><a href="/" class="navbar-brand-mobile" data-v-4b4d9fe7><img src="/assets/images/logo/apex-logo.png" alt="Neema Tradings Logo" class="navbar-logo-mobile" data-v-4b4d9fe7></a><button class="mobile-menu-button ml-auto" aria-label="Toggle menu" data-v-4b4d9fe7><span class="${ssrRenderClass([{ "active": $data.isMobileMenuOpen }, "hamburger-line"])}" data-v-4b4d9fe7></span><span class="${ssrRenderClass([{ "active": $data.isMobileMenuOpen }, "hamburger-line"])}" data-v-4b4d9fe7></span><span class="${ssrRenderClass([{ "active": $data.isMobileMenuOpen }, "hamburger-line"])}" data-v-4b4d9fe7></span></button></div>`);
  if ($data.isMobileMenuOpen) {
    _push(`<div class="mobile-menu-overlay" data-v-4b4d9fe7><div class="mobile-menu" data-v-4b4d9fe7><div class="mobile-menu-header" data-v-4b4d9fe7><div class="mobile-brand" data-v-4b4d9fe7><img src="/assets/images/logo/apex-logo.png" alt="Neema Tradings Logo" class="mobile-menu-logo" data-v-4b4d9fe7></div><button class="mobile-close-button" data-v-4b4d9fe7></button></div><div class="mobile-menu-content" data-v-4b4d9fe7><a href="#home" class="mobile-nav-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, {
      icon: ["fas", "home"],
      class: "mobile-nav-icon"
    }, null, _parent));
    _push(`<span data-v-4b4d9fe7>Home</span></a><a href="#about" class="mobile-nav-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, {
      icon: ["fas", "user-tie"],
      class: "mobile-nav-icon"
    }, null, _parent));
    _push(`<span data-v-4b4d9fe7>About Us</span></a><a href="#services" class="mobile-nav-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, {
      icon: ["fas", "briefcase"],
      class: "mobile-nav-icon"
    }, null, _parent));
    _push(`<span data-v-4b4d9fe7>Our Services</span></a><a href="#why" class="mobile-nav-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, {
      icon: ["fas", "star"],
      class: "mobile-nav-icon"
    }, null, _parent));
    _push(`<span data-v-4b4d9fe7>Why Choose Us</span></a><a href="#contact" class="mobile-nav-item mobile-nav-item-highlight" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, {
      icon: ["fas", "envelope"],
      class: "mobile-nav-icon"
    }, null, _parent));
    _push(`<span data-v-4b4d9fe7>Contact Us</span></a></div><div class="mobile-menu-footer" data-v-4b4d9fe7><div class="mobile-contact-info" data-v-4b4d9fe7><div class="mobile-contact-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "envelope"] }, null, _parent));
    _push(`<a href="mailto:enquiries@neematradings.co.za" data-v-4b4d9fe7>enquiries@neematradings.co.za</a></div><div class="mobile-contact-item" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "phone"] }, null, _parent));
    _push(`<a href="tel:+27794997916" data-v-4b4d9fe7>+27 79 499 7916</a></div></div><div class="mobile-social" data-v-4b4d9fe7><a href="https://web.facebook.com" class="mobile-social-link" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "facebook-f"] }, null, _parent));
    _push(`</a><a href="https://www.instagram.com" class="mobile-social-link" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "instagram"] }, null, _parent));
    _push(`</a><a href="https://www.linkedin.com" class="mobile-social-link" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "linkedin-in"] }, null, _parent));
    _push(`</a><a href="https://wa.me/27794997916" class="mobile-social-link" data-v-4b4d9fe7>`);
    _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "whatsapp"] }, null, _parent));
    _push(`</a></div></div></div></div>`);
  } else {
    _push(`<!---->`);
  }
  _push(`</div></nav>`);
}
const _sfc_setup$2 = _sfc_main$2.setup;
_sfc_main$2.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Home/Navbar.vue");
  return _sfc_setup$2 ? _sfc_setup$2(props, ctx) : void 0;
};
const Navbar = /* @__PURE__ */ _export_sfc(_sfc_main$2, [["ssrRender", _sfc_ssrRender$1], ["__scopeId", "data-v-4b4d9fe7"]]);
const _sfc_main$1 = {
  __name: "Footer",
  __ssrInlineRender: true,
  props: {
    seo: Object
  },
  setup(__props) {
    const form = ref({
      email: ""
    });
    const currentYear = ref((/* @__PURE__ */ new Date()).getFullYear());
    return (_ctx, _push, _parent, _attrs) => {
      const _component_font_awesome_icon = resolveComponent("font-awesome-icon");
      _push(`<footer${ssrRenderAttrs(mergeProps({ class: "footer-main" }, _attrs))}><div class="container px-4"><div class="row footer-content"><div class="col-lg-4 col-md-6 mb-4 mb-lg-0"><div class="footer-brand"><img src="/assets/images/logo/apex-logo.png" alt="Neema Tradings Logo" class="footer-logo mb-3"><h5 class="footer-tagline">Your Trusted Supply Solution</h5><p class="footer-description"> Empowering businesses through comprehensive compliance solutions, tender training, and professional business support services. </p></div><div class="owner-info"><h6 class="owner-name">Nomthandazo Nkosi</h6><p class="owner-title">Founder &amp; Business Consultant</p></div></div><div class="col-lg-2 col-md-6 mb-4 mb-lg-0"><h5 class="footer-heading">Quick Links</h5><ul class="footer-links"><li><a href="#about">About Us</a></li><li><a href="#services">Services</a></li><li><a href="#why">Why Choose Us</a></li><li><a href="#contact">Contact</a></li></ul></div><div class="col-lg-3 col-md-6 mb-4 mb-lg-0"><h5 class="footer-heading">Our Services</h5><ul class="footer-links"><li><a href="#services">CSD Registration</a></li><li><a href="#services">Company Registration</a></li><li><a href="#services">Beneficial Ownership</a></li><li><a href="#services">Annual Returns</a></li><li><a href="#services">Tender Training</a></li></ul></div><div class="col-lg-3 col-md-6"><h5 class="footer-heading">Get In Touch</h5><ul class="contact-list"><li class="contact-item"><div class="contact-icon">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "map-marker-alt"] }, null, _parent));
      _push(`</div><span>Johannesburg, South Africa</span></li><li class="contact-item"><div class="contact-icon">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "phone"] }, null, _parent));
      _push(`</div><span><a href="tel:+277794997916">+27 79 499 7916</a></span></li><li class="contact-item"><div class="contact-icon">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "envelope"] }, null, _parent));
      _push(`</div><span><a href="mailto:enquiries@neematradings.co.za">enquiries@neematradings.co.za</a></span></li></ul><div class="social-section"><h6 class="social-heading">Follow Us</h6><div class="social-links"><a href="https://web.facebook.com" class="social-link" aria-label="Facebook">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "facebook-f"] }, null, _parent));
      _push(`</a><a href="https://www.instagram.com" class="social-link" aria-label="Instagram">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "instagram"] }, null, _parent));
      _push(`</a><a href="https://www.linkedin.com" class="social-link" aria-label="LinkedIn">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "linkedin-in"] }, null, _parent));
      _push(`</a><a href="https://wa.me/27794997916" class="social-link" aria-label="WhatsApp">`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fab", "whatsapp"] }, null, _parent));
      _push(`</a></div></div></div></div><div class="newsletter-section"><div class="row align-items-center"><div class="col-lg-6 mb-3 mb-lg-0"><h5 class="newsletter-title">Stay Updated</h5><p class="newsletter-description">Subscribe to our newsletter for business tips, compliance updates, and special offers.</p></div><div class="col-lg-6"><form class="newsletter-form"><div class="input-wrapper"><input type="email"${ssrRenderAttr("value", form.value.email)} class="newsletter-input" placeholder="Enter your email address" required><button class="newsletter-btn" type="submit"><span>Subscribe</span>`);
      _push(ssrRenderComponent(_component_font_awesome_icon, { icon: ["fas", "paper-plane"] }, null, _parent));
      _push(`</button></div></form></div></div></div></div><div class="footer-bottom"><div class="container px-4"><div class="row align-items-center"><div class="col-md-6 text-center text-md-start mb-2 mb-md-0"><p class="copyright-text"> © ${ssrInterpolate(currentYear.value)} Neema Tradings. All rights reserved. </p></div><div class="col-md-6 text-center text-md-end"><div class="footer-links-bottom"><a href="#" class="bottom-link">Privacy Policy</a><span class="separator">|</span><a href="#" class="bottom-link">Terms of Service</a></div></div></div></div></div></footer>`);
    };
  }
};
const _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Home/Footer.vue");
  return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
const _sfc_main = {
  components: { Navbar, Footer: _sfc_main$1 },
  props: {
    seo: Object
  }
};
function _sfc_ssrRender(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
  const _component_Navbar = resolveComponent("Navbar");
  const _component_Footer = resolveComponent("Footer");
  _push(`<div${ssrRenderAttrs(mergeProps({ class: "min-h-screen flex flex-col" }, _attrs))}>`);
  _push(ssrRenderComponent(_component_Navbar, { seo: $props.seo }, null, _parent));
  _push(`<main class="flex-grow">`);
  ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
  _push(`</main>`);
  _push(ssrRenderComponent(_component_Footer, { seo: $props.seo }, null, _parent));
  _push(`</div>`);
}
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Layouts/HomeLayout.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const Layout = /* @__PURE__ */ _export_sfc(_sfc_main, [["ssrRender", _sfc_ssrRender]]);
export {
  Layout as L
};
