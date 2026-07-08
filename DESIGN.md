---
name: Apex Task Design System
colors:
  surface: '#13131b'
  surface-dim: '#13131b'
  surface-bright: '#393841'
  surface-container-lowest: '#0d0d15'
  surface-container-low: '#1b1b23'
  surface-container: '#1f1f27'
  surface-container-high: '#292932'
  surface-container-highest: '#34343d'
  on-surface: '#e4e1ed'
  on-surface-variant: '#c7c4d7'
  inverse-surface: '#e4e1ed'
  inverse-on-surface: '#303038'
  outline: '#908fa0'
  outline-variant: '#464554'
  surface-tint: '#c0c1ff'
  primary: '#c0c1ff'
  on-primary: '#1000a9'
  primary-container: '#8083ff'
  on-primary-container: '#0d0096'
  inverse-primary: '#494bd6'
  secondary: '#adc6ff'
  on-secondary: '#002e6a'
  secondary-container: '#0566d9'
  on-secondary-container: '#e6ecff'
  tertiary: '#ffb783'
  on-tertiary: '#4f2500'
  tertiary-container: '#d97721'
  on-tertiary-container: '#452000'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#e1e0ff'
  primary-fixed-dim: '#c0c1ff'
  on-primary-fixed: '#07006c'
  on-primary-fixed-variant: '#2f2ebe'
  secondary-fixed: '#d8e2ff'
  secondary-fixed-dim: '#adc6ff'
  on-secondary-fixed: '#001a42'
  on-secondary-fixed-variant: '#004395'
  tertiary-fixed: '#ffdcc5'
  tertiary-fixed-dim: '#ffb783'
  on-tertiary-fixed: '#301400'
  on-tertiary-fixed-variant: '#703700'
  background: '#13131b'
  on-background: '#e4e1ed'
  surface-variant: '#34343d'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '600'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
  code:
    fontFamily: JetBrains Mono
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  container-max: 1200px
  gutter: 24px
---

## Brand & Style

The design system is built for high-performance productivity, targeting developers, product managers, and power users who demand speed and clarity. The aesthetic is rooted in **Modern Minimalism**, drawing heavy inspiration from the utility-first interfaces of Vercel and Linear. 

The personality is "Technical Elegance"—it feels like a professional tool that stays out of the way until needed. We achieve this through:
- **Strict Dark Mode:** A focused environment that reduces eye strain during long work sessions.
- **Precision Layouts:** Tight density without sacrificing legibility.
- **Glassmorphism:** Using depth and translucency to maintain context in complex workflows.
- **Subtle Kinetic Feedback:** Micro-interactions that feel snappy and mechanical.

## Colors

The palette is anchored in a "Void Black" foundation to ensure maximum contrast for content. 

- **Foundation:** Use `#09090b` for the main canvas. This creates a deep, immersive experience.
- **Surfaces:** Use `#18181b` for cards and panels. Borders should use `#27272a` to define edges without high visual noise.
- **Accents:** The primary brand color is Indigo (`#6366f1`). Use the gradient sparingly for high-impact moments like "Create" buttons, active progress bars, or premium features.
- **Status:** Use industry-standard semantics: Emerald for success, Amber for warnings, and Rose for errors, but desaturate them slightly to fit the dark aesthetic.

## Typography

This design system utilizes **Inter** for all UI elements to ensure a neutral, highly readable experience across all resolutions. 

- **Hierarchy:** Use font weight rather than size to establish hierarchy. Headlines should be semi-bold (`600`) to stand out against the dark background.
- **Letter Spacing:** Apply tight tracking (`-0.01em` to `-0.02em`) for larger headlines to create a premium "editorial" feel. 
- **Labels:** Small labels use uppercase with increased tracking to ensure they don't disappear into the UI.
- **Monospace:** For task IDs (e.g., APEX-101) or technical metadata, use a monospace font to provide a "developer-tool" utility feel.

## Layout & Spacing

The design system follows a strict **4px baseline grid**. 

- **Grid System:** Use a 12-column fluid grid for main dashboards. For the task management view, use a three-pane architecture: Navigation (240px fixed), Task List (flexible), and Inspector (360px fixed/collapsible).
- **Density:** Provide two density modes. "Comfortable" (16px padding) for general use and "Compact" (8px padding) for data-heavy power users.
- **Safe Areas:** Ensure a minimum page margin of 24px on desktop and 16px on mobile. Use consistent vertical spacing (`32px` or `48px`) between distinct content sections.

## Elevation & Depth

Depth is conveyed through **Tonal Layering** and **Glassmorphism** rather than traditional heavy shadows.

- **The Z-Axis:**
  - **Level 0 (Base):** `#09090b` - The main background.
  - **Level 1 (Card):** `#18181b` with a 1px border of `#27272a`.
  - **Level 2 (Popovers/Modals):** Glassmorphism effect. Use a background of `#18181b` at 80% opacity with a `20px` backdrop blur.
- **Shadows:** Use a single, soft "Ambient Shadow" for elevated elements (modals): `0 20px 40px rgba(0,0,0,0.4)`. Avoid shadows on standard cards; use borders to define them instead.
- **Active State:** Use a subtle inner glow or a 1px primary-colored border to indicate focus or active selection.

## Shapes

The shape language is refined and approachable. 

- **Containers:** Standard cards and main UI containers use a **12px (`rounded-lg`)** radius.
- **Small Elements:** Buttons, inputs, and chips use a **8px (`rounded-md`)** radius.
- **Large Components:** Modals and large empty-state illustrations use **24px (`rounded-xl`)**.
- **Icons:** Use Lucide icons with a 2px stroke weight for a clean, consistent line language.

## Components

- **Buttons:**
  - *Primary:* Solid Indigo or the Accent Gradient with white text. 
  - *Secondary:* Transparent background with a `#27272a` border. On hover, the background becomes `#27272a`.
  - *Ghost:* No border or background until hover.
- **Input Fields:** Use a dark fill (`#09090b`) with a subtle border. The focus state should illuminate the border with the primary Indigo color and a soft `2px` outer glow.
- **Chips/Tags:** Small, pill-shaped indicators with low-saturation backgrounds (e.g., a dark red background with light red text for "High Priority").
- **Task Cards:** Should feature a hover state that slightly lightens the background color and shows a "Drag Handle" icon.
- **Command Palette:** A central component of this design system. It should be a centered modal with a heavy backdrop blur, featuring Inter's `body-lg` for search input and `label-md` for shortcut hints.
- **Navigation Sidebar:** Uses a slightly transparent background (`#09090b` at 90% opacity) to allow subtle colors from the main content to bleed through as the user scrolls.