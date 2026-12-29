const DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const toMinutes = (time) => time.split(':').reduce((hours, minutes) => Number(hours) * 60 + Number(minutes));
const toClock = (time) => {
    const [hours, minutes] = time.split(':');
    return `${Number(hours) - 12}${minutes === '00' ? '' : `:${minutes}`} PM`;
};

/** What the regular timetable says for a given moment, in clinic (India) time. */
export function describe(locations, date) {
    const parts = Object.fromEntries(new Intl.DateTimeFormat('en-US', {
        timeZone: 'Asia/Kolkata', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23',
    }).formatToParts(date).map(({ type, value }) => [type, value]));
    const day = DAYS.indexOf(parts.weekday);
    const now = Number(parts.hour) * 60 + Number(parts.minute);

    const on = (index) => locations
        .flatMap(({ name, sessions }) => sessions[index === 0 ? 'sunday' : 'weekday'].map(([from, to]) => ({ name, from, to })))
        .sort((a, b) => a.from.localeCompare(b.from));

    const today = on(day);
    const open = today.find(({ from, to }) => now >= toMinutes(from) && now < toMinutes(to));
    if (open) return `Open now in ${open.name}, until ${toClock(open.to)}.`;

    const later = today.find(({ from }) => toMinutes(from) > now);
    if (later) return `Next open today at ${toClock(later.from)} in ${later.name}.`;

    const [next] = on((day + 1) % 7);
    return `Next open tomorrow at ${toClock(next.from)} in ${next.name}.`;
}

export function initSchedule() {
    const status = document.querySelector('[data-status]');
    if (!status) return;

    const locations = JSON.parse(status.dataset.status);
    const update = () => { status.textContent = describe(locations, new Date()); };
    update();
    status.hidden = false;
    setInterval(update, 60000);
}
