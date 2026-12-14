import './bootstrap';

import Alpine from 'alpinejs';
import { initNavigation, navigate } from './navigation';

window.Alpine = Alpine;

/* Chart.js and Leaflet are only downloaded by pages that show a chart or a
   map (separate chunks). window.Chart / window.L stay available afterwards
   for the admin dashboard's own scripts. */
let chartLoader = null;
window.hlxLoadChart = () => (chartLoader ??= import('chart.js/auto').then((m) => (window.Chart = m.default)));

let leafletLoader = null;
function loadLeaflet() {
    return (leafletLoader ??= Promise.all([
        import('leaflet'),
        import('leaflet/dist/images/marker-icon-2x.png'),
        import('leaflet/dist/images/marker-icon.png'),
        import('leaflet/dist/images/marker-shadow.png'),
        import('leaflet/dist/leaflet.css'),
    ]).then(([leaflet, icon2x, icon, shadow]) => {
        const L = leaflet.default;
        // Fix Leaflet icon paths when bundled with Vite
        delete L.Icon.Default.prototype._getIconUrl;
        L.Icon.Default.mergeOptions({ iconRetinaUrl: icon2x.default, iconUrl: icon.default, shadowUrl: shadow.default });
        return (window.L = L);
    }));
}

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------
 * Theme colours for canvas libraries.
 * Theme values may be var()/color-mix() expressions that canvas and
 * Chart.js cannot parse, so resolve them to rgba through the browser.
 * ------------------------------------------------------------------ */
const probeCanvas = document.createElement('canvas').getContext('2d', { willReadFrequently: true });

export function themeColor(name, alpha = 1) {
    const probe = document.createElement('span');
    probe.style.color = `var(${name})`;
    probe.style.display = 'none';
    document.body.append(probe);
    const computed = getComputedStyle(probe).color;
    probe.remove();

    probeCanvas.clearRect(0, 0, 1, 1);
    probeCanvas.fillStyle = '#000';
    probeCanvas.fillStyle = computed;
    probeCanvas.fillRect(0, 0, 1, 1);
    const [r, g, b, a] = probeCanvas.getImageData(0, 0, 1, 1).data;
    return `rgba(${r}, ${g}, ${b}, ${((a / 255) * alpha).toFixed(3)})`;
}

function cssValue(name, fallback = '') {
    return getComputedStyle(document.documentElement).getPropertyValue(name).trim() || fallback;
}

/** Run `callback` once the element scrolls near the viewport (lazy init). */
function whenVisible(el, callback) {
    if (!('IntersectionObserver' in window)) return callback();
    const observer = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
            observer.disconnect();
            callback();
        }
    }, { rootMargin: '200px' });
    observer.observe(el);
    return observer;
}

/* ------------------------------------------------------------------
 * Toast notifications: hlxToast('message', 'success' | 'error' | 'info')
 * ------------------------------------------------------------------ */
