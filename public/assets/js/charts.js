/**
 * SwiftCart Charts
 *
 * Pure SVG charts. Zero dependencies.
 *
 * USAGE — PHP outputs a container with data attributes:
 *
 *   <div class="sc-chart"
 *        data-type="line"
 *        data-labels='["Mon","Tue","Wed","Thu","Fri","Sat","Sun"]'
 *        data-values='[1200,1800,1500,2200,1900,2800,2400]'
 *        data-prefix="₹"
 *   ></div>
 *
 * Supported types: line | bar | donut | sparkline
 *
 * HOW SVG CHARTS WORK (no library magic):
 *   Line  — map values to (x, y) coordinates → draw <polyline>
 *   Bar   — map values to <rect> heights inside a viewBox
 *   Donut — use stroke-dasharray on a <circle> to draw arc segments
 */

const Charts = {

    // Called once after DOM is ready — finds every .sc-chart and renders it
    init() {
        document.querySelectorAll('[data-chart]').forEach(el => {
            const type = el.dataset.chart;
            try {
                const labels = JSON.parse(el.dataset.labels ?? '[]');
                const values = JSON.parse(el.dataset.values ?? '[]');
                const prefix = el.dataset.prefix ?? '';
                const suffix = el.dataset.suffix ?? '';
                const color  = el.dataset.color  ?? 'var(--text-primary)';

                switch (type) {
                    case 'line':      this.line(el, labels, values, { prefix, suffix, color }); break;
                    case 'bar':       this.bar(el, labels, values, { prefix, suffix, color });  break;
                    case 'donut':     this.donut(el, labels, values, { prefix, suffix });        break;
                    case 'sparkline': this.sparkline(el, values, { color });                    break;
                }
            } catch (e) {
                console.warn('SwiftCart Charts: failed to render', el, e);
            }
        });
    },

    // ── Helpers ──────────────────────────────────────────────────────────────

    // Map a value from one range into another
    _scale(value, inMin, inMax, outMin, outMax) {
        if (inMax === inMin) return (outMin + outMax) / 2;
        return ((value - inMin) / (inMax - inMin)) * (outMax - outMin) + outMin;
    },

    // Format number with prefix/suffix
    _fmt(value, prefix, suffix) {
        const n = Number(value);
        if (n >= 100000) return prefix + (n / 100000).toFixed(1) + 'L' + suffix;
        if (n >= 1000)   return prefix + (n / 1000).toFixed(1) + 'k' + suffix;
        return prefix + n.toLocaleString('en-IN') + suffix;
    },

    // Create an SVG element with attributes
    _svg(tag, attrs = {}) {
        const el = document.createElementNS('http://www.w3.org/2000/svg', tag);
        Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
        return el;
    },

    // ── Tooltip ──────────────────────────────────────────────────────────────

    _showTooltip(chart, html, x, y) {
        let tip = chart.querySelector('.sc-chart-tip');
        if (!tip) {
            tip = document.createElement('div');
            tip.className = 'sc-chart-tip';
            chart.appendChild(tip);
        }
        tip.innerHTML = html;
        tip.style.display = 'block';

        const cr = chart.getBoundingClientRect();
        const tr = tip.getBoundingClientRect();

        // Keep tooltip inside the chart box
        let left = x - tr.width / 2;
        let top  = y - tr.height - 10;
        if (left < 4) left = 4;
        if (left + tr.width > cr.width - 4) left = cr.width - tr.width - 4;
        if (top < 4) top = 4;

        tip.style.left = left + 'px';
        tip.style.top  = top  + 'px';
    },

    _hideTooltip(chart) {
        const tip = chart.querySelector('.sc-chart-tip');
        if (tip) tip.style.display = 'none';
    },

    // ── Line Chart ───────────────────────────────────────────────────────────

    line(el, labels, values, { prefix, suffix, color }) {
        const W = 560, H = 160;
        const padL = 8, padR = 8, padT = 12, padB = 28;

        const min = 0;
        const max = Math.max(...values) * 1.15;   // 15% headroom above max
        const n   = values.length;

        const svg = this._svg('svg', {
            viewBox:         `0 0 ${W} ${H}`,
            preserveAspectRatio: 'none',
            class:           'sc-chart-svg',
        });

        // X/Y coordinate for data point i
        const cx = i => this._scale(i, 0, n - 1, padL, W - padR);
        const cy = v => this._scale(v, min, max, H - padB, padT);

        // ── Horizontal grid lines ──
        [0.25, 0.5, 0.75, 1].forEach(t => {
            const y = this._scale(t, 0, 1, H - padB, padT);
            svg.appendChild(this._svg('line', {
                x1: padL, y1: y, x2: W - padR, y2: y,
                stroke: 'var(--border)', 'stroke-width': '1',
            }));
        });

        // ── Area fill (gradient effect via opacity) ──
        const pts = values.map((v, i) => `${cx(i)},${cy(v)}`).join(' ');
        const areaPath =
            `M ${cx(0)},${H - padB} ` +
            values.map((v, i) => `L ${cx(i)},${cy(v)}`).join(' ') +
            ` L ${cx(n - 1)},${H - padB} Z`;

        svg.appendChild(this._svg('path', {
            d:       areaPath,
            fill:    color,
            opacity: '0.06',
        }));

        // ── Line ──
        svg.appendChild(this._svg('polyline', {
            points:       pts,
            fill:         'none',
            stroke:       color,
            'stroke-width': '2',
            'stroke-linejoin': 'round',
            'stroke-linecap':  'round',
        }));

        // ── X-axis labels ──
        labels.forEach((label, i) => {
            const t = this._svg('text', {
                x:              cx(i),
                y:              H - 6,
                'text-anchor':  'middle',
                'font-size':    '9',
                fill:           'var(--text-muted)',
            });
            t.textContent = label;
            svg.appendChild(t);
        });

        // ── Interactive hover overlay ──
        const overlay = this._svg('rect', {
            x: padL, y: padT,
            width: W - padL - padR, height: H - padT - padB,
            fill: 'transparent',
            class: 'sc-chart-overlay',
        });

        overlay.addEventListener('mousemove', e => {
            const rect = el.getBoundingClientRect();
            const mx   = (e.clientX - rect.left) / rect.width * W;
            const idx  = Math.round(this._scale(mx, padL, W - padR, 0, n - 1));
            const i    = Math.max(0, Math.min(n - 1, idx));

            // Draw highlight dot
            let dot = svg.querySelector('.sc-chart-dot');
            if (!dot) {
                dot = this._svg('circle', { r: '4', class: 'sc-chart-dot', fill: color, stroke: 'var(--bg-page)', 'stroke-width': '2' });
                svg.appendChild(dot);
            }
            dot.setAttribute('cx', cx(i));
            dot.setAttribute('cy', cy(values[i]));

            const tipX = (cx(i) / W) * rect.width;
            const tipY = (cy(values[i]) / H) * rect.height;
            this._showTooltip(el,
                `<strong>${this._fmt(values[i], prefix, suffix)}</strong><br><span>${labels[i]}</span>`,
                tipX, tipY
            );
        });

        overlay.addEventListener('mouseleave', () => {
            this._hideTooltip(el);
            svg.querySelector('.sc-chart-dot')?.remove();
        });

        svg.appendChild(overlay);
        el.appendChild(svg);
    },

    // ── Bar Chart ────────────────────────────────────────────────────────────

    bar(el, labels, values, { prefix, suffix, color }) {
        const W = 560, H = 160;
        const padL = 8, padR = 8, padT = 12, padB = 28;
        const gap  = 4;

        const max   = Math.max(...values) * 1.15;
        const n     = values.length;
        const barW  = (W - padL - padR - gap * (n - 1)) / n;

        const svg = this._svg('svg', {
            viewBox: `0 0 ${W} ${H}`,
            preserveAspectRatio: 'none',
            class:   'sc-chart-svg',
        });

        const bx = i => padL + i * (barW + gap);
        const bh = v => this._scale(v, 0, max, 0, H - padT - padB);
        const by = v => H - padB - bh(v);

        values.forEach((v, i) => {
            // Bar
            const rect = this._svg('rect', {
                x:      bx(i), y: by(v),
                width:  barW,  height: bh(v),
                fill:   color,
                opacity: '0.85',
                rx:     '3',
                class:  'sc-chart-bar',
                'data-i': i,
            });

            rect.addEventListener('mouseenter', e => {
                rect.setAttribute('opacity', '1');
                const elRect = el.getBoundingClientRect();
                const tipX   = ((bx(i) + barW / 2) / W) * elRect.width;
                const tipY   = (by(v) / H) * elRect.height;
                this._showTooltip(el,
                    `<strong>${this._fmt(v, prefix, suffix)}</strong><br><span>${labels[i]}</span>`,
                    tipX, tipY
                );
            });
            rect.addEventListener('mouseleave', () => {
                rect.setAttribute('opacity', '0.85');
                this._hideTooltip(el);
            });

            svg.appendChild(rect);

            // X-axis label
            const t = this._svg('text', {
                x:             bx(i) + barW / 2,
                y:             H - 6,
                'text-anchor': 'middle',
                'font-size':   '9',
                fill:          'var(--text-muted)',
            });
            t.textContent = labels[i];
            svg.appendChild(t);
        });

        el.appendChild(svg);
    },

    // ── Donut Chart ──────────────────────────────────────────────────────────
    //
    // Trick: a single <circle> with stroke-dasharray = [arc_length, circumference]
    // and stroke-dashoffset rotating each segment into position.

    donut(el, labels, values, { prefix, suffix }) {
        const SIZE  = 140;
        const CX    = SIZE / 2;
        const CY    = SIZE / 2;
        const R     = 52;
        const CIRC  = 2 * Math.PI * R;   // full circumference

        const COLORS = [
            '#111827', '#6B7280', '#16A34A', '#D97706', '#DC2626',
            '#2563EB', '#7C3AED', '#DB2777',
        ];

        const total = values.reduce((s, v) => s + v, 0);

        const svg = this._svg('svg', {
            viewBox: `0 0 ${SIZE} ${SIZE}`,
            class:   'sc-chart-svg sc-chart-svg--donut',
        });

        // Track dash offset as we place segments
        let offset = 0;

        values.forEach((v, i) => {
            const pct  = v / total;
            const dash = pct * CIRC;

            // stroke-dashoffset starts from 12 o'clock (rotate -90deg)
            const circle = this._svg('circle', {
                cx: CX, cy: CY, r: R,
                fill:               'none',
                stroke:             COLORS[i % COLORS.length],
                'stroke-width':     '20',
                'stroke-dasharray': `${dash} ${CIRC}`,
                'stroke-dashoffset': -(offset - CIRC / 4),
                class:              'sc-chart-donut-seg',
                'data-label':       labels[i],
                'data-value':       v,
            });

            circle.addEventListener('mouseenter', e => {
                circle.setAttribute('stroke-width', '23');
                const rect = el.getBoundingClientRect();
                this._showTooltip(el,
                    `<strong>${labels[i]}</strong><br>${this._fmt(v, prefix, suffix)} (${Math.round(pct * 100)}%)`,
                    rect.width / 2, rect.height / 2 - 10
                );
            });
            circle.addEventListener('mouseleave', () => {
                circle.setAttribute('stroke-width', '20');
                this._hideTooltip(el);
            });

            svg.appendChild(circle);
            offset += dash;
        });

        // Centre total label
        const totalLabel = this._svg('text', {
            x: CX, y: CY - 6,
            'text-anchor': 'middle',
            'font-size':   '13',
            'font-weight': '700',
            fill:          'var(--text-primary)',
        });
        totalLabel.textContent = this._fmt(total, prefix, suffix);
        svg.appendChild(totalLabel);

        const subLabel = this._svg('text', {
            x: CX, y: CY + 10,
            'text-anchor': 'middle',
            'font-size':   '9',
            fill:          'var(--text-muted)',
        });
        subLabel.textContent = 'Total';
        svg.appendChild(subLabel);

        el.appendChild(svg);

        // Legend
        const legend = document.createElement('div');
        legend.className = 'sc-chart-legend';
        labels.forEach((label, i) => {
            const pct  = Math.round(values[i] / total * 100);
            const item = document.createElement('div');
            item.className = 'sc-chart-legend-item';
            item.innerHTML = `
                <span class="sc-chart-legend-dot" style="background:${COLORS[i % COLORS.length]}"></span>
                <span class="sc-chart-legend-label">${label}</span>
                <span class="sc-chart-legend-pct">${pct}%</span>
            `;
            legend.appendChild(item);
        });
        el.appendChild(legend);
    },

    // ── Sparkline ────────────────────────────────────────────────────────────

    sparkline(el, values, { color }) {
        const W = 80, H = 28;
        const min = Math.min(...values);
        const max = Math.max(...values);
        const n   = values.length;

        const cx = i => (i / (n - 1)) * W;
        const cy = v => H - this._scale(v, min, max, 2, H - 2);

        const pts = values.map((v, i) => `${cx(i)},${cy(v)}`).join(' ');

        const svg = this._svg('svg', {
            viewBox:             `0 0 ${W} ${H}`,
            preserveAspectRatio: 'none',
            class:               'sc-chart-svg sc-chart-svg--spark',
        });

        svg.appendChild(this._svg('polyline', {
            points:            pts,
            fill:              'none',
            stroke:            color,
            'stroke-width':    '1.5',
            'stroke-linejoin': 'round',
            'stroke-linecap':  'round',
        }));

        // End dot
        const last = values[n - 1];
        svg.appendChild(this._svg('circle', {
            cx: cx(n - 1), cy: cy(last),
            r:      '2',
            fill:   color,
        }));

        el.appendChild(svg);
    },
};

export default Charts;
