# BRIEF

## 0 · Reference read

- **Typography** — All three refs lean on a heavy geometric sans for display (wide proportions, dense color, near-uniform stroke). Closest commercial references: Söhne Breit, GT Walsheim, PP Neue Montreal, ABC Diatype. Display weights are Black/Heavy at very large sizes (60–120px) sitting against a Mono-styled small-caps eyebrow (e.g. `12+ YEARS`, `01 / 06`). Body sets at a smaller, lighter humanist sans. Italic is used sparingly inside headlines for emphasis (Ref-00: "*real estate*", "*construction*"). Case usage mixes Title Case display with all-caps mono meta and lowercase secondary lines.
- **Palette** — Dominant saturated electric cobalt across all three refs (eyedropped ≈ `#1F3DDB` / `#2238D6`). White (`#FFFFFF`) for type and pop-out card surfaces. Near-black ink only on the white breakout sections (`#0B0F2C`-ish). No third color; the contrast comes from weight and scale, not hue. Ref-01 introduces a subtle off-white card layer; Ref-02 lets a hairline wireframe sit in the same blue at slightly higher value.
- **Layout signature** — 12-column grid, generous gutters (~32–40px), tight to a max container around 1280px. Hero is type-only, set against full-bleed cobalt with a small mono meta row above and one ornamental overlay (wireframe curve, graph paper, abstract spline). Sections divide via a horizontal hairline rule plus a `01 — 06` numbered list pattern. Pop-out "case studies / cards" section breaks to a white panel with rounded-rect corners and tiled blue cards inside. Elements respect gutters; the hero type bleeds *visually* but stays inside the safe column. Sharp corners on type containers; soft 12–16px radius on the pop-out card layer.
- **Imagery treatment** — Almost no traditional photography in the heroes. Where photos appear (Ref-01 dental scans, Ref-00 abstract diagonal), they are tightly cropped, desaturated to near-monochrome, or color-graded into the cobalt palette. The default visual is a vector overlay — sine waves, wireframe meshes, dotted graph paper — rendered in 1px white at ~30% opacity over the cobalt field.
- **Motion / texture cues** — No grain. Very little motion implied. Where motion belongs: snappy 200ms fades on hover, subtle underline-grow on links, and one possibility for a hero overlay to slowly drift. The surface is flat, matte, screenprint-feeling — not glassy, not skeuomorphic.

## 1 · Analysis

### What this business actually is
CECAM (Centre Européen de Calcul Atomique et Moléculaire) is a European inter-governmental research organisation headquartered at EPFL in Lausanne. It funds, hosts, and coordinates workshops, schools, and conferences on computational atomic and molecular simulation — the methods that underpin modern condensed-matter physics, materials science, chemistry, biology, and medicinal chemistry. It does not "make money" in a commercial sense: it is funded by member countries and partner institutions, and its product is convening — getting the right researchers in the same room (or on the same call) to advance the field.

### Who the audience really is
- **Primary**: working computational scientists and PhD/postdoc researchers (28–55, mostly EU-based, holding a PhD in physics/chemistry/materials/biology) who land here to *submit a flagship proposal*, *register for a workshop or school*, or *check whether their funded event is listed correctly*.
- **Secondary**: prospective member-country representatives, EPFL stakeholders, science journalists covering a prize announcement, and prospective hires browsing Careers.

### What they're trying to convey
- Institutional weight without academic stuffiness — "we are the place this field convenes, and have been for decades".
- Active program, not a museum — there's something open *right now* (a call, a workshop, a school).
- European, multilingual, network-wide — Lausanne HQ is the centre, but the activity is distributed across nodes.

### What's broken about the current presentation
- The hero buries the lede: a generic French/English name and a soft mission line, with no visible call-to-action for the two things users actually want (submit a proposal, register for an event).
- Material Icons everywhere (`account_circle`, `location_on`, `description`) — a 2014-era institutional-CMS smell that undersells a serious research brand.
- The events teasers ("NEXT: DEEP LEARNING IN MATERIALS SCIENCE…") are full of ALL-CAPS and abrupt line breaks, with no dates or locations next to them — the most useful information is missing from the most prominent module.
- News headline is the only h1, but there is no clear "what is CECAM" anchor above the fold for a first-time visitor.
- Contact is dense and hard to scan; the mission paragraph is one long block that reads like an annual report.

