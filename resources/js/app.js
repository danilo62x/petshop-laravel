import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatNumber,
  formatDate,
  formatDateTime,
  formatTime,
  fromNow,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const PS = window.PS || {};

const FREE_SHIPPING_THRESHOLD = 199;
const FLAT_SHIPPING = 19.9;

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatNumber(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('dateTime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: ps-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('ps-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('ps-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: ps-auth (demo vet@petshop.com / demo123) ──────────────
Alpine.store('auth', {
  user: load('ps-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (PS.user && !this.user) {
      this.user = PS.user;
    }
    Alpine.effect(() => {
      this.user;
      save('ps-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Cart store — key: ps-cart ───────────────────────────────────────────────
Alpine.store('cart', {
  items: load('ps-cart', { items: [] }).items ?? [],

  init() {
    Alpine.effect(() => {
      this.items.map((i) => i.qty);
      save('ps-cart', { items: this.items });
    });
  },

  addItem(product, qty = 1) {
    const existing = this.items.find((i) => i.productId === product.id);
    if (existing) {
      existing.qty = Math.min(product.stock, existing.qty + qty);
    } else {
      this.items.push({
        productId: product.id,
        slug: product.slug,
        name: product.name,
        price: product.price,
        photoSeed: product.photoSeed,
        stock: product.stock,
        qty: Math.min(product.stock, qty),
      });
    }
  },
  removeItem(productId) {
    const i = this.items.findIndex((x) => x.productId === productId);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(productId, qty) {
    const item = this.items.find((i) => i.productId === productId);
    if (item) item.qty = Math.max(1, Math.min(item.stock, qty));
  },
  increment(productId) {
    const item = this.items.find((i) => i.productId === productId);
    if (item) this.setQty(productId, item.qty + 1);
  },
  decrement(productId) {
    const item = this.items.find((i) => i.productId === productId);
    if (item) this.setQty(productId, item.qty - 1);
  },
  clear() {
    this.items = [];
  },
  get count() {
    return this.items.reduce((s, i) => s + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((s, i) => s + i.price * i.qty, 0);
  },
  get shipping() {
    const sub = this.subtotal;
    if (sub === 0 || sub >= FREE_SHIPPING_THRESHOLD) return 0;
    return FLAT_SHIPPING;
  },
  get total() {
    return Math.max(0, this.subtotal + this.shipping);
  },
  get freeShippingThreshold() {
    return FREE_SHIPPING_THRESHOLD;
  },
});

// ─── Shop data store — key: ps-shop ──────────────────────────────────────────
// Mirrors petshop/react stores/shop.ts: products / services / pets / tutors /
// orders / appointments / records / vaccines + drafts + filters + same logic.
let seq = 9000;
const nextId = () => ++seq;
const nowIso = () => new Date().toISOString();
const EMPTY_DRAFT = { complaint: '', exam: '', diagnosis: '', prescription: '', weight: '' };

function slugify(name) {
  return name
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

const savedShop = load('ps-shop', {});
Alpine.store('shop', {
  products: savedShop.products ?? (PS.products || []),
  services: PS.services || [],
  pets: savedShop.pets ?? (PS.pets || []),
  tutors: PS.tutors || [],
  orders: savedShop.orders ?? (PS.orders || []),
  appointments: savedShop.appointments ?? (PS.appointments || []),
  records: savedShop.records ?? (PS.records || []),
  vaccines: savedShop.vaccines ?? (PS.vaccines || []),
  productFilters: savedShop.productFilters ?? { category: 'all', species: 'all', search: '' },
  evolutionDrafts: savedShop.evolutionDrafts ?? {},

  init() {
    Alpine.effect(() => {
      this.products.length;
      this.orders.length;
      this.appointments.length;
      this.records.length;
      this.vaccines.length;
      this.pets.length;
      JSON.stringify(this.productFilters);
      JSON.stringify(this.evolutionDrafts);
      save('ps-shop', {
        products: this.products,
        orders: this.orders,
        appointments: this.appointments,
        records: this.records,
        vaccines: this.vaccines,
        pets: this.pets,
        productFilters: this.productFilters,
        evolutionDrafts: this.evolutionDrafts,
      });
    });
  },

  // ── Orders (loja) ──
  createOrder(items, opts = {}) {
    const id = nextId();
    const orderItems = items.map((i) => ({ productId: i.productId, name: i.name, price: i.price, qty: i.qty }));
    const total = +orderItems.reduce((s, i) => s + i.price * i.qty, 0).toFixed(2);
    const order = {
      id,
      code: `PS-${2500 + (id % 1000)}`,
      tutorId: opts.tutorId ?? 1,
      date: nowIso(),
      items: orderItems,
      total,
      status: 'paid',
      fulfillment: opts.fulfillment ?? 'delivery',
    };
    this.orders.unshift(order);
    this.products = this.products.map((p) => {
      const line = orderItems.find((i) => i.productId === p.id);
      return line ? { ...p, stock: Math.max(0, p.stock - line.qty) } : p;
    });
    return order;
  },
  setOrderStatus(id, status) {
    const o = this.orders.find((x) => x.id === id);
    if (o) o.status = status;
  },

  // ── Appointments (banho/tosa/vet) ──
  bookAppointment(a) {
    const id = nextId();
    const appointment = { ...a, id };
    this.appointments.unshift(appointment);
    return appointment;
  },
  setAppointmentStatus(id, status) {
    const a = this.appointments.find((x) => x.id === id);
    if (a) a.status = status;
  },
  removeAppointment(id) {
    const i = this.appointments.findIndex((a) => a.id === id);
    if (i !== -1) this.appointments.splice(i, 1);
  },

  // ── Prontuário / vacinas ──
  addEvolution(e) {
    const id = nextId();
    const record = { ...e, id, date: nowIso() };
    this.records.unshift(record);
    if (e.weight) {
      this.pets = this.pets.map((p) => (p.id === e.petId ? { ...p, weight: e.weight } : p));
    }
    return record;
  },
  getEvolutionDraft(petId) {
    return this.evolutionDrafts[petId] ?? { ...EMPTY_DRAFT };
  },
  setEvolutionDraft(petId, draft) {
    const current = this.evolutionDrafts[petId] ?? { ...EMPTY_DRAFT };
    this.evolutionDrafts = { ...this.evolutionDrafts, [petId]: { ...current, ...draft } };
  },
  clearEvolutionDraft(petId) {
    const next = { ...this.evolutionDrafts };
    delete next[petId];
    this.evolutionDrafts = next;
  },
  addVaccine(v) {
    const id = nextId();
    const vaccine = { ...v, id };
    this.vaccines.unshift(vaccine);
    return vaccine;
  },

  // ── Products & stock ──
  addProduct(p) {
    const id = nextId();
    const product = {
      ...p,
      id,
      slug: p.slug || `${slugify(p.name)}-${id}`,
      photoSeed: p.photoSeed || `new-${id}`,
      priceOld: p.priceOld ?? null,
      bestseller: !!p.bestseller,
      isNew: true,
    };
    this.products.unshift(product);
    return product;
  },
  updateProduct(id, patch) {
    this.products = this.products.map((p) => (p.id === id ? { ...p, ...patch } : p));
  },
  adjustStock(id, delta) {
    this.products = this.products.map((p) =>
      p.id === id ? { ...p, stock: Math.max(0, p.stock + delta) } : p
    );
  },
  removeProduct(id) {
    const i = this.products.findIndex((p) => p.id === id);
    if (i !== -1) this.products.splice(i, 1);
  },

  // ── Filters ──
  setProductFilters(patch) {
    this.productFilters = { ...this.productFilters, ...patch };
  },
});

// ─── Booking draft store — key: ps-booking-draft ─────────────────────────────
Alpine.store('booking', {
  step: load('ps-booking-draft', {}).step ?? 0,
  serviceId: load('ps-booking-draft', {}).serviceId ?? null,
  petId: load('ps-booking-draft', {}).petId ?? null,
  date: load('ps-booking-draft', {}).date ?? null,
  time: load('ps-booking-draft', {}).time ?? null,
  notes: load('ps-booking-draft', {}).notes ?? '',

  init() {
    Alpine.effect(() => {
      const snap = {
        step: this.step,
        serviceId: this.serviceId,
        petId: this.petId,
        date: this.date,
        time: this.time,
        notes: this.notes,
      };
      save('ps-booking-draft', snap);
    });
  },
  setStep(s) {
    this.step = s;
  },
  next() {
    this.step = Math.min(4, this.step + 1);
  },
  back() {
    this.step = Math.max(0, this.step - 1);
  },
  setService(id) {
    this.serviceId = id;
  },
  setPet(id) {
    this.petId = id;
  },
  setDate(d) {
    this.date = d;
    this.time = null;
  },
  setTime(t) {
    this.time = t;
  },
  setNotes(n) {
    this.notes = n;
  },
  reset() {
    this.step = 0;
    this.serviceId = null;
    this.petId = null;
    this.date = null;
    this.time = null;
    this.notes = '';
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Mirrors petshop/react src/data/query.ts + src/lib/format.ts.
function sameDay(iso, ref) {
  const d = new Date(iso);
  return d.getFullYear() === ref.getFullYear() && d.getMonth() === ref.getMonth() && d.getDate() === ref.getDate();
}

function petAgeYears(birthdate) {
  const b = new Date(birthdate);
  const now = new Date();
  let years = now.getFullYear() - b.getFullYear();
  const m = now.getMonth() - b.getMonth();
  if (m < 0 || (m === 0 && now.getDate() < b.getDate())) years--;
  return Math.max(0, years);
}
function petAgeMonths(birthdate) {
  const b = new Date(birthdate);
  const now = new Date();
  return Math.max(0, (now.getFullYear() - b.getFullYear()) * 12 + (now.getMonth() - b.getMonth()));
}

// Curated Unsplash sets por tema (IDs verificados). Pets: cães/gatos. People: tutores/equipe.
const _IMG_PS = {
  pet: ['1514888286974-6c03e2ca1dba', '1552053831-71594a27632d', '1560807707-8cc77767d783', '1583337130417-3346a1be7dee', '1574158622682-e40e69881006', '1543466835-00a7907e9de1', '1511044568932-338cba0ad803', '1601758124510-52d02ddb7cbd', '1450778869180-41d0601e046e', '1453227588063-bb302b62f50b', '1561037404-61cd46aa615b', '1537151608828-ea2b11777ee8', '1518717758536-85ae29035b6d', '1592194996308-7b43878e84a6'],
  people: ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
};
function _psHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _psImg(cat, seed, w, h) {
  const ids = _IMG_PS[cat];
  return `https://images.unsplash.com/photo-${ids[_psHash(seed) % ids.length]}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

window.psHelpers = {
  productImage: (seed, size = 600) => _psImg('pet', 'prod-' + seed, size, size),
  petImage: (seed, size = 240) => _psImg('pet', 'pet-' + seed, size, size),
  tutorImage: (seed, size = 120) => _psImg('people', 'tutor-' + seed, size, size),

  services: () => Alpine.store('shop').services,
  serviceById: (id) => Alpine.store('shop').services.find((s) => s.id === id) || null,
  petById: (id) => Alpine.store('shop').pets.find((p) => p.id === id) || null,
  tutorById: (id) => Alpine.store('shop').tutors.find((t) => t.id === id) || null,
  tutorName: (id) => (Alpine.store('shop').tutors.find((t) => t.id === id) || {}).name ?? '—',

  petAgeYears,
  petAgeMonths,
  petAgeLabel(birthdate) {
    const y = petAgeYears(birthdate);
    if (y >= 1) return i18n.t('pets.ageYears', { count: y });
    return i18n.t('pets.ageMonths', { count: petAgeMonths(birthdate) });
  },

  // ── Products / shop ──
  filterProducts(products, f) {
    let out = products.slice();
    if (f.search) {
      const q = f.search.toLowerCase();
      out = out.filter((p) => p.name.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q));
    }
    if (f.category && f.category !== 'all') out = out.filter((p) => p.category === f.category);
    if (f.species && f.species !== 'all') out = out.filter((p) => p.species === f.species || p.species === 'all');
    if (f.minPrice != null) out = out.filter((p) => p.price >= f.minPrice);
    if (f.maxPrice != null) out = out.filter((p) => p.price <= f.maxPrice);
    switch (f.sort) {
      case 'price-asc':
        out.sort((a, b) => a.price - b.price);
        break;
      case 'price-desc':
        out.sort((a, b) => b.price - a.price);
        break;
      case 'name':
        out.sort((a, b) => a.name.localeCompare(b.name));
        break;
      default:
        break;
    }
    return out;
  },
  bestSellers(products, limit = 8) {
    return products.filter((p) => p.bestseller).slice(0, limit);
  },
  relatedProducts(products, product, limit = 4) {
    return products.filter((p) => p.id !== product.id && p.category === product.category).slice(0, limit);
  },
  lowStock(products) {
    return products.filter((p) => p.stock <= p.reorderLevel).sort((a, b) => a.stock - b.stock);
  },

  // ── Appointments ──
  filterAppointments(appointments, opts = {}) {
    let out = appointments.slice();
    if (opts.date) out = out.filter((a) => sameDay(a.datetime, opts.date));
    if (opts.status) out = out.filter((a) => a.status === opts.status);
    if (opts.serviceId) out = out.filter((a) => a.serviceId === opts.serviceId);
    return out.sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  },
  todaysAppointments(appointments) {
    return this.filterAppointments(appointments, { date: new Date() });
  },
  weekAppointments(appointments, days = 7) {
    const start = new Date();
    start.setHours(0, 0, 0, 0);
    const end = new Date(start);
    end.setDate(end.getDate() + days);
    return appointments
      .filter((a) => {
        const d = new Date(a.datetime);
        return d >= start && d < end;
      })
      .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  },

  // ── Pets / prontuário ──
  petHistory(records, petId) {
    return records.filter((r) => r.petId === petId).sort((a, b) => +new Date(b.date) - +new Date(a.date));
  },
  petVaccines(vaccines, petId) {
    return vaccines.filter((v) => v.petId === petId).sort((a, b) => +new Date(b.date) - +new Date(a.date));
  },

  // ── Metrics / dashboard ──
  metrics(orders, appointments) {
    const paidOrders = orders.filter((o) => o.status !== 'cancelled' && o.status !== 'pending');
    const orderRevenue = paidOrders.reduce((s, o) => s + o.total, 0);
    const completed = appointments.filter((a) => a.status === 'completed');
    const serviceRevenue = completed.reduce((s, a) => s + a.price, 0);
    const productsSold = paidOrders.reduce((s, o) => s + o.items.reduce((q, it) => q + it.qty, 0), 0);
    const petsAttended = new Set(completed.map((a) => a.petId)).size;
    return {
      revenue: +(orderRevenue + serviceRevenue).toFixed(2),
      todayAppointments: this.todaysAppointments(appointments).length,
      petsAttended,
      productsSold,
    };
  },
  appointmentsByService(appointments, services) {
    const tally = new Map();
    appointments
      .filter((a) => a.status !== 'cancelled')
      .forEach((a) => tally.set(a.serviceId, (tally.get(a.serviceId) ?? 0) + 1));
    return services
      .map((service) => ({ service, count: tally.get(service.id) ?? 0 }))
      .filter((x) => x.count > 0)
      .sort((a, b) => b.count - a.count);
  },

  // ── Pagination ──
  paginate(list, page, pageSize) {
    const total = list.length;
    const pageCount = Math.max(1, Math.ceil(total / pageSize));
    const safePage = Math.min(Math.max(1, page), pageCount);
    const start = (safePage - 1) * pageSize;
    return { rows: list.slice(start, start + pageSize), page: safePage, pageCount, total, pageSize };
  },

  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
