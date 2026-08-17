<x-front-layout>

    @section('title', $doctor->meta->meta_title ?? $doctor->full_name . ' — ' . $template->site_title)
    @section('meta_description', $doctor->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $doctor->meta->meta_keywords ?? $template->meta_keywords)

    @section('style')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&display=swap');

            /* ── Doctor Profile tokens ── */
            .dp-page {
                --dp-ink: #06190f;
                --dp-ink-2: #0a2a1b;
                --dp-ink-3: #0f3d28;
                --dp-pine: #008751;
                --dp-pine-deep: #006b3e;
                --dp-pulse: #55e6a1;
                --dp-gold: #e3b054;
                --dp-paper: #f1f6f2;
                --dp-surface: #ffffff;
                --dp-line: #dfe9e2;
                --dp-heading: #0c2b1c;
                --dp-body: #46574c;
                --dp-faint: #8a9b90;
                --dp-mono: 'IBM Plex Mono', ui-monospace, monospace;
                font-variant-numeric: tabular-nums;
            }

            .dp-page a:focus-visible,
            .dp-page button:focus-visible,
            .dp-page input:focus-visible,
            .dp-page textarea:focus-visible {
                outline: 3px solid rgba(85, 230, 161, 0.75);
                outline-offset: 2px;
            }

            /* ══ HERO ══ */
            .dp-hero {
                position: relative;
                overflow: hidden;
                padding: calc(120px + var(--top-strip-height)) 0 92px;
                background:
                    radial-gradient(ellipse 820px 520px at 18% 12%, rgba(85, 230, 161, 0.12), transparent 60%),
                    radial-gradient(ellipse 700px 560px at 92% 82%, rgba(0, 135, 81, 0.35), transparent 62%),
                    linear-gradient(160deg, var(--dp-ink) 0%, var(--dp-ink-2) 55%, var(--dp-ink-3) 100%);
                color: #fff;
            }

            .dp-hero::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
                background-size: 26px 26px;
                z-index: 0;
                pointer-events: none;
            }

            .dp-hero .container {
                position: relative;
                z-index: 2;
            }

            .dp-crumb {
                display: inline-flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 26px;
                font-family: var(--dp-mono);
                font-size: 11px;
                letter-spacing: 0.04em;
                color: rgba(255, 255, 255, 0.5);
            }

            .dp-crumb a {
                color: rgba(255, 255, 255, 0.62);
                text-decoration: none;
                transition: color 0.25s ease;
            }

            .dp-crumb a:hover {
                color: var(--dp-pulse);
            }

            .dp-crumb .sep {
                color: rgba(255, 255, 255, 0.22);
            }

            .dp-crumb .here {
                color: var(--dp-pulse);
            }

            .dp-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                margin-bottom: 18px;
                font-family: var(--dp-mono);
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.22em;
                text-transform: uppercase;
                color: var(--dp-pulse);
            }

            .dp-eyebrow::before {
                content: '';
                width: 22px;
                height: 1px;
                background: var(--dp-pulse);
            }

            .dp-hero-name {
                font-family: var(--font-display);
                font-weight: 500;
                font-size: clamp(2.4rem, 5.4vw, 3.8rem);
                line-height: 1.08;
                color: #fff;
                margin: 0 0 12px;
                letter-spacing: -0.01em;
            }

            .dp-hero-designation {
                font-size: 1.02rem;
                font-weight: 600;
                color: rgba(255, 255, 255, 0.88);
                margin-bottom: 18px;
            }

            .dp-hero-designation .dot {
                color: var(--dp-gold);
                margin: 0 8px;
            }

            .dp-hero-desc {
                max-width: 620px;
                font-size: 0.98rem;
                line-height: 1.8;
                color: rgba(255, 255, 255, 0.72);
                margin-bottom: 26px;
            }

            .dp-chip-row {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 30px;
            }

            .dp-chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 9px 15px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.07);
                border: 1px solid rgba(255, 255, 255, 0.14);
                font-size: 12.5px;
                font-weight: 500;
                color: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(6px);
            }

            .dp-chip .stars {
                color: var(--dp-gold);
                font-size: 11px;
                display: inline-flex;
                gap: 1px;
            }

            .dp-chip .num {
                font-family: var(--dp-mono);
                font-weight: 600;
                color: var(--dp-gold);
            }

            .dp-chip i {
                color: var(--dp-pulse);
            }

            .dp-hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
            }

            .dp-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                border-radius: 999px;
                padding: 14px 26px;
                font-size: 14px;
                font-weight: 700;
                text-decoration: none;
                transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
            }

            .dp-btn:hover {
                transform: translateY(-2px);
            }

            .dp-btn.solid {
                background: var(--dp-pine);
                color: #fff;
                box-shadow: 0 10px 28px rgba(0, 135, 81, 0.4);
            }

            .dp-btn.solid:hover {
                background: var(--dp-pine-deep);
                box-shadow: 0 14px 34px rgba(0, 135, 81, 0.5);
            }

            .dp-btn.ghost {
                border: 1.5px solid rgba(255, 255, 255, 0.3);
                color: #fff;
                background: transparent;
            }

            .dp-btn.ghost:hover {
                border-color: var(--dp-pulse);
                color: var(--dp-pulse);
            }

            /* Portrait */
            .dp-portrait-wrap {
                position: relative;
                max-width: 430px;
                margin-left: auto;
            }

            .dp-portrait-frame {
                position: relative;
                border-radius: 26px;
                overflow: hidden;
                aspect-ratio: 4 / 5;
                border: 1px solid rgba(255, 255, 255, 0.16);
                box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
            }

            .dp-portrait-frame::before {
                content: '';
                position: absolute;
                inset: 14px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                border-radius: 18px;
                z-index: 1;
                pointer-events: none;
            }

            .dp-portrait-frame::after {
                content: '';
                position: absolute;
                top: 18px;
                bottom: 18px;
                left: -26px;
                width: 1px;
                background: linear-gradient(180deg, transparent, rgba(85, 230, 161, 0.55), transparent);
            }

            .dp-portrait-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top center;
                display: block;
                transition: transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .dp-portrait-wrap:hover .dp-portrait-img {
                transform: scale(1.035);
            }

            .dp-portrait-verified {
                position: absolute;
                top: 20px;
                right: 20px;
                z-index: 2;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(6, 25, 15, 0.72);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(255, 255, 255, 0.16);
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #fff;
            }

            .dp-portrait-verified i {
                color: var(--dp-pulse);
            }

            .dp-consult-card {
                position: absolute;
                left: -26px;
                bottom: 26px;
                z-index: 2;
                background: rgba(255, 255, 255, 0.98);
                color: var(--dp-heading);
                border-radius: 18px;
                padding: 18px 20px;
                box-shadow: 0 22px 50px rgba(0, 0, 0, 0.35);
                min-width: 220px;
            }

            .dp-consult-card .cc-label {
                font-family: var(--dp-mono);
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: var(--dp-faint);
                margin-bottom: 4px;
            }

            .dp-consult-card .cc-price {
                font-family: var(--dp-mono);
                font-size: 1.7rem;
                font-weight: 600;
                line-height: 1;
                color: var(--dp-pine);
            }

            .dp-consult-card .cc-per {
                font-size: 12px;
                color: var(--dp-faint);
            }

            .dp-consult-card .cc-row {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 12px;
            }

            .dp-consult-card .cc-book {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 700;
                color: var(--dp-pine);
                text-decoration: none;
                white-space: nowrap;
                transition: color 0.25s ease;
            }

            .dp-consult-card .cc-book:hover {
                color: var(--dp-pine-deep);
            }

            /* ECG vitals line */
            .dp-ecg {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                height: clamp(40px, 5vw, 62px);
                width: 100%;
                z-index: 1;
                pointer-events: none;
                display: block;
            }

            .dp-ecg-trace {
                stroke: rgba(255, 255, 255, 0.14);
                stroke-width: 1.5;
                fill: none;
                vector-effect: non-scaling-stroke;
            }

            .dp-ecg-tail {
                stroke: var(--dp-pulse);
                stroke-width: 2;
                fill: none;
                opacity: 0.28;
                stroke-linecap: round;
                stroke-dasharray: 0.045 0.955;
                animation: dp-sweep 6.5s linear infinite;
                vector-effect: non-scaling-stroke;
            }

            .dp-ecg-sweep {
                stroke: var(--dp-pulse);
                stroke-width: 2.5;
                fill: none;
                stroke-linecap: round;
                stroke-dasharray: 0.014 0.986;
                animation: dp-sweep 6.5s linear infinite;
                filter: drop-shadow(0 0 6px rgba(85, 230, 161, 0.8));
                vector-effect: non-scaling-stroke;
            }

            @keyframes dp-sweep {
                from {
                    stroke-dashoffset: 0;
                }
                to {
                    stroke-dashoffset: -1;
                }
            }

            /* ══ BODY / RECORDS ══ */
            .dp-body {
                background: var(--dp-paper);
                padding: 68px 0 20px;
            }

            .dp-card {
                background: var(--dp-surface);
                border: 1px solid var(--dp-line);
                border-radius: 20px;
                padding: 26px;
                margin-bottom: 20px;
                box-shadow: 0 2px 10px rgba(12, 43, 28, 0.04);
            }

            .dp-card-head {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 18px;
                padding-bottom: 14px;
                border-bottom: 1px solid var(--dp-line);
            }

            .dp-card-head .ic {
                width: 38px;
                height: 38px;
                flex-shrink: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: #eaf3ee;
                color: var(--dp-pine);
                font-size: 17px;
            }

            .dp-card-head h3 {
                font-family: var(--font-display);
                font-weight: 500;
                font-size: 1.35rem;
                color: var(--dp-heading);
                margin: 0;
                line-height: 1.2;
            }

            .dp-card p,
            .dp-card .dp-prose {
                font-size: 15px;
                line-height: 1.8;
                color: var(--dp-body);
                margin-bottom: 0;
            }

            /* Education timeline */
            .dp-timeline {
                position: relative;
                padding-left: 26px;
            }

            .dp-timeline::before {
                content: '';
                position: absolute;
                left: 6px;
                top: 6px;
                bottom: 6px;
                width: 1px;
                background: var(--dp-line);
            }

            .dp-timeline-item {
                position: relative;
                padding-bottom: 22px;
            }

            .dp-timeline-item:last-child {
                padding-bottom: 0;
            }

            .dp-timeline-item::before {
                content: '';
                position: absolute;
                left: -26px;
                top: 5px;
                width: 13px;
                height: 13px;
                border-radius: 50%;
                background: var(--dp-surface);
                border: 3px solid var(--dp-pine);
                box-shadow: 0 0 0 3px rgba(0, 135, 81, 0.12);
            }

            .dp-timeline-item .year {
                font-family: var(--dp-mono);
                font-size: 12px;
                font-weight: 600;
                color: var(--dp-pine);
                letter-spacing: 0.04em;
                margin-bottom: 4px;
            }

            .dp-timeline-item .title {
                font-weight: 700;
                font-size: 15px;
                color: var(--dp-heading);
                margin-bottom: 3px;
            }

            .dp-timeline-item .desc {
                font-size: 13.5px;
                color: var(--dp-body);
                line-height: 1.65;
            }

            .dp-timeline-item .desc+.desc {
                margin-top: 2px;
            }

            /* Tags / check lists */
            .dp-tag {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 15px;
                border-radius: 999px;
                background: var(--dp-paper);
                border: 1px solid var(--dp-line);
                font-size: 13px;
                font-weight: 500;
                color: var(--dp-heading);
            }

            .dp-tag i {
                color: var(--dp-pine);
                font-size: 11px;
            }

            .dp-check-list {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .dp-check-item {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 11px 13px;
                border-radius: 12px;
                background: var(--dp-paper);
                border: 1px solid var(--dp-line);
                font-size: 13.5px;
                font-weight: 500;
                color: var(--dp-heading);
            }

            .dp-check-item i {
                color: var(--dp-pine);
                font-size: 13px;
                flex-shrink: 0;
            }

            /* Request callback form */
            .dp-form-shell {
                background: linear-gradient(150deg, var(--dp-ink) 0%, var(--dp-ink-2) 60%, var(--dp-ink-3) 100%);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .dp-form-shell .dp-card-head h3 {
                color: #fff;
            }

            .dp-form-shell .dp-card-head .ic {
                background: rgba(85, 230, 161, 0.14);
                color: var(--dp-pulse);
            }

            .dp-form-shell .dp-card-head {
                border-bottom-color: rgba(255, 255, 255, 0.1);
            }

            .dp-form-shell .form-label {
                font-family: var(--dp-mono);
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.55);
            }

            .dp-form-shell .form-control {
                border: 1.5px solid rgba(255, 255, 255, 0.16);
                background: rgba(255, 255, 255, 0.06);
                color: #fff;
                border-radius: 12px;
                padding: 12px 14px;
                font-size: 14px;
            }

            .dp-form-shell .form-control::placeholder {
                color: rgba(255, 255, 255, 0.4);
            }

            .dp-form-shell .form-control:focus {
                background: rgba(255, 255, 255, 0.1);
                border-color: var(--dp-pulse);
                box-shadow: 0 0 0 4px rgba(85, 230, 161, 0.14);
                color: #fff;
            }

            .dp-btn.light {
                background: var(--dp-pulse);
                color: var(--dp-ink);
                border: 0;
                box-shadow: 0 10px 26px rgba(85, 230, 161, 0.3);
            }

            .dp-btn.light:hover {
                background: #7ef0b9;
                box-shadow: 0 14px 32px rgba(85, 230, 161, 0.42);
            }

            .dp-quick-note {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 12.5px;
                color: rgba(255, 255, 255, 0.6);
                margin-bottom: 16px;
            }

            .dp-quick-note i {
                color: var(--dp-pulse);
            }

            /* ══ REQUEST CALLBACK MODAL ══ */
            .modal-backdrop {
                --bs-backdrop-bg: rgba(12, 43, 28, 0.55);
            }

            .dp-modal .modal-content {

                color: var(--dp-body);
                box-shadow: 0 30px 70px rgba(12, 43, 28, 0.22);
            }

            .dp-modal .modal-header {
                display: flex;
                align-items: center;
                gap: 12px;
                border-bottom: 1px solid var(--dp-line);
                padding: 22px 26px 16px;
            }

            .dp-modal .modal-header .ic {
                width: 38px;
                height: 38px;
                flex-shrink: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: #eaf3ee;
                color: var(--dp-pine);
                font-size: 17px;
            }

            .dp-modal .modal-title {
                font-family: var(--font-display);
                font-weight: 500;
                font-size: 1.35rem;
                color: var(--dp-heading);
                line-height: 1.25;
                margin: 0;
                flex: 1;
            }

            .dp-modal .btn-close {
                margin: 0;
                padding: 8px;
                flex-shrink: 0;
            }

            .dp-modal .modal-body {
                padding: 22px 26px 26px;
            }

            .dp-modal .form-label {
                font-family: var(--dp-mono);
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: var(--dp-faint);
            }

            .dp-modal .form-control {
                border: 1.5px solid var(--gray-200);
                background: var(--gray-50);
                color: var(--dp-heading);
                border-radius: 10px;
                padding: 12px 16px;
                font-size: 14px;
            }

            .dp-modal .form-control::placeholder {
                color: var(--gray-400);
            }

            .dp-modal .form-control:focus {
                background: var(--dp-surface);
                border-color: var(--dp-pine);
                box-shadow: 0 0 0 4px rgba(0, 135, 81, 0.12);
                color: var(--dp-heading);
            }

            .dp-modal form .form-control.error {
                border-color: #dc495a;
                background: #fff5f5;
            }

            .dp-modal form .error {
                color: #dc495a;
                font-size: 12px;
                line-height: 1.5;
                display: block;
                margin-top: 5px;
            }

            .dp-modal form .error.invalid {
                color: #dc495a;
            }

            .dp-modal .dp-quick-note {
                display: flex;
                align-items: center;
                gap: 8px;
                background: #ecfdf5;
                color: #047857;
                padding: 8px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 600;
                margin-bottom: 18px;
            }

            .dp-modal .dp-quick-note i {
                color: #047857;
            }



            /* ══ STICKY RAIL ══ */
            .dp-rail {
                position: sticky;
                top: calc(96px + var(--top-strip-height));
            }

            .dp-rail-card {
                background: var(--dp-surface);
                border: 1px solid var(--dp-line);
                border-radius: 20px;
                padding: 22px;
                margin-bottom: 18px;
                box-shadow: 0 2px 10px rgba(12, 43, 28, 0.04);
            }

            .dp-rail-card .rail-label {
                font-family: var(--dp-mono);
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: var(--dp-faint);
                margin-bottom: 14px;
            }

            .dp-consult-summary {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 16px;
                padding-bottom: 16px;
                border-bottom: 1px dashed var(--dp-line);
            }

            .dp-consult-summary .fee {
                font-family: var(--dp-mono);
                font-size: 1.9rem;
                font-weight: 600;
                color: var(--dp-pine);
                line-height: 1;
            }

            .dp-consult-summary .fee small {
                font-family: var(--dp-mono);
                font-size: 11px;
                color: var(--dp-faint);
                font-weight: 400;
            }

            .dp-rating-line {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--dp-body);
            }

            .dp-rating-line .stars {
                color: var(--dp-gold);
                font-size: 12px;
                display: inline-flex;
                gap: 1px;
            }

            .dp-rating-line .num {
                font-family: var(--dp-mono);
                font-weight: 600;
                color: var(--dp-heading);
            }

            .dp-rail-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                width: 100%;
                border-radius: 999px;
                padding: 13px 18px;
                font-size: 13.5px;
                font-weight: 700;
                text-decoration: none;
                transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
                margin-bottom: 10px;
            }

            .dp-rail-btn:hover {
                transform: translateY(-2px);
            }

            .dp-rail-btn.solid {
                background: var(--dp-pine);
                color: #fff;
                box-shadow: 0 8px 22px rgba(0, 135, 81, 0.3);
            }

            .dp-rail-btn.solid:hover {
                background: var(--dp-pine-deep);
            }

            .dp-rail-btn.ghost {
                border: 1.5px solid var(--dp-pine);
                color: var(--dp-pine);
                background: transparent;
            }

            .dp-rail-btn.ghost:hover {
                background: #eaf3ee;
            }

            .dp-rail-btn:last-child {
                margin-bottom: 0;
            }

            .dp-ledger {
                font-family: var(--dp-mono);
                font-size: 12px;
            }

            .dp-ledger .row-line {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                padding: 8px 0;
                border-bottom: 1px solid var(--dp-line);
                color: var(--dp-body);
            }

            .dp-ledger .row-line:last-child {
                border-bottom: 0;
                padding-bottom: 0;
            }

            .dp-ledger .k {
                color: var(--dp-faint);
                letter-spacing: 0.04em;
                text-transform: uppercase;
                font-size: 10.5px;
                padding-top: 2px;
            }

            .dp-ledger .v {
                color: var(--dp-heading);
                font-weight: 600;
                text-align: right;
            }

            .dp-hospital-line {
                display: flex;
                gap: 14px;
                align-items: center;
            }

            .dp-hospital-line .logo {
                width: 52px;
                height: 52px;
                flex-shrink: 0;
                border-radius: 14px;
                overflow: hidden;
                background: var(--dp-paper);
                border: 1px solid var(--dp-line);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .dp-hospital-line .logo img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .dp-hospital-line .h-name {
                font-weight: 700;
                font-size: 14px;
                color: var(--dp-heading);
                line-height: 1.35;
                margin-bottom: 2px;
            }

            .dp-hospital-line .h-addr {
                font-size: 12.5px;
                color: var(--dp-body);
                display: flex;
                align-items: center;
                gap: 5px;
            }

            .dp-hospital-line .h-addr i {
                color: var(--dp-pine);
                font-size: 11px;
            }

            .dp-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--dp-pine);
                text-decoration: none;
                margin-top: 10px;
                transition: color 0.25s ease;
            }

            .dp-link:hover {
                color: var(--dp-pine-deep);
            }

            .dp-contact-line {
                display: flex;
                align-items: flex-start;
                gap: 11px;
                padding: 9px 0;
                font-size: 13.5px;
                color: var(--dp-body);
            }

            .dp-contact-line:first-child {
                padding-top: 0;
            }

            .dp-contact-line i {
                color: var(--dp-pine);
                margin-top: 3px;
            }

            .dp-contact-line a {
                color: var(--dp-body);
                text-decoration: none;
                transition: color 0.25s ease;
            }

            .dp-contact-line a:hover {
                color: var(--dp-pine);
            }

            /* Full profile prose */
            .dp-prose h1,
            .dp-prose h2,
            .dp-prose h3 {
                font-family: var(--font-display);
                font-weight: 500;
                color: var(--dp-heading);
            }

            .dp-prose h2 {
                font-size: 1.3rem;
                margin: 22px 0 10px;
            }

            .dp-prose h3 {
                font-size: 1.1rem;
                margin: 18px 0 8px;
            }

            .dp-prose p {
                margin-bottom: 14px;
            }

            .dp-prose ul,
            .dp-prose ol {
                margin-bottom: 14px;
                padding-left: 20px;
            }

            .dp-prose li {
                margin-bottom: 6px;
            }

            .dp-prose img {
                max-width: 100%;
                border-radius: 12px;
            }

            /* ══ CTA BAND ══ */
            .dp-cta {
                background:
                    radial-gradient(circle at 88% 20%, rgba(85, 230, 161, 0.14), transparent 34%),
                    radial-gradient(circle at 6% 86%, rgba(0, 135, 81, 0.35), transparent 40%),
                    linear-gradient(160deg, var(--dp-ink) 0%, var(--dp-ink-2) 60%, var(--dp-ink-3) 100%);
                border-radius: 26px;
                padding: 52px 30px;
                text-align: center;
                color: #fff;
                position: relative;
                overflow: hidden;
                margin-bottom: 20px;
            }

            .dp-cta::after {
                content: '';
                position: absolute;
                inset: 0;
                background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
                background-size: 26px 26px;
                pointer-events: none;
            }

            .dp-cta>* {
                position: relative;
                z-index: 1;
            }

            .dp-cta h2 {
                font-family: var(--font-display);
                font-weight: 500;
                font-size: clamp(1.6rem, 3vw, 2.3rem);
                color: #fff;
                margin-bottom: 12px;
            }

            .dp-cta p {
                color: rgba(255, 255, 255, 0.72);
                max-width: 560px;
                margin: 0 auto 26px;
                font-size: 15px;
                line-height: 1.8;
            }

            .dp-cta-actions {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .dp-btn.outline-light {
                border: 1.5px solid rgba(255, 255, 255, 0.38);
                color: #fff;
                background: transparent;
            }

            .dp-btn.outline-light:hover {
                border-color: #fff;
                color: #fff;
            }

            /* ══ RELATED DOCTORS ══ */
            .dp-related {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
            }

            .dp-rel-card {
                background: var(--dp-surface);
                border: 1px solid var(--dp-line);
                border-radius: 18px;
                overflow: hidden;
                transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
                height: 100%;
            }

            .dp-rel-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 40px rgba(12, 43, 28, 0.1);
                border-color: var(--dp-pine);
            }

            .dp-rel-cover {
                position: relative;
                aspect-ratio: 4 / 3.6;
                overflow: hidden;
                background: var(--dp-paper);
            }

            .dp-rel-cover img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top center;
                display: block;
                transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .dp-rel-card:hover .dp-rel-cover img {
                transform: scale(1.06);
            }

            .dp-rel-spec {
                position: absolute;
                left: 10px;
                bottom: 10px;
                padding: 5px 12px;
                border-radius: 999px;
                background: rgba(6, 25, 15, 0.78);
                backdrop-filter: blur(6px);
                color: var(--dp-pulse);
                font-family: var(--dp-mono);
                font-size: 9.5px;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .dp-rel-body {
                padding: 15px 16px;
            }

            .dp-rel-name {
                font-family: var(--font-display);
                font-weight: 500;
                font-size: 1.02rem;
                color: var(--dp-heading);
                margin-bottom: 6px;
                line-height: 1.25;
            }

            .dp-rel-meta {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 12px;
                color: var(--dp-faint);
                margin-bottom: 12px;
            }

            .dp-rel-meta .stars {
                color: var(--dp-gold);
                font-size: 10px;
                display: inline-flex;
                gap: 1px;
            }

            .dp-rel-meta .num {
                font-family: var(--dp-mono);
                font-weight: 600;
                color: var(--dp-heading);
            }

            .dp-rel-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 700;
                color: var(--dp-pine);
                text-decoration: none;
            }

            .dp-rel-link:hover {
                color: var(--dp-pine-deep);
            }

            /* ══ RESPONSIVE ══ */
            @media (max-width: 991.98px) {
                .dp-hero {
                    padding: calc(100px + var(--top-strip-height)) 0 84px;
                }

                .dp-portrait-wrap {
                    margin-left: 0;
                    margin-top: 36px;
                    max-width: 460px;
                }

                .dp-consult-card {
                    left: 18px;
                    bottom: 18px;
                }

                .dp-rail {
                    position: static;
                }

                .dp-related {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (max-width: 575.98px) {
                .dp-hero {
                    padding: calc(88px + var(--top-strip-height)) 0 76px;
                }

                .dp-card {
                    padding: 20px;
                }

                .dp-check-list {
                    grid-template-columns: 1fr;
                }

                .dp-consult-card {
                    left: 14px;
                    right: 14px;
                    bottom: 14px;
                    min-width: 0;
                }

                .dp-cta {
                    padding: 40px 20px;
                }

                .dp-related {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 12px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .dp-ecg-sweep,
                .dp-ecg-tail {
                    animation: none;
                    stroke-dasharray: none;
                }

                .dp-portrait-img,
                .dp-rel-cover img,
                .dp-btn,
                .dp-rail-btn,
                .dp-rel-card {
                    transition: none;
                }
            }

            .dp-video {
                position: relative;
                padding-bottom: 56.25%;
                height: 0;
                overflow: hidden;
                border-radius: .6rem;
                background: #000;
                box-shadow: 0 6px 18px rgb(0 0 0 / .10);
            }

            .dp-video iframe {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                border: 0;
            }

            .dp-video-title {
                margin-top: .5rem;
                font-weight: 600;
                font-size: .95rem;
            }
        </style>
    @endsection


    <div class="dp-page">

        {{-- ===== HERO ===== --}}
        <section class="dp-hero">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <div class="dp-crumb fade-up">
                        <a href="{{ route('home') }}">Home</a>
                        <span class="sep">/</span>
                        <a href="{{ route('front.doctors.index') }}">Doctors</a>
                        <span class="sep">/</span>
                        <span class="here">{{ $doctor->full_name }}</span>
                    </div>
                </nav>

                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <div class="dp-eyebrow fade-up">Doctor profile</div>
                        <h1 class="dp-hero-name fade-up">{{ $doctor->full_name }}</h1>

                        @if ($specialtyNames)
                            <div class="dp-hero-designation fade-up">
                                {!! $specialtyNames[0] !!}
                                @if (count($specialtyNames) > 1)
                                    <span class="dot">&middot;</span>
                                    {{ implode(' · ', array_slice($specialtyNames, 1)) }}
                                @endif
                            </div>
                        @endif

                        <p class="dp-hero-desc fade-up">
                            {!! $doctor->short_description
                                ? Str::limit(strip_tags($doctor->short_description), 220)
                                : 'Consultant physician committed to accurate diagnosis and personalised treatment, working with a coordinated specialist team.' !!}
                        </p>

                        <div class="dp-chip-row fade-up">
                            @if ($doctor->rating)
                                <div class="dp-chip">
                                    <span class="stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= floor($doctor->rating))
                                                <i class="bi bi-star-fill"></i>
                                            @elseif($i - $doctor->rating < 1)
                                                <i class="bi bi-star-half"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </span>
                                    <span class="num">{{ number_format($doctor->rating, 1) }}</span>
                                    <span>patient rating</span>
                                </div>
                            @endif
                            <div class="dp-chip"><i class="bi bi-patch-check-fill"></i> Verified specialist</div>
                            @if ($doctor->featured)
                                <div class="dp-chip"><i class="bi bi-award-fill"></i> Featured consultant</div>
                            @endif
                        </div>

                        <div class="dp-hero-actions fade-up">
                            <a class="dp-btn solid" href="#dpRequestModal" data-bs-toggle="modal"
                                data-bs-target="#dpRequestModal"><i class="bi bi-calendar-check"></i> Request a callback</a>
                            <a class="dp-btn ghost" href="tel:{{ $doctor->phone ?? $template->phone ?? '#' }}"><i
                                    class="bi bi-telephone"></i> Call the clinic</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="dp-portrait-wrap fade-up">
                            <div class="dp-portrait-frame">
                                <img class="dp-portrait-img"
                                    src="{{ $doctor->profile_image ? asset($doctor->profile_image) : asset('upload/no_image_doctor.png') }}"
                                    alt="{{ $doctor->full_name }}" />
                            </div>
                            <div class="dp-portrait-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                            <div class="dp-consult-card">
                                <div class="cc-label">Consultation fee</div>
                                <div class="cc-row">
                                    <div>
                                        <span class="cc-price">{{ MONEY }}{{ number_format($doctor->consultation_price ?? 0) }}</span>
                                        <span class="cc-per"> / visit</span>
                                    </div>
                                    <a class="cc-book" href="#dpRequestModal" data-bs-toggle="modal"
                                        data-bs-target="#dpRequestModal">Book now <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ECG vitals line --}}
            <svg class="dp-ecg" viewBox="0 0 1300 64" preserveAspectRatio="none" aria-hidden="true"
                focusable="false">
                <path class="dp-ecg-trace" pathLength="1"
                    d="M0 32 H58 L68 32 L72 27 L76 33 L80 32 H118 L128 32 L134 8 L142 56 L150 32 H188 L194 32 L200 25 L206 30 L212 32 H260 M260 32 H318 L328 32 L332 27 L336 33 L340 32 H378 L388 32 L394 8 L402 56 L410 32 H448 L454 32 L460 25 L466 30 L472 32 H520 M520 32 H578 L588 32 L592 27 L596 33 L600 32 H638 L648 32 L654 8 L662 56 L670 32 H708 L714 32 L720 25 L726 30 L732 32 H780 M780 32 H838 L848 32 L852 27 L856 33 L860 32 H898 L908 32 L914 8 L922 56 L930 32 H968 L974 32 L980 25 L986 30 L992 32 H1040 M1040 32 H1098 L1108 32 L1112 27 L1116 33 L1120 32 H1158 L1168 32 L1174 8 L1182 56 L1190 32 H1228 L1234 32 L1240 25 L1246 30 L1252 32 H1300" />
                <path class="dp-ecg-tail" pathLength="1"
                    d="M0 32 H58 L68 32 L72 27 L76 33 L80 32 H118 L128 32 L134 8 L142 56 L150 32 H188 L194 32 L200 25 L206 30 L212 32 H260 M260 32 H318 L328 32 L332 27 L336 33 L340 32 H378 L388 32 L394 8 L402 56 L410 32 H448 L454 32 L460 25 L466 30 L472 32 H520 M520 32 H578 L588 32 L592 27 L596 33 L600 32 H638 L648 32 L654 8 L662 56 L670 32 H708 L714 32 L720 25 L726 30 L732 32 H780 M780 32 H838 L848 32 L852 27 L856 33 L860 32 H898 L908 32 L914 8 L922 56 L930 32 H968 L974 32 L980 25 L986 30 L992 32 H1040 M1040 32 H1098 L1108 32 L1112 27 L1116 33 L1120 32 H1158 L1168 32 L1174 8 L1182 56 L1190 32 H1228 L1234 32 L1240 25 L1246 30 L1252 32 H1300" />
                <path class="dp-ecg-sweep" pathLength="1"
                    d="M0 32 H58 L68 32 L72 27 L76 33 L80 32 H118 L128 32 L134 8 L142 56 L150 32 H188 L194 32 L200 25 L206 30 L212 32 H260 M260 32 H318 L328 32 L332 27 L336 33 L340 32 H378 L388 32 L394 8 L402 56 L410 32 H448 L454 32 L460 25 L466 30 L472 32 H520 M520 32 H578 L588 32 L592 27 L596 33 L600 32 H638 L648 32 L654 8 L662 56 L670 32 H708 L714 32 L720 25 L726 30 L732 32 H780 M780 32 H838 L848 32 L852 27 L856 33 L860 32 H898 L908 32 L914 8 L922 56 L930 32 H968 L974 32 L980 25 L986 30 L992 32 H1040 M1040 32 H1098 L1108 32 L1112 27 L1116 33 L1120 32 H1158 L1168 32 L1174 8 L1182 56 L1190 32 H1228 L1234 32 L1240 25 L1246 30 L1252 32 H1300" />
            </svg>
        </section>

        {{-- ===== RECORDS ===== --}}
        <section class="dp-body">
            <div class="container">
                <div class="row g-4">
                    {{-- Sticky action rail --}}
                    <div class="col-lg-4">
                        <div class="dp-rail">
                            <div class="dp-rail-card fade-up">
                                <div class="rail-label">Consultation</div>
                                <div class="dp-consult-summary">
                                    <span class="fee">{{ MONEY }}{{ number_format($doctor->consultation_price ?? 0) }}<small>
                                            / visit</small></span>
                                    @if ($doctor->rating)
                                        <span class="dp-rating-line">
                                            <span class="stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= floor($doctor->rating))
                                                        <i class="bi bi-star-fill"></i>
                                                    @elseif($i - $doctor->rating < 1)
                                                        <i class="bi bi-star-half"></i>
                                                    @else
                                                        <i class="bi bi-star"></i>
                                                    @endif
                                                @endfor
                                            </span>
                                            <span class="num">{{ number_format($doctor->rating, 1) }}</span>
                                        </span>
                                    @endif
                                </div>
                                <a class="dp-rail-btn solid" href="#dpRequestModal" data-bs-toggle="modal"
                                    data-bs-target="#dpRequestModal"><i class="bi bi-calendar-check"></i>
                                    Request a callback</a>
                                <a class="dp-rail-btn ghost"
                                    href="tel:{{ $doctor->phone ?? $template->phone ?? '#' }}"><i
                                        class="bi bi-telephone"></i> Call the clinic</a>
                            </div>

                            @php
                                $educationsCount = $doctor->educations()->get()->count();
                                $workExperiencesCount = $doctor->workExperiences()->get()->count();
                            @endphp
                            @if ($specialtyNames || $serviceNames || $doctor->gender)
                                <div class="dp-rail-card fade-up">
                                    <div class="rail-label">At a glance</div>
                                    <div class="dp-ledger">
                                        @if ($doctor->gender)
                                            <div class="row-line"><span class="k">Gender</span><span
                                                    class="v">{{ ucfirst($doctor->gender) }}</span></div>
                                        @endif
                                        @if ($specialtyNames)
                                            <div class="row-line"><span class="k">Specialties</span><span
                                                    class="v">{{ count($specialtyNames) }}</span></div>
                                        @endif
                                        @if ($serviceNames)
                                            <div class="row-line"><span class="k">Treatments</span><span
                                                    class="v">{{ count($serviceNames) }}</span></div>
                                        @endif
                                        @if ($educationsCount)
                                            <div class="row-line"><span class="k">Qualifications</span><span
                                                    class="v">{{ $educationsCount }}</span></div>
                                        @endif
                                        @if ($workExperiencesCount)
                                            <div class="row-line"><span class="k">Experience</span><span
                                                    class="v">{{ $workExperiencesCount }}</span></div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if ($doctor->hospital)
                                <div class="dp-rail-card fade-up">
                                    <div class="rail-label">Practising at</div>
                                    <div class="dp-hospital-line">
                                        <div class="logo">
                                            <img src="{{ $doctor->hospital->logo
                                                ? asset($doctor->hospital->logo)
                                                : asset('upload/no_image_doctor.png') }}"
                                                alt="{{ $doctor->hospital->name }}" />
                                        </div>
                                        <div>
                                            <div class="h-name">{{ $doctor->hospital->name }}</div>
                                            @if ($doctor->hospital->address)
                                                <div class="h-addr"><i class="bi bi-geo-alt"></i>
                                                    {{ Str::limit($doctor->hospital->address, 42) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <a class="dp-link"
                                        href="{{ route('front.hospitals.show', $doctor->hospital->slug) }}">View hospital <i
                                            class="bi bi-arrow-right"></i></a>
                                </div>
                            @endif

                            @if ($doctor->phone || $doctor->email)
                                <div class="dp-rail-card fade-up">
                                    <div class="rail-label">Contact</div>
                                    @if ($doctor->phone)
                                        <div class="dp-contact-line"><i class="bi bi-telephone"></i><a
                                                href="tel:{{ $doctor->phone }}">{{ $doctor->phone }}</a></div>
                                    @endif
                                    @if ($doctor->email)
                                        <div class="dp-contact-line"><i class="bi bi-envelope"></i><a
                                                href="mailto:{{ $doctor->email }}">{{ $doctor->email }}</a></div>
                                    @endif
                                    @if ($doctor->address)
                                        <div class="dp-contact-line"><i class="bi bi-geo-alt"></i>
                                            <span>{{ $doctor->address }}</span></div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Main column --}}
                    <div class="col-lg-8">
                        @if ($doctor->short_description || $doctor->bio)
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-person-badge"></i></span>
                                    <h3>About {{ $doctor->full_name }}</h3>
                                </div>
                                <p class="dp-prose">
                                    {{ $doctor->short_description ? strip_tags($doctor->short_description) : Str::limit(strip_tags($doctor->bio), 600) }}
                                </p>
                            </div>
                        @endif

                        @php
                            $educations = $doctor->educations()->get();
                        @endphp
                        @if ($educations->isNotEmpty())
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-mortarboard"></i></span>
                                    <h3>Education &amp; training</h3>
                                </div>
                                <div class="dp-timeline">
                                    @foreach ($educations as $edu)
                                        <div class="dp-timeline-item">
                                            @if ($edu->year_completed)
                                                <div class="year">{{ $edu->year_completed }}</div>
                                            @endif
                                            <div class="title">{{ $edu->degree }}</div>
                                            @if ($edu->institution)
                                                <div class="desc">{{ $edu->institution }}</div>
                                            @endif
                                            @if ($edu->text)
                                                <div class="desc">{{ $edu->text }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @php
                            $workExperiences = $doctor->workExperiences()->get();
                        @endphp
                        @if ($workExperiences->isNotEmpty())
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-briefcase"></i></span>
                                    <h3>Work experience</h3>
                                </div>
                                <div class="dp-timeline">
                                    @foreach ($workExperiences as $work)
                                        @php
                                            $period = $work->start_year
                                                ? $work->start_year.($work->end_year ? ' - '.$work->end_year : ' - Present')
                                                : ($work->end_year ?? '');
                                        @endphp
                                        <div class="dp-timeline-item">
                                            @if ($period)
                                                <div class="year">{{ $period }}</div>
                                            @endif
                                            <div class="title">{{ $work->title }}</div>
                                            @if ($work->organization)
                                                <div class="desc">{{ $work->organization }}</div>
                                            @endif
                                            @if ($work->description)
                                                <div class="desc">{{ $work->description }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($specialtyNames)
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-grid-3x3-gap"></i></span>
                                    <h3>Specializations</h3>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($specialtyNames as $name)
                                        <span class="dp-tag"><i class="bi bi-check2"></i>{{ $name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($serviceNames)
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-heart-pulse"></i></span>
                                    <h3>Services &amp; treatments</h3>
                                </div>
                                <div class="dp-check-list">
                                    @foreach ($serviceNames as $name)
                                        <div class="dp-check-item"><i class="bi bi-check-circle-fill"></i>{{ $name }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($doctor->text)
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-file-text"></i></span>
                                    <h3>Full profile</h3>
                                </div>
                                <div class="dp-prose">
                                    {!! $doctor->text !!}
                                </div>
                            </div>
                        @endif

                        @php
                            $videos = $doctor->videos()->where('status', 0)->get();
                        @endphp
                        @if ($videos->isNotEmpty())
                            <div class="dp-card fade-up">
                                <div class="dp-card-head">
                                    <span class="ic"><i class="bi bi-play-circle"></i></span>
                                    <h3>Videos</h3>
                                </div>
                                <div class="row g-3">
                                    @foreach ($videos as $video)
                                        @php
                                            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w-]{11})/', $video->url, $matches);
                                            $videoId = $matches[1] ?? null;
                                        @endphp
                                        @if ($videoId)
                                            <div class="col-md-6">
                                                <div class="dp-video">
                                                    <iframe loading="lazy" allowfullscreen
                                                        src="https://www.youtube.com/embed/{{ $videoId }}"
                                                        title="{{ $video->title }}"></iframe>
                                                </div>
                                                @if ($video->title)
                                                    <div class="dp-video-title">{{ $video->title }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- CTA band --}}
                        <div class="dp-cta fade-up">
                            <h2>Ready to consult {{ $doctor->full_name }}?</h2>
                            <p>Tell us about the condition and a coordinator will arrange the consultation, shortlist the
                                right specialists, and guide the next step.</p>
                            <div class="dp-cta-actions">
                                <a class="dp-btn light" href="#dpRequestModal" data-bs-toggle="modal"
                                    data-bs-target="#dpRequestModal"><i class="bi bi-calendar-check"></i> Request a
                                    callback</a>
                                <a class="dp-btn outline-light"
                                    href="tel:{{ $doctor->phone ?? $template->phone ?? '#' }}"><i
                                        class="bi bi-telephone"></i> Call now</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Related doctors --}}
                @if ($relatedDoctors->isNotEmpty())
                    <div class="mt-5 fade-up">
                        <div class="dp-card">
                            <div class="dp-card-head">
                                <span class="ic"><i class="bi bi-people"></i></span>
                                <h3>More specialists</h3>
                            </div>
                            <div class="dp-related">
                                @foreach ($relatedDoctors as $related)
                                    <div class="dp-rel-card">
                                        <div class="dp-rel-cover">
                                            <img src="{{ $related->profile_image
                                                ? asset($related->profile_image)
                                                : asset('upload/no_image_doctor.png') }}"
                                                alt="{{ $related->full_name }}" />
                                            @php
                                                $relSpec = $related->specialties()->first()?->name;
                                            @endphp
                                            @if ($relSpec)
                                                <div class="dp-rel-spec">{{ $relSpec }}</div>
                                            @endif
                                        </div>
                                        <div class="dp-rel-body">
                                            <div class="dp-rel-name">{{ $related->full_name }}</div>
                                            <div class="dp-rel-meta">
                                                @if ($related->rating)
                                                    <span class="stars">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= floor($related->rating))
                                                                <i class="bi bi-star-fill"></i>
                                                            @elseif($i - $related->rating < 1)
                                                                <i class="bi bi-star-half"></i>
                                                            @else
                                                                <i class="bi bi-star"></i>
                                                            @endif
                                                        @endfor
                                                    </span>
                                                    <span class="num">{{ number_format($related->rating, 1) }}</span>
                                                @endif
                                            </div>
                                            <a class="dp-rel-link"
                                                href="{{ route('front.doctors.show', $related->slug) }}">View profile <i
                                                    class="bi bi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    {{-- Request callback modal --}}
    <div class="modal fade dp-modal" id="dpRequestModal" tabindex="-1"
        aria-labelledby="dpRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="ic"><i class="bi bi-chat-heart"></i></span>
                    <div class="modal-title" id="dpRequestModalLabel">Talk to {{ $doctor->full_name }}'s care team</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="dp-quick-note"><i class="bi bi-lightning-charge-fill"></i> A care coordinator reaches out
                        within 2 hours to confirm your consultation.</div>
                    <form method="POST" action="{{ route('front.enquiry.send') }}">
                        @csrf
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Patient name</label>

                                <input type="text" name="patient_name" class="form-control"
                                    placeholder="Full name" />
                                <x-form.input-error :messages="$errors->get('patient_name')" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">WhatsApp number</label>
                                <input type="tel" name="whatsapp_number" class="form-control"
                                    placeholder="With country code" />
                                <x-form.input-error :messages="$errors->get('whatsapp_number')" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Country</label>
                                <input type="text" name="country_name" class="form-control"
                                    placeholder="Where are you contacting from?" value="India" />
                                <x-form.input-error :messages="$errors->get('country_name')" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Condition</label>
                                <textarea name="treatment_history" class="form-control" rows="3"
                                    placeholder="Describe your condition or the reason for consultation..."></textarea>
                                <x-form.input-error :messages="$errors->get('treatment_history')" />
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-success"><i class="bi bi-send"></i> Send request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @section('script')
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
        <script>
            (function() {
                if (typeof jQuery === 'undefined' || !jQuery.fn.valid) {
                    return;
                }

                var form = jQuery('#dpRequestModal form');
                if (!form.length) {
                    return;
                }

                jQuery.validator.addMethod('whatsapp', function(value, element) {
                    return this.optional(element) || /^\+?[1-9]\d{6,14}$/.test(value);
                }, 'Please enter a valid WhatsApp number (7\u201315 digits).');

                form.validate({
                    rules: {
                        patient_name: {
                            required: true,
                            minlength: 2,
                            maxlength: 100
                        },
                        whatsapp_number: {
                            required: true,
                            whatsapp: true
                        },
                        country_name: {
                            required: true,
                            maxlength: 100
                        },
                        treatment_history: {
                            required: true,
                            minlength: 5
                        }
                    },
                    messages: {
                        patient_name: {
                            required: 'Please enter your full name.',
                            minlength: 'Please enter your full name (at least 2 characters).'
                        },
                        whatsapp_number: {
                            required: 'Please enter your WhatsApp number.'
                        },
                        country_name: {
                            required: 'Please enter your country.'
                        },
                        treatment_history: {
                            required: 'Please describe your condition.',
                            minlength: 'Please describe your condition briefly (at least 5 characters).'
                        }
                    },
                    errorElement: 'div',
                    errorClass: 'error',
                    highlight: function(element) {
                        jQuery(element).addClass('error');
                    },
                    unhighlight: function(element) {
                        jQuery(element).removeClass('error');
                    },
                    errorPlacement: function(error, element) {
                        error.insertAfter(element);
                    }
                });
            })();
        </script>
    @endsection
</x-front-layout>