### What the rebuild should optimize for
**Primary**: get qualified researchers to either submit a flagship proposal or register for a listed event. **Secondary**: communicate institutional authority in a contemporary visual language; make the program (workshops/schools/conferences/lectures) trivially scannable.

### Hard facts to preserve
- Name: CECAM — Centre Européen de Calcul Atomique et Moléculaire.
- HQ: EPFL CECAM, Avenue de Forel 3, BCH 3103, 1015 Lausanne, Switzerland.
- Contact: helpdesk@cecam.org.
- Featured news: 2027 CECAM-Lorentz workshop selected — *Fracture of Amorphous Materials Across the Scales* by Maximilian Ries, Sebastian Pfaller, Andrea Giuntoli; 12–16 Apr 2027 at CECAM-HQ, EPFL.
- Open call: CECAM Flagship call for the 2027–2028 program, deadline **17 July 2026**.
- Standing series to list: Mixed-Gen, CECAM Webinars, CECAM Lectures (since April 2015), CECAM-MARVEL Classics, Mary Ann Mansigh Conversation Series, Berni J. Alder CECAM Prize.
- Upcoming named items from source: *Deep Learning in Materials Science: Interpretation, Generalization, and the Risk of Overfitting* (workshop), *Picking Flowers: Hands-on FLEU* (school), a Psi-k/CECAM research conference on spin-orbit interaction, and *Integration of ESL Modules into Electronic-Structure Codes* (17–28 February, CECAM-HQ-EPFL) `[verify year]`.
- Phone number is referenced but the actual number is not in the source `[verify]`.

## 2 · Brand

### Verdict
**Partial-rebrand toward full-rebrand.** The CECAM wordmark, name, and Lausanne identity stay; the visual system (icon-heavy CMS chrome, soft greys, dated typography) gets replaced wholesale with a confident, cobalt-and-type-driven research-institute identity aligned with the user-supplied references. The science is serious; the presentation should be modern, not nostalgic.

### Palette
- `#1F3DDB` — Lab Cobalt — primary (dominant section backgrounds, primary buttons, link colour on light)
- `#0B0F2C` — Deep Ink — ink (body type on white, headlines on light surfaces)
- `#FFFFFF` — Paper — surface (default light background, type on cobalt)
- `#F2EEE5` — Bone — muted (warm off-white for breakout cards and quiet sections, breaks the blue/white binary without introducing a competing hue)
- `#FF5B2E` — Reactor Orange — accent (used sparingly: open-call badge, "registration open" pill, single high-priority CTA highlight)

Contrast: `#0B0F2C` on `#FFFFFF` and `#FFFFFF` on `#1F3DDB` both clear WCAG AA for body. `#FF5B2E` is reserved for pills/badges and decorative accents — never body text.

### Typography
`Heading: Space Grotesk` + `Body: Inter`, with `JetBrains Mono` for eyebrows, metadata, and event codes. Space Grotesk's wider geometric proportions and available 700/Bold weight is the closest Google Fonts analogue to the PP Neue Montreal / GT Walsheim feel in the references; Inter handles long English/French abstracts cleanly; JetBrains Mono delivers the small-caps `01 / 06` and `17 JUL 2026` rhythm the refs lean on.

### Voice
**Direct, confident, scientifically literate.** Writes like a senior researcher who respects the reader's time: short declarative sentences, real numbers and dates over hedging, no marketing puffery, occasional dry wit. Never apologises for the technicality of the subject — assumes the reader knows what condensed-matter physics is.

### Sample copy
- **Hero headline**: Where computational science convenes.
- **Hero subhead**: CECAM funds and hosts the workshops, schools, and conferences shaping atomic and molecular simulation across Europe.
- **Primary CTA**: Submit a proposal

## 3 · Plan

### Site map
- **Home** (`/`) — orient first-time visitors, surface open call + next event — *submit proposal or open program*
- **About** (`/about`) — mission, history, network, governance — *understand what CECAM is and who runs it*
- **Program** (`/program`) — filterable list of workshops, schools, conferences — *find and register for an event*
- **Activities** (`/activities`) — Mixed-Gen, Lectures, MARVEL Classics, Mansigh Series, Alder Prize — *discover standing series and prize*
- **News** (`/news`) — announcements, selected proposals, prize laureates — *follow what's happening*
- **Contact** (`/contact`) — HQ address, helpdesk email, mailing-list signup — *get in touch / subscribe*

