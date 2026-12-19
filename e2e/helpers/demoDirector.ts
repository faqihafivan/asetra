import { expect, Locator, Page } from '@playwright/test';

export class DemoDirector {
    constructor(private readonly page: Page) {}

    async installOverlay(): Promise<void> {
        await this.page.addInitScript(() => {
            const STYLE_ID = 'demo-director-style';
            const CURSOR_ID = 'demo-virtual-cursor';
            const RIPPLE_ID = 'demo-click-ripple';
            const CHAPTER_ID = 'demo-chapter-pill';

            const ensure = () => {
                if (!document.head || !document.body) return;

                if (!document.getElementById(STYLE_ID)) {
                    const style = document.createElement('style');
                    style.id = STYLE_ID;
                    style.textContent = `
                        #${CURSOR_ID} {
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 28px;
                            height: 28px;
                            z-index: 2147483647;
                            pointer-events: none;
                            transform: translate(-3px, -2px);
                            transition:
                                left 480ms cubic-bezier(0.22, 1, 0.36, 1),
                                top 480ms cubic-bezier(0.22, 1, 0.36, 1),
                                transform 140ms ease;
                            filter: drop-shadow(0 4px 10px rgba(6, 11, 22, 0.45));
                        }
                        #${CURSOR_ID}.is-clicking {
                            transform: translate(-3px, -2px) scale(0.84);
                        }
                        #${RIPPLE_ID} {
                            position: fixed;
                            width: 14px;
                            height: 14px;
                            margin-left: -7px;
                            margin-top: -7px;
                            border-radius: 9999px;
                            border: 2.5px solid #38BDF8;
                            background: rgba(56, 189, 248, 0.18);
                            pointer-events: none;
                            z-index: 2147483646;
                            opacity: 0;
                            transform: scale(0.4);
                        }
                        #${RIPPLE_ID}.is-active {
                            animation: demoRipplePulse 480ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
                        }
                        @keyframes demoRipplePulse {
                            0% { opacity: 0.95; transform: scale(0.5); }
                            100% { opacity: 0; transform: scale(3.1); }
                        }
                        .demo-target-highlight {
                            outline: 2px solid #38BDF8 !important;
                            outline-offset: 2px !important;
                            box-shadow: 0 0 0 6px rgba(56, 189, 248, 0.22) !important;
                            transition: outline-color 180ms ease, box-shadow 180ms ease !important;
                        }
                        #${CHAPTER_ID} {
                            position: fixed;
                            right: 28px;
                            bottom: 24px;
                            z-index: 2147483645;
                            pointer-events: none;
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            padding: 10px 18px;
                            border-radius: 9999px;
                            background: rgba(11, 17, 32, 0.92);
                            border: 1px solid rgba(56, 189, 248, 0.35);
                            color: #F8FAFC;
                            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                            font-size: 13px;
                            font-weight: 600;
                            letter-spacing: 0.01em;
                            box-shadow: 0 12px 30px rgba(6, 11, 22, 0.42);
                            backdrop-filter: blur(8px);
                            opacity: 0;
                            transform: translateY(8px);
                            transition: opacity 280ms ease, transform 280ms ease;
                        }
                        #${CHAPTER_ID}.is-visible {
                            opacity: 1;
                            transform: translateY(0);
                        }
                        #${CHAPTER_ID} .demo-step-badge {
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            padding: 3px 9px;
                            border-radius: 9999px;
                            background: #38BDF8;
                            color: #060B16;
                            font-size: 11px;
                            font-weight: 800;
                            letter-spacing: 0.06em;
                            text-transform: uppercase;
                        }
                    `;
                    document.head.appendChild(style);
                }

                if (!document.getElementById(CURSOR_ID)) {
                    const lastX = sessionStorage.getItem('demo_cursor_x') || '960';
                    const lastY = sessionStorage.getItem('demo_cursor_y') || '540';
                    const cursor = document.createElement('div');
                    cursor.id = CURSOR_ID;
                    cursor.style.left = `${lastX}px`;
                    cursor.style.top = `${lastY}px`;
                    cursor.innerHTML = `
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.5 3.5L22.5 14.2L14.3 15.8L10.8 23.8L5.5 3.5Z" fill="#0B1120" stroke="#F8FAFC" stroke-width="2" stroke-linejoin="round"/>
                            <circle cx="5.5" cy="3.5" r="2.2" fill="#38BDF8"/>
                        </svg>
                    `;
                    document.body.appendChild(cursor);
                }

                if (!document.getElementById(RIPPLE_ID)) {
                    const ripple = document.createElement('div');
                    ripple.id = RIPPLE_ID;
                    document.body.appendChild(ripple);
                }

                if (!document.getElementById(CHAPTER_ID)) {
                    const pill = document.createElement('div');
                    pill.id = CHAPTER_ID;
                    const savedStep = sessionStorage.getItem('demo_chapter_step');
                    const savedTitle = sessionStorage.getItem('demo_chapter_title');
                    if (savedStep && savedTitle) {
                        pill.innerHTML = `<span class="demo-step-badge">${savedStep}</span><span>${savedTitle}</span>`;
                        pill.classList.add('is-visible');
                    }
                    document.body.appendChild(pill);
                }
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', ensure);
            } else {
                ensure();
            }
            window.addEventListener('load', ensure);
            window.addEventListener('pageshow', ensure);
        });
    }

