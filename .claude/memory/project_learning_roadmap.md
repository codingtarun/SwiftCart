---
name: SwiftCart Learning Roadmap — PHP/JS concepts, hard concepts, React bridge
description: The teaching plan — which PHP/JS concepts get learned in which phase, which ones will hurt and how to prepare, and how every JS concept maps to a React equivalent for the user's next chapter
type: project
originSessionId: b745e4cc-e9f7-4fce-ae81-fd71560fbdab
---
## Context
User is an intermediate PHP/JS developer, learning by building SwiftCart. Future path after SwiftCart = React. Every teaching session must explain WHY before HOW, show the wrong way first when introducing a concept, and check understanding before moving on.

## Realistic timeline
**12–18 months** nights/weekends for a disciplined builder. Phase 1–3: 2–3 months. Admin: 2–3 months. Payments/polish: 3–4 months. Plugins + installer + tests + docs: the rest. "Six-weekend CMS" claims are lies.

## PHP concepts by phase

**Phase 1 — Foundation:** `declare(strict_types=1)`, `spl_autoload_register`, PSR-4 without Composer, front-controller pattern, `.htaccess` rewriting, path constants, typed config with dot-notation lookup, global helpers (when OK, when dangerous), `set_error_handler` / `set_exception_handler`.
- **Hardest:** autoloading (feels magical until you trace what PHP does when a class isn't found).

**Phase 2 — Core MVC:** PDO + prepared statements (with a live SQL injection demo), Request/Response wrapping of superglobals, regex router with param extraction, middleware onion, sessions + CSRF + cookie flags.
- **Hardest:** middleware as a chain — draw as onion on paper, write the two-middleware case by hand before generalising.

**Phase 3 — Storefront:** PHP templating with `e()` (live XSS demo), partials and view composition, passing data without globals, `do_action()` preview of the hook system.
- **Hardest:** escape context (HTML vs attribute vs JS vs URL — mixing them is exactly how XSS happens). Run a dedicated "escape context" lesson first.

**Phase 4 — Admin:** `password_hash`/`password_verify`, session fixation + regeneration on login, role-based authorisation, safe file uploads (real MIME check, rename filename), pagination/filter/sort cleanly, CRUD forms.
- **Hardest:** authentication edge cases — timing attacks, session fixation, password reset token reuse. Walk through each attack before writing prevention code.

**Phase 5 — Payments & Orders:** Third-party APIs with cURL / streams (no Guzzle), webhook signature verification, idempotency keys, order-status finite state machine with illegal transitions blocked, DB transactions with atomicity demo, hand-rolled invoice HTML for PDF-via-print.
- **Hardest:** idempotent webhook handling. Deliberately write the broken version, simulate Stripe calling twice, watch the double-charge, then fix.

**Phase 6 — Plugin & Theme System:** First-class callables, `...$args`, priority queues for hooks, dynamic class loading, theme inheritance resolution (walking a search path).
- **Hardest:** closures with captured variables (`use ($var)`), capture-by-value vs capture-by-reference. **Critical React prep** — this IS the mental model behind `useState` / `useEffect`. Spend real time here.

**Phase 7 — Installer:** Filesystem ops (`chmod`, `is_writable`), schema migrations as ordered PHP scripts, writing config files from templates, multi-step form state.
- **Hardest:** a flow that cannot strand the user. State diagram matters more than code.

**Phase 8 — Polish:** Docker + compose, GitHub Actions, PHPUnit (unit vs integration, when to mock), semver discipline.

## JS concept → React equivalent (the bridge table)
This is the secret win of the project — every vanilla JS concept maps cleanly to React, and the mapping must be called out every time.

| SwiftCart concept | Phase | React counterpart |
|---|---|---|
| ES modules, `const`/`let`, arrow fns, template literals | 3 | Identical |
| Destructuring, spread/rest | 3 | Used constantly in props/setState |
| Event delegation on `document` | 3 | React's synthetic event system IS this pattern |
| `fetch` + async/await | 3 | Same API, used inside `useEffect` |
| Optional chaining, nullish coalescing | 3 | Identical |
| `dataset` / `data-*` PHP→JS bridge | 3 | Props replace this bridge; same mental model |
| Debounce from scratch | 3 | `useDebounce` hook is literally this code |
| Module pattern (object literal with `init`) | 3 | React components + hooks |
| **Closures with captured state** | 6 | **THE most important React prep concept** |
| `history.pushState` + `popstate` | 3 | React Router hides this but debugging it requires knowing it |
| `URLSearchParams` | 3 | Identical |
| Custom events (`CustomEvent`, `dispatchEvent`) | 6 | Replaced by state + context, but event-driven thinking transfers |
| `IntersectionObserver` | 3 | Usually wrapped in a hook |
| `localStorage` / `sessionStorage` | 4 | Used in hooks |

**The payoff:** by the end of SwiftCart, the user will have built, by hand, the exact problems React was invented to solve. Opening a React tutorial afterwards will feel like being handed a tool for a job they already know.

**Never mention jQuery.** Modern native equivalent always.

## The ten hard concepts (and the preparation for each)
1. Autoloading → trace-by-hand walkthrough of PHP's class resolution before writing `spl_autoload_register`.
2. Middleware chaining → draw the onion, hand-write the two-middleware case, then generalise.
3. Closures with captured state → five tiny scoping programs before touching the hook system.
4. Escape context → "XSS petting zoo" — build the vulnerable version first on purpose.
5. Idempotent webhooks → write the buggy version, reproduce the double-charge, then fix.
6. Session security → each attack demonstrated, not defined as a rule.
7. Order state machines → diagram first, enum second, transition guards third.
8. Hook priority queue → three priority levels first, then generalise.
9. Theme override resolution → build progressively, lead user into edge cases on purpose.
10. The installer → UX/state design exercise, not primarily a coding one.

## The month-4 wall
Every long-form project hits demotivation around month 4. Warn the user before it arrives. Make a plan together when it's imminent. Admin-panel phase is where most students of this kind of project slow down — budget for this emotionally, not just technically.

## Teaching protocol (every session)
1. WHAT are we building this session
2. WHY it exists — the problem it solves
3. HOW it fits the bigger picture
4. Which PHP/JS concepts will appear
5. "Any questions before we start?"
6. New concepts: name it, show the problem before this existed, show the wrong way, show the right way simplest possible, then in SwiftCart context, then ask user to explain back in own words
7. End with: concept summary, connection to next session, small solo challenge, preview of next session

**How to apply:** Check the user's learning preference at session start (explain-deeper / exercise-first / defer-and-come-back) — it shapes how each hard concept lesson is paced.
