# BangunImpian Design Direction (DESIGN.md)

Design direction for BangunImpian architecture and construction services in Surabaya.

Reading this as: Architectural and construction service platform for homeowners and commercial clients in Surabaya, with a refined architectural craft aesthetic, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

## 1. Identity & Personality
- Character: Professional, grounded, technically precise, reliable, human.
- Tone of Voice: Direct, factual, confident without bragging. No AI marketing fluff, no exaggerated claims.
- Geographic Context: Surabaya and East Java, Indonesia.

## 2. Color Palette
- Primary Navy: `#0e1b2e` (Deep foundation, strength)
- Primary Mid Navy: `#162a45` (Headers, cards, structural elements)
- Accent Gold: `#b8943f` (Warm architectural craft, restrained use)
- Accent Light: `#e6c875` (Focus highlights, hover states)
- Neutral Dark: `#1a1a1a` (High legibility body text)
- Neutral Muted: `#4a5568` (Secondary information, meta captions)
- Surface Light: `#f8f6f2` (Warm architectural plaster background)
- Surface White: `#ffffff` (Card surfaces, clean containers)
- Border Subtle: `#e2e8f0` (Clean structural dividers)
- Semantic Success: `#1b7a43`
- Semantic Warning: `#b87408`
- Semantic Danger: `#b91c1c`
- Semantic Info: `#1d4ed8`

## 3. Typography
- Headings: 'Plus Jakarta Sans', sans-serif (Weights: 600, 700, 800) with 'Playfair Display' for editorial accents.
- Body: 'Plus Jakarta Sans', sans-serif (Weights: 400, 500, 600) for clean modern legibility.
- Line Height: 1.6 - 1.7 for prose, 1.2 - 1.3 for headlines.
- Heading Scale: clamp-based fluid typography.

## 4. Anti-Slop & Stop-Slop Guardrails
- FORBIDDEN: Em dash (`—`). Use commas, periods, colons, or parentheses.
- FORBIDDEN: Fake metrics, fictional testimonials, unverified claims.
- FORBIDDEN: Dead links (`href="#"`). All actions must lead to real routes, telephone, WhatsApp, or trigger dialogs.
- FORBIDDEN: AI marketing buzzwords ("revolutionary", "AI-powered", "seamless", "cutting-edge", "next-generation").
- REQUIRED: Minimum contrast ratio 4.5:1 (WCAG AA).
- REQUIRED: Minimum tap target 44px on mobile.
- REQUIRED: Full keyboard navigation (Tab, Enter, Space, Escape) with visible focus indicators.
- REQUIRED: Empty states, loading indicators, and error states on all data lists.

## 5. Accessibility Suite Standards
- Skip to main content link on every page.
- Keyboard accessible navigation with clear focus outlines (`outline: 2px solid #b8943f; outline-offset: 2px;`).
- Accessibility toolbar with:
  - Font scaling (Normal, Medium +15%, Large +30%)
  - High Contrast mode (enhanced dark background with high-contrast text)
  - Dyslexia-friendly font toggle
  - Underline all links toggle
  - Reduced motion mode toggle