window.hlxToast = function (message, type = 'info') {
    const host = document.querySelector('[data-hlx-toasts]');
    if (!host) return;
    const toast = document.createElement('div');
    toast.className = `hlx-toast hlx-toast--${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    toast.textContent = message;
    host.append(toast);
    setTimeout(() => toast.remove(), 5000);
};

/* ------------------------------------------------------------------
 * Charts:  <div x-data="hlxChart({ type, labels, series, ... })">
 *            <canvas x-ref="canvas"></canvas></div>
 * series: [{ label, data, color: '--chart-line', fill: true }]
 * Colours follow the active theme and are rebuilt when it changes.
 * ------------------------------------------------------------------ */
const PALETTE = ['--chart-line', '--chart-line-2', '--chart-line-3', '--accent-primary', '--status-warning', '--status-error', '--accent-tertiary', '--status-info'];

Alpine.data('hlxChart', (config) => ({
    chart: null,
    observer: null,

    init() {
        this.observer = whenVisible(this.$el, () => this.render());
    },

    destroy() {
        this.observer?.disconnect?.();
        this.chart?.destroy();
    },

    async render() {
        const Chart = await window.hlxLoadChart();
        if (!this.$el.isConnected) return; // navigated away while loading
        this.chart?.destroy();
        const text = themeColor('--chart-text');
        const grid = themeColor('--chart-grid');
        const circular = ['doughnut', 'pie', 'polarArea'].includes(config.type);

        const datasets = (config.series || []).map((serie, index) => {
            const colorVar = serie.color || PALETTE[index % PALETTE.length];
            if (circular) {
                return {
                    label: serie.label,
                    data: serie.data,
                    backgroundColor: serie.data.map((_, i) => themeColor(PALETTE[i % PALETTE.length], 0.85)),
                    borderColor: themeColor('--bg-surface'),
                    borderWidth: 2,
                };
            }
            const color = themeColor(colorVar);
            return {
                label: serie.label,
                data: serie.data,
                type: serie.type,
                yAxisID: serie.axis,
                borderColor: color,
                backgroundColor: config.type === 'bar' || serie.type === 'bar' ? themeColor(colorVar, 0.75) : themeColor(colorVar, 0.12),
                borderWidth: 2,
                borderRadius: config.type === 'bar' ? 4 : 0,
                fill: serie.fill ?? config.type === 'line',
                tension: 0.35,
                pointRadius: 0,
                pointHoverRadius: 4,
            };
        });

        const axis = {
            ticks: { color: text, font: { size: 11 }, maxTicksLimit: 8, autoSkip: true },
            grid: { color: grid, drawTicks: false },
            border: { display: false },
        };

        this.chart = new Chart(this.$refs.canvas, {
            type: config.type || 'line',
            data: { labels: config.labels || [], datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: reducedMotion() ? false : { duration: 500 },
                interaction: { mode: circular ? 'nearest' : 'index', intersect: false },
                plugins: {
                    legend: {
                        display: config.legend ?? (circular || datasets.length > 1),
                        position: circular ? 'right' : 'bottom',
                        labels: { color: text, boxWidth: 10, boxHeight: 10, usePointStyle: true },
                    },
                    tooltip: {
                        backgroundColor: themeColor('--bg-tooltip'),
                        titleColor: themeColor('--text-tooltip'),
                        bodyColor: themeColor('--text-tooltip'),
                        borderColor: grid,
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 6,
                    },
                },
                scales: circular ? {} : {
                    x: axis,
                    y: { ...axis, beginAtZero: config.beginAtZero ?? true, ticks: { ...axis.ticks, precision: 0 } },
                    ...(config.secondAxis ? { y2: { ...axis, position: 'right', grid: { display: false }, beginAtZero: true, ticks: { ...axis.ticks, precision: 0 } } } : {}),
                },
            },
        });
    },
}));

/* ------------------------------------------------------------------
 * Maps:  <div x-data="hlxMap({ servers, players, tileUrl, lat, lng, zoom })"></div>
 * ------------------------------------------------------------------ */
function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

Alpine.data('hlxMap', (config) => ({
    map: null,
    observer: null,

    init() {
        this.observer = whenVisible(this.$el, () => this.render());
    },

    destroy() {
        this.observer?.disconnect?.();
        this.map?.remove();
    },

    async render() {
        const L = await loadLeaflet();
        if (!this.$el.isConnected) return;
        this.map = L.map(this.$el, { scrollWheelZoom: false }).setView([config.lat ?? 46.6, config.lng ?? 1.9], config.zoom ?? 5);

        L.tileLayer(config.tileUrl || 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18,
        }).addTo(this.map);

        const dot = (variable) => L.divIcon({ className: '', iconSize: [12, 12], html: `<span class="hlx-map-dot" style="background:var(${variable})"></span>` });
        const online = dot('--status-online');
        const offline = dot('--status-offline');
        const player = L.divIcon({ className: '', iconSize: [8, 8], html: '<span class="hlx-map-dot hlx-map-dot--player"></span>' });

        (config.players || []).forEach((p) => {
            L.marker([p.lat, p.lng], { icon: player })
                .addTo(this.map)
                .bindPopup(`<strong>${escapeHtml(p.name)}</strong>${p.country ? '<br>' + escapeHtml(p.country) : ''}`);
        });

        (config.servers || []).forEach((s) => {
            L.marker([s.lat, s.lng], { icon: s.online ? online : offline, zIndexOffset: 1000 })
                .addTo(this.map)
                .bindPopup(`<strong>${escapeHtml(s.name)}</strong><br>${escapeHtml(s.address)}`);
        });
    },
}));

/* ------------------------------------------------------------------
 * Animated number:  <span x-data="hlxCount(12345)">12,345</span>
 * ------------------------------------------------------------------ */
Alpine.data('hlxCount', (target) => ({
    init() {
        const end = Number(target) || 0;
        if (reducedMotion() || end === 0) return;
        const format = new Intl.NumberFormat(document.documentElement.lang || undefined);
        const start = performance.now();
        const duration = 700;
        const tick = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            this.$el.textContent = format.format(Math.round(end * (1 - Math.pow(1 - progress, 3))));
            if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    },
}));

/* ------------------------------------------------------------------
 * Polling: refreshes `data` from `url` every `interval` seconds while
 * the tab is visible and the component is on the page.
 *   <div x-data="hlxPoll('/api/v1/live/servers', 30, @js($initial))">
 * ------------------------------------------------------------------ */
Alpine.data('hlxPoll', (url, interval = 30, initial = {}) => ({
    data: initial,
    loading: false,
    failed: false,
    timer: null,

    init() {
        this.onVisibility = () => {
            if (document.hidden) {
                this.stop();
            } else {
                this.refresh();
                this.start();
            }
        };
        document.addEventListener('visibilitychange', this.onVisibility);
        this.start();
    },

    destroy() {
        this.stop();
        document.removeEventListener('visibilitychange', this.onVisibility);
    },

    start() {
        this.stop();
        this.timer = setInterval(() => this.refresh(), Math.max(10, interval) * 1000);
    },

    stop() {
        clearInterval(this.timer);
        this.timer = null;
    },

    async refresh() {
        if (this.loading || document.hidden) return;
        this.loading = true;
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error(response.status);
            this.data = await response.json();
            this.failed = false;
        } catch {
            this.failed = true;
        } finally {
            this.loading = false;
        }
    },

    server(id) {
        return (this.data.servers || []).find((s) => s.id === id) || {};
    },

    /* Live players of a server grouped by team, `limit` rows in total (split evenly between teams). */
    teams(id, limit = 8) {
        const s = this.server(id);
        const live = s.live || [];
        const meta = s.teams || [];
        if (meta.length < 2) return [{ code: '', name: '', color: null, players: live.slice(0, limit) }];
        const groups = meta.map((t) => ({ ...t, members: live.filter((p) => p.team === t.code) }));
        // even share first, then rows a small team does not use go to the others in order
        const per = Math.max(1, Math.floor(limit / groups.length));
        let spare = limit - groups.reduce((n, g) => n + Math.min(g.members.length, per), 0);
        return groups.map(({ members, ...t }) => {
            const extra = Math.min(spare, Math.max(0, members.length - per));
            spare -= extra;
            return { ...t, count: members.length, players: members.slice(0, per + extra) };
        });
    },

    hiddenPlayers(id, limit = 8) {
        const shown = this.teams(id, limit).reduce((n, t) => n + t.players.length, 0);
        return (this.server(id).live || []).length - shown;
    },
}));

/* ------------------------------------------------------------------
 * Global search with instant suggestions (debounced, cancellable).
 * ------------------------------------------------------------------ */
Alpine.data('hlxSearch', (endpoint, searchPage) => ({
    q: '',
    open: false,
    loading: false,
    error: false,
    results: { players: [], clans: [], servers: [] },
    active: -1,
    timer: null,
    controller: null,

    get items() {
        return [...this.results.players, ...this.results.clans, ...this.results.servers];
    },

    input() {
        clearTimeout(this.timer);
        this.active = -1;
        if (this.q.trim().length < 2) {
            this.controller?.abort();
            this.results = { players: [], clans: [], servers: [] };
            this.loading = false;
            this.open = false;
            return;
        }
        this.loading = true;
        this.open = true;
        this.timer = setTimeout(() => this.fetch(), 250);
    },

    async fetch() {
        this.controller?.abort();
        this.controller = new AbortController();
        try {
            const response = await fetch(`${endpoint}?q=${encodeURIComponent(this.q.trim())}`, {
                headers: { Accept: 'application/json' },
                signal: this.controller.signal,
            });
            if (!response.ok) throw new Error(response.status);
            this.results = await response.json();
            this.error = false;
        } catch (error) {
            if (error.name === 'AbortError') return;
            this.error = true;
        }
        this.loading = false;
    },

    move(step) {
        if (!this.items.length) return;
        this.open = true;
        this.active = (this.active + step + this.items.length) % this.items.length;
    },

    go(url) {
        this.open = false;
        this.q = '';
        this.$dispatch('hlx-close-menus');
        navigate(url);
    },

    submit() {
        const item = this.items[this.active];
        if (item) return this.go(item.url);
        if (this.q.trim()) this.go(`${searchPage}?q=${encodeURIComponent(this.q.trim())}`);
    },

    index(group, i) {
        const offsets = { players: 0, clans: this.results.players.length, servers: this.results.players.length + this.results.clans.length };
        return offsets[group] + i;
    },
}));

/* ------------------------------------------------------------------
 * Cookie notice. Only strictly necessary cookies are set by the
 * application, so the banner informs and records the acknowledgement.
 * ------------------------------------------------------------------ */
function initCookieBanner() {
    const banner = document.querySelector('[data-cookie-banner]');
    if (!banner) return;

    const cookieName = 'hlx_consent';
    const maxAge = 60 * 60 * 24 * 180; // 180 days

    if (!document.cookie.split('; ').some((entry) => entry.startsWith(cookieName + '='))) {
        banner.hidden = false;
    }

    banner.querySelectorAll('[data-cookie-accept]').forEach((button) => {
        button.addEventListener('click', () => {
            const secure = window.location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${cookieName}=1; Max-Age=${maxAge}; Path=/; SameSite=Lax${secure}`;
            banner.hidden = true;
        });
    });

    // Footer link lets the visitor read the notice again (delegated: the
    // footer link may be re-rendered by page navigation).
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-cookie-reopen]')) return;
        event.preventDefault();
        banner.hidden = false;
    });
}

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => { initCookieBanner(); initNavigation(); });
} else {
    initCookieBanner();
    initNavigation();
}
