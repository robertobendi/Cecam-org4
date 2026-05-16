<?php
/**
 * scripts/seed-content.php — seed the CECAM site's content after install.
 *
 * Idempotent: uses INSERT OR REPLACE on (collection, slug). Safe to re-run.
 *
 *   php scripts/seed-content.php
 *
 * Reads the SQLite DB at data/pebblestack.sqlite — must be run AFTER
 * /install has been hit successfully.
 */

declare(strict_types=1);

$dbPath = __DIR__ . '/../data/pebblestack.sqlite';
if (!is_file($dbPath)) {
    fwrite(STDERR, "seed-content: database not found at {$dbPath}\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $dbPath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$now = time();

/**
 * Upsert an entry. `$createdAt` is also stored as the row's created_at,
 * which lets event ordering use date_start without abusing publish_at
 * (publish_at gates visibility — events with publish_at in the future
 * would render as 404).
 */
function upsert(PDO $pdo, string $collection, string $slug, array $data, ?int $publishAt, int $createdAt, int $now): void {
    $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $sql = "INSERT INTO entries (collection, slug, status, data, publish_at, created_at, updated_at)
            VALUES (:c, :s, 'published', :d, :p, :ca, :ua)
            ON CONFLICT(collection, slug) DO UPDATE SET
                status='published',
                data=excluded.data,
                publish_at=excluded.publish_at,
                created_at=excluded.created_at,
                updated_at=excluded.updated_at";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'c'  => $collection,
        's'  => $slug,
        'd'  => $json,
        'p'  => $publishAt,
        'ca' => $createdAt,
        'ua' => $now,
    ]);
}

// ───────────────────────────────────────────────────────────────────
// Pages (About, Contact route to dedicated templates via page.twig)
// ───────────────────────────────────────────────────────────────────

upsert($pdo, 'pages', 'about', [
    'title'   => 'About CECAM',
    'slug'    => 'about',
    'eyebrow' => 'EST. 1969 · LAUSANNE',
    'lede'    => 'A European inter-governmental research organisation, headquartered at EPFL in Lausanne, convening computational science across the continent since 1969.',
    'meta_description' => 'CECAM is a European research organisation founded in 1969, headquartered at EPFL Lausanne, convening computational atomic and molecular simulation across thirteen-plus national and regional nodes.',
], $now, $now, $now);

upsert($pdo, 'pages', 'contact', [
    'title'   => 'Contact CECAM',
    'slug'    => 'contact',
    'eyebrow' => 'EPFL · LAUSANNE',
    'lede'    => 'helpdesk@cecam.org — the fastest way to reach the team. Postal address, mailing-list signup, and visiting information below.',
    'meta_description' => 'Contact CECAM — helpdesk email, postal address at EPFL Lausanne, mailing-list signup, and visiting information.',
], $now, $now, $now);

// ───────────────────────────────────────────────────────────────────
// Events
// ───────────────────────────────────────────────────────────────────

