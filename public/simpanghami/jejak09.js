(() => {
    const panel = document.querySelector('.sh09');
    if (!panel) return;
    const chart = panel.querySelector('.sh09-chart');
    const rows = [...panel.querySelectorAll('.sh09-row')];
    if (!chart || rows.length < 3 || rows.some(r => !r.dataset.first || !r.dataset.last)) return;
    const svg = chart.querySelector('svg');
    function draw(type, attrs) {
        const el = document.createElementNS('http://www.w3.org/2000/svg', type);
        for (const [key, value] of Object.entries(attrs)) el.setAttribute(key, value);
        svg.appendChild(el);
        return el;
    }
    function point(i, score) {
        const a = 2 * Math.PI * i / rows.length;
        return [150 + Math.sin(a) * score * 1.16, 150 - Math.cos(a) * score * 1.16];
    }
    const points = fn => rows.map((row, i) => point(i, fn(row)).join(',')).join(' ');
    for (const v of [25, 50, 75, 100]) {
        draw('polygon', {points: points(() => v), stroke: '#ceded9', fill: 'none'});
    }
    rows.forEach((row, i) => {
        const [x2, y2] = point(i, 100);
        draw('line', {x1:150, y1:150, x2, y2, stroke:'#ceded9'});
        const [x, y] = point(i, 117);
        draw('text', {x, y:y+5, 'text-anchor':'middle', fill:'#083f39', 'font-weight':700}).textContent = i+1;
    });
    const toggles = [...chart.querySelectorAll('input')];
    for (const key of ['last','first']) {
        const first = key === 'first';
        const ink = first ? '#687d99' : '#007765';
        const shape = draw('polygon', {
            points:points(r => Number(r.dataset[key])), fill:ink, 'fill-opacity':0.10,
            stroke:ink, 'stroke-width':first ? 2.5 : 4, 'stroke-dasharray':first ? '6 5' : 'none'
        });
        const dots = rows.map((r,i) => {
            const [cx,cy] = point(i, Number(r.dataset[key]));
            return draw('circle', {cx, cy, r:first ? 3 : 5, fill:ink});
        });
        const toggle = toggles[first ? 0 : 1];
        toggle.addEventListener('change', () => {
            if (!toggles.some(t => t.checked)) {
                const other = toggles.find(t => t !== toggle);
                other.checked = true;
                other.dispatchEvent(new Event('change'));
            }
            for (const el of [shape, ...dots]) el.style.display = toggle.checked ? '' : 'none';
        });
    }
    panel.querySelector('.sh09-note').hidden = true;
    chart.hidden = false;
})();
