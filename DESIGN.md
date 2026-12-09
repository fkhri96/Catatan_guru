---
version: alpha
name: Github
description: |
  GitHub's design system embodies a clean, developer-centric aesthetic rooted in
  clarity and pragmatism. The interface prioritizes content hierarchy and
  functionality over ornamentation, using a minimal shadow vocabulary and a
  monochromatic foundation anchored by a single green accent. The visual
  language is intentionally flat and geometric, with precise spacing and
  typography creating rhythm rather than decorative depth. Dark header
  navigation contrasts with light content areas, establishing clear zones of
  intent. The system feels technical but approachable—tool-like without being
  cold—favoring understatement and consistency that allows code and project data
  to remain the focal point.
source:
  url: "https://github.com/fkhri96/Catatan_guru.git"
  pagesAnalyzed: 1
  extractedAt: 2026-12-09
  tokensMeasured: true
colors:
  primary: "#1F883D"
  canvas: "#FFFFFF"
  on-primary: "#FFFFFF"
  ink: "#1F2328"
  body: "#59636E"
  accent-1: "#191F1B"
  accent-2: "#0969DA"
  neutral-1: "#A4AEA6"
  neutral-2: "#000000"
  neutral-3: "#F6F8FA"
typography:
  heading-md:
    fontFamily: "Mona Sans VF"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 1.25
    letterSpacing: 0px
  heading-md-loose:
    fontFamily: "Mona Sans VF"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 1.5
    letterSpacing: 0px
  heading-sm:
    fontFamily: "Mona Sans VF"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 1.25
    letterSpacing: 0px
  heading-xs:
    fontFamily: "Mona Sans VF"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 1.25
    letterSpacing: 0px
  body-xl:
    fontFamily: "Mona Sans VF"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 1.5
    letterSpacing: 0px
  body-lg:
    fontFamily: "Mona Sans VF"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0px
  body-md:
    fontFamily: "Mona Sans VF"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0px
  body-md-strong:
    fontFamily: "Mona Sans VF"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 1.5
    letterSpacing: 0px
  body-md-2:
    fontFamily: "Mona Sans VF"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 1.5
    letterSpacing: 0px
  body-md-loose:
    fontFamily: "Mona Sans VF"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 1.71
    letterSpacing: 0px
  button:
    fontFamily: "Mona Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0.24px
  label-md:
    fontFamily: "Mona Sans VF"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 1.5
    letterSpacing: 0px
  label-sm:
    fontFamily: "Mona Sans VF"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.43
    letterSpacing: 0px
  caption-xs:
    fontFamily: "Mona Sans VF"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0px
  caption-xs-strong:
    fontFamily: "Mona Sans VF"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 1.63
    letterSpacing: 0px
  caption-xs-tight:
    fontFamily: "Mona Sans VF"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 1
    letterSpacing: 0px
  caption-xs-2:
    fontFamily: "Mona Sans VF"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 1.5
    letterSpacing: 0px
  code-xs:
    fontFamily: ui-monospace
    fontSize: 13.6px
    fontWeight: 400
    lineHeight: 1.45
    letterSpacing: 0px
  code-xs-loose:
    fontFamily: ui-monospace
    fontSize: 13.6px
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: 0px
rounded:
  none: 0px
  xs: 6px
  full: 9999px
spacing:
  xxs: 4px
  xs: 8px
  sm: 12px
  md: 16px
  lg: 20px
  xl: 24px
  xxl: 32px
  xxxl: 40px
  section: 48px
  band: 80px
borderWidths:
  thin: 1px
shadows:
  sm: "rgba(31, 35, 40, 0.04) 0px 1px 0px 0px"
  md: "rgba(31, 35, 40, 0.04) 0px 1px 1px 0px, rgba(31, 35, 40, 0.03) 0px 1px 2px 0px"
  lg: "rgb(209, 217, 224) 0px -1px 0px 0px inset"
  xl: "rgba(209, 217, 224, 0.7) 0px -1px 0px 0px inset"
elevationStrategy: progressive
themes:
  derived: dark
  light:
    bg: "#FFFFFF"
    surface: "#F7F7F7"
    surfaceRaised: "#EEEFEF"
    text: "#1F2328"
    textMuted: "#59636E"
    border: "#E4E5E5"
    accent: "#1F883D"
    accentFg: "#000000"
    focusRing: "#1F883D"
    elevation: shadow
  dark:
    bg: "#0C130F"
    surface: "#1B211D"
    surfaceRaised: "#272D29"
    text: "#F6FAF7"
    textMuted: "#9DA29F"
    border: "#333935"
    accent: "#239944"
    accentFg: "#0B0B0C"
    focusRing: "#1F883D"
    elevation: "border+surface"
components:
  button-primary:
    typography: "{typography.body-md-strong}"
    textColor: "{colors.on-primary}"
    border: "1px solid rgba(31, 35, 40, 0.15)"
    height: 32px
    padding: "0px 12px 0px 12px"
    boxShadow: "rgba(31, 35, 40, 0.04) 0px 1px 1px 0px, rgba(31, 35, 40, 0.03) 0px 1px 2px 0px"
    rounded: "{rounded.xs}"
    backgroundColor: "{colors.primary}"
  button-filled:
    typography: "{typography.body-md-strong}"
    textColor: "rgb(37, 41, 46)"
    border: "1px solid rgb(209, 217, 224)"
    height: 32px
    padding: "0px 12px 0px 12px"
    boxShadow: "rgba(31, 35, 40, 0.04) 0px 1px 0px 0px"
    rounded: "{rounded.xs}"
    backgroundColor: "{colors.neutral-3}"
  button-filled-sm:
    textColor: "rgb(37, 41, 46)"
    border: "1px solid rgb(209, 217, 224)"
    height: 28px
    padding: "0px 8px 0px 8px"
    fontSize: 12px
    boxShadow: "rgba(31, 35, 40, 0.04) 0px 1px 0px 0px"
    fontFamily: "Mona Sans VF"
    fontWeight: 500
    lineHeight: 1.5
    rounded: "{rounded.xs}"
    backgroundColor: "{colors.neutral-3}"
  button-outline:
    typography: "{typography.body-lg}"
    textColor: "{colors.neutral-1}"
    border: "1px solid rgb(53, 61, 55)"
    height: 36px
    padding: "1px 4px 1px 12px"
    rounded: "{rounded.xs}"
  button-text:
    typography: "{typography.button}"
    textColor: "{colors.on-primary}"
    height: 28px
    padding: "0px 8px 0px 8px"
    rounded: 24px
  button-text-sm:
    typography: "{typography.caption-xs}"
    textColor: "{colors.body}"
    height: 18px
  card:
    typography: "{typography.body-lg}"
    textColor: "{colors.ink}"
  badge-icon:
    typography: "{typography.body-md-strong}"
    textColor: "{colors.body}"
    height: 16px
  navigation:
    textColor: "{colors.on-primary}"
    height: 28px
    fontSize: 16px
    fontFamily: "Mona Sans"
    fontWeight: 400
    lineHeight: 1.5
  footer:
    typography: "{typography.caption-xs}"
    textColor: "{colors.body}"
    padding: "48px 16px 40px 16px"
  link:
    typography: "{typography.body-md}"
    textColor: "{colors.ink}"
    padding: "6px 8px 6px 8px"
    rounded: "{rounded.xs}"
  link-2:
    typography: "{typography.body-md}"
    textColor: "{colors.body}"
states:
  link-hover:
    target: link
    state: hover
    textDecoration: underline
  button-focus:
    target: button
    state: focus
    boxShadow: none
  button-focus-visible:
    target: button
    state: focus-visible
    boxShadow: none
  other-focus-visible:
    target: other
    state: focus-visible
    outline: "rgba(0, 0, 0, 0) solid 1px"
    outlineColor: "rgba(0, 0, 0, 0)"
    outlineWidth: 1px
  button-hover:
    target: button
    state: hover
    textDecoration: none
  button-active:
    target: button
    state: active
    outline: "rgba(0, 0, 0, 0) solid 1px"
    boxShadow: none
    outlineColor: "rgba(0, 0, 0, 0)"
    outlineWidth: 1px
  button-disabled:
    target: button
    state: disabled
    boxShadow: none
  other-hover:
    target: other
    state: hover
    textDecoration: none
  input-focus:
    target: input
    state: focus
    outline: none
  input-focus-visible:
    target: input
    state: focus-visible
    outline: none
  other-focus:
    target: other
    state: focus
    transform: "translate(-50%) translateY(-50%)"
breakpoints:
  - width: 375
    containerWidth: 309
    gridColumns: 5
    navLinksVisible: 13
    menuToggleVisible: true
    headingPx: 32
    bodyPx: 14
    sectionPaddingX: 0
  - width: 768
    containerWidth: 768
    gridColumns: 8
    navLinksVisible: 17
    menuToggleVisible: true
    headingPx: 32
    bodyPx: 14
    sectionPaddingX: 0
  - width: 1024
    containerWidth: 1024
    gridColumns: 7
    navLinksVisible: 18
    menuToggleVisible: true
    headingPx: 32
    bodyPx: 14
    sectionPaddingX: 0
  - width: 1280
    containerWidth: 1280
    gridColumns: 7
    navLinksVisible: 18
    menuToggleVisible: true
    headingPx: 32
    bodyPx: 14
    sectionPaddingX: 0
  - width: 1440
    containerWidth: 1280
    gridColumns: 7
    navLinksVisible: 18
    menuToggleVisible: true
    headingPx: 32
    bodyPx: 14
    sectionPaddingX: 0
coverage:
  statesFound: 61
  gradientsFound: 0
  rolesUnassigned: 5
  archetypesUnnamed: 0
  archetypesDetected: 0
  responsiveMeasured: true
  stylesheetsBlocked: false
  semanticRampDeclared: false
---

# Design System Inspired by GitHub

## 1. Visual Theme & Atmosphere

GitHub's design system embodies a clean, developer-centric aesthetic rooted in clarity and pragmatism. The interface prioritizes content hierarchy and functionality over ornamentation, using a minimal shadow vocabulary and a monochromatic foundation anchored by a single green accent. The visual language is intentionally flat and geometric, with precise spacing and typography creating rhythm rather than decorative depth. Dark header navigation contrasts with light content areas, establishing clear zones of intent. The system feels technical but approachable—tool-like without being cold—favoring understatement and consistency that allows code and project data to remain the focal point.

**Key Characteristics**
- Minimal, flat design language with geometric precision
- Strong primary green accent (`{colors.primary}` — `#1F883D`) used for call-to-action elements
- Monochromatic neutrals with high contrast for readability
- Sparse shadow usage; depth conveyed through surface color and borders
- Developer-first aesthetic prioritizing content and function over visual flourish
- Consistent, predictable spacing system in multiples of 4px
- Precise typography hierarchy with tight line-heights on headings

## 2. Color Palette & Roles

### Primary
- **Primary / Brand** (`{colors.primary}` — `#1F883D`): Primary call-to-action buttons, brand accent, active states, and emphasis on critical interactive elements

### Interactive
- **Accent Decorative** (`{colors.accent-1}` — `#191F1B`): Decorative use; no measured semantic role
- **Accent Decorative** (`{colors.accent-2}` — `#0969DA`): Decorative use; no measured semantic role

### Neutral Scale
- **Canvas / On Primary** (`{colors.canvas}` — `#FFFFFF`): Default page background; label and text color on brand surfaces
- **Ink** (`{colors.ink}` — `#1F2328`): Primary text color for headings, navigation, and high-contrast content
- **Body** (`{colors.body}` — `#59636E`): Body copy, secondary text, and contextual information
- **Neutral** (`{colors.neutral-1}` — `#A4AEA6`): Tertiary text, muted labels, and low-priority information
- **Neutral** (`{colors.neutral-2}` — `#000000`): Used in specialized contexts; near-black for maximum contrast
- **Neutral** (`{colors.neutral-3}` — `#F6F8FA`): Light surface background, subtle containers, and muted sections

## 3. Typography Rules

### Font Family
**Primary:** Mona Sans VF (variable font for headings, body, and labels)  
Fallback: `-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`

