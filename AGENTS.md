# Project Agent Guidelines

<!-- antislop:start -->
Before building, reviewing, or modifying UI, copy, CSS, or application logic in this repository:
1. Read `DESIGN.md` for the project's visual identity, calibrated WCAG AA color tokens, typography, and `ENERGY`/`RHYTHM`/`MOTION` dials.
2. Follow the Antislop quality rules (`Raffa-Rules antislop/skills/antislop/SKILL.md`, if present locally):
   - No em dashes (`—`) in UI text, titles, or metadata (R-02).
   - Verify all foreground/background color pairs meet WCAG AA (`>= 4.5:1` normal text, `>= 3.0:1` large text) (R-25).
   - Never remove `:focus-visible` outlines without a high-contrast replacement (R-32).
   - Keep files modular under 300 lines where practical, avoid silent error swallowing, and separate comment hygiene from logic changes.
<!-- antislop:end -->
