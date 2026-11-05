document.addEventListener('DOMContentLoaded', () => {
    const rawDataElement = document.getElementById('statistics-data');
    if (!rawDataElement) return;

    let statData;
    try {
        statData = JSON.parse(rawDataElement.textContent);
    } catch (e) {
        console.error('Fout bij het parseren van statistiekdata', e);
        return;
    }

    const { overview, radar, party_points } = statData;

    // Helper: converteer wiskundige (-1 tot +1) coördinaten naar canvas pixels
    function toCanvasCoord(x, y, center, radius) {
        return {
            x: center + (Math.max(-1, Math.min(1, x))) * radius,
            y: center - (Math.max(-1, Math.min(1, y))) * radius
        };
    }

    // Basisraster met kwadrantkleuren, assenkruis en labels
    function drawBaseGrid(ctx, size, center, radius, isSpider) {
        // 1. Zachte kwadrant achtergronden
        ctx.fillStyle = 'rgba(237, 81, 90, 0.05)'; // Links-Prog
        ctx.fillRect(center - radius, center - radius, radius, radius);
        ctx.fillStyle = 'rgba(58, 134, 255, 0.05)'; // Rechts-Prog
        ctx.fillRect(center, center - radius, radius, radius);
        ctx.fillStyle = 'rgba(255, 190, 11, 0.04)'; // Links-Cons
        ctx.fillRect(center - radius, center, radius, radius);
        ctx.fillStyle = 'rgba(51, 200, 120, 0.04)'; // Rechts-Cons
        ctx.fillRect(center, center, radius, radius);

        // 2. Concentrische ringen
        const steps = isSpider ? [0.25, 0.50, 0.75, 1.0] : [0.333, 0.666, 1.0];
        ctx.lineWidth = 1;
        for (const frac of steps) {
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.08)';
            ctx.beginPath();
            ctx.arc(center, center, radius * frac, 0, Math.PI * 2);
            ctx.stroke();

            // Bij spider grafiek: percentage labels langs de boven-as
            if (isSpider) {
                ctx.fillStyle = 'rgba(255, 255, 255, 0.3)';
                ctx.font = '9px Inter, sans-serif';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';
                ctx.fillText(Math.round(frac * 100) + '%', center + 4, center - radius * frac);
            }
        }

        // Buitenste cirkel rand
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.14)';
        ctx.beginPath();
        ctx.arc(center, center, radius, 0, Math.PI * 2);
        ctx.stroke();

        // 3. Assenkruis (Links/Rechts, Progressief/Conservatief)
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.22)';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(center - radius, center);
        ctx.lineTo(center + radius, center);
        ctx.moveTo(center, center - radius);
        ctx.lineTo(center, center + radius);
        ctx.stroke();

        // 4. Bij spider weergave: diagonale kwadrantstralen (45°, 135°, 225°, 315°)
        if (isSpider) {
            ctx.save();
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.12)';
            ctx.setLineDash([3, 3]);
            ctx.lineWidth = 1;
            const diag = radius * (Math.SQRT2 / 2);

            ctx.beginPath();
            ctx.moveTo(center - diag, center - diag);
            ctx.lineTo(center + diag, center + diag);
            ctx.moveTo(center - diag, center + diag);
            ctx.lineTo(center + diag, center - diag);
            ctx.stroke();
            ctx.restore();
        }

        // 5. As-labels met ruime marge
        ctx.save();
        ctx.font = 'bold 11px Inter, system-ui, sans-serif';
        ctx.fillStyle = '#b4b6d8';

        ctx.textAlign = 'center';
        ctx.textBaseline = 'bottom';
        ctx.fillText('PROGRESSIEF', center, center - radius - 14);

        ctx.textBaseline = 'top';
        ctx.fillText('CONSERVATIEF', center, center + radius + 16);

        ctx.textBaseline = 'middle';
        ctx.textAlign = 'right';
        ctx.fillText('LINKS', center - radius - 14, center);

        ctx.textAlign = 'left';
        ctx.fillText('RECHTS', center + radius + 14, center);
        ctx.restore();
    }

    // Teken alle politieke partijen als witte cirkel-badges
    function drawParties(ctx, parties, center, radius) {
        if (!Array.isArray(parties)) return;

        for (const p of parties) {
            const pos = toCanvasCoord(p.x, p.y, center, radius);

            ctx.save();
            ctx.shadowColor = 'rgba(0, 0, 0, 0.5)';
            ctx.shadowBlur = 6;
            ctx.shadowOffsetY = 2;

            ctx.beginPath();
            ctx.arc(pos.x, pos.y, 13, 0, Math.PI * 2);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.restore();

            ctx.strokeStyle = '#12131f';
            ctx.lineWidth = 2;
            ctx.stroke();

            ctx.fillStyle = '#10111a';
            ctx.font = 'bold 8.5px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(p.short_name || '?', pos.x, pos.y);
        }
    }

    // Teken de gemiddelde keuze (gouden marker)
    function drawAverageChoice(ctx, overview, center, radius) {
        const avgX = overview.average_x ?? 0.0;
        const avgY = overview.average_y ?? 0.0;
        const total = overview.total_submissions ?? 0;

        if (total <= 0) return;

        const avgPos = toCanvasCoord(avgX, avgY, center, radius);

        // Zachte gouden gloedring
        ctx.beginPath();
        ctx.arc(avgPos.x, avgPos.y, 22, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(255, 190, 11, 0.24)';
        ctx.fill();

        // Gouden markering
        ctx.beginPath();
        ctx.arc(avgPos.x, avgPos.y, 13, 0, Math.PI * 2);
        ctx.fillStyle = '#ffbe0b';
        ctx.fill();
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 3;
        ctx.stroke();

        // Donkere kern
        ctx.beginPath();
        ctx.arc(avgPos.x, avgPos.y, 4, 0, Math.PI * 2);
        ctx.fillStyle = '#0d0e1c';
        ctx.fill();

        // Nette pill-badge boven het punt
        const coordLabel = `★ Gemiddelde keuze (${avgX >= 0 ? '+' : ''}${avgX.toFixed(2)}, ${avgY >= 0 ? '+' : ''}${avgY.toFixed(2)})`;
        ctx.font = 'bold 11px Inter, sans-serif';
        const textWidth = ctx.measureText(coordLabel).width;
        const pillW = textWidth + 16;
        const pillH = 22;
        const pillX = avgPos.x - pillW / 2;
        const pillY = avgPos.y - 34;

        ctx.save();
        ctx.fillStyle = 'rgba(17, 18, 33, 0.94)';
        ctx.strokeStyle = 'rgba(255, 190, 11, 0.6)';
        ctx.lineWidth = 1;

        ctx.beginPath();
        ctx.roundRect(pillX, pillY, pillW, pillH, 6);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#ffbe0b';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(coordLabel, avgPos.x, pillY + pillH / 2);
        ctx.restore();
    }

    // Teken het Spider Web polygon (4 kwadrant gemiddelden van stemmers)
    function drawSpiderWeb(ctx, radar, center, radius) {
        const scores = radar.voter_scores || [0, 0, 0, 0];
        const [sPR, sCR, sCL, sPL] = scores;

        const invSqrt2 = Math.SQRT2 / 2;
        const pPR = {
            x: center + (sPR / 100) * radius * invSqrt2,
            y: center - (sPR / 100) * radius * invSqrt2,
            score: sPR,
            label: 'Progressief - Rechts'
        };
        const pCR = {
            x: center + (sCR / 100) * radius * invSqrt2,
            y: center + (sCR / 100) * radius * invSqrt2,
            score: sCR,
            label: 'Conservatief - Rechts'
        };
        const pCL = {
            x: center - (sCL / 100) * radius * invSqrt2,
            y: center + (sCL / 100) * radius * invSqrt2,
            score: sCL,
            label: 'Conservatief - Links'
        };
        const pPL = {
            x: center - (sPL / 100) * radius * invSqrt2,
            y: center - (sPL / 100) * radius * invSqrt2,
            score: sPL,
            label: 'Progressief - Links'
        };

        const spiderPolygon = [pPR, pCR, pCL, pPL];

        // 1. Gevulde polygoon
        ctx.save();
        ctx.beginPath();
        ctx.moveTo(pPR.x, pPR.y);
        ctx.lineTo(pCR.x, pCR.y);
        ctx.lineTo(pCL.x, pCL.y);
        ctx.lineTo(pPL.x, pPL.y);
        ctx.closePath();

        ctx.fillStyle = 'rgba(237, 81, 90, 0.32)';
        ctx.fill();

        ctx.strokeStyle = '#ed515a';
        ctx.lineWidth = 2.5;
        ctx.stroke();
        ctx.restore();

        // 2. Gouden hoekpunten
        for (const pt of spiderPolygon) {
            ctx.beginPath();
            ctx.arc(pt.x, pt.y, 4.5, 0, Math.PI * 2);
            ctx.fillStyle = '#ffbe0b';
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 1.5;
            ctx.stroke();
        }

        return spiderPolygon;
    }

    // ==========================================
    // CANVAS MET TOGGLE CONTROLLER
    // ==========================================
    const compassCanvas = document.getElementById('compassCanvas');
    const spiderToggle = document.getElementById('spiderToggle');
    const chartHeading = document.getElementById('chartHeading');
    const chartSubheading = document.getElementById('chartSubheading');
    const legendSpider = document.getElementById('legend-spider');
    const legendAverage = document.getElementById('legend-average');
    const distCompass = document.getElementById('distribution-compass');
    const distSpider = document.getElementById('distribution-spider');

    if (compassCanvas) {
        const ctx = compassCanvas.getContext('2d');
        let hoverInfo = null;
        let isSpiderActive = spiderToggle ? spiderToggle.checked : false;

        function updateUIState() {
            if (isSpiderActive) {
                if (chartHeading) chartHeading.textContent = 'Spider Grafiek (Politieke Kwadranten)';
                if (chartSubheading) chartSubheading.textContent = 'Spider-weergave van de stemverdeling over de 4 kwadranten';
                if (legendSpider) legendSpider.style.display = 'flex';
                if (legendAverage) legendAverage.style.display = 'none';
                if (distCompass) distCompass.style.display = 'none';
                if (distSpider) distSpider.style.display = 'grid';
            } else {
                if (chartHeading) chartHeading.textContent = 'Politiek Spectrum (Windroos)';
                if (chartSubheading) chartSubheading.textContent = 'Gemiddelde keuze en politieke partijen op het kompas';
                if (legendSpider) legendSpider.style.display = 'none';
                if (legendAverage) legendAverage.style.display = 'flex';
                if (distCompass) distCompass.style.display = 'grid';
                if (distSpider) distSpider.style.display = 'none';
            }
        }

        function resizeAndDraw() {
            const rect = compassCanvas.parentElement.getBoundingClientRect();
            const dpr = window.devicePixelRatio || 1;
            const size = Math.min(rect.width, 480);
            compassCanvas.width = size * dpr;
            compassCanvas.height = size * dpr;
            compassCanvas.style.width = size + 'px';
            compassCanvas.style.height = size + 'px';
            ctx.resetTransform();
            ctx.scale(dpr, dpr);
            renderChart(size);
        }

        function renderChart(size) {
            ctx.clearRect(0, 0, size, size);
            const center = size / 2;
            const radius = Math.max(30, (size / 2) - 66);

            // 1. Basisraster
            drawBaseGrid(ctx, size, center, radius, isSpiderActive);

            // 2. Als spider graph aanstaat: teken het spider web en NIET het gemiddelde antwoord
            if (isSpiderActive) {
                drawSpiderWeb(ctx, radar, center, radius);
            }

            // 3. Teken altijd alle partijen
            drawParties(ctx, party_points, center, radius);

            // 4. Als spider graph UITstaat: teken het gemiddelde antwoord
            if (!isSpiderActive) {
                drawAverageChoice(ctx, overview, center, radius);
            }

            // 5. Tooltip
            if (hoverInfo) {
                drawTooltip(ctx, hoverInfo);
            }
        }

        // Muisinteractie voor hover tooltips
        compassCanvas.addEventListener('mousemove', (e) => {
            const rect = compassCanvas.getBoundingClientRect();
            const mouseX = e.clientX - rect.left;
            const mouseY = e.clientY - rect.top;
            const size = Math.min(rect.width, 480);
            const center = size / 2;
            const radius = Math.max(30, (size / 2) - 66);

            let hit = null;

            // 1. Check gemiddelde keuze ALLEEN als spider graph UITstaat
            if (!isSpiderActive && (overview.total_submissions ?? 0) > 0) {
                const avgPos = toCanvasCoord(overview.average_x, overview.average_y, center, radius);
                const distSq = (mouseX - avgPos.x) ** 2 + (mouseY - avgPos.y) ** 2;
                if (distSq <= 18 * 18) {
                    hit = {
                        x: avgPos.x,
                        y: avgPos.y,
                        text: `Gemiddelde keuze: X=${overview.average_x}, Y=${overview.average_y}`
                    };
                }
            }

            // 2. Check spider kwadrant hoekpunten als spider graph AANstaat
            if (!hit && isSpiderActive) {
                const scores = radar.voter_scores || [0, 0, 0, 0];
                const labels = ['Progressief - Rechts', 'Conservatief - Rechts', 'Conservatief - Links', 'Progressief - Links'];
                const invSqrt2 = Math.SQRT2 / 2;
                const signs = [
                    { x: 1, y: -1 },
                    { x: 1, y: 1 },
                    { x: -1, y: 1 },
                    { x: -1, y: -1 },
                ];

                for (let i = 0; i < 4; i++) {
                    const ptX = center + (scores[i] / 100) * radius * invSqrt2 * signs[i].x;
                    const ptY = center + (scores[i] / 100) * radius * invSqrt2 * signs[i].y;
                    const distSq = (mouseX - ptX) ** 2 + (mouseY - ptY) ** 2;
                    if (distSq <= 12 * 12) {
                        hit = {
                            x: ptX,
                            y: ptY,
                            text: `${labels[i]}: ${scores[i]}%`
                        };
                        break;
                    }
                }
            }

            // 3. Check partijen (werkt in beide statussen)
            if (!hit && Array.isArray(party_points)) {
                for (const p of party_points) {
                    const pPos = toCanvasCoord(p.x, p.y, center, radius);
                    const distSq = (mouseX - pPos.x) ** 2 + (mouseY - pPos.y) ** 2;
                    if (distSq <= 15 * 15) {
                        hit = {
                            x: pPos.x,
                            y: pPos.y,
                            text: `${p.name} (${p.short_name}): X=${p.x.toFixed(2)}, Y=${p.y.toFixed(2)}`
                        };
                        break;
                    }
                }
            }

            hoverInfo = hit;
            renderChart(size);
        });

        compassCanvas.addEventListener('mouseleave', () => {
            hoverInfo = null;
            const rect = compassCanvas.getBoundingClientRect();
            renderChart(Math.min(rect.width, 480));
        });

        // Toggle event listener
        if (spiderToggle) {
            spiderToggle.addEventListener('change', () => {
                isSpiderActive = spiderToggle.checked;
                hoverInfo = null;
                updateUIState();
                resizeAndDraw();
            });
        }

        updateUIState();
        window.addEventListener('resize', resizeAndDraw);
        resizeAndDraw();
    }

    // Helper: teken tooltip ballon
    function drawTooltip(ctx, info) {
        ctx.save();
        ctx.font = '11px Inter, sans-serif';
        const tw = ctx.measureText(info.text).width + 20;
        const th = 26;
        const tx = info.x - tw / 2;
        const ty = info.y - 36;

        ctx.fillStyle = 'rgba(23, 24, 41, 0.96)';
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.25)';
        ctx.lineWidth = 1;

        ctx.beginPath();
        ctx.roundRect(tx, ty, tw, th, 6);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(info.text, info.x, ty + th / 2);
        ctx.restore();
    }

    // Reset testdata knop
    const btnResetData = document.getElementById('btnResetData');
    if (btnResetData) {
        btnResetData.addEventListener('click', async () => {
            const confirmed = window.confirm(
                'Weet je zeker dat je alle opgeslagen test-inzendingen wilt wissen?\n\n' +
                'Hiermee worden alle stemmen gewist, zodat je met een schone lei kunt testen met jouw gekozen partij en antwoorden.'
            );
            if (!confirmed) return;

            btnResetData.disabled = true;
            btnResetData.textContent = 'Bezig met wissen...';

            try {
                const basePath = typeof BASE_PATH !== 'undefined' ? BASE_PATH : '';
                const response = await fetch(basePath + '/admin/api/statistics/reset', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                    }
                });

                const res = await response.json();
                if (res.success) {
                    window.location.reload();
                } else {
                    alert('Fout bij wissen: ' + (res.message || 'Onbekende fout'));
                    btnResetData.disabled = false;
                    btnResetData.textContent = 'Wis testdata';
                }
            } catch (err) {
                console.error(err);
                alert('Er is een netwerkfout opgetreden bij het wissen van de data.');
                btnResetData.disabled = false;
                btnResetData.textContent = 'Wis testdata';
            }
        });
    }
});