    async setChapter(step: string, title: string): Promise<void> {
        await this.page.evaluate(
            ({ s, t }) => {
                sessionStorage.setItem('demo_chapter_step', s);
                sessionStorage.setItem('demo_chapter_title', t);
                const pill = document.getElementById('demo-chapter-pill');
                if (pill) {
                    pill.innerHTML = `<span class="demo-step-badge">${s}</span><span>${t}</span>`;
                    pill.classList.add('is-visible');
                }
            },
            { s: step, t: title }
        );
    }

    async pause(ms: number): Promise<void> {
        await this.page.waitForTimeout(ms);
    }

    async smoothScroll(topY: number): Promise<void> {
        await this.page.evaluate((y) => {
            window.scrollTo({ top: y, behavior: 'smooth' });
        }, topY);
        await this.pause(450);
    }

    async smoothScrollToBottom(): Promise<void> {
        const maxScroll = await this.page.evaluate(() =>
            Math.max(0, document.documentElement.scrollHeight - window.innerHeight)
        );
        if (maxScroll > 0) {
            await this.smoothScroll(Math.round(maxScroll * 0.55));
            await this.pause(320);
            await this.smoothScroll(maxScroll);
        }
    }

    async moveAndHighlight(locator: Locator): Promise<void> {
        await expect(locator).toBeVisible();
        await locator.evaluate((el) => {
            el.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'nearest' });
        });
        await this.pause(150);

        const box = await locator.boundingBox();
        if (!box) return;

        const targetX = Math.round(box.x + box.width / 2);
        const targetY = Math.round(box.y + box.height / 2);

        await this.page.evaluate(
            ({ x, y }) => {
                sessionStorage.setItem('demo_cursor_x', String(x));
                sessionStorage.setItem('demo_cursor_y', String(y));
                const cursor = document.getElementById('demo-virtual-cursor');
                if (cursor) {
                    cursor.style.left = `${x}px`;
                    cursor.style.top = `${y}px`;
                }
            },
            { x: targetX, y: targetY }
        );

        await locator.evaluate((el) => {
            document.querySelectorAll('.demo-target-highlight').forEach((node) => {
                node.classList.remove('demo-target-highlight');
            });
            el.classList.add('demo-target-highlight');
        });

        await this.pause(340);
    }

    async clearHighlight(): Promise<void> {
        try {
            await this.page.evaluate(() => {
                document.querySelectorAll('.demo-target-highlight').forEach((node) => {
                    node.classList.remove('demo-target-highlight');
                });
            });
        } catch {
            // Abaikan jika dokumen sedang berpindah halaman (navigation)
        }
    }

    private async pulseClick(): Promise<void> {
        try {
            await this.page.evaluate(() => {
                const cursor = document.getElementById('demo-virtual-cursor');
                const ripple = document.getElementById('demo-click-ripple');
                const x = cursor?.style.left || '960px';
                const y = cursor?.style.top || '540px';
                if (cursor) {
                    cursor.classList.add('is-clicking');
                    setTimeout(() => cursor.classList.remove('is-clicking'), 170);
                }
                if (ripple) {
                    ripple.style.left = x;
                    ripple.style.top = y;
                    ripple.classList.remove('is-active');
                    void ripple.offsetWidth;
                    ripple.classList.add('is-active');
                }
            });
        } catch {
            // Abaikan jika navigasi dimulai tepat saat klik
        }
        await this.pause(180);
    }

    async moveAndClick(locator: Locator, waitAfterMs = 260, noWaitAfter = false): Promise<void> {
        await this.moveAndHighlight(locator);
        await this.pulseClick();
        await locator.click({ noWaitAfter });
        if (!noWaitAfter) {
            await this.pause(waitAfterMs);
            await this.clearHighlight();
        }
    }

    async typeNaturally(locator: Locator, text: string, delay = 45): Promise<void> {
        await this.moveAndHighlight(locator);
        await this.pulseClick();
        await locator.click();
        await locator.fill('');
        await locator.pressSequentially(text, { delay });
        await this.pause(240);
        await this.clearHighlight();
    }

    async selectNaturally(locator: Locator, option: string | { label: string }): Promise<void> {
        await this.moveAndHighlight(locator);
        await locator.selectOption(option);
        await this.pause(260);
        await this.clearHighlight();
    }
}