$events = [
    [
        'slug'       => 'deep-learning-materials-science',
        'title'      => 'Deep learning in materials science: interpretation, generalization, and the risk of overfitting',
        'kind'       => 'workshop',
        'date_start' => '2026-09-08',
        'date_end'   => '2026-09-12',
        'location'   => 'CECAM-HQ, EPFL · Lausanne',
        'organisers' => 'Nicola Marzari, Boris Kozinsky, Anatole von Lilienfeld',
        'summary'    => 'A focused workshop on the failure modes of machine-learning interatomic potentials — how they extrapolate, where they break, and what the field can do about it.',
        'description' => "## Background\n\nMachine-learning interatomic potentials have moved from a research curiosity to an everyday tool in computational materials science. The accuracy of the best models on in-distribution benchmarks is now competitive with DFT, at a small fraction of the cost. But the field's understanding of *when these models fail* — and how to detect failure before publishing the result — has not kept pace.\n\n## Aims\n\nThis CECAM workshop pulls together model developers, benchmark designers, and the materials-science users on the receiving end of these models. Over five days we will:\n\n- Survey the current state of generalization tests, from the simple holdout to active-learning and Bayesian estimators.\n- Examine the documented failure modes — phase transitions outside training distribution, dynamical instabilities, spurious states near transition states.\n- Draft a methodological note on what a *trustworthy* MLIP publication should include, intended for circulation among the simulation community.\n\n## Outcome\n\nA short methods paper, jointly authored by attendees, plus a public list of \"red-flag\" tests that journals and reviewers can apply.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => true,
    ],
    [
        'slug'       => 'picking-flowers-fleu',
        'title'      => 'Picking flowers: hands-on FLEU',
        'kind'       => 'school',
        'date_start' => '2026-09-23',
        'date_end'   => '2026-09-27',
        'location'   => 'CECAM-HQ, EPFL · Lausanne',
        'organisers' => 'Camille Scalliet, Markus Müller, Aleks Reinhardt',
        'summary'    => 'A practical five-day school on FLEU, the free-energy library for unification of estimators, aimed at PhD students and early postdocs.',
        'description' => "## Who this is for\n\nPhD students and postdocs who have done a free-energy calculation and want to do it better. Some exposure to molecular dynamics or Monte Carlo is assumed; FLEU itself will be taught from scratch.\n\n## Curriculum\n\n- Day 1 — the unified estimator framework: WHAM, MBAR, TI, BAR in one notation.\n- Day 2 — sampling: replica exchange, well-tempered metadynamics, expanded-ensemble methods.\n- Day 3 — error estimation: integrated autocorrelation, block analysis, bootstrap on top of the estimator.\n- Day 4 — hands-on labs on benchmark systems: water, alanine dipeptide, a small protein, an ionic liquid.\n- Day 5 — bring-your-own-system afternoon, with FLEU developers present to debug.\n\nLaptops with FLEU pre-installed will be provided. Limited to 30 participants.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => true,
    ],
    [
        'slug'       => 'spin-orbit-electronic-structure',
        'title'      => 'Psi-k / CECAM research conference on spin–orbit interaction in electronic structure',
        'kind'       => 'conference',
        'date_start' => '2026-11-09',
        'date_end'   => '2026-11-13',
        'location'   => 'CECAM-FR-MOSER · Lyon',
        'organisers' => 'Silke Biermann, Igor Mazin, Cesare Franchini',
        'summary'    => 'The main purpose of this Psi-k/CECAM research conference is to highlight very recent theoretical and computational developments related to the interplay of spin–orbit interaction with electronic structure.',
        'description' => "## Scope\n\nThis joint Psi-k / CECAM research conference, hosted by CECAM-FR-MOSER in Lyon, brings together the community working on relativistic effects in correlated and topological materials. Talks will cover:\n\n- Recent advances in fully-relativistic DFT and DMFT.\n- Spin–orbit coupling in topological insulators, Weyl semimetals, and altermagnets.\n- Heavy-fermion physics and its computational treatment.\n- Spin-orbit-driven phenomena in low-dimensional materials.\n\n## Format\n\nFive plenary sessions, three poster sessions, and a final-afternoon roundtable on open methodological problems. ~120 participants. Limited travel support is available for early-career researchers from underrepresented CECAM nodes.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => false,
    ],
    [
        'slug'       => 'esl-modules-electronic-structure',
        'title'      => 'Integration of ESL modules into electronic-structure codes',
        'kind'       => 'other',
        'date_start' => '2027-02-17',
        'date_end'   => '2027-02-28',
        'location'   => 'CECAM-HQ, EPFL · Lausanne',
        'organisers' => 'Yann Pouillon, Volker Blum, Micael Oliveira',
        'summary'    => 'Two-week extended-format event for code developers integrating Electronic Structure Library (ESL) modules into their codes — coding mornings, library design afternoons.',
        'description' => "## What this is\n\nThis is not a workshop in the usual CECAM sense — it is a two-week working session, focused on getting code written. Mornings are open coding time with all developers in one room; afternoons are short design discussions on specific modules.\n\n## Targets\n\n- LibPSML and LibGridXC adoption in three currently-non-ESL DFT codes.\n- A working ESL-based test harness shared across participating codes.\n- Documentation sprints for two modules that need them.\n\n## Who should come\n\nActive code developers only. We do not have space for observers; please don't apply if you cannot commit to a working pull request by end-of-event.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => false,
    ],
    [
        'slug'       => 'fracture-amorphous-materials-2027',
        'title'      => 'Fracture of amorphous materials across the scales',
        'kind'       => 'workshop',
        'date_start' => '2027-04-12',
        'date_end'   => '2027-04-16',
        'location'   => 'CECAM-HQ, EPFL · Lausanne',
        'organisers' => 'Maximilian Ries, Sebastian Pfaller, Andrea Giuntoli',
        'summary'    => 'Selected as the 2027 CECAM-Lorentz workshop: a multi-scale workshop on the fracture mechanics of amorphous solids, bridging atomistic, mesoscale, and continuum methods.',
        'description' => "## Selection\n\nThis is the selected 2027 CECAM-Lorentz workshop — a joint scheme between CECAM and the Lorentz Center that funds one cross-disciplinary multi-scale workshop per year. Congratulations to the organising team.\n\n## Scientific scope\n\nAmorphous materials — silica glasses, metallic glasses, amorphous polymers — fracture in ways that are fundamentally different from crystalline solids. The shear-transformation-zone model, mesoscale plasticity, and atomistic simulations of crack propagation have each given partial pictures; none has connected cleanly to the engineering-scale models that practitioners actually use.\n\nThis workshop is an attempt to close that gap. Participants are drawn deliberately from across atomistic, mesoscale, and continuum communities, with the expectation that the conversation is uncomfortable.\n\n## Format\n\nFive days, ~55 participants, half talks and half open-problem sessions. The output is a roadmap document, to be circulated through both CECAM and Lorentz Center channels.",
        'registration_url' => '',
        'status'     => 'selected',
        'featured'   => true,
    ],
    [
        'slug'       => 'mlff-active-learning-benchmark',
        'title'      => 'Active learning benchmarks for machine-learning force fields',
        'kind'       => 'workshop',
        'date_start' => '2027-05-31',
        'date_end'   => '2027-06-04',
        'location'   => 'CECAM-DE-MMS · Mainz',
        'organisers' => 'Klaus-Robert Müller, Stefan Goedecker, Marivi Fernández-Serra',
        'summary'    => 'Designing a benchmark suite for active-learning loops in MLFF training — what does a fair, falsifiable comparison even look like in this setting?',
        'description' => "## Background\n\nActive learning is now the default training paradigm for production MLFF workflows, but no shared benchmark exists for comparing one active-learning strategy to another. Most published comparisons measure the wrong thing — final test error after a fixed budget — when the question that matters in practice is: how does the model behave halfway through, when the budget is half-exhausted and the user has to decide whether to continue.\n\n## Workshop output\n\nA shared benchmark suite, hosted on the CECAM GitLab, that any group can run their active-learning strategy against. The benchmark will be open-sourced and citable by the time of the next CECAM-MARVEL Classics talk in 2027.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => false,
    ],
    [
        'slug'       => 'quantum-embedding-correlated-materials',
        'title'      => 'Quantum-embedding methods for strongly-correlated materials',
        'kind'       => 'school',
        'date_start' => '2027-07-12',
        'date_end'   => '2027-07-23',
        'location'   => 'CECAM-IT-SIMUL · Trieste',
        'organisers' => 'Massimo Capone, Garnet Chan, Antoine Georges',
        'summary'    => 'Two-week graduate school on quantum-embedding methods — DMFT, DMET, EDMFT and their modern descendants — for strongly-correlated electron systems.',
        'description' => "## Curriculum\n\nFor PhD students and postdocs entering the strongly-correlated-electrons community. The school spans:\n\n- Week 1 — single-site DMFT from scratch, hybridisation expansion impurity solvers, the self-consistent loop in practice.\n- Week 2 — extensions: cluster DMFT, DMET, GW+EDMFT, and the open frontier of dynamical-vertex methods.\n\nMornings are blackboard lectures. Afternoons are hands-on labs using TRIQS, ALPS, and CHYPS.\n\n## Application\n\nLimited to 40 students. Application includes a 200-word statement of motivation and a letter from your supervisor. Travel grants available; see the application form.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => false,
    ],
    [
        'slug'       => 'biomolecular-simulation-water-frontiers',
        'title'      => 'Biomolecular simulation at the water–protein frontier',
        'kind'       => 'conference',
        'date_start' => '2027-10-04',
        'date_end'   => '2027-10-08',
        'location'   => 'CECAM-NL · Amsterdam',
        'organisers' => 'Sander Pronk, Charlotte Deane, Modesto Orozco',
        'summary'    => 'A research conference on the interplay between explicit water modelling and protein simulation — at the boundary between biophysics and modern force-field development.',
        'description' => "## Scope\n\nThe water model is the silent partner of every biomolecular simulation. Five-day conference dedicated to what's changing at that interface — new water models calibrated against neutron-scattering data, polarizable water in protein simulations, and the slow walk away from TIP3P-and-friends in production workflows.\n\n## Format\n\nThirty-five invited talks, four poster sessions, and a closing-afternoon panel on what 'good practice' should look like for biomolecular MD by 2030. ~150 participants.",
        'registration_url' => '',
        'status'     => 'open',
        'featured'   => false,
    ],
    [
        'slug'       => 'mixed-gen-march-2026',
        'title'      => 'Mixed-Gen 2026 March session: rare-event sampling for catalysis',
        'kind'       => 'other',
        'date_start' => '2026-03-18',
        'date_end'   => '2026-03-18',
        'location'   => 'Online · Zoom',
        'organisers' => 'CECAM Mixed-Gen committee',
        'summary'    => 'A one-day online Mixed-Gen session: rare-event sampling methods applied to heterogeneous catalysis, with three talks and a poster session for early-career researchers.',
        'description' => "## What is Mixed-Gen\n\nMixed-Gen is the CECAM standing online series for talks and poster sessions on advanced simulation topics — designed to mix generations, with junior and senior researchers on the same programme. See [the activities page](/activities/01-mixed-gen) for the full background.\n\n## This session\n\nThree talks (45 min each) on:\n\n1. Variational milestoning for catalytic reactions.\n2. ML-accelerated transition-path sampling.\n3. Reaction coordinate discovery in metallic catalysts.\n\nFollowed by a 90-minute poster session for early-career attendees, with breakout rooms for one-on-one discussion. Free to attend; please register via the link.",
        'registration_url' => '',
        'status'     => 'past',
        'featured'   => false,
    ],
];

foreach ($events as $e) {
    $tsStart = strtotime($e['date_start'] . ' 09:00:00 UTC');
    $data = [
        'title'            => $e['title'],
        'slug'             => $e['slug'],
        'kind'             => $e['kind'],
        'date_start'       => $e['date_start'] . ' 09:00:00',
        'date_end'         => $e['date_end']   . ' 18:00:00',
        'location'         => $e['location'],
        'organisers'       => $e['organisers'],
        'summary'          => $e['summary'],
        'description'      => $e['description'],
        'registration_url' => $e['registration_url'],
        'status'           => $e['status'],
        'featured'         => $e['featured'] ? '1' : '',
        'hero_image_url'   => '',
    ];
    // publish_at = a past timestamp so the event is published *now* even
    // though it happens in the future. created_at = the actual event date,
    // used by the collection's order_by='created_at ASC' for chronological
    // listing on /program.
    upsert($pdo, 'events', $e['slug'], $data, $now - 86400, $tsStart, $now);
}

// ───────────────────────────────────────────────────────────────────
// Activities
// ───────────────────────────────────────────────────────────────────

$activities = [
    [
        'slug'    => '01-mixed-gen',
        'title'   => 'Mixed-Gen',
        'kind'    => 'series',
        'order'   => 1,
        'summary' => 'A series of online talks and poster sessions on advanced topics in simulation and modelling — and their applications — for simulators young in years or at heart.',
        'description' => "## Format\n\nMixed-Gen meets monthly online. Each session is structured around three talks (45 minutes each) plus a moderated poster session for early-career participants. The pairing is intentional: an established researcher giving a methodological talk, a mid-career talk on a hard application, and an early-career talk on something nobody else has tried yet.\n\nSessions are recorded and posted to the CECAM lecture archive. There is no registration fee.\n\n## Schedule\n\nMonthly through the academic year, paused in July and August. The current 2026 cycle has covered rare-event sampling for catalysis, polarisable models for biomolecules, and active learning for MLFFs — recordings linked from each past session in the archive.\n\n## Who should attend\n\nThe series is named for the deliberate mixing of generations — PhD students attending alongside their supervisors and their supervisors' supervisors. The format is designed so that the questions in the room come from all three.",
        'external_url' => '',
    ],
    [
        'slug'    => '02-cecam-lectures',
        'title'   => 'CECAM Lectures',
        'kind'    => 'series',
        'order'   => 2,
        'summary' => 'A standing lecture series, launched in April 2015, to highlight interesting developments in different areas of computational science.',
        'description' => "## A decade of lectures\n\nCECAM Lectures launched in April 2015 and has run continuously since — a single hour-long online lecture, every two to three weeks, on something happening at the methodological edge of computational science. As of mid-2026, the series has accumulated more than two hundred talks; the full archive is open, indexed by speaker and topic, and free to watch.\n\n## What we lecture on\n\nThe brief is deliberately wide. Recent lectures have covered:\n\n- Diffusion-model-based generative chemistry.\n- The state of the art in many-body Green's function methods.\n- New developments in coarse-grained polymer simulation.\n- Reproducibility of high-throughput DFT databases.\n\nIf you have a candidate speaker — or you are a candidate speaker — email helpdesk@cecam.org.",
        'external_url' => '',
    ],
    [
        'slug'    => '03-marvel-classics',
        'title'   => 'CECAM-MARVEL Classics',
        'kind'    => 'series',
        'order'   => 3,
        'summary' => 'A lecture series in which milestone methods and algorithms are presented by their originators — taking a different look at fundamental developments in simulation and modelling.',
        'description' => "## Why we run this\n\nGraduate students in computational science routinely use methods invented thirty or forty years ago, without ever hearing the person who invented them say *why*. CECAM-MARVEL Classics is the antidote: a yearly cycle of three to four lectures, each delivered by the originator of a now-canonical method, on what motivated the work, what didn't work, and what they'd do differently today.\n\nThe series is run jointly with [MARVEL](https://nccr-marvel.ch), the Swiss National Centre of Competence in Research on computational design of novel materials.\n\n## Recent talks\n\n- Michele Parrinello on the development of Car-Parrinello molecular dynamics.\n- Daan Frenkel on configuration-bias Monte Carlo.\n- Giulia Galli on first-principles dynamics in liquid water.\n\nLectures are recorded and indexed alongside the main CECAM Lectures archive.",
        'external_url' => '',
    ],
    [
        'slug'    => '04-mansigh-series',
        'title'   => 'Mary Ann Mansigh Conversation Series',
        'kind'    => 'series',
        'order'   => 4,
        'summary' => "Conversations on non-strictly-technical topics of cultural interest for the simulation and modelling community — talks introducing a subject followed by a conversation with the audience.",
        'description' => "## The brief\n\nThe Mansigh Conversation Series exists because the simulation community has cultural questions that don't get aired in regular workshops — what supervision should look like, how research integrity is being eroded, how the field treats the next generation, what the AI moment is doing to the academy.\n\nThe format reflects the informal nature of those questions. Each session starts with a 30-minute talk introducing the topic, then opens into a moderated conversation between the speaker and the audience for the rest of the hour. Sessions are *not* recorded — the off-the-record nature of the conversation is the point.\n\n## Named for\n\nMary Ann Mansigh — programmer at Lawrence Livermore in the early molecular-dynamics era, collaborator of Berni Alder, and one of the people whose work made computational science possible at all.",
        'external_url' => '',
    ],
    [
        'slug'    => '05-cecam-webinars',
        'title'   => 'CECAM Webinars',
        'kind'    => 'series',
        'order'   => 5,
        'summary' => 'Topical webinar series convened by CECAM nodes — typically four to six talks across two days, on a tightly-scoped methodological question.',
        'description' => "## What this series is\n\nWhere Mixed-Gen is generational and CECAM Lectures are wide-net, the CECAM Webinars are *narrow* — a node decides that a particular methodological question needs a focused two-day discussion online, and runs it.\n\nA typical webinar has four to six talks distributed across two consecutive afternoons (CET), with a moderated discussion at the end of each day. Most of the value is in the discussion; the talks set up shared vocabulary.\n\n## Recent webinars\n\n- Open-shell DFT in long-range corrected hybrids (CECAM-DE-MMS, March 2026).\n- Path-integral methods for nuclear quantum effects in water (CECAM-IT-SIMUL, May 2026).\n- Differentiable molecular simulation (CECAM-UK, October 2026).\n\nWebinars are organised by individual nodes — to propose one, email the host node directly or get in touch with helpdesk@cecam.org.",
        'external_url' => '',
    ],
    [
        'slug'    => '06-alder-prize',
        'title'   => 'Berni J. Alder CECAM Prize',
        'kind'    => 'prize',
        'order'   => 6,
        'summary' => "CECAM's biennial prize, named for Berni J. Alder — one of the founders of molecular dynamics — recognising exceptional contributions to the microscopic simulation of matter.",
        'description' => "## The prize\n\nThe Berni J. Alder CECAM Prize is awarded biennially by CECAM, with the support of the CECAM Council, for exceptional contributions to the field of microscopic simulation of matter. The prize consists of a medal, a written citation, and a plenary lecture delivered at a CECAM workshop of the laureate's choosing in the year following the award.\n\n## Named for\n\nBerni Julian Alder (1925–2020) was, with Tom Wainwright, the inventor of molecular dynamics — the technique that underlies almost everything CECAM convenes around. The prize honours that lineage.\n\n## Recent laureates\n\n- 2024 — **Daan Frenkel** for foundational contributions to statistical mechanics, soft-matter simulation, and the rare-event sampling methods (Configurational-Bias MC, Wang-Landau, BAR) that the field uses every day.\n- 2022 — **Giulia Galli** for first-principles molecular dynamics in liquid water and complex condensed-matter systems.\n- 2020 — **Michele Parrinello** for the development of *ab initio* molecular dynamics (Car-Parrinello), and for the metadynamics family of enhanced-sampling methods.\n\n## Nomination\n\nNominations for the 2026 prize are open until the end of February 2026. Nominators must be senior researchers in the field; self-nomination is not accepted. Email helpdesk@cecam.org for the nomination template.",
        'external_url' => '',
    ],
];

foreach ($activities as $a) {
    $data = [
        'title'        => $a['title'],
        'slug'         => $a['slug'],
        'kind'         => $a['kind'],
        'summary'      => $a['summary'],
        'description'  => $a['description'],
        'external_url' => $a['external_url'],
        'order'        => (string) $a['order'],
    ];
    upsert($pdo, 'activities', $a['slug'], $data, $now - 86400, $now, $now);
}

// ───────────────────────────────────────────────────────────────────
// News posts
// ───────────────────────────────────────────────────────────────────

$posts = [
    [
        'slug'    => '2027-lorentz-workshop-selected',
        'title'   => 'The 2027 CECAM-Lorentz workshop has been selected',
        'kicker'  => 'Selection',
        'publish' => '2026-03-04',
        'excerpt' => 'Congratulations to Maximilian Ries, Sebastian Pfaller and Andrea Giuntoli — their proposed workshop, Fracture of Amorphous Materials Across the Scales, has been selected for the CECAM-Lorentz joint scheme. It will take place at CECAM-HQ, EPFL Lausanne, 12–16 April 2027.',
        'body'    => "The CECAM scientific committee and the Lorentz Center jointly select one workshop per year under the CECAM-Lorentz scheme — a workshop that cuts across at least two communities, runs in the dedicated Lorentz format, and is expected to produce a public methodological output.\n\nThis year's selection is *[Fracture of Amorphous Materials Across the Scales](/program/fracture-amorphous-materials-2027)*, proposed by **Maximilian Ries** (FAU Erlangen-Nürnberg), **Sebastian Pfaller** (FAU Erlangen-Nürnberg), and **Andrea Giuntoli** (University of Groningen).\n\n## Why this proposal\n\nThe selection committee picked the proposal for three reasons:\n\n1. **The problem is real and unsolved.** Amorphous materials — metallic glasses, polymer glasses, silica — fracture in ways that crystalline-fracture intuition does not predict, and the atomistic, mesoscale, and continuum communities have largely been working past each other.\n2. **The organising team spans those communities.** Ries and Pfaller bring the mesoscale plasticity perspective; Giuntoli brings the atomistic and polymer side. The proposal commits to inviting attendees from the continuum-mechanics community as well.\n3. **The deliverable is concrete.** A roadmap document, jointly authored, circulated through CECAM and Lorentz channels.\n\n## What's next\n\nThe organisers will publish a participant call in summer 2026. Funding decisions for travel grants will be announced in November 2026. The workshop runs **12–16 April 2027** at CECAM-HQ, EPFL Lausanne, with ~55 places.\n\nFor questions about the workshop, email the organisers directly. For questions about the CECAM-Lorentz scheme, email helpdesk@cecam.org.",
        'author'  => 'CECAM Directorate',
        'hero'    => '/uploads/amorphous_porous_silicon.jpg',
    ],
    [
        'slug'    => 'flagship-2027-2028-call-open',
        'title'   => 'CECAM Flagship call for 2027–2028 is open',
        'kicker'  => 'Call',
        'publish' => '2026-02-12',
        'excerpt' => 'The biennial Flagship call shapes CECAM\'s program for the next two years. Submissions are open until 17 July 2026 — proposals for workshops, schools, and conferences in the broad area of simulation and modelling are welcome.',
        'body'    => "The Flagship call is how CECAM's program is built. Every two years we put the next biennium of workshops, schools, and conferences out for submission from the community — and select between forty and sixty events for funding, scheduling, and full HQ support.\n\n## What we fund\n\n- **Workshops** — 5-day, ~30-person methodological deep dives. The default CECAM format.\n- **Schools** — 5- to 10-day training events for PhD students and early postdocs.\n- **Conferences** — 4- to 5-day, ~120-person conferences on broader topics.\n- **Other formats** — extended-format coding sprints, sandpits, joint Psi-k events.\n\nFunding covers travel and accommodation for invited speakers, local logistics, and CECAM HQ administrative support. Local nodes provide the venue and on-the-ground organisation.\n\n## Timeline\n\n- **17 July 2026** — submission deadline (23:59 CET).\n- **August–October 2026** — review by the CECAM scientific committee.\n- **November 2026** — decisions announced.\n- **January 2027** — funding window opens; events scheduled across 2027 and 2028.\n\n## How to propose\n\nProposals are submitted through the CECAM proposal portal. The template is available from helpdesk@cecam.org — short, but specific. Read [the program page](/program#open-call) for what we look for in a strong proposal.\n\nIf you have a question about whether a proposal idea is in scope, email us before drafting. We'd rather answer one question early than read one weak proposal late.",
        'author'  => 'CECAM Scientific Committee',
        'hero'    => '/uploads/scanning_electron_microscope.jpg',
    ],
    [
        'slug'    => 'daan-frenkel-2024-alder-prize',
        'title'   => 'Daan Frenkel awarded the 2024 Berni J. Alder CECAM Prize',
        'kicker'  => 'Prize',
        'publish' => '2024-11-20',
        'excerpt' => 'The Berni J. Alder CECAM Prize for 2024 has been awarded to Daan Frenkel for foundational contributions to statistical mechanics, soft-matter simulation, and the rare-event sampling methods used daily by the field.',
        'body'    => "The 2024 Berni J. Alder CECAM Prize has been awarded to **Daan Frenkel** (University of Cambridge) for foundational contributions to statistical mechanics, soft-matter simulation, and the rare-event sampling methods — Configurational-Bias Monte Carlo, Wang-Landau, the Bennett Acceptance Ratio estimator — that the simulation community uses every day.\n\n## The citation\n\nThe selection committee writes:\n\n> \"For more than four decades, Daan Frenkel has set the methodological vocabulary of a generation of computational physicists, chemists, and materials scientists. The methods he developed are taught, by name, in every graduate course in molecular simulation; the textbook he co-authored with Berend Smit, *Understanding Molecular Simulation*, has trained more PhD students than any other resource in the field.\"\n\n## The lecture\n\nProfessor Frenkel will deliver the laureate's plenary lecture at the [*Fracture of Amorphous Materials Across the Scales*](/program/fracture-amorphous-materials-2027) workshop in April 2027 at CECAM-HQ, EPFL Lausanne. The lecture will be open to the community and recorded.\n\n## About the prize\n\nThe Berni J. Alder CECAM Prize is awarded biennially. See the [prize page](/activities/06-alder-prize) for the full citation, recent laureates, and the nomination process.",
        'author'  => 'CECAM Scientific Committee',
        'hero'    => '/uploads/trna_synthetase_molecular.png',
    ],
    [
        'slug'    => 'new-finland-node-accession',
        'title'   => 'CECAM-FI joins the network',
        'kicker'  => 'Network',
        'publish' => '2026-01-15',
        'excerpt' => 'After two years of associate membership, CECAM-FI — hosted at Aalto University, Helsinki — has been confirmed as a full CECAM node. The accession brings the network to thirteen nodes.',
        'body'    => "At the December 2025 CECAM Council meeting in Lausanne, the Council confirmed the accession of **CECAM-FI**, hosted at Aalto University and led by Patrick Rinke, as the thirteenth full node of the CECAM network.\n\n## Background\n\nCECAM-FI has been an associate node since 2024, running two associate-status workshops on machine-learning interatomic potentials and electronic excited states. The associate period — required for any new node — was used to confirm operational fit with HQ, build relationships with neighbouring nodes (CECAM-DK in Copenhagen, CECAM-DE-MMS in Mainz), and align the proposed scientific program with the overall CECAM portfolio.\n\n## What the network gains\n\nCECAM-FI brings a strong machine-learning-in-chemistry profile to a network where that work has, until now, been clustered in a small number of nodes. The Finnish node is expected to host two to three workshops per Flagship cycle, with a particular focus on the intersection of ML methods and excited-state electronic structure.\n\n## Welcome\n\nWelcome to CECAM-FI. The node's first full-status workshop will be announced in the next Flagship cycle.",
        'author'  => 'CECAM Directorate',
        'hero'    => '',
    ],
    [
        'slug'    => 'mansigh-series-fall-2026',
        'title'   => 'Mansigh Conversation Series · fall 2026 programme',
        'kicker'  => 'Series',
        'publish' => '2026-04-02',
        'excerpt' => 'The Mary Ann Mansigh Conversation Series returns this autumn with four sessions — on supervision, on the AI moment in academic life, on data stewardship, and on the working life of late-career researchers.',
        'body'    => "The Mansigh series is one of the quieter parts of the CECAM program — four hour-long online conversations a year, deliberately off-the-record, on the cultural and structural questions the simulation community is living through and rarely talks about in public.\n\nThe fall 2026 programme:\n\n- **October** — *Supervising at scale* — what supervising twelve PhD students looks like in practice, with **Cecilia Clementi**.\n- **November** — *Late-career working lives* — what changes when you've been doing this for forty years, with **Berend Smit**.\n- **December** — *The AI moment in the academy* — what generative AI has done to the rhythm of producing computational science, with **Anatole von Lilienfeld**.\n- **January** — *Data stewardship after the FAIR moment* — what the simulation community got right and wrong about open data, with **Claudia Draxl**.\n\nSessions are *not* recorded — that is the point. Registration opens one month before each session via the [activities page](/activities/04-mansigh-series).",
        'author'  => 'CECAM-HQ Communications',
        'hero'    => '/uploads/cecam_conference.png',
    ],
];

foreach ($posts as $p) {
    $tsPub = strtotime($p['publish'] . ' 10:00:00 UTC');
    $data = [
        'title'   => $p['title'],
        'slug'    => $p['slug'],
        'kicker'  => $p['kicker'],
        'excerpt' => $p['excerpt'],
        'body'    => $p['body'],
        'author'  => $p['author'],
        'hero_image_url' => $p['hero'],
    ];
    upsert($pdo, 'posts', $p['slug'], $data, $tsPub, $tsPub, $now);
}

$counts = $pdo->query("SELECT collection, COUNT(*) AS n FROM entries GROUP BY collection")->fetchAll(PDO::FETCH_ASSOC);
echo "seed-content: done\n";
foreach ($counts as $row) {
    echo "  " . $row['collection'] . ": " . $row['n'] . "\n";
}
