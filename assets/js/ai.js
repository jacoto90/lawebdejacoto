(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');

    const film = document.querySelector('.film');
    const frames = [...film.querySelectorAll('.film-frame')];
    const tabs = film.querySelector('.film-tabs');
    const controls = film.querySelector('.film-controls');
    const play = controls.querySelector('.film-play');
    const scrubber = controls.querySelector('input');
    const clock = controls.querySelector('time');
    const seconds = 6;
    const duration = frames.length * seconds;
    let position = 0;
    let frame = -1;
    let running = !reduced.matches;
    let visible = true;
    let lastTick;
    let animation;
    scrubber.max = duration;
    const timestamp = n => `${Math.floor(n / 60)}:${String(Math.floor(n % 60)).padStart(2, '0')}`;

    function paint() {
        const index = Math.min(frames.length - 1, Math.floor(position / seconds));
        if (index !== frame) {
            frame = index;
            const story = frames[index].dataset.story;
            film.dataset.story = story;
            frames.forEach((element, i) => { element.hidden = i !== index; });
            [...tabs.children].forEach((tab, i) => tab.setAttribute('aria-pressed', String(i === Number(story))));
        }
        const label = `${timestamp(position)} / ${timestamp(duration)}`;
        if (clock.textContent !== label) {
            clock.textContent = label;
            scrubber.setAttribute('aria-valuetext', label);
        }
        if (Math.abs(scrubber.valueAsNumber - position) >= .05) scrubber.value = position;
    }

    function tick(now) {
        position = Math.min(duration, position + Math.max(0, now - lastTick) / 1000);
        lastTick = now;
        paint();
        if (position === duration) setPlayback(false);
        else animation = requestAnimationFrame(tick);
    }

    function setPlayback(enabled) {
        cancelAnimationFrame(animation);
        running = enabled;
        const active = running && visible && !document.hidden;
        film.classList.toggle('playing', active);
        play.textContent = running ? 'Ⅱ' : '▶';
        play.setAttribute('aria-label', running ? play.dataset.pause : play.dataset.play);
        if (active) {
            lastTick = performance.now();
            animation = requestAnimationFrame(tick);
        }
    }

    function seek(value, resume = false) {
        position = Math.min(duration, Math.max(0, value));
        paint();
        setPlayback(resume);
    }
    play.addEventListener('click', () => seek(position === duration ? 0 : position, !running));
    scrubber.addEventListener('input', () => seek(Number(scrubber.value)));
    controls.querySelector('.film-prev').addEventListener('click', () => seek((frame - 1) * seconds));
    controls.querySelector('.film-next').addEventListener('click', () => seek(((frame + 1) % frames.length) * seconds));
    [...tabs.children].forEach((tab, i) => tab.addEventListener('click', () => {
        seek(frames.findIndex(item => Number(item.dataset.story) === i) * seconds, !reduced.matches);
    }));
    document.addEventListener('visibilitychange', () => setPlayback(running));
    reduced.addEventListener('change', () => setPlayback(false));
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            visible = entry.intersectionRatio >= .3;
            setPlayback(running);
        }, {threshold: .3}).observe(film);
    }
    tabs.hidden = controls.hidden = false;
    film.classList.add('ready');
    paint();
    setPlayback(running);

    const workspace = document.querySelector('.workbench');
    const playback = workspace.querySelector('.dev-play');
    const skip = workspace.querySelector('.dev-skip');
    const download = workspace.querySelector('.dev-export');
    const status = workspace.querySelector('.dev-status');
    const initialStatus = status.textContent;
    const tickets = [...workspace.querySelectorAll('tbody tr')].map(row => ({
        row, team: row.dataset.team, open: row.dataset.open === 'yes'
    }));

    // Display the actual filter used by the local CSV download.
    function selectTickets(tickets) {
        return tickets.filter(t =>
            t.team === 'IT' && t.open
        );
    }

    const selected = selectTickets(tickets);
    const passed = selected.length === 2 && selected.every(({row}) =>
        ['#1842', '#1845'].includes(row.querySelector('small').textContent)
    );
    const code = workspace.querySelector('code');
    code.textContent = selectTickets.toString().replace(/^    /gm, '');
    download.addEventListener('click', () => {
        const rows = [workspace.querySelector('thead tr'), ...selected.map(ticket => ticket.row)];
        const csv = rows.map(row => [...row.cells].map(cell =>
            `"${cell.textContent.trim().replaceAll('"', '""')}"`
        ).join(';')).join('\r\n');
        const link = document.createElement('a');
        link.href = URL.createObjectURL(new Blob(['\uFEFF', csv], {type: 'text/csv;charset=utf-8'}));
        link.download = 'tickets-IT.csv';
        link.click();
        setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        status.textContent = status.dataset.saved;
    });

    const [prompt, reply] = workspace.querySelectorAll('[data-typewriter]');
    const lines = [
        [prompt, 0, 3600], [reply, 4000, 6100], [code, 7000, 10300]
    ].map(([node, start, end]) => ({node, start, end, text: node.textContent}));
    const milestones = {read: 6450, code: 6950, tests: 10700, ready: 11500};
    const events = workspace.querySelectorAll('[data-reveal-at]');
    let elapsed = 0;
    let paused = false;
    let onScreen = false;
    let previous;
    let request;

    function drawChat() {
        const finished = elapsed >= milestones.ready;
        lines.forEach(({node, start, end, text}) => {
            const progress = Math.max(0, Math.min(1, (elapsed - start) / (end - start)));
            const content = text.slice(0, Math.floor(text.length * progress));
            if (node.textContent !== content) node.textContent = content;
            node.classList.toggle('typing', elapsed >= start && elapsed < end);
        });
        reply.parentElement.hidden = elapsed < 4000;
        events.forEach(node => { node.hidden = elapsed < milestones[node.dataset.revealAt]; });
        const label = finished ? playback.dataset.replay : paused ? playback.dataset.play : playback.dataset.pause;
        if (playback.textContent !== label) playback.textContent = label;
        skip.hidden = finished;
        download.hidden = !finished || !passed;
        selected.forEach(ticket => ticket.row.classList.toggle('included', finished));
        if (finished && status.textContent === initialStatus) status.textContent = status.dataset.ready;
    }

    function animateChat(now) {
        elapsed += Math.max(0, Math.min(now - previous, 100));
        previous = now;
        drawChat();
        if (elapsed < milestones.ready) request = requestAnimationFrame(animateChat);
    }
    function syncChat() {
        cancelAnimationFrame(request);
        drawChat();
        if (!paused && onScreen && !document.hidden && elapsed < milestones.ready) {
            previous = performance.now();
            request = requestAnimationFrame(animateChat);
        }
    }
    function finishChat() {
        elapsed = milestones.ready;
        syncChat();
    }
    playback.addEventListener('click', () => {
        if (elapsed >= milestones.ready) {
            elapsed = 0;
            paused = false;
            status.textContent = initialStatus;
        } else paused = !paused;
        syncChat();
    });
    skip.addEventListener('click', () => {
        finishChat();
        download.focus();
    });
    workspace.querySelector('.dev-controls').hidden = false;
    if (!passed) {
        workspace.querySelector('.dev-controls').hidden = true;
        workspace.querySelector('[data-reveal-at="tests"]').textContent = document.documentElement.lang === 'es'
            ? 'Error en la prueba del filtro.' : 'Filter test failed.';
        workspace.querySelector('[data-reveal-at="ready"]').hidden = true;
        return;
    }
    if (reduced.matches) finishChat();
    reduced.addEventListener('change', () => { if (reduced.matches) finishChat(); });
    document.addEventListener('visibilitychange', syncChat);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            onScreen = entry.isIntersecting;
            syncChat();
        }, {threshold: .15}).observe(workspace);
    } else onScreen = true;
    syncChat();
})();
