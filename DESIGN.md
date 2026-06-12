---
name: Academic Clarity
colors:
  surface: '#faf9fe'
  surface-dim: '#dad9de'
  surface-bright: '#faf9fe'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f4f3f8'
  surface-container: '#eeedf2'
  surface-container-high: '#e9e7ec'
  surface-container-highest: '#e3e2e7'
  on-surface: '#1a1b1f'
  on-surface-variant: '#44474f'
  inverse-surface: '#2f3034'
  inverse-on-surface: '#f1f0f5'
  outline: '#747780'
  outline-variant: '#c4c6d1'
  surface-tint: '#435e93'
  primary: '#00183e'
  on-primary: '#ffffff'
  primary-container: '#0b2c5f'
  on-primary-container: '#7b95ce'
  inverse-primary: '#aec6ff'
  secondary: '#4f5f7b'
  on-secondary: '#ffffff'
  secondary-container: '#cdddff'
  on-secondary-container: '#52617e'
  tertiary: '#2f0f00'
  on-tertiary: '#ffffff'
  tertiary-container: '#501f00'
  on-tertiary-container: '#ce835a'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d8e2ff'
  primary-fixed-dim: '#aec6ff'
  on-primary-fixed: '#001a42'
  on-primary-fixed-variant: '#2a467a'
  secondary-fixed: '#d6e3ff'
  secondary-fixed-dim: '#b7c7e8'
  on-secondary-fixed: '#0a1c35'
  on-secondary-fixed-variant: '#374762'
  tertiary-fixed: '#ffdbca'
  tertiary-fixed-dim: '#ffb690'
  on-tertiary-fixed: '#331100'
  on-tertiary-fixed-variant: '#703715'
  background: '#faf9fe'
  on-background: '#1a1b1f'
  surface-variant: '#e3e2e7'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  khmer-headline:
    fontFamily: Kantumruy Pro
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.5'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  khmer-body:
    fontFamily: Kantumruy Pro
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.8'
  label-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1280px
  gutter: 24px
  margin-desktop: 64px
  margin-mobile: 20px
  stack-lg: 48px
  stack-md: 24px
  stack-sm: 12px
---

## Brand & Style

The design system is built for a high-end academic environment, blending the precision of modern SaaS tools like Notion with the refined elegance of Apple’s educational interfaces. The goal is to evoke a sense of focused intelligence, reliability, and modern prestige.

The style leans heavily into **Minimalism** and **Glassmorphism**. It prioritizes vast white space to reduce cognitive load during research, while using translucent layers to create a sense of physical depth. Cambodian identity is subtly integrated through minimalist geometric abstractions of the lotus flower, utilized as light watermark patterns or micro-indicators rather than heavy ornamental graphics.

The overall aesthetic response should be "Calm, Authoritative, and Frictionless."

## Colors

The palette is anchored by deep, scholarly navies to establish authority. The Primary Navy is used for key actions and branding, while the Secondary Navy provides depth for sidebars and headers. 

Gold is utilized sparingly as a "prestige accent"—reserved for highlighting featured collections, verified badges, or subtle border-top details. The background is a crisp, cool slate-white to ensure maximum readability and a fresh, modern feel.

**Functional Tints:**
- **Surface:** #FFFFFF (Pure white for cards against the off-white background)
- **Glass:** Primary White at 70% opacity with a 20px background blur.
- **Muted Text:** #64748B (For metadata and secondary information).

## Typography

This design system uses a dual-language typographic strategy. **Inter** handles all English text and UI labels, providing a systematic, neutral feel. For Khmer script, **Kantumruy Pro** is the primary choice due to its modern proportions and excellent legibility in digital interfaces.

**Usage Rules:**
- **Headlines:** Use tight letter-spacing for large English displays. Khmer headlines should maintain a slightly higher line-height to accommodate tall character clusters.
- **Hierarchy:** Use font weight rather than color to distinguish importance. Bold weights are reserved for navigation and section headers.
- **Mixed Language:** When Khmer and English appear in the same paragraph, ensure the Khmer text is scaled slightly (approx 110%) if needed to visually match the X-height of Inter.

## Layout & Spacing

The layout philosophy follows a **Fixed Grid** approach for desktop to maintain a premium, editorial feel, while transitioning to a fluid model for mobile.

- **Desktop:** 12-column grid with a 1280px max-width. Large 64px outer margins create a "framed" look for the content.
- **Rhythm:** An 8px base unit drives all spacing. For a "breathable" feel, section spacing defaults to 48px or 64px.
- **Negative Space:** Whitespace is treated as a functional element. Avoid crowding cards; allow gutters to be wide (24px+) to emphasize individual pieces of content.

## Elevation & Depth

Hierarchy is established through **Tonal Layers** and **Glassmorphism**.

1.  **Level 0 (Background):** #F8FAFC. The canvas.
2.  **Level 1 (Cards/Content):** Pure white with a very soft, 10% opacity navy shadow (Blur: 30px, Y: 10px).
3.  **Level 2 (Navigation/Overlays):** Glassmorphic surfaces. White at 70% opacity with a `backdrop-filter: blur(20px)`. These elements should have a 1px white border at 20% opacity to define their edges.
4.  **Accent Depth:** Subtle 2px Golden (#D9A441) top-borders are used on "Level 1" cards to denote featured status or "new arrival" sections.

## Shapes

The design system utilizes a generous **24px corner radius** for all major containers, including cards, search bars, and modal windows. This high degree of roundedness communicates friendliness and modern software sophistication.

Small components like buttons or tags use a "Pill" shape (fully rounded) to contrast against the larger structural containers. Geometric lotus patterns should be constructed of simple circles and arcs, kept as strokes (1px) rather than filled shapes.

## Components

- **Buttons:** Primary buttons are Solid Navy (#0B2C5F) with white text and a pill-shaped radius. Secondary buttons use a Glassmorphic style (transparent background, 1px navy border).
- **Search Bar:** A large, 64px tall input with a 24px radius. Uses a subtle inner shadow and a glassmorphic background when scrolled.
- **Cards:** White background, 24px radius, soft shadow. For book covers, use a 4px radius on the image itself to mimic a physical book spine.
- **Chips/Tags:** Used for categories (e.g., "History", "Science"). These are small, pill-shaped, with a light Navy tint (#0B2C5F at 5% opacity) and navy text.
- **Input Fields:** Minimalist. No bottom border; instead, a full 24px rounded light-grey stroke that turns Navy on focus.
- **Lotus Indicators:** A 16px geometric lotus icon used as a bullet point for lists or as a subtle watermark in the bottom-right corner of header sections.
- **Glass Navigation:** A sticky top header using the glassmorphic blur effect to keep the content visible as the user scrolls, maintaining a sense of space.