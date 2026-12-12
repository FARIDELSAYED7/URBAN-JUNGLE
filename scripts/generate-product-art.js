/**
 * Generates the local SVG plant illustrations used by the catalog.
 *
 * Usage: node scripts/generate-product-art.js
 *
 * Each illustration shares the same stage (soft backdrop, pot, shadow) while
 * the foliage changes per species so product cards stay recognisable.
 */

const fs = require('fs');
const path = require('path');

const OUT = path.join(__dirname, '..', 'assets', 'images', 'products');
fs.mkdirSync(OUT, { recursive: true });

const W = 800;
const H = 600;
let uid = 0;

function nextId(prefix) {
    uid += 1;
    return `${prefix}-${uid}`;
}

function defsGradient(id, from, to, x1 = 0, y1 = 0, x2 = 0, y2 = 1) {
    return `<linearGradient id="${id}" x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}">
        <stop offset="0" stop-color="${from}"/>
        <stop offset="1" stop-color="${to}"/>
    </linearGradient>`;
}

function leafGradient(from, to) {
    const id = nextId('leaf');
    return { id, def: defsGradient(id, from, to) };
}

function blade(x, baseY, height, width, bend, fill) {
    const tip = baseY - height;
    return `<path d="M ${x} ${baseY}
        C ${x - width * 0.55 + bend} ${baseY - height * 0.38},
          ${x - width * 0.6 + bend * 1.7} ${baseY - height * 0.78},
          ${x + bend * 2.1} ${tip}
        C ${x + width * 0.62 + bend * 1.7} ${baseY - height * 0.7},
          ${x + width * 0.55 + bend} ${baseY - height * 0.32},
          ${x} ${baseY} Z"
        fill="${fill}"/>`;
}

function heartLeaf(cx, cy, size, angle, fill, opacity = 1) {
    return `<path d="M 0 0
        C ${-size * 0.62} ${-size * 0.72}, ${-size * 1.18} ${size * 0.12}, ${-size * 0.5} ${size * 0.78}
        L 0 ${size * 1.12}
        L ${size * 0.5} ${size * 0.78}
        C ${size * 1.18} ${size * 0.12}, ${size * 0.62} ${-size * 0.72}, 0 0 Z"
        transform="translate(${cx} ${cy}) rotate(${angle})"
        fill="${fill}" opacity="${opacity}"/>`;
}

function ovalLeaf(cx, cy, rx, ry, angle, fill, vein = null) {
    let out = `<ellipse cx="${cx}" cy="${cy}" rx="${rx}" ry="${ry}"
        transform="rotate(${angle} ${cx} ${cy})" fill="${fill}"/>`;
    if (vein) {
        out += `<line x1="${cx}" y1="${cy + ry * 0.85}" x2="${cx}" y2="${cy - ry * 0.85}"
            transform="rotate(${angle} ${cx} ${cy})" stroke="${vein}" stroke-width="1.6" opacity=".55"/>`;
    }
    return out;
}

function pot(cx, topY, width, height, body, rim) {
    const half = width / 2;
    const bottom = topY + height;
    return `
    <ellipse cx="${cx}" cy="${bottom + 14}" rx="${half * 1.22}" ry="15" fill="#17324D" opacity=".09"/>
    <path d="M ${cx - half} ${topY}
        L ${cx + half} ${topY}
        L ${cx + half * 0.78} ${bottom}
        Q ${cx} ${bottom + 20} ${cx - half * 0.78} ${bottom} Z"
        fill="${body}"/>
    <path d="M ${cx - half * 0.78} ${bottom}
        Q ${cx} ${bottom + 20} ${cx + half * 0.78} ${bottom}"
        fill="none" stroke="rgba(0,0,0,.10)" stroke-width="3"/>
    <rect x="${cx - half - 8}" y="${topY - 22}" width="${width + 16}" height="30" rx="12" fill="${rim}"/>
    <rect x="${cx - half - 8}" y="${topY - 22}" width="${width + 16}" height="10" rx="5" fill="#ffffff" opacity=".18"/>
    <ellipse cx="${cx}" cy="${topY - 6}" rx="${half * 0.92}" ry="9" fill="#2c241d" opacity=".22"/>`;
}

