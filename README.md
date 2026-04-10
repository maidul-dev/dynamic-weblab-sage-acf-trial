# 🧪 Dynamic Web Lab — Sage + ACF Gutenberg Block Trial

Welcome. This isn’t a syntax quiz. We’re testing how you **architect modern WordPress blocks, orchestrate AI, and ship US-market-ready frontend experiences** using Sage 10, ACF Pro, Blade, and Tailwind.

---

## 🎯 Objective
Build **two custom Gutenberg blocks** inside a pre-configured Sage 10 theme:
1. **Icon Card Section** (Static/ACF-driven)
2. **Dynamic Post Grid Block** (REST API + Vanilla JS filtering + Load More)

Focus on clean architecture, proper data escaping, responsive Tailwind layouts, and a smooth Gutenberg editor experience. AI is expected and encouraged. We grade how you prompt, iterate, debug, and ship.

---

## 🛠️ Prerequisites & Setup
- Clone this repo. It contains a **minimal Sage 10 starter** with Tailwind CSS, ACF Pro, and Blade configured.
- Use LocalWP, Docker, or your preferred local environment.
- ACF Pro must be active. Use PHP registration (not JSON-only) for transparency.
- Timebox: 4–6 hours. Submission window: 48 hours.

---

## 📦 Task 1: Icon Card Section (ACF + Gutenberg + Sage)
Create a custom ACF Gutenberg block that renders an icon card grid.

### ACF Fields
- Section Title (Text)
- Section Description (Textarea / WYSIWYG)
- Repeater: `cards`
  - Icon (Image/SVG upload or URL field)
  - Card Title (Text)
  - Card Description (Textarea)

### Requirements
- Register block via `acf_register_block_type()` with modern `render_callback` pointing to a Blade template.
- Blade template renders responsive grid:
  - `grid-cols-1 md:grid-cols-2 lg:grid-cols-4`
  - Proper spacing, hover states, semantic HTML
- Editor preview matches frontend (use `acf_block_preview_mode()` or `preview` flag in Blade)
- Escape all output: `esc_html()`, `wp_kses_post()`, `get_template_part_uri()`/`get_field()` safely
- Load icons efficiently (SVG inline or optimized `<img>` with `loading="lazy"`)
- Tailwind classes only. No custom CSS files unless strictly necessary.

---

## 📡 Task 2: Dynamic Post Grid Block (ACF + Gutenberg + Sage + REST + Vanilla JS)
Create a block that fetches, filters, and paginates posts via a custom REST endpoint.

### ACF Block Settings
- Post Type (Dropdown: `post`, `page`, or custom)
- Posts Per Page (Number)
- Default Category (Optional taxonomy dropdown/field)

### Custom REST API Endpoint
- Register endpoint: `GET /wp-json/dwl/v1/posts`
- Accept query params: `post_type`, `per_page`, `category`, `page`, `offset`
- Return JSON: `{ posts: [...], total: number, pages: number, current_page: number }`
- Sanitize all inputs. Use `WP_Query` or `get_posts`. Handle invalid taxonomy gracefully.

### Frontend & Interactivity
- Blade template renders:
  - Tab-style category buttons at top
  - Responsive post grid (same Tailwind breakpoints)
  - “Load More” button
- Vanilla JS (no jQuery, no libraries):
  - Fetch posts on load & on tab click
  - Append results on “Load More” without full page reload
  - Manage state: active tab, current page, loading/spinner, empty states
  - Accessible: `role="tablist"`, `aria-pressed`, focus management, keyboard nav
  - Efficient: debounce, abort stale requests, cache if possible
- Fallback: Show graceful message if API fails or no posts match.

---

## 🤖 AI Workflow & Vibe Coding Policy
✅ **AI is mandatory.** Use Cursor, Windsurf, Copilot, or your stack + LLM.  
⚠️ **AI doesn’t replace architecture.** You must understand the Blade loop, REST payload, and JS state machine.  
📝 **Prompt logs are graded.** Show iteration, failures, and manual overrides.  
🔒 **Security is non-negotiable.** Unescaped output, unsanitized query params, or missing REST validation = automatic fail.  
⏱️ **Respect the timebox.** Scope matters. Ship working, clean code over over-engineered perfection.

---

## 📦 Deliverables Checklist
Before submitting, ensure your repo contains:
- [ ] `app/Blocks/` with both block registrations & Blade templates
- [ ] `inc/rest-api.php` with custom `dwl/v1/posts` endpoint
- [ ] `resources/js/post-grid.js` (Vanilla JS, modular, well-commented)
- [ ] Tailwind classes applied (no custom CSS unless justified)
- [ ] `AI_WORKFLOW.md` (prompt log table)
- [ ] `PERFORMANCE.md` (Lighthouse scores, optimizations, accessibility notes)
- [ ] Clean, incremental git history
- [ ] 3-min Loom walkthrough link
- [ ] Completed submission form

---

## 📊 Evaluation Rubric (100 Points)

| Criteria | Weight | What We Grade |
|----------|--------|---------------|
| **Sage/ACF/Blade Architecture** | 25 | Proper block registration, Blade loops, field escaping, editor preview, theme structure |
| **AI Workflow Maturity** | 20 | Strategic prompting, iterative refinement, knows AI limits, logs failures & pivots |
| **REST API + Vanilla JS** | 20 | Clean endpoint, proper query param handling, state management, error/loading states, no jQuery |
| **Code Quality & Accessibility** | 15 | WP/REST standards, semantic HTML, ARIA roles, responsive Tailwind, clean git history |
| **Communication & “Vibe”** | 20 | Loom clarity, US-client readiness, speed vs quality balance, self-awareness |

🟢 **Pass:** ≥75 + strong AI log + clean Loom → Invited to 1-month remote trial  
🟡 **Review:** 60–74 → May be invited to a 15-min live “Vibe Debug” session  
🔴 **Reject:** <60, AI-dumped without understanding, missing deliverables, or security flaws

---

## 🚀 How to Submit
1. Push your completed repo to a **public GitHub URL**
2. Record your **3-min Loom walkthrough**
3. Fill out the submission form: `[LINK TO YOUR TALLY/GOOGLE FORM]`
4. Wait for review. We respond within **5 business days**.

---

## ❓ FAQ & Next Steps
**Q: Do I need to build the Sage theme from scratch?**  
A: No. The starter repo includes a minimal Sage 10 setup with Tailwind & ACF Pro pre-wired. Focus on the two blocks, REST endpoint, and JS.

**Q: Can I use React/Vue for the post grid?**  
A: No. We specifically require **Vanilla JS** to evaluate core DOM/fetch/state skills. No heavy frameworks.

**Q: What if I get stuck on the REST pagination or tab filtering?**  
A: Use AI, check WP REST docs, and document the blocker. We grade problem-solving, not perfection.

**Q: Is this work commercialized?**  
A: No. This is a screening task only. All code remains yours.

---

🔥 **Show us your vibe. Ship fast. Explain clearly. We’ll handle the rest.**