### Navigation
- **Header nav**: About · Program · Activities · News · Contact (5 items; the wordmark on the left links to Home)
- **Footer**: HQ address block · helpdesk email · mailing-list signup link · secondary links (Careers, Documents, How to, Disclaimer, Privacy) · EPFL acknowledgement line · year

### Page content briefs

**Home (`/`)**
The page exists to do two things: tell a first-time visitor what CECAM is, and route returning visitors to the open call or the next event. Sections in order: hero (cobalt, type-only, with a mono `OPEN CALL — DEADLINE 17 JUL 2026` eyebrow); open-call card (Reactor-Orange pill, headline, deadline, CTA to the proposal page); featured news (single tile — the 2027 Lorentz workshop selection); program snapshot (a numbered `01–04` list: Workshops · Schools · Conferences · Other activities, each with the *next* upcoming event teaser including title, dates, location); "What is CECAM" breakout (Bone-coloured panel with a short two-paragraph statement and a `Read more →` to About); standing series row (Mixed-Gen, Lectures, MARVEL Classics, Mansigh, Alder Prize as five small cards); footer. Primary CTAs: "Submit a proposal" in hero, "See all events" on program snapshot, "Subscribe" on Bone panel. Imagery: the hero is type-only with a 1px white wireframe overlay; news tile uses a tightly-cropped existing photo from `source/images/` if any work, otherwise a fetched Wikimedia photo of an amorphous-materials micrograph.

**About (`/about`)**
The page exists to give first-time visitors enough institutional context to trust CECAM with a proposal. Sections: hero (Title-cased "Centre Européen de Calcul Atomique et Moléculaire" set large, with a `EST. 1969 — LAUSANNE` mono eyebrow `[verify founding year]`); mission statement (long-form, two columns, Deep-Ink on Paper); the network (a numbered list of CECAM nodes / member countries with a small map illustration); leadership (director + governance, named); history (a vertical timeline of milestones); CTA strip ("Become involved → Contact"). Imagery: one hero environmental photo of the EPFL Lausanne building (source/images/img-00.png is the conference photo — usable for history/network); the network map is a custom inline SVG, not a stock world map.

**Program (`/program`)**
The page exists to let a researcher find an event in under 30 seconds. Sections: page heading (`Program` + mono subhead `2026 · 2027`); filter row (sticky on scroll: type · month · location · search input); event list (one row per event — large date block on the left, title centre, location + status pill on the right, hairline divider between rows; alternating row backgrounds Paper / very-faint cobalt tint); pagination at bottom; "submit proposal" CTA in a sticky bottom-right corner. No hero image — this is a working page, not a marketing page.

**Activities (`/activities`)**
The page exists to surface the standing series that don't fit the workshop/school/conference rhythm. Sections: hero (type-only, "Standing series & prize"); a numbered `01–05` list with one card per series (Mixed-Gen, Webinars, CECAM Lectures, MARVEL Classics, Mansigh Series); each card has a short description and a `Read more →` link; followed by a dedicated Berni J. Alder Prize panel (Bone background, slightly more editorial, with prize description and laureate history `[verify]`). Imagery: one or two source images of past lecture screens or recordings, otherwise abstract overlays.

**News (`/news`)**
The page exists for journalists and the community to scan recent announcements. Sections: page heading (`News`); a year filter row; a list of news items (date in mono on the left, headline + 2-line excerpt on the right, hairline divider); pagination. News detail pages render the post body in a centred max-650px column with a date eyebrow and a back-to-news link at the top.

**Contact (`/contact`)**
The page exists to give a researcher exactly three things they need: the helpdesk email, the postal address, and the mailing-list signup. Sections: hero (compact, just "Contact" + a one-line direction); a two-column block — left column is helpdesk email as a giant `mailto:` link in Lab Cobalt, right column is the postal address typeset large; mailing-list signup row (single email input + Subscribe button, replaced with a mailto fallback at build time); a small visiting-information block (nearest EPFL metro stop, parking note, building accessibility) `[verify]`. No form posts.

### Collections

Default `pages`, `posts`, and `contact` are kept. Two collections are added:

- **events** (`route: /program/{slug}`, `template: event.html`, `list_template: program.html`)
  - `title` text required — event name
  - `slug` slug required — URL slug
  - `kind` select required — workshop · school · conference · other
  - `date_start` datetime required — first day
  - `date_end` datetime required — last day
  - `location` text required — e.g. "CECAM-HQ, EPFL, Lausanne"
  - `organisers` text required — comma-separated list
  - `summary` textarea required — 2–3 sentence teaser used on cards
  - `description` markdown required — full event description
  - `registration_url` url optional — external registration link
  - `status` select required — open · closed · selected · past
  - `featured` boolean optional — surface on homepage
  - `hero_image_url` url optional — header image
  
  Justification: the source clearly distinguishes events (with dates, types, registration) from news posts (with publish dates and bodies). Forcing them into the default `posts` would break filtering on the Program page.

- **activities** (`route: /activities/{slug}`, `template: activity.html`, `list_template: activities.html`)
  - `title` text required — series name
  - `slug` slug required
  - `kind` select required — series · prize
  - `summary` textarea required — one-paragraph description for the index card
  - `description` markdown required — full body
  - `external_url` url optional — link to a separate microsite or archive
  - `order` number required — display order on the Activities index
  
  Justification: standing series (Mixed-Gen, Lectures, MARVEL Classics, Mansigh, Alder Prize) have a different cadence and shape than scheduled events — they need their own listing logic and template.

### Forms
**Mailto fallback** throughout. The Contact page's mailing-list signup renders as `<a href="mailto:helpdesk@cecam.org?subject=Mailing%20list%20subscription">Subscribe to the mailing list</a>`. The Contact page itself uses `<a href="mailto:helpdesk@cecam.org">helpdesk@cecam.org</a>` styled as the primary visual element. Reason: the audience is academic and already lives in email; a plain `mailto:` is more on-brand than a third-party form widget, and matches the institution's existing communication pattern.

## 4 · Design

### Direction
**"Lab cobalt editorial."** A confident, almost agency-style research-institute brand built on a single saturated cobalt field, oversized geometric display type, and mono-coded metadata — the references the user pasted (Denmar Consulting, StomDent, Belikan Marketing) translated into a scientific-institution voice. Touchstones: the CERN brand refresh, MARVEL NCCR's identity, the typographic confidence of Space10's website, and the editorial restraint of EPFL's institutional pages. Cobalt is the dominant surface for emotional sections (hero, calls, breakouts); white is the working surface (Program, News, About body). Numbered lists, hairline dividers, and a mono eyebrow on every section are non-negotiable.

### Type scale
1.25 modular scale, rem-based.
- Display (hero h1): `5.96rem / 1.02 / 700` (clamps to `3.2rem` at mobile)
- H1 (page headings): `3.815rem / 1.05 / 700`
- H2 (section headings): `2.441rem / 1.15 / 700`
- H3 (card / sub headings): `1.563rem / 1.25 / 600`
- Body: `1rem / 1.55 / 400` (Inter)
- Small / meta: `0.8rem / 1.4 / 500` (JetBrains Mono, UPPERCASE, +0.08em tracking)

### Spacing & rhythm
- Container max-width: `1280px` (gutter `40px` desktop, `20px` mobile)
- Section vertical padding: small `64px`, large `128px` (clamps down to `48 / 96` on mobile)
- Grid: 12 columns, `32px` gutters desktop, 4 columns `16px` gutters mobile
- Baseline: an 8px baseline grid governs all spacing tokens (`8 · 16 · 24 · 32 · 48 · 64 · 96 · 128`); type line-heights snap to it; do not enforce per-character baseline alignment.

### Components

- **Header / nav** — `72px` tall, sticky, transparent over cobalt heroes and `#FFFFFF` over white pages. Wordmark "CECAM" in Space Grotesk Bold on the left, 5 nav links in JetBrains Mono UPPERCASE on the right, a single "Submit proposal" pill (Reactor Orange) at the far right. Mobile collapses to a wordmark + hamburger; the open state is a full-screen Lab Cobalt overlay with nav links set huge in Space Grotesk.

- **Hero** — Two variants. Home/About hero: full-bleed Lab Cobalt, type-only, left-aligned headline at Display size, a mono eyebrow above and a one-sentence subhead below, one CTA. A 1px white wireframe overlay (sine wave or molecular orbital line drawing) sits at ~20% opacity in the right two columns. Program/News/Contact hero: compact, white background, page title in H1 with a mono eyebrow.

- **Standard content section** — Mono eyebrow + H2 title in the left 4 columns; body and any media in the right 8 columns. Alternate sides every other section *only* when there is media to balance — pure text sections always stay left-aligned. Always preceded by a 1px hairline divider in `#0B0F2C` at 12% opacity.

- **Card** — Sharp 4px corners on event/news cards; the pop-out "panel" container that holds them uses a 16px radius. Card has a mono date row at top, H3 title, 2-line summary, and a `Read →` link that animates underline-right on hover. On cobalt sections the card surface is Paper; on Paper sections the card surface is Bone.

- **Footer** — Full-bleed Lab Cobalt, white type, four columns: contact block (address + email + phone) · mailing list signup (mailto link styled as a button) · secondary links (Careers, How to, Documents) · legal (Disclaimer, Privacy, © year). EPFL acknowledgement line spans full width at the bottom in mono, small.

- **Buttons** — Primary: solid Lab Cobalt on white pages / solid Paper on cobalt pages, label in Space Grotesk Bold, 4px corners, no shadow, `16px / 24px` padding. Secondary: outlined 1px in current ink colour, transparent fill. Link: underline-on-hover with a 200ms ease, arrow `→` glyph that translates 4px right on hover. Focus: visible 2px Reactor-Orange outline offset 2px — never remove.

- **Forms** — Single 1px bottom border on inputs (no full-box border), label in JetBrains Mono UPPERCASE above the input, error state in Reactor Orange, focus state thickens the bottom border to 2px Lab Cobalt. Submit button matches the primary button spec.

### Per-page layout

**Home (`/`)**
01 Header (transparent over cobalt) → 02 Hero (full-bleed Lab Cobalt, type-only, mono eyebrow with open-call deadline, Display headline, subhead, "Submit a proposal" CTA, wireframe overlay) → 03 Open-call breakout (Paper card on Bone strip, Reactor-Orange pill "OPEN CALL", H2, deadline date in mono, two-line summary, CTA) → 04 Program snapshot (Lab Cobalt full-bleed, mono eyebrow "PROGRAM 2026·2027", numbered `01–04` list with the next event under each type) → 05 Featured news (Paper, single oversize card with photo on the left and the 2027 Lorentz workshop write-up on the right, asymmetric) → 06 "What is CECAM" (Bone breakout, two-column long-form intro + Read More) → 07 Standing series row (Paper, 5 cards in a row, scrollable on mobile) → 08 Footer (Lab Cobalt).

**About (`/about`)**
01 Header → 02 Hero (cobalt, type-only, "Centre Européen de Calcul Atomique et Moléculaire" set at Display, mono eyebrow `EST. 1969 · LAUSANNE`) → 03 Mission (Paper, two-column body with a big pull quote on the right) → 04 The network (Bone breakout, custom inline-SVG map of CECAM nodes, numbered node list below) → 05 Leadership (Paper, simple name + role grid) → 06 Timeline (Lab Cobalt, milestones as a vertical numbered list with mono dates) → 07 CTA strip (Bone, "Get involved → Contact") → 08 Footer.

**Program (`/program`)**
01 Header (over Paper) → 02 Compact hero (Paper, H1 + mono subhead `2026·2027`) → 03 Sticky filter row (Paper, hairline dividers between filters, JetBrains Mono labels) → 04 Event list (Paper, one row per event with date block + title + location + status pill, alternating row backgrounds with a faint cobalt tint at 4% opacity) → 05 Pagination → 06 Sticky bottom-right "Submit a proposal" floating button → 07 Footer.

**Activities (`/activities`)**
01 Header → 02 Hero (cobalt, type-only, "Standing series & prize") → 03 Numbered `01–05` series list (Paper, one wide card per series with hairline divider between) → 04 Alder Prize panel (Bone, oversized — half the section is a quote from past laureate, half is the prize description and CTA, asymmetric) → 05 Footer.

**News (`/news`)**
01 Header → 02 Compact hero (Paper, "News" + mono year filter) → 03 News list (Paper, mono date on left, headline + 2-line excerpt on right, hairline between) → 04 Pagination → 05 Footer. News detail pages: 01 Header → 02 Back-to-news link + mono date eyebrow → 03 H1 title (left-aligned, max 8 columns) → 04 Body (centred 650px max column) → 05 Related news (3 cards) → 06 Footer.

**Contact (`/contact`)**
01 Header → 02 Compact hero (Paper, "Contact" + one-line direction) → 03 Two-column block (left: helpdesk email as giant Lab-Cobalt `mailto:` link at H1 size; right: postal address in Space Grotesk at H2 size, with a small mono `EPFL · LAUSANNE` eyebrow) → 04 Mailing-list signup row (Bone, single mailto button) → 05 Visiting information (Paper, small grid: metro stop, parking, accessibility) → 06 Footer.

### Imagery plan

| Page | Slot | Treatment | Source | Search query (if photo) | Aspect |
|------|------|-----------|--------|-------------------------|--------|
| Home | Hero overlay | 1px white wireframe sine-wave / molecular orbital line drawing at 20% opacity, right two columns | SVG illustration — inline | — | n/a |
| Home | Featured news tile | Tight crop, colour-graded toward cobalt | Photograph | `amorphous material micrograph electron microscope` | 4:3 |
| Home | "What is CECAM" breakout (optional decorative) | Small inline SVG of a stylised lattice / unit cell, Lab Cobalt on Bone | SVG illustration — inline | — | square |
| About | Hero environmental | Wide environmental photo of EPFL Lausanne campus exterior, desaturated and tinted | Photograph | `EPFL Lausanne campus exterior architecture` | 21:9 |
| About | History timeline marker | Existing conference photo `source/images/img-00.png` | Source asset | — | 4:3 |
| About | Network map | Custom inline SVG of Europe with CECAM node dots in Reactor Orange on Lab Cobalt | SVG illustration — inline | — | 16:9 |
| Program | Event card thumbnails | Per-event `hero_image_url` from the events collection; fallback is a Lab-Cobalt colour block with the event kind in mono | Photograph or Color block | per event | 16:9 |
| Activities | Series cards | Small abstract SVG icons (one per series — a microphone for Webinars, a lectern for Lectures, a chalkboard for Classics, a speech bubble for Mansigh, a medal for Alder) | SVG illustration — inline | — | square |
| Activities | Alder Prize panel portrait | Square portrait of a past laureate, monochrome with cobalt duotone | Photograph | `theoretical physicist portrait black and white` | 1:1 |
| News | News detail hero | Per-post optional hero image | Photograph or Source asset | per post | 16:9 |
| Contact | (no images) | — | — | — | — |
| Global | Wordmark / logo | Use existing CECAM wordmark if available in `source/images/`; otherwise typeset "CECAM" in Space Grotesk Bold | Source asset | — | n/a |

Fetcher note: run `bash scripts/fetch-image.sh "amorphous material micrograph electron microscope"` and `bash scripts/fetch-image.sh "EPFL Lausanne campus exterior architecture"` before writing the templates. Inspect `source/images/img-00.png` through `img-11.png` first — `img-00.png` (conference audience) is usable; `img-01.jpeg` (cartoon vintage computers) is not on-brand and should be skipped.

### Motion
Very little, snappy. 200ms ease-out fades on hover transitions for links and cards. Underline-grow-from-left on text links. Buttons get a 1px translate down on `:active` and no shadow. The hero wireframe overlay may drift horizontally over a 30-second loop at very low amplitude — optional, off by default with `prefers-reduced-motion`. No scroll-triggered reveal animations, no parallax, no page-transition curtains.

### What NOT to do
- Don't introduce Material Icons or any rounded "card with shadow" pattern — that is the exact look the rebuild is replacing.
- Don't use stock photography of "scientists in white coats pointing at screens" — it reads as pharma marketing and undermines the institutional voice; prefer abstract micrographs, lattice diagrams, or restrained architectural photography.
- Don't introduce a second saturated colour to compete with Lab Cobalt; Reactor Orange is a *pill and focus-ring* colour, never a section background.
- Don't centre body text or use justified alignment — keep type left-aligned, English/French ragged-right.
- Don't shrink the display type below the prescribed scale on desktop in pursuit of "balance"; the oversized hero is the brand, and the references make this explicit.