**Secondary:** Mona Sans (fixed weight; used on buttons and navigation)  
Fallback: `-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`

**Code:** ui-monospace  
Fallback: `SFMono-Regular, Consolas, "Liberation Mono", Menlo, monospace`

### Hierarchy

| Role | Font | Size | Weight | Line Height | Letter Spacing | Notes |
|---|---|---|---|---|---|---|
| Heading (Display) | Mona Sans VF | 32px | 600 | 1.25 | 0px | Main page titles, hero sections |
| Heading (Large) | Mona Sans VF | 32px | 600 | 1.5 | 0px | Loose heading variant for specific contexts |
| Heading (Medium) | Mona Sans VF | 24px | 600 | 1.25 | 0px | Section headings, card titles |
| Heading (Small) | Mona Sans VF | 20px | 600 | 1.25 | 0px | Subsection headings, component headers |
| Heading (Extra Large) | Mona Sans VF | 20px | 600 | 1.5 | 0px | Large body text with heading weight |
| Body (Large) | Mona Sans VF | 16px | 400 | 1.5 | 0px | Primary body copy, main content |
| Body (Medium) | Mona Sans VF | 14px | 400 | 1.5 | 0px | Secondary body, descriptions, standard text |
| Body (Medium, Strong) | Mona Sans VF | 14px | 500 | 1.5 | 0px | Emphasized body text, table headers |
| Body (Medium, Loose) | Mona Sans VF | 14px | 600 | 1.71 | 0px | Alternative body spacing |
| Label (Medium) | Mona Sans VF | 16px | 600 | 1.5 | 0px | Table headers, form labels |
| Label (Small) | Mona Sans VF | 14px | 400 | 1.43 | 0px | Input labels, small form text |
| Caption (Extra Small) | Mona Sans VF | 12px | 400 | 1.5 | 0px | Timestamps, metadata, secondary text |
| Caption (Extra Small, Strong) | Mona Sans VF | 12px | 500 | 1.63 | 0px | Emphasized captions, strong metadata |
| Caption (Extra Small, Bold) | Mona Sans VF | 12px | 600 | 1.5 | 0px | Bold captions, badges |
| Caption (Extra Small, Tight) | Mona Sans VF | 12px | 500 | 1 | 0px | Condensed caption variant |
| Button | Mona Sans | 14px | 400 | 1.5 | 0px or 0.24px | Interactive button text; letter-spacing varies by context |
| Code | ui-monospace | 13.6px | 400 | 1.45 | 0px | Inline code, code blocks |
| Code (Loose) | ui-monospace | 13.6px | 400 | 1.5 | 0px | Code with relaxed line-height |

### Principles
- **Tight headings:** Line-height of 1.25 on display and heading sizes creates compact, impactful presence
- **Generous body spacing:** Body copy at 1.5 line-height ensures readability and visual breathing room
- **Weight hierarchy:** Semantic use of weight (400 for body, 500–600 for emphasis) rather than size alone differentiates importance
- **Monospace consistency:** Code uses fixed-width ui-monospace across all sizes for technical authenticity
- **Letter-spacing restraint:** Near-zero tracking maintains modern, tight aesthetic; no decorative loose tracking on body

## 4. Component Stylings

### Buttons

#### Primary Button
- **Background:** `#1F883D` (`{colors.primary}`)
- **Text Color:** `#FFFFFF` (`{colors.canvas}`)
- **Padding:** `0px 12px`
- **Height:** 32px
- **Font:** Mona Sans VF, 14px, weight 500, line-height 1.5
- **Border:** `1px solid rgba(31, 35, 40, 0.15)`
- **Border Radius:** `{rounded.xs}` (6px)
- **Box Shadow:** `rgba(31, 35, 40, 0.04) 0px 1px 1px 0px, rgba(31, 35, 40, 0.03) 0px 1px 2px 0px`
- **Hover State:** Border and background change to primary hover colors; box-shadow remains
- **Active State:** Background changes to primary selected color; shadow applied
- **Disabled State:** Text, border, and background shift to disabled palette; cursor not-allowed
- **Focus State:** `outline: 2px solid {colors.primary}`; box-shadow includes inset 3px ring

#### Secondary / Filled Button
- **Background:** `#F6F8FA` (`{colors.neutral-3}`)
- **Text Color:** `#252D2E` (dark neutral)
- **Padding:** `0px 12px`
- **Height:** 32px
- **Font:** Mona Sans VF, 14px, weight 500, line-height 1.5
- **Border:** `1px solid #D1D9E0` (light neutral border)
- **Border Radius:** `{rounded.xs}` (6px)
- **Box Shadow:** `rgba(31, 35, 40, 0.04) 0px 1px 0px 0px`
- **Hover State:** Background and border shift to hover state colors
- **Active State:** Border and background change to active colors
- **Disabled State:** Text, border, and background to disabled palette

#### Small Filled Button
- **Background:** `#F6F8FA` (`{colors.neutral-3}`)
- **Text Color:** `#252D2E`
- **Padding:** `0px 8px`
- **Height:** 28px
- **Font:** Mona Sans VF, 12px, weight 500, line-height 1.5
- **Border:** `1px solid #D1D9E0`
- **Border Radius:** `{rounded.xs}` (6px)
- **Box Shadow:** `rgba(31, 35, 40, 0.04) 0px 1px 0px 0px`

#### Outline Button
- **Background:** `transparent`
- **Text Color:** `#A4AEA6` (`{colors.neutral-1}`)
- **Padding:** `1px 12px`
- **Height:** 36px
- **Font:** Mona Sans VF, 16px, weight 400, line-height 1.5
- **Border:** `1px solid #353D37`
- **Border Radius:** `{rounded.xs}` (6px)
- **Box Shadow:** none
- **Hover State:** Text color, background, and border shift; shadow added
- **Active State:** Text, background, and border to active colors; shadow applied
- **Disabled State:** Text, border, and background to disabled palette

#### Ghost / Text Button
- **Background:** `transparent`
- **Text Color:** `#FFFFFF` (`{colors.canvas}`)
- **Padding:** `0px 8px`
- **Height:** 28px
- **Font:** Mona Sans, 14px, weight 400, line-height 1.5
- **Border:** none
- **Border Radius:** 24px (pill-shaped)
- **Box Shadow:** none
- **Hover State:** Text color and optional background highlight
- **Active State:** Text color and background to active state

#### Small Text Button
- **Background:** `transparent`
- **Text Color:** `#59636E` (`{colors.body}`)
- **Padding:** `0px`
- **Height:** 18px
- **Font:** Mona Sans VF, 12px, weight 400, line-height 1.5
- **Border:** none
- **Border Radius:** 0px
- **Box Shadow:** none
- **Hover State:** Text color shifts to accent or danger depending on context

### Cards & Containers

#### Default Card
- **Background:** transparent
- **Text Color:** `#1F2328` (`{colors.ink}`)
- **Border:** none
- **Border Radius:** 0px (sharp)
- **Padding:** 0px
- **Font:** Mona Sans VF, 16px, weight 400, line-height 1.5
- **Box Shadow:** none
- **Usage:** Generic container; relies on border or background of parent for visual separation

### Navigation

#### Header Navigation
- **Background:** `#191F1B` (`{colors.accent-1}`)
- **Text Color:** `#FFFFFF` (`{colors.canvas}`)
- **Height:** 28px
- **Font:** Mona Sans, 16px, weight 400, line-height 1.5
- **Padding:** 0px
- **Border:** none
- **Border Radius:** 0px
- **Box Shadow:** none
- **Item Hover:** Text color and background highlight
- **Active Item:** Font color remains canvas; background may change

### Links

#### Default Link
- **Text Color:** `#1F2328` (`{colors.ink}`)
- **Background:** transparent
- **Font:** Mona Sans VF, 14px, weight 400, line-height 1.5
- **Padding:** `6px 8px`
- **Border:** none
- **Border Radius:** `{rounded.xs}` (6px)
- **Text Decoration:** none (default)
- **Hover State:** `text-decoration: underline`; background may highlight
- **Active State:** Text color to `#FFFFFF`; background to accent emphasis

#### Minimal Link
- **Text Color:** `#59636E` (`{colors.body}`)
- **Background:** transparent
- **Font:** Mona Sans VF, 14px, weight 400, line-height 1.5
- **Padding:** 0px
- **Border:** none
- **Border Radius:** 0px
- **Text Decoration:** none
- **Hover State:** Text color shifts; background may apply

### Inputs & Forms

#### Input Field (Base)
- **Background:** `#FFFFFF` (`{colors.canvas}`)
- **Text Color:** `{colors.ink}`
- **Border:** `1px solid #D1D9E0`
- **Border Radius:** 0px (sharp)
- **Padding:** varies by size
- **Font:** Mona Sans VF, 14px, weight 400, line-height 1.43
- **Box Shadow:** none
- **Focus State:** `outline: none`; `box-shadow: inset 0 0 0 1px {colors.primary}`; `border-color: {colors.primary}`
- **Disabled State:** `background: #F6F8FA`; `color: disabled gray`

### Badges

#### Icon Badge
- **Background:** transparent
- **Text Color:** `#59636E` (`{colors.body}`)
- **Size:** 16px × 16px
- **Font:** Mona Sans VF, 14px, weight 500, line-height 1.5
- **Border:** none
- **Border Radius:** 0px
- **Padding:** 0px
- **Box Shadow:** none
- **Usage:** Small icon indicators, metadata labels

## 5. Layout Principles

### Spacing System
**Base Unit:** 4px  
**Scale:** `{spacing.xxs}` (4px), `{spacing.xs}` (8px), `{spacing.sm}` (12px), `{spacing.md}` (16px), `{spacing.lg}` (20px), `{spacing.xl}` (24px), `{spacing.xxl}` (32px), `{spacing.xxxl}` (40px), `{spacing.section}` (48px), `{spacing.band}` (80px)

### Grid & Container
- **Maximum Width:** 1280px (maintained above 1440px viewport)
- **Column Strategy:** Flexible; measured layouts show 7–8 columns at desktop widths

### Border Radius Scale
- **`{rounded.none}`** (0px): Inputs, cards, images, overlays, badges
- **`{rounded.xs}`** (6px): Buttons, link containers
- **`{rounded.full}`** (9999px): Ghost buttons, pill-shaped UI elements

### Border Widths
- **Thin** (1px): Default border weight used on buttons, inputs, and cards

## 6. Depth & Elevation

| Level | Treatment | Use |
|---|---|---|
| Flat (Base) | No shadow; color-based separation | Cards, containers, default state |
| Small Lift | `rgba(31, 35, 40, 0.04) 0px 1px 0px 0px` | Secondary buttons, resting state |
| Medium Lift | `rgba(31, 35, 40, 0.04) 0px 1px 1px 0px, rgba(31, 35, 40, 0.03) 0px 1px 2px 0px` | Primary buttons, elevated components |
| Navigation Inset | `rgb(209, 217, 224) 0px -1px 0px 0px inset` | Navigation separator, inset borders |
| Navigation Inset (Weak) | `rgba(209, 217, 224, 0.7) 0px -1px 0px 0px inset` | Subtle navigation dividers |

## 7. Do's and Don'ts

### Do
- Use `#1F883D` for primary CTAs and critical interactive elements
- Apply 4px-based spacing (`8px`, `12px`, `16px`, `20px`, `24px`, `32px`, `48px`)
- Keep inputs, cards, and containers sharp (`0px`); use `6px` on buttons
- Favor `#FFFFFF` backgrounds with `#F6F8FA` subtle sections
- Apply subtle micro-shadows only to buttons/elevated controls; keep most elements flat
- Use 14px weight 400 as body baseline; weight 500–600 for emphasis
- Constrain content to 1280px max-width at desktop sizes
- Apply consistent `2px solid #1F883D` focus states on interactive elements

### Don't
- Avoid heavy shadows, blur effects, or gradients
- Don't round buttons beyond `6px` (pills reserved for ghost/text variants)
- Avoid light text on light backgrounds (always meet WCAG AA)
- Don't use multiple decorative accent colors
