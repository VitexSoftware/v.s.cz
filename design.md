# vitexsoftware.com design system

## System
Hallmark, genre modern-minimal, brand theme (light blue paper, dark blue ink, one solid yellow accent), shared with AbraFlexi ClientZone. Light is default, `data-theme="dark"` switches.
One composition idea: prices, projects, activity and the morning's automation run are ruled ledger rows, not card grids.

## Tokens
`src/css/tokens.css` is the only place colours and faces are named.
- paper / paper-2 / paper-3, ink / ink-2 / muted, rule, accent / accent-ink, focus, warn / error / success, sheet, series-1..5 (charts)
- Sora 400 and 600 for display and body; Caveat only for the handwritten motto
- spacing `--space-3xs..4xl`, radius 8px, container 1200px, header 72px, control 44px

## Controls
Primary: solid accent, one per decision. Secondary: hairline outline (`btn-line`). Fields: 1px `--color-muted` edge, 2px focus ring.
No gradients on controls or text, no eyebrows, no tracked capitals, no arrows after labels.

## Motion
Colour and border transitions only. Reduced motion respected.

## Exports
`vitex.css` imports `tokens.css` and `base.css`. `default.css` and `github-activity.css` are no longer linked. Bump `WebPage::ASSET_VERSION` and the two `@import` queries together.