function stage(bgFrom, bgTo, inner) {
    const id = nextId('bg');
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" role="img">
    <defs>
        ${defsGradient(id, bgFrom, bgTo)}
    </defs>
    <rect width="${W}" height="${H}" fill="url(#${id})"/>
    <circle cx="640" cy="140" r="210" fill="#ffffff" opacity=".28"/>
    <circle cx="140" cy="470" r="150" fill="#ffffff" opacity=".18"/>
    <ellipse cx="400" cy="548" rx="250" ry="26" fill="#17324D" opacity=".06"/>
    ${inner}
</svg>`;
}

/* ------------------------------------------------------------------ */
/* Species                                                             */
/* ------------------------------------------------------------------ */

function snakePlant() {
    const g = leafGradient('#3F7D5C', '#1F4A36');
    const g2 = leafGradient('#8FB85F', '#4E7D42');
    let leaves = '';
    const blades = [
        [400, 448, 300, 54, -10, `url(#${g2.id})`],
        [360, 450, 255, 48, -42, `url(#${g.id})`],
        [440, 450, 270, 48, 40, `url(#${g.id})`],
        [320, 452, 205, 42, -62, `url(#${g2.id})`],
        [480, 452, 215, 42, 58, `url(#${g.id})`],
        [400, 452, 330, 46, 4, `url(#${g.id})`]
    ];
    blades.forEach(([x, baseY, height, width, bend, fill]) => {
        leaves += blade(x, baseY, height, width, bend, fill);
        for (let i = 1; i < 5; i += 1) {
            const y = baseY - (height / 5) * i;
            const w = width * (0.62 - i * 0.09);
            leaves += `<path d="M ${x - w} ${y} Q ${x + bend} ${y - 10} ${x + w} ${y - 4}" stroke="#DCE9C7" stroke-width="3" fill="none" opacity=".35"/>`;
        }
    });
    return stage('#EFF4EA', '#DEE9DC', `${g.def}${g2.def}${leaves}${pot(400, 452, 190, 96, '#C87F5A', '#D99672')}`);
}

function goldenPothos() {
    const g = leafGradient('#84B85A', '#3F7A3E');
    const g2 = leafGradient('#B8D07A', '#6E9B46');
    const p = (t, a, b, c, d) => ({
        x: (1 - t) ** 3 * a.x + 3 * (1 - t) ** 2 * t * b.x + 3 * (1 - t) * t * t * c.x + t ** 3 * d.x,
        y: (1 - t) ** 3 * a.y + 3 * (1 - t) ** 2 * t * b.y + 3 * (1 - t) * t * t * c.y + t ** 3 * d.y
    });
    const vines = [
        [{ x: 330, y: 420 }, { x: 300, y: 480 }, { x: 260, y: 520 }, { x: 190, y: 560 }],
        [{ x: 470, y: 420 }, { x: 520, y: 470 }, { x: 560, y: 520 }, { x: 620, y: 555 }],
        [{ x: 400, y: 410 }, { x: 430, y: 450 }, { x: 390, y: 500 }, { x: 340, y: 530 }]
    ];
    let drawing = '';
    vines.forEach((points, index) => {
        const [a, b, c, d] = points;
        drawing += `<path d="M ${a.x} ${a.y} C ${b.x} ${b.y}, ${c.x} ${c.y}, ${d.x} ${d.y}"
            fill="none" stroke="#3F6C3D" stroke-width="5" stroke-linecap="round"/>`;
        const count = index === 2 ? 5 : 6;
        for (let i = 0; i < count; i += 1) {
            const t = 0.16 + i * (0.78 / count);
            const point = p(t, a, b, c, d);
            const angle = index % 2 === 0 ? -34 + i * 13 : 28 - i * 11;
            drawing += heartLeaf(point.x, point.y, 27 - i * 1.5, angle, `url(#${i % 2 ? g2.id : g.id})`);
        }
    });
    const uprights = [
        [360, 402, 46, 190, -26],
        [438, 400, 78, 220, 24],
        [400, 394, 8, 245, 0]
    ];
    uprights.forEach(([x, y, dx, height, angle], i) => {
        const endX = x + dx;
        const endY = y - height;
        const ctrlX = x + dx * 0.35 + angle * 0.5;
        const ctrlY = y - height * 0.55;
        drawing += `<path d="M ${x} ${y} Q ${ctrlX} ${ctrlY} ${endX} ${endY}"
            fill="none" stroke="#3F6C3D" stroke-width="5" stroke-linecap="round"/>`;
        for (let step = 1; step <= 3; step += 1) {
            const t = step / 3.4;
            const px = (1 - t) ** 2 * x + 2 * (1 - t) * t * ctrlX + t * t * endX;
            const py = (1 - t) ** 2 * y + 2 * (1 - t) * t * ctrlY + t * t * endY;
            drawing += heartLeaf(px, py, 20, angle + (step % 2 ? 24 : -24), `url(#${step % 2 ? g2.id : g.id})`);
        }
        drawing += heartLeaf(endX, endY, 28, angle, `url(#${i % 2 ? g2.id : g.id})`);
    });
    return stage('#F1F5E8', '#E2EBD8', `${g.def}${g2.def}${drawing}${pot(400, 412, 176, 88, '#E4DCCB', '#EFE8DA')}`);
}

function monstera() {
    const g = leafGradient('#4E9463', '#1E5439');
    const leaf = 'M 0 0 C -54 -34, -120 -26, -146 22 C -166 60, -140 116, -88 142 C -42 165, 22 152, 58 112 C 96 70, 86 6, 42 -24 C 30 -32, 14 -34, 0 0 Z';
    const stems = [
        [400, 430, 330, 220, -32],
        [400, 430, 470, 190, 28],
        [400, 430, 250, 300, -58],
        [400, 430, 550, 300, 52],
        [400, 430, 400, 130, 0],
        [400, 430, 610, 210, 70]
    ];
    let drawing = '';
    stems.forEach(([x, y, tx, ty, angle], index) => {
        const midX = (x + tx) / 2 + angle;
        const midY = (y + ty) / 2;
        drawing += `<path d="M ${x} ${y} Q ${midX} ${midY} ${tx} ${ty}" fill="none" stroke="#2E6045" stroke-width="7" stroke-linecap="round"/>`;
        const mask = nextId('mask');
        const slit = (cx, cy, w, h, rot) => `<rect x="${cx}" y="${cy}" width="${w}" height="${h}" rx="${h / 2}" fill="#000" transform="rotate(${rot} ${cx + w / 2} ${cy + h / 2})"/>`;
        drawing += `<mask id="${mask}" maskUnits="userSpaceOnUse" x="-260" y="-160" width="520" height="360">
            <path d="${leaf}" fill="#fff"/>
            ${slit(-150, -20, 70, 18, 18)}
            ${slit(-140, 48, 62, 16, -8)}
            ${slit(-96, 108, 54, 16, -34)}
            ${slit(96, 32, 64, 16, 22)}
            ${slit(66, 104, 52, 14, 46)}
            ${slit(10, -58, 46, 13, 86)}
        </mask>`;
        const scale = index % 2 === 0 ? 0.78 : 0.66;
        drawing += `<g transform="translate(${tx} ${ty}) rotate(${angle}) scale(${scale})" mask="url(#${mask})">
            <path d="${leaf}" fill="url(#${g.id})"/>
            <path d="${leaf}" fill="none" stroke="#2C6B4B" stroke-width="3" opacity=".45"/>
            <path d="M 0 0 Q -40 40 -88 122" fill="none" stroke="#D6E8CE" stroke-width="3" opacity=".45"/>
        </g>`;
    });
    return stage('#F3F1E6', '#E7E9DA', `${g.def}${drawing}${pot(400, 432, 200, 100, '#B58A6C', '#C79E80')}`);
}

function peaceLily() {
    const g = leafGradient('#3C7A48', '#1E4A30');
    const g2 = leafGradient('#5E9A58', '#2F6537');
    let drawing = '';
    const leaves = [
        [400, 430, 280, 330, -8, 0.9],
        [400, 430, 200, 290, -50, 0.8],
        [400, 430, 560, 300, 46, 0.8],
        [400, 430, 300, 400, -70, 0.66],
        [400, 430, 520, 410, 66, 0.66],
        [400, 430, 400, 360, 4, 0.72]
    ];
    leaves.forEach(([x, y, tx, ty, angle, scale], i) => {
        drawing += `<path d="M ${x} ${y} Q ${(x + tx) / 2 + angle} ${(y + ty) / 2} ${tx} ${ty}"
            fill="none" stroke="#2F6240" stroke-width="6" stroke-linecap="round"/>`;
        drawing += `<g transform="translate(${tx} ${ty}) rotate(${angle}) scale(${scale})">
            <path d="M 0 0 C -58 -30, -116 4, -126 62 C -132 108, -76 140, -6 128 C 68 118, 106 64, 88 22 C 74 -10, 34 -20, 0 0 Z"
                fill="url(#${i % 2 ? g2.id : g.id})"/>
            <path d="M 0 0 Q -18 60 -6 126" fill="none" stroke="#CBE0BF" stroke-width="2.5" opacity=".4"/>
        </g>`;
    });

    const flowers = [
        [312, 214, -18],
        [492, 196, 16],
        [404, 158, 0]
    ];
    flowers.forEach(([x, y, angle]) => {
        drawing += `<g transform="translate(${x} ${y}) rotate(${angle})">
            <path d="M 0 0 C -34 -16, -48 22, -26 54 C -8 80, 10 82, 26 58 C 46 30, 34 -8, 0 0 Z"
                fill="#FBF8F1" stroke="#E8E1D2" stroke-width="2"/>
            <path d="M 2 30 Q 6 16 2 6" stroke="#D9CEB6" stroke-width="4" stroke-linecap="round"/>
        </g>`;
    });
    return stage('#EEF4EB', '#DDE9DE', `${g.def}${g2.def}${drawing}${flowers}${pot(400, 432, 196, 96, '#E7E0D1', '#F1EBDE')}`);
}

function fiddleLeafFig() {
    const g = leafGradient('#4C8A54', '#235A36');
    let drawing = '';
    drawing += `<path d="M 400 430 Q 396 300 404 170" fill="none" stroke="#6C5A42" stroke-width="10" stroke-linecap="round"/>`;
    drawing += `<path d="M 402 340 Q 340 300 300 250" fill="none" stroke="#6C5A42" stroke-width="7" stroke-linecap="round"/>`;
    drawing += `<path d="M 402 300 Q 470 260 510 210" fill="none" stroke="#6C5A42" stroke-width="7" stroke-linecap="round"/>`;

    const leaf = 'M 0 0 C -56 -14, -104 18, -104 70 C -104 108, -76 128, -46 126 C -60 142, -54 160, -30 166 C -6 172, 14 158, 18 138 C 38 150, 66 140, 76 116 C 88 88, 72 54, 42 40 C 26 18, 10 4, 0 0 Z';
    const spots = [
        [402, 170, 0, 0.92],
        [300, 250, -38, 0.7],
        [510, 210, 32, 0.72],
        [402, 272, 6, 0.45],
        [360, 336, -26, 0.42],
        [452, 330, 24, 0.42]
    ];
    spots.forEach(([x, y, angle, scale], i) => {
        drawing += `<g transform="translate(${x} ${y}) rotate(${angle + 180}) scale(${scale})">
            <path d="${leaf}" fill="url(#${g.id})"/>
            <path d="${leaf}" fill="none" stroke="#2E6B41" stroke-width="3" opacity=".4"/>
            <path d="M 0 0 Q -6 70 -32 160" fill="none" stroke="#D3E6C4" stroke-width="2.4" opacity=".4"/>
        </g>`;
    });
    return stage('#F3F1E5', '#E9E9D8', `${g.def}${drawing}${pot(400, 432, 190, 102, '#D9CDBB', '#E7DDCE')}`);
}

function zzPlant() {
    const g = leafGradient('#4F8A56', '#245236');
    const g2 = leafGradient('#6CA368', '#2F6A43');
    let drawing = '';
    const stems = [
        [400, 420, 400, 160, 0],
        [400, 420, 290, 220, -30],
        [400, 420, 510, 230, 30],
        [400, 420, 330, 300, -16],
        [400, 420, 478, 300, 18]
    ];
    stems.forEach(([x, y, tx, ty, lean], index) => {
        drawing += `<path d="M ${x} ${y} Q ${(x + tx) / 2 + lean} ${(y + ty) / 2} ${tx} ${ty}"
            fill="none" stroke="#3C6B44" stroke-width="6" stroke-linecap="round"/>`;
        const steps = index === 0 ? 6 : 4;
        for (let i = 1; i <= steps; i += 1) {
            const t = i / (steps + 0.6);
            const px = x + (tx - x) * t + Math.sin(t * Math.PI) * lean;
            const py = y + (ty - y) * t;
            const rx = 26 - i * 1.2;
            const ry = 13 - i * 0.4;
            drawing += ovalLeaf(px - rx * 0.7, py - 4, rx, ry, -28 - index * 3, `url(#${i % 2 ? g2.id : g.id})`, '#DCEBCF');
            drawing += ovalLeaf(px + rx * 0.7, py - 14, rx * 0.92, ry * 0.92, 28 + index * 3, `url(#${i % 2 ? g.id : g2.id})`, '#DCEBCF');
        }
        drawing += ovalLeaf(tx, ty - 6, 22, 12, lean * 0.6, `url(#${g.id})`, '#DCEBCF');
    });
    return stage('#EEF3EA', '#DEE8DC', `${g.def}${g2.def}${drawing}${pot(400, 422, 182, 94, '#48545C', '#5B6971')}`);
}

