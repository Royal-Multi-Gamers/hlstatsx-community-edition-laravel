/**
 * SPA-style navigation without a framework.
 *
 * Internal links and GET forms are fetched, and only #hlx-page (breadcrumb,
 * game tabs and <main>) is swapped; the header, theme and open state stay.
 * Every URL still renders a full page server-side, so direct access, refresh,
 * new tabs and crawlers behave as before. Anything unexpected (other layout,
 * non-HTML response, network error) falls back to a normal page load.
 *
 * Alpine components in the swapped markup are initialised / destroyed by
 * Alpine's own MutationObserver, so charts, maps and polling clean up.
 */

const PAGE_ID = 'hlx-page';

// Paths that must keep a full page load: other layouts, auth redirects,
// file downloads and JSON endpoints.
const EXCLUDED = /^\/(admin|auth|install|api|theme|login|register|logout|ingame)(\/|$)|^\/account\/(logout|delete|email)|\.(png|jpe?g|gif|svg|webp|xml|txt|zip|ico|css|js)$/i;

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

let controller = null;

function progress(state) {
    const bar = document.querySelector('[data-hlx-progress]');
    if (!bar) return;
    bar.classList.remove('is-loading', 'is-done');
    void bar.offsetWidth; // restart the CSS transition
    bar.classList.add(state === 'start' ? 'is-loading' : 'is-done');
}

function announce(text) {
    const region = document.querySelector('[data-hlx-announcer]');
    if (region) region.textContent = text;
}

function eligibleUrl(rawUrl) {
    let url;
    try {
        url = new URL(rawUrl, window.location.href);
    } catch {
        return null;
    }
    if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) return null;
    if (EXCLUDED.test(url.pathname)) return null;
    return url;
}

function linkTarget(event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return null;
    }
    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || link.closest('[data-no-spa]')) return null;
    if (link.target && link.target !== '_self') return null;

    const url = eligibleUrl(link.href);
    if (!url) return null;

    // Same-page anchors keep the browser's native behaviour.
    const here = window.location;
    if (url.hash && url.pathname === here.pathname && url.search === here.search) return null;

    return url;
}

/** Scripts parsed by DOMParser never run; clone them so they do. */
function activateScripts(root) {
    root.querySelectorAll('script').forEach((old) => {
        if (old.type && old.type !== 'text/javascript' && old.type !== 'module') return;
        const script = document.createElement('script');
        [...old.attributes].forEach((attr) => script.setAttribute(attr.name, attr.value));
        script.textContent = old.textContent;
        old.replaceWith(script);
    });
}

function syncHead(doc) {
    document.title = doc.title;

    ['meta[name="description"]', 'meta[name="robots"]', 'link[rel="canonical"]', 'meta[property="og:title"]', 'meta[property="og:url"]'].forEach((selector) => {
        const current = document.head.querySelector(selector);
        const next = doc.head.querySelector(selector);
        if (current && next) current.replaceWith(next);
    });

    document.head.querySelectorAll('script[type="application/ld+json"]').forEach((el) => el.remove());
    doc.head.querySelectorAll('script[type="application/ld+json"]').forEach((el) => document.head.append(el));

    document.documentElement.lang = doc.documentElement.lang;
}

/** Copy server-computed active states (aria-current) for persistent nav. */
function syncNav(doc) {
    document.querySelectorAll('[data-nav-key]').forEach((el) => {
        const twin = doc.querySelector(`[data-nav-key="${CSS.escape(el.dataset.navKey)}"]`);
        if (twin?.hasAttribute('aria-current')) {
            el.setAttribute('aria-current', 'page');
        } else {
            el.removeAttribute('aria-current');
        }
    });
}

export async function navigate(rawUrl, { push = true, scrollY = null } = {}) {
    const url = eligibleUrl(rawUrl);
    if (!url) {
        window.location.assign(rawUrl);
        return;
    }

    controller?.abort();
    controller = new AbortController();
    progress('start');

    let response;
    let html;
    try {
        response = await fetch(url.href, {
            headers: { Accept: 'text/html', 'X-HLX-Navigation': '1' },
            credentials: 'same-origin',
            signal: controller.signal,
        });
        html = await response.text();
    } catch (error) {
        if (error.name === 'AbortError') return;
        window.location.assign(url.href);
        return;
    }

    const finalUrl = new URL(response.url || url.href);
    const isHtml = (response.headers.get('content-type') || '').includes('text/html');
    const doc = isHtml ? new DOMParser().parseFromString(html, 'text/html') : null;
    const next = doc?.getElementById(PAGE_ID);
    const current = document.getElementById(PAGE_ID);

    if (!next || !current || finalUrl.origin !== window.location.origin || response.status >= 500) {
        window.location.assign(url.href);
        return;
    }

    if (url.hash && !finalUrl.hash) finalUrl.hash = url.hash;

    if (push) {
        history.replaceState({ ...history.state, hlx: true, scrollY: window.scrollY }, '');
        history.pushState({ hlx: true, scrollY: 0 }, '', finalUrl.href);
    }

    const swap = () => {
        current.replaceWith(next);
        activateScripts(next);
        syncHead(doc);
        syncNav(doc);
    };

    if (document.startViewTransition && !reducedMotion.matches) {
        await document.startViewTransition(swap).updateCallbackDone.catch(() => {});
    } else {
        swap();
    }

    const anchor = finalUrl.hash ? document.getElementById(decodeURIComponent(finalUrl.hash.slice(1))) : null;
    if (anchor) {
        anchor.scrollIntoView();
    } else {
        window.scrollTo(0, scrollY ?? 0);
    }

    document.getElementById('main-content')?.focus({ preventScroll: true });
    announce(document.title);
    progress('done');
    window.dispatchEvent(new CustomEvent('hlx-navigated', { detail: { url: finalUrl.href } }));
}

export function initNavigation() {
    if (!document.getElementById(PAGE_ID) || !window.fetch || !window.DOMParser) return;

    history.scrollRestoration = 'manual';
    history.replaceState({ ...history.state, hlx: true, scrollY: window.scrollY }, '');

    document.addEventListener('click', (event) => {
        const url = linkTarget(event);
        if (!url) return;
        event.preventDefault();
        navigate(url.href);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (event.defaultPrevented || (form.method || 'get').toLowerCase() !== 'get' || form.closest('[data-no-spa]')) return;
        if (form.target && form.target !== '_self') return;

        const url = eligibleUrl(form.action || window.location.href);
        if (!url) return;

        event.preventDefault();
        const params = new URLSearchParams(new FormData(form, event.submitter));
        // Drop empty filters so URLs stay short and shareable.
        [...params.keys()].forEach((key) => { if (params.get(key) === '') params.delete(key); });
        url.search = params.toString();
        navigate(url.href);
    });

    window.addEventListener('popstate', (event) => {
        if (!event.state?.hlx) return;
        navigate(window.location.href, { push: false, scrollY: event.state.scrollY ?? 0 });
    });

    window.hlxNavigate = navigate;
}
