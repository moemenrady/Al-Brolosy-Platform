<style>
:root {
    --ta-bg: #f6f4f0;
    --ta-card-bg: #ffffff;
    --ta-card-border: rgba(94, 27, 36, 0.12);
    --ta-text-main: #1f1416;
    --ta-text-muted: #6b5b5e;
    --ta-accent: #5e1b24;
    --ta-gold: #c69c2b;
    --ta-tab-bg: rgba(94, 27, 36, 0.06);
    --ta-tab-text: #4a151c;
    --ta-avatar-bg: #f0e8ea;
}

[data-theme="dark"] {
    --ta-bg: #140407;
    --ta-card-bg: rgba(68, 16, 24, 0.55);
    --ta-card-border: rgba(215, 182, 74, 0.22);
    --ta-text-main: #f7f3e8;
    --ta-text-muted: #d2bcc0;
    --ta-accent: #5e1b24;
    --ta-gold: #d7b64a;
    --ta-tab-bg: rgba(94, 27, 36, 0.35);
    --ta-tab-text: #f0d77b;
    --ta-avatar-bg: #3b0d14;
}

.ta-section {
    position: relative;
    padding: 72px 20px;
    background: var(--ta-bg);
    border-top: 1px solid var(--ta-card-border);
    transition: background 0.35s ease;
}

.ta-container {
    max-width: 1180px;
    margin: 0 auto;
}

.ta-header {
    text-align: center;
    margin-bottom: 34px;
}

.ta-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 16px;
    border-radius: 999px;
    background: var(--ta-tab-bg);
    border: 1px solid var(--ta-card-border);
    color: var(--ta-gold);
    font-size: 0.84rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.ta-header h2 {
    font-size: clamp(1.65rem, 3.2vw, 2.3rem);
    font-weight: 800;
    color: var(--ta-text-main);
    margin-bottom: 8px;
}

.ta-header p {
    color: var(--ta-text-muted);
    font-size: 0.98rem;
    max-width: 620px;
    margin: 0 auto;
}

.ta-dept-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 28px;
}

.ta-dept-tab {
    border: 1px solid var(--ta-card-border);
    background: var(--ta-tab-bg);
    color: var(--ta-tab-text);
    padding: 7px 15px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.ta-dept-tab:hover {
    border-color: var(--ta-gold);
}

.ta-dept-tab.active {
    background: var(--ta-accent);
    color: #ffffff;
    border-color: var(--ta-gold);
    box-shadow: 0 6px 18px rgba(94, 27, 36, 0.28);
}

.ta-dept-panel {
    display: none;
}

.ta-dept-panel.active {
    display: block;
}

.ta-top5-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
}

.ta-card {
    background: var(--ta-card-bg);
    border: 1px solid var(--ta-card-border);
    border-radius: 16px;
    padding: 16px 12px;
    text-align: center;
    position: relative;
    transition: transform 0.2s ease, border-color 0.2s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.ta-card:hover {
    transform: translateY(-3px);
    border-color: var(--ta-gold);
}

.ta-card.rank-1 {
    border-color: rgba(215, 182, 74, 0.55);
}

.ta-rank-badge {
    position: absolute;
    top: 10px;
    inset-inline-start: 10px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--ta-accent);
    border: 1px solid var(--ta-gold);
    color: #f0d77b;
    font-size: 0.75rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ta-card.rank-1 .ta-rank-badge {
    background: var(--ta-gold);
    color: #24070c;
}

/* Compact photo placeholder per employee (not too big) */
.ta-avatar-wrap {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    overflow: hidden;
    background: var(--ta-avatar-bg);
    border: 2px solid rgba(215, 182, 74, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 4px;
}

.ta-avatar-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.ta-avatar-initials {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--ta-gold);
    letter-spacing: 0.5px;
}

.ta-emp-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--ta-text-main);
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.ta-emp-role {
    font-size: 0.76rem;
    color: var(--ta-text-muted);
    line-height: 1.3;
}

.ta-emp-votes {
    margin-top: auto;
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--ta-gold);
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.ta-footer-cta {
    text-align: center;
    margin-top: 28px;
}

.ta-vote-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 28px;
    border-radius: 999px;
    background: linear-gradient(135deg, #5e1b24 0%, #8a1d2b 100%);
    border: 1px solid var(--ta-gold);
    color: #ffffff;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 10px 24px rgba(94, 27, 36, 0.25);
}

.ta-vote-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(94, 27, 36, 0.35);
    color: #f0d77b;
}

@media (max-width: 1024px) {
    .ta-top5-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .ta-top5-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>