function spiderPlant() {
    const g = leafGradient('#6BA35A', '#36703F');
    const g2 = leafGradient('#A8C86C', '#6E9B49');
    let drawing = '';
    for (let i = 0; i < 15; i += 1) {
        const spread = -120 + i * 17;
        const height = 210 + (i % 4) * 42;
        const bend = spread * 0.9;
        drawing += blade(400 + spread * 0.35, 420, height, 20, bend * 0.32, `url(#${i % 2 ? g2.id : g.id})`);
        drawing += `<path d="M ${400 + spread * 0.35} 420 Q ${400 + spread * 0.5} ${420 - height * 0.55} ${400 + spread * 0.35 + bend * 0.55} ${420 - height}"
            fill="none" stroke="#F1F6E4" stroke-width="3" opacity=".45"/>`;
    }
    for (let i = 0; i < 4; i += 1) {
        const x = 230 + i * 55;
        drawing += `<path d="M 400 400 Q ${360 + i * 20} ${450 + i * 8} ${x} ${520 - i * 6}"
            fill="none" stroke="#4E8146" stroke-width="4" stroke-linecap="round"/>`;
        drawing += blade(x, 520 - i * 6, 60, 14, i % 2 ? 16 : -16, `url(#${g2.id})`);
    }
    return stage('#F0F4E7', '#E1EBD9', `${g.def}${g2.def}${drawing}${pot(400, 422, 188, 92, '#E3DCCB', '#EFE8D8')}`);
}

function calathea() {
    const g = leafGradient('#4C8B63', '#235A3F');
    const g2 = leafGradient('#86AE86', '#4C7A5C');
    let drawing = '';
    const leaves = [
        [400, 420, 330, 300, -20],
        [400, 420, 470, 300, 20],
        [400, 420, 250, 380, -40],
        [400, 420, 550, 380, 40],
        [400, 420, 400, 250, 0],
        [400, 420, 340, 430, -25],
        [400, 420, 460, 430, 25]
    ];
    leaves.forEach(([x, y, tx, ty, angle], index) => {
        drawing += `<path d="M ${x} ${y} Q ${(x + tx) / 2 + angle} ${(y + ty) / 2} ${tx} ${ty}"
            fill="none" stroke="#2E6144" stroke-width="5" stroke-linecap="round"/>`;
        drawing += `<g transform="translate(${tx} ${ty}) rotate(${angle})">
            <ellipse cx="0" cy="0" rx="82" ry="62" fill="url(#${index % 2 ? g2.id : g.id})"/>
            <ellipse cx="0" cy="0" rx="82" ry="62" fill="none" stroke="#1E4B34" stroke-width="3" opacity=".5"/>
            ${[0.52, 0.3, 0.08].map((scale) => `<ellipse cx="0" cy="0" rx="${82 * scale}" ry="${62 * scale}" fill="none" stroke="#CFE3C6" stroke-width="3" opacity=".45"/>`).join('')}
            <line x1="-74" y1="0" x2="74" y2="0" stroke="#CFE3C6" stroke-width="3" opacity=".55"/>
        </g>`;
    });
    return stage('#EFF2E7', '#DFE9DC', `${g.def}${g2.def}${drawing}${pot(400, 422, 186, 92, '#E6DECE', '#F0E9DB')}`);
}

