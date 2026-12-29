/** Shows only the days and times that fit the chosen clinic, and keeps the summary current. */
export function initBooking() {
    const form = document.querySelector('[data-booking]');
    if (!form) return;

    const summary = document.querySelector('[data-summary]');
    const hint = form.querySelector('[data-time-hint]');
    const emailNote = form.querySelector('[data-email-note]');
    const groups = [...form.querySelectorAll('[data-times]')];
    const days = [...form.querySelectorAll('[name="date"]')];
    const picked = (name) => form.querySelector(`[name="${name}"]:checked`);
    const indiaNow = () => new Date().toLocaleString('sv-SE', { timeZone: 'Asia/Kolkata' }).slice(0, 16);

    const update = () => {
        const place = picked('place');

        // A clinic that is closed on a day has no group of times for it.
        days.forEach((day) => {
            const closed = Boolean(place) && !groups.some((group) => group.dataset.times === `${place.value}-${day.dataset.day}`);
            day.disabled = closed;
            if (closed) day.checked = false;
        });

        const date = picked('date');
        const wanted = place && date ? `${place.value}-${date.dataset.day}` : null;
        const now = indiaNow();
        let open = 0;

        groups.forEach((group) => {
            const active = group.dataset.times === wanted;
            group.hidden = !active;
            group.querySelectorAll('input').forEach((input) => {
                const available = active && `${date.value} ${input.value}` > now;
                input.disabled = !available;
                input.parentElement.hidden = !available;
                if (available) open += 1;
                else input.checked = false;
            });
        });

        hint.hidden = open > 0;
        hint.textContent = wanted ? 'No times are left on this day. Please choose another day.' : 'Choose a clinic and a day to see the times.';

        const online = place?.value === 'online';
        emailNote.textContent = online ? '(we send the video link here)' : '(optional)';
        form.elements.email.required = online;

        const show = (key, text) => { summary.querySelector(`[data-summary-${key}]`).textContent = text || 'Not chosen yet'; };
        show('place', place?.dataset.name);
        show('treatment', form.elements.treatment.value);
        show('date', picked('date')?.dataset.name);
        show('time', picked('time')?.dataset.name);
    };

    summary.hidden = false;
    form.classList.add('is-live');
    form.addEventListener('change', update);
    window.addEventListener('pageshow', update);
    update();
}
