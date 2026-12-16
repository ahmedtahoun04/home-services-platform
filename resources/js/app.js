import { createIcons, ArrowLeft, ArrowRight, BadgeCheck, Bell, CalendarClock, CalendarPlus, CheckCircle2,
    ChevronDown, ChevronLeft, ChevronRight, Droplets, FileText, Heart, Home, Layers, LayoutDashboard,
    LogOut, MapPin, Menu, MessageSquare, Moon, Paintbrush, Plus, Search, Send, ShieldCheck, Sparkles,
    Star, Sun, SunMoon, Trees, UserCheck, Wind, Wrench, X, Zap } from 'lucide';
import { setupCalendar } from './calendar';
import { setupEditor } from './services';

const icons = { ArrowLeft, ArrowRight, BadgeCheck, Bell, CalendarClock, CalendarPlus, CheckCircle2,
    ChevronDown, ChevronLeft, ChevronRight, Droplets, FileText, Heart, Home, Layers, LayoutDashboard,
    LogOut, MapPin, Menu, MessageSquare, Moon, Paintbrush, Plus, Search, Send, ShieldCheck, Sparkles,
    Star, Sun, SunMoon, Trees, UserCheck, Wind, Wrench, X, Zap };
for (const node of document.querySelectorAll('[data-lucide]')) {
    const key = node.dataset.lucide.replace(/(^|-)(\w)/g, (_, dash, letter) => letter.toUpperCase());
    if (!Object.hasOwn(icons, key)) node.dataset.lucide = 'wrench';
}
createIcons({ icons });

const byId = id => document.getElementById(id);
const all = selector => Array.from(document.querySelectorAll(selector));
for (const button of all('[data-theme]')) {
    button.onclick = () => {
        const root = document.documentElement;
        const dark = button.dataset.theme === 'toggle' ? !root.classList.contains('dark') : button.dataset.theme === 'dark';
        root.classList.toggle('dark', dark);
        try { localStorage.setItem('homely-theme', dark ? 'dark' : 'light'); } catch {}
    };
}
for (const button of all('[data-toggle]')) {
    const menu = byId(button.dataset.toggle);
    button.onclick = () => {
        const hidden = menu.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(!hidden));
        if (!hidden) menu.querySelector('input')?.focus();
    };
    const close = () => {
        menu.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
    };
    document.addEventListener('click', event => {
        if (!button.contains(event.target) && !menu.contains(event.target)) close();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') close();
    });
}
for (const el of all('[data-url]')) el.onclick = () => location.assign(el.dataset.url);
for (const form of all('form[data-confirm]')) form.onsubmit = () => confirm(form.dataset.confirm);
for (const trigger of all('[data-open]')) trigger.addEventListener('click', () => byId(trigger.dataset.open).showModal());
for (const button of all('[data-close]')) button.onclick = () => button.closest('dialog').close();

const normalize = value => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replaceAll('ı','i').trim();
function filterLinks(input, container) {
    byId(input)?.addEventListener('input', event => {
        const query = normalize(event.target.value);
        for (const item of byId(container).querySelectorAll('a')) item.hidden = !normalize(item.textContent).includes(query);
    });
}
filterLinks('district-search-input', 'district-dropdown-list');
filterLinks('chat-search-input', 'chat-list-container');

const grid = byId('dir-providers-grid');
if (grid) {
    const cards = all('article[data-category]');
    const search = byId('dir-search-input');
    const sort = byId('dir-sort-select');
    function render() {
        const query = normalize(search.value);
        const categories = all('#dir-category-chips input:checked').map(box => box.value);
        const order = sort.value;
        cards.sort((a,b) => (a.dataset[order] - b.dataset[order]) * (order === 'rating' ? -1 : 1));
        let total = 0;
        for (const card of cards) {
            const match = normalize(card.dataset.search + ' ' + card.dataset.description).includes(query);
            card.hidden = !match || (categories.length > 0 && !categories.includes(card.dataset.category));
            if (!card.hidden) total++;
            grid.append(card);
        }
        byId('empty-directory').hidden = total > 0;
        byId('services-dir-subtitle').textContent = total + (total === 1 ? ' service' : ' services') + ' available';
    }
    search.oninput = render;
    sort.onchange = render;
    byId('dir-category-chips').onchange = render;
    render();
}
const chat = byId('chat-messages-area');
if (chat) {
    chat.scrollTop = chat.scrollHeight;
    setInterval(async () => {
        if (document.hidden) return;
        try {
            const response = await fetch(location.href, { cache: 'no-store' });
            const updated = new DOMParser().parseFromString(await response.text(),'text/html').getElementById('chat-messages-area');
            if (updated && updated.dataset.last !== chat.dataset.last) {
                chat.dataset.last = updated.dataset.last;
                chat.replaceChildren(...updated.children);
                chat.scrollTop = chat.scrollHeight;
            }
        } catch { /* Keep the open conversation visible while offline. */ }
    }, 10000);
}
if (byId('booking-form')) setupCalendar(byId('booking-form'));
if (byId('edit-form')) setupEditor(byId('edit-form'));

const provider = byId('appointment-provider');
if (provider) {
    const updateName = () => {
        const name = provider.selectedOptions[0].textContent;
        byId('summary-provider').textContent = name;
        byId('book-header-provider').textContent = name;
    };
    provider.addEventListener('change', updateName);
    updateName();
}

const inbox = document.querySelector('[data-inbox]');
if (inbox) {
    let checking = false;
    async function refreshUnread() {
        if (document.hidden || checking) return;
        checking = true;
        try {
            const response = await fetch(inbox.dataset.inbox, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!response.ok) return;
            const totals = await response.json();
            for (const badge of document.querySelectorAll('[data-count], [data-thread]')) {
                const count = badge.dataset.thread ? totals.threads[badge.dataset.thread] : totals[badge.dataset.count];
                badge.hidden = !count;
                badge.textContent = count > 99 ? '99+' : String(count || 0);
            }
        } catch { /* Keep the last counts while offline. */ }
        finally { checking = false; }
    }
    setInterval(refreshUnread, 10000);
    document.addEventListener('visibilitychange', refreshUnread);
}