function rubberPlant() {
    const g = leafGradient('#5A3B42', '#2C2130');
    const g2 = leafGradient('#47683F', '#243F2C');
    let drawing = '';
    drawing += `<path d="M 400 430 Q 394 300 404 160" fill="none" stroke="#6E5A48" stroke-width="11" stroke-linecap="round"/>`;
    const leaves = [
        [404, 170, 0.92, 0],
        [404, 230, 0.8, -58],
        [404, 232, 0.8, 58],
        [404, 300, 0.7, -48],
        [404, 300, 0.7, 48],
        [404, 368, 0.58, -40],
        [404, 368, 0.58, 40]
    ];
    leaves.forEach(([x, y, scale, angle], i) => {
        const tx = x + (angle === 0 ? 0 : angle > 0 ? 60 : -60);
        drawing += `<path d="M ${x} ${y} Q ${x + (tx - x) * 0.4} ${y - 14} ${tx} ${y - 26}"
            fill="none" stroke="#6E5A48" stroke-width="5" stroke-linecap="round"/>`;
        drawing += `<g transform="translate(${tx} ${y - 30}) rotate(${angle}) scale(${scale})">
            <ellipse cx="0" cy="0" rx="58" ry="82" fill="url(#${i % 2 ? g2.id : g.id})"/>
            <line x1="0" y1="-70" x2="0" y2="70" stroke="#C89AA0" stroke-width="2.6" opacity=".5"/>
            <ellipse cx="0" cy="0" rx="58" ry="82" fill="none" stroke="#1C1522" stroke-width="2" opacity=".35"/>
        </g>`;
    });
    return stage('#F1EEE6', '#E8E5D7', `${g.def}${g2.def}${drawing}${pot(400, 432, 194, 100, '#B58F79', '#C7A38C')}`);
}

function aloeVera() {
    const g = leafGradient('#6FA36A', '#3C7148');
    const g2 = leafGradient('#9BC47E', '#5C8F51');
    let drawing = '';
    for (let i = 0; i < 13; i += 1) {
        const angle = -78 + i * 13;
        const height = 220 + (i % 3) * 40;
        const bend = angle * 1.7;
        drawing += blade(400, 430, height, 34, bend * 0.24, `url(#${i % 2 ? g2.id : g.id})`);
    }
    drawing += `<ellipse cx="400" cy="420" rx="60" ry="16" fill="#2C4E36" opacity=".18"/>`;
    return stage('#F4F1E6', '#EBE8D7', `${g.def}${g2.def}${drawing}${pot(400, 432, 196, 96, '#C97F59', '#D99672')}`);
}

function placeholder() {
    const g = leafGradient('#8AAA94', '#4F7A62');
    return stage('#F4F7F5', '#E4ECE7', `${g.def}
        <g transform="translate(400 400)">
            ${heartLeaf(0, -40, 70, 0, `url(#${g.id})`)}
            ${blade(0, 60, 190, 46, -18, `url(#${g.id})`)}
            ${blade(0, 60, 150, 40, 22, `url(#${g.id})`)}
        </g>
        ${pot(400, 432, 190, 96, '#D9CDBB', '#E7DDCE')}`);
}

function favicon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
        <rect width="32" height="32" rx="8" fill="#E4ECE7"/>
        <path d="M16 27c0-7 2-12 9-16-1 9-3 13-9 16Z" fill="#2F6B4F"/>
        <path d="M16 27C16 18 13 11 5 7c1 10 4 16 11 20Z" fill="#4F8368"/>
        <path d="M16 28v-9" stroke="#17324D" stroke-width="1.6" stroke-linecap="round"/>
    </svg>`;
}

const files = {
    'snake-plant.svg': snakePlant,
    'golden-pothos.svg': goldenPothos,
    'monstera-deliciosa.svg': monstera,
    'peace-lily.svg': peaceLily,
    'fiddle-leaf-fig.svg': fiddleLeafFig,
    'zz-plant.svg': zzPlant,
    'spider-plant.svg': spiderPlant,
    'calathea-orbifolia.svg': calathea,
    'rubber-plant.svg': rubberPlant,
    'aloe-vera.svg': aloeVera,
    'placeholder.svg': placeholder
};

Object.entries(files).forEach(([name, build]) => {
    fs.writeFileSync(path.join(OUT, name), build());
    console.log('wrote', name);
});

fs.writeFileSync(path.join(__dirname, '..', 'assets', 'images', 'leaf-favicon.svg'), favicon());
console.log('wrote leaf-favicon.svg');
