export function setupCalendar(form) {
    const date = form.elements.booking_date;
    const time = form.elements.booking_time;
    const grid = document.getElementById('calendar-days-grid');
    const slots = Array.from(document.querySelectorAll('[data-slot]'));
    const parse = value => new Date(value + 'T12:00:00');
    const pad = value => String(value).padStart(2,'0');
    const dateKey = day => [day.getFullYear(),pad(day.getMonth()+1),pad(day.getDate())].join('-');
    const today = form.dataset.today;
    const reserved = JSON.parse(form.dataset.reserved);
    const provider = form.elements.provider_id;
    const unavailable = (day, slot) => (day === today && slot <= form.dataset.time)
        || reserved[0]?.[day]?.includes(slot) || reserved[provider?.value]?.[day]?.includes(slot);
    provider?.addEventListener('change', draw);
    const month = parse(date.value);
    month.setDate(1);

    function summary() {
        const label = parse(date.value).toLocaleDateString('en-GB',{ weekday:'long',day:'numeric',month:'long' });
        document.getElementById('selected-date-heading').textContent = label;
        document.getElementById('summary-when').textContent = label + ' · ' + (time.value || 'Fully booked');
        for (const slot of slots) slot.setAttribute('aria-pressed',String(time.value === slot.dataset.slot));
    }
    function draw() {
        document.getElementById('calendar-month-label').textContent = month.toLocaleDateString('en-GB',{month:'long',year:'numeric'});
        document.querySelector('[data-month="-1"]').disabled = dateKey(month).slice(0,7) <= today.slice(0,7);
        grid.replaceChildren();
        const offset = (month.getDay() + 6) % 7;
        for (let i = 0; i < offset; i++) grid.append(document.createElement('div'));
        const day = new Date(month);
        while (day.getMonth() === month.getMonth()) {
            const key = dateKey(day);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = day.getDate();
            button.dataset.date = key;
            button.setAttribute('aria-label',key);
            button.disabled = key < today || day.getDay() === 0 ||
                slots.every(slot => unavailable(key,slot.dataset.slot));
            button.className = 'relative h-11 rounded-xl text-sm font-bold disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-400 enabled:hover:bg-teal-100 dark:enabled:hover:bg-teal-900';
            button.classList.toggle('coral-selected-day',key === date.value);
            if (key === today) button.classList.add('border','border-current');
            if (!button.disabled && key !== date.value) {
                const dot = document.createElement('span');
                dot.className = 'absolute bottom-1 left-1/2 size-1 rounded-full bg-homely-coral';
                button.append(dot);
            }
            button.onclick = () => { date.value = key; draw(); };
            grid.append(button);
            day.setDate(day.getDate()+1);
        }
        for (const slot of slots) slot.disabled = unavailable(date.value,slot.dataset.slot);
        if (!slots.some(slot => !slot.disabled && slot.dataset.slot === time.value)) {
            time.value = slots.find(slot => !slot.disabled)?.dataset.slot || '';
        }
        form.querySelector('button[type=submit]').disabled = !time.value;
        summary();
    }
    for (const control of document.querySelectorAll('[data-month]')) {
        control.onclick = () => { month.setMonth(month.getMonth()+Number(control.dataset.month)); draw(); };
    }
    for (const slot of slots) slot.onclick = () => { time.value = slot.dataset.slot; summary(); };
    draw();
}
