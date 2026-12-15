import zipfile, os
from xml.sax.saxutils import escape

out = os.path.join(os.path.dirname(__file__), "FindAGovtJob_Admin_Panel_Plan_and_Flow.docx")


def p(text, bold=False, size=22, color="000000", center=False, space_after=120):
    align = '<w:jc w:val="center"/>' if center else ""
    b = "<w:b/>" if bold else ""
    return (
        f'<w:p><w:pPr>{align}<w:spacing w:after="{space_after}"/></w:pPr>'
        f'<w:r><w:rPr>{b}<w:sz w:val="{size}"/><w:color w:val="{color}"/></w:rPr>'
        f'<w:t xml:space="preserve">{escape(text)}</w:t></w:r></w:p>'
    )


def h1(t):
    return p(t, True, 32, "102B4E", space_after=200)


def h2(t):
    return p(t, True, 26, "145DA0", space_after=160)


def h3(t):
    return p(t, True, 22, "172536", space_after=100)


def bullet(t):
    return (
        '<w:p><w:pPr><w:ind w:left="720" w:hanging="360"/>'
        '<w:spacing w:after="60"/></w:pPr>'
        f'<w:r><w:rPr><w:sz w:val="20"/></w:rPr>'
        f'<w:t xml:space="preserve">• {escape(t)}</w:t></w:r></w:p>'
    )


def num(i, t):
    return (
        '<w:p><w:pPr><w:ind w:left="720" w:hanging="360"/>'
        '<w:spacing w:after="60"/></w:pPr>'
        f'<w:r><w:rPr><w:sz w:val="20"/></w:rPr>'
        f'<w:t xml:space="preserve">{i}. {escape(t)}</w:t></w:r></w:p>'
    )


def mono(t):
    return (
        '<w:p><w:pPr><w:spacing w:after="40"/></w:pPr>'
        f'<w:r><w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/>'
        f'<w:sz w:val="16"/><w:color w:val="33465E"/></w:rPr>'
        f'<w:t xml:space="preserve">{escape(t)}</w:t></w:r></w:p>'
    )


def page_break():
    return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'


def table(headers, rows):
    def cell(text, header=False):
        shd = '<w:shd w:val="clear" w:fill="102B4E"/>' if header else ""
        color = "FFFFFF" if header else "000000"
        bold = "<w:b/>" if header else ""
        return (
            f"<w:tc><w:tcPr>{shd}<w:tcW w:w=\"2200\" w:type=\"dxa\"/></w:tcPr>"
            f"<w:p><w:r><w:rPr>{bold}<w:sz w:val=\"18\"/><w:color w:val=\"{color}\"/></w:rPr>"
            f'<w:t xml:space="preserve">{escape(text)}</w:t></w:r></w:p></w:tc>'
        )

    xml = (
        "<w:tbl><w:tblPr><w:tblW w:w=\"0\" w:type=\"auto\"/><w:tblBorders>"
        '<w:top w:val="single" w:sz="4" w:color="CBD7E6"/>'
        '<w:left w:val="single" w:sz="4" w:color="CBD7E6"/>'
        '<w:bottom w:val="single" w:sz="4" w:color="CBD7E6"/>'
        '<w:right w:val="single" w:sz="4" w:color="CBD7E6"/>'
        '<w:insideH w:val="single" w:sz="4" w:color="CBD7E6"/>'
        '<w:insideV w:val="single" w:sz="4" w:color="CBD7E6"/>'
        "</w:tblBorders></w:tblPr>"
    )
    xml += "<w:tr>" + "".join(cell(h, True) for h in headers) + "</w:tr>"
    for r in rows:
        xml += "<w:tr>" + "".join(cell(c) for c in r) + "</w:tr>"
    xml += "</w:tbl><w:p><w:pPr><w:spacing w:after=\"160\"/></w:pPr></w:p>"
    return xml


parts = []

# ===================== COVER =====================
parts += [
    p("FindAGovtJob", True, 48, "102B4E", True, 100),
    p("Complete Dynamic Laravel Admin Panel", True, 30, "145DA0", True, 80),
    p("Architecture Plan, Module Specs & End-to-End Flow", False, 24, "526378", True, 200),
    p("Document Type: Product + Technical Blueprint (Laravel)", False, 20, "000000", True),
    p("Based on: 7 FindAGovtJob HTML prototypes + Amroha News Laravel Admin screenshots/codebase", False, 20, "000000", True),
    p("Prepared: 02 December 2026", False, 20, "000000", True),
    p("Recommended approach: Fork/adapt Amroha News admin shell → recruitment CMS modules", False, 20, "000000", True),
    page_break(),
]

# ===================== 1 PURPOSE =====================
parts += [
    h1("1. Document Purpose"),
    p("This document plans a complete dynamic Laravel Admin Panel for FindAGovtJob.com so every public page is CMS-driven — not hardcoded HTML."),
    p("Public UX comes from the seven HTML prototypes. Admin shell UX and Laravel patterns come from Amroha News (sidebar, HI/EN toggle, SUPER-ADMIN badge, + New Post, Settings tabs for Basic / Logos / Analytics / Social / JSON-LD / SMTP / Push VAPID / AdSense, Spatie roles, SoftDeletes, slug routing, Activity Log)."),
    p("Goal: Editors publish Jobs, Results, Admit Cards, Answer Keys, News/Notices and Syllabus from Admin; public Blade templates render the same layouts as the HTML prototypes."),
]

# ===================== 2 SOURCES =====================
parts += [
    h1("2. Source Inputs Analysed"),
    h2("2.1 Frontend Prototype Pages"),
    table(
        ["File", "Public Route", "Purpose"],
        [
            ["latest-jobs.html", "/jobs", "Filterable listing (search, qualification, department, state, sort, pagination)"],
            ["job-detail.html", "/jobs/{slug}", "SSC CGL-style job: facts, dates, fee, vacancy table, apply, FAQ, lifecycle"],
            ["result-detail.html", "/results/{slug}", "UPSC-style result: highlights, how-to-check, next steps, PDF links"],
            ["admit-card-detail.html", "/admit-card/{slug}", "SSC CHSL hall ticket: summary, download steps, documents, portal links"],
            ["answer-key-detail.html", "/answer-key/{slug}", "RRB Technician key: objection window, score calc, response sheet"],
            ["news-detail.html", "/news/{slug}", "RRB calendar notice: tables, takeaways, circular PDF"],
            ["syllabus-detail.html", "/syllabus/{slug}", "SSC CGL pattern tables + subject syllabus + PDF"],
        ],
    ),
    h2("2.2 Shared Frontend Patterns (must be CMS-driven)"),
]
for b in [
    "Topbar: tagline, live date, EN/HI language toggle",
    "Sticky header: FindAGovtJob brand (FG), nav (Home, Latest Jobs, Results, Admit Cards, Answer Keys, News, Syllabus), Alerts CTA",
    "Breadcrumbs, status pills (Open / Closing Soon / Verified / News / Objection Window), article header + meta strip",
    "Quick Facts grid, data tables, How-to ordered steps, Official Links box",
    "Exam Lifecycle stepper (6 stages), FAQ accordion, Verification log + Report error",
    "Sidebar: related hubs with counts, AdSense 300x250, Notify Me email box",
    "Footer: Quick Links, Browse by Qualification/State/Department, Policies",
    "Schema.org JobPosting JSON-LD on jobs; AdSense policy-safe spacing",
]:
    parts.append(bullet(b))

parts.append(h2("2.3 Amroha News Laravel Admin (screenshots + codebase)"))
for b in [
    "Layout: resources/views/layouts/admin.blade.php — left sidebar, HI/EN locale switch, user dropdown",
    "Roles: Spatie — super-admin | admin | editor | reporter (FGJ: Super Admin / Editor / Author / Viewer)",
    "Existing modules: News, Videos, Categories, Tags, FAQ, Users, Analytics, Activity Log, Settings, Newsletter, Job Posts (generic), Push",
    "Settings tabs: Basic, Logos & Images, Analytics, Social, JSON-LD, Email/SMTP, Push Notifications (VAPID + php artisan vapid:generate), Google AdSense",
    "Patterns to reuse: Route::resource under /admin, SoftDeletes, Spatie HasSlug, LogsActivity trait, ImageOptimizer, SeoSetting model, PushSubscription, EnvironmentService for .env VAPID keys",
    "Important: Amroha JobPost is private/gov generic jobs — FGJ needs recruitment-lifecycle content model (Exam Hub + typed posts), not company salary/experience fields",
]:
    parts.append(bullet(b))

parts.append(page_break())

# ===================== 3 GOALS =====================
parts.append(h1("3. Product Goals"))
for b in [
    "All 7 page types 100% dynamic (create / edit / schedule / publish / unpublish)",
    "One Exam Hub links Job + Admit Card + Answer Key + Result + Syllabus so the 6-step lifecycle stays in sync",
    "Listing filters: Search, Qualification, Department, State, Sort, Pagination",
    "Verification workflow → public Source Verified badge + verification log",
    "Bilingual public + admin (EN/HI) like Amroha locale switch",
    "Email digest + Web Push (reuse Amroha VAPID settings + artisan commands)",
    "AdSense slot toggles from Settings",
    "Frontend Report error → Admin Error Reports inbox",
    "RBAC on every admin route",
]:
    parts.append(bullet(b))

# ===================== 4 ARCHITECTURE =====================
parts += [
    h1("4. Laravel Tech Architecture"),
    h2("4.1 Stack"),
    table(
        ["Layer", "Choice", "Why"],
        [
            ["Framework", "Laravel 11+", "Same as Amroha News; artisan, queues, Blade"],
            ["Admin UI", "Blade admin layout (clone Amroha admin.blade.php)", "Familiar sidebar/tabs UX from screenshots"],
            ["Auth / Roles", "Breeze + Spatie Permission", "Already used in Amroha"],
            ["DB", "MySQL / MariaDB", "Relations, FULLTEXT, indexes"],
            ["Public site", "Blade templates ported from HTML prototypes", "Pixel-parity with given designs"],
            ["Slugs", "spatie/laravel-sluggable", "Same as JobPost/News"],
            ["Storage", "public disk / S3", "Notification & syllabus PDFs, logos"],
            ["Cache", "Redis (or file)", "Listing filters, sidebar counts"],
            ["Queue", "database/redis queue", "Push, email alerts, link checks"],
            ["Push", "minishlink/web-push + VAPID", "Same as Amroha Push tab"],
        ],
    ),
    h2("4.2 Recommended Project Shape"),
]
for line in [
    "app/",
    "  Http/Controllers/Admin/   Dashboard, Job, Result, AdmitCard, AnswerKey, News, Syllabus, Exam, Taxonomy, Report, Subscriber, Setting, User, Media, Activity, Analytics",
    "  Http/Controllers/Public/  JobController, ResultController, AdmitCardController, AnswerKeyController, NewsController, SyllabusController, ExamController, ReportController, AlertController",
    "  Models/                  Exam, Post (or typed models), Department, Qualification, State, Tag, Fact, OfficialLink, Faq, Verification, Subscriber, ErrorReport, SeoSetting, ActivityLog",
    "  Services/                LifecycleService, VerificationService, AlertDispatcher, LinkChecker, ImageOptimizer",
    "  Jobs/                    SendPostPublishedAlert, CheckOfficialLinks",
    "resources/views/admin/     mirrored CRUD Blade views",
    "resources/views/public/    ported from the 7 HTML files",
    "routes/web.php             public routes + /admin group (auth + role middleware)",
]:
    parts.append(mono(line))

parts += [
    h2("4.3 High-Level System Flow"),
]
for line in [
    "Official board (ssc.gov.in / upsc.gov.in / rrbapply.gov.in)",
    "        |",
    "        v",
    "Admin Editor creates/updates Exam Hub + Post(s) in Laravel Admin",
    "        |",
    "        v",
    "Reviewer verifies (source URL + verified_at) → Publish / Schedule",
    "        |",
    "        +--> Public Blade pages (/jobs, /results, ... ) from DB",
    "        +--> Queue: email digest + web push to subscribers",
    "        +--> Lifecycle stepper updates across linked pages",
    "        |",
    "User reports broken link --> ErrorReport --> Admin resolves",
]:
    parts.append(mono(line))

parts.append(page_break())

# ===================== 5 SIDEBAR =====================
parts += [
    h1("5. Admin Sidebar Information Architecture"),
    p("Clone Amroha left sidebar; replace News/Video content modules with recruitment modules. Keep Users, Analytics, Activity Log, Settings, View Site, Profile, Logout, + New Post."),
    table(
        ["Menu", "Laravel Route", "Controller", "Role"],
        [
            ["Dashboard", "GET /admin", "Admin\\DashboardController@index", "All staff"],
            ["Jobs", "resource admin/jobs", "Admin\\JobController", "Author+"],
            ["Results", "resource admin/results", "Admin\\ResultController", "Author+"],
            ["Admit Cards", "resource admin/admit-cards", "Admin\\AdmitCardController", "Author+"],
            ["Answer Keys", "resource admin/answer-keys", "Admin\\AnswerKeyController", "Author+"],
            ["News & Notices", "resource admin/news", "Admin\\NewsController", "Author+"],
            ["Syllabus", "resource admin/syllabus", "Admin\\SyllabusController", "Author+"],
            ["Exam Hubs", "resource admin/exams", "Admin\\ExamController", "Editor+"],
            ["Taxonomies", "/admin/taxonomies/*", "Admin\\TaxonomyController", "Editor+"],
            ["FAQs", "resource admin/faqs", "Admin\\FaqController", "Author+"],
            ["Subscribers", "/admin/subscribers", "Admin\\SubscriberController", "Editor+"],
            ["Error Reports", "/admin/reports", "Admin\\ErrorReportController", "Editor+"],
            ["Media / PDFs", "/admin/media", "Admin\\MediaController", "Author+"],
            ["Users & Roles", "resource admin/users", "Admin\\UserController", "Super Admin"],
            ["Analytics", "/admin/analytics", "Admin\\AnalyticsController", "Editor+"],
            ["Activity Log", "/admin/activity", "Admin\\ActivityController", "Editor+"],
            ["Settings", "/admin/settings", "Admin\\SettingController", "Super Admin"],
            ["+ New Post", "modal → create", "choose type", "Author+"],
        ],
    ),
    h1("6. Dashboard Widgets"),
]
for b in [
    "KPIs: Active Jobs, Closing in 7 days, Results today, Admit Cards available, Open objection windows",
    "Queues: Drafts awaiting review, Scheduled posts, Unverified posts",
    "Ops: Open error reports count",
    "Engagement: Top viewed posts (7 days), Subscriber totals (email + push active/inactive — Amroha pattern)",
    "Quick actions: New Job / Result / Admit Card / Answer Key / News / Syllabus",
]:
    parts.append(bullet(b))

parts.append(page_break())

# ===================== 7 DOMAIN =====================
parts += [
    h1("7. Core Domain Model — Exam Hub Centric"),
    h2("7.1 Why Exam Hub?"),
    p("Job, Admit Card, Answer Key and Result HTML pages all show a 6-step lifecycle stepper (Notification → Application → Exam → Admit Card → Answer Key → Result). Admin must store one parent Exam so related posts stay linked and the stepper stays accurate."),
    h2("7.2 Relationships"),
]
for line in [
    "Exam 1──* Post (type: job|result|admit_card|answer_key|syllabus|news)",
    "Post *──* Department | Qualification | State | Tag",
    "Post 1──* Fact | DateRow | TableBlock | ContentBlock | OfficialLink",
    "Post *──* Faq (pivot) ; Post 1──1 Verification ; Post 1──1 SeoMeta",
    "Post *──1 Exam (nullable for standalone news)",
    "Subscriber follows Exam / Department / Qualification / global",
    "ErrorReport → Post + url + message + status",
]:
    parts.append(mono(line))

parts += [
    h2("7.3 Exam Hub Fields"),
    table(
        ["Field", "Type", "Notes"],
        [
            ["title", "string", "e.g. SSC CGL Examination 2026"],
            ["slug", "string unique", "ssc-cgl-2026 → /exam/ssc-cgl-2026"],
            ["department_id", "FK", "SSC, UPSC, RRB, IBPS…"],
            ["cycle_year", "int", "2026"],
            ["status", "enum", "upcoming / ongoing / closed"],
            ["current_stage", "enum", "notification, application, exam, admit_card, answer_key, result"],
            ["seo_title / seo_description", "string", "Exam hub SEO"],
        ],
    ),
    h2("7.4 Amroha JobPost vs FindAGovtJob Job"),
    table(
        ["Amroha JobPost (existing)", "FindAGovtJob Job (needed)"],
        [
            ["company_name, salary, experience, workplace", "authority/department, vacancies, age limit, fee, last_date"],
            ["application_email / generic URL", "Official Links block (Apply portal, Notification PDF, Syllabus)"],
            ["responsibilities / benefits text", "Quick Facts + Important Dates + Vacancy table + How to Apply + FAQ"],
            ["standalone job", "belongs to Exam Hub + lifecycle stage"],
            ["Keep SoftDeletes, HasSlug, author_id, SEO meta, status, published_at", "Reuse these patterns; redesign fillable fields"],
        ],
    ),
]

parts.append(page_break())

# ===================== 8 MODULES =====================
parts += [
    h1("8. Content Modules — Fields Mapped from HTML"),
    h2("8.1 Jobs (job-detail.html + latest-jobs.html)"),
    p("Admin list columns: Title, Authority, Vacancies, Qualification, State, Last Date, Status, Verified?, Updated, Actions."),
    table(
        ["Form Section", "Dynamic Fields"],
        [
            ["Header", "title, slug, lead, status pills, authority, reviewed_by, published_at, locale EN/HI"],
            ["Listing card", "vacancies, qualification_ids, state_ids, department_id, badges, last_date"],
            ["Quick Facts", "repeatable key-value (Vacancies, Qualification, Age, Fee, Last Date, Selection)"],
            ["Important Dates", "repeatable Event / Schedule (highlight last date)"],
            ["Fee / Eligibility", "fee bullets + Post Group / Pay / Age / Qualification table rows"],
            ["How to Apply", "ordered steps"],
            ["Official Links", "label, description, url, button style, internal/external"],
            ["Lifecycle / FAQ / Verify / SEO", "exam_id, FAQs, verified log, JobPosting schema"],
            ["Publishing", "draft / pending_review / scheduled / published / archived"],
        ],
    ),
    h2("8.2 Results (result-detail.html)"),
    table(
        ["Section", "Fields"],
        [
            ["Header", "title, lead, result status, authority, declared_at, format (PDF/Scorecard)"],
            ["Highlights", "Body, Stage, Result Date, Shortlisted count, Next Stage, Cut-off note"],
            ["How to check / Next steps", "ordered steps + bullets"],
            ["Official links", "Result PDF, DAF portal, syllabus"],
        ],
    ),
    h2("8.3 Admit Cards (admit-card-detail.html)"),
    table(
        ["Section", "Fields"],
        [
            ["Summary facts", "Exam Name, Status, Exam Dates, Login Credentials, Duration, Portal"],
            ["How to download / Documents", "ordered steps + mandatory documents list"],
            ["Official links", "Download, Exam city status, Syllabus"],
        ],
    ),
    h2("8.4 Answer Keys (answer-key-detail.html)"),
    table(
        ["Section", "Fields"],
        [
            ["Summary facts", "Exam, Key Status, Objection Window dates, Challenge Fee, Negative Marking, Portal"],
            ["How to calculate / object", "steps + fee refund note"],
            ["Official links", "Response sheet, Notice PDF, Syllabus"],
        ],
    ),
    h2("8.5 News & Notices (news-detail.html)"),
    table(
        ["Section", "Fields"],
        [
            ["Header", "title, lead, notice type, department, author desk"],
            ["Body blocks", "rich text, tables (quarter-wise calendar), bullet takeaways"],
            ["Official links", "circular PDF + related department hub"],
        ],
    ),
    h2("8.6 Syllabus (syllabus-detail.html)"),
    table(
        ["Section", "Fields"],
        [
            ["Overview facts", "Stage 1/2, Skill Test, Marks, Duration, Negative Marking"],
            ["Pattern tables", "repeatable Tier-I / Tier-II table blocks"],
            ["Subject-wise syllabus", "nested headings + topic bullets"],
            ["Downloads", "Syllabus PDF + related Job link"],
        ],
    ),
]

parts.append(page_break())

# ===================== 9 TAXONOMIES =====================
parts += [
    h1("9. Taxonomies & Filters"),
    table(
        ["Taxonomy", "Examples from HTML", "Used For"],
        [
            ["Departments", "SSC, Railway, Police, Banking, UPSC, IBPS", "Filter + sidebar counts + alerts"],
            ["Qualifications", "10th/ITI, 12th, Graduate, Diploma", "Filter chips + job meta"],
            ["States", "All India, UP, Maharashtra/Gujarat…", "Filter + location"],
            ["Tags", "Closing soon, NEW, Verified", "Badges"],
            ["Post Type", "job, result, admit_card, answer_key, news, syllabus", "Routing & menus"],
        ],
    ),
    p("Closing Soon badge: auto if last_date is within 7 days (no manual tag required)."),
]

# ===================== 10 WORKFLOW =====================
parts += [
    h1("10. Publishing & Editorial Workflow"),
    table(
        ["Status", "Who", "What happens"],
        [
            ["draft", "Author", "Saved, not public"],
            ["pending_review", "Author → Editor", "Dashboard review queue"],
            ["changes_requested", "Editor", "Author fixes"],
            ["scheduled", "Editor", "Auto-publish via scheduler at datetime"],
            ["published", "Editor/Super", "Live; optional push/email"],
            ["unpublished / archived", "Editor", "Hidden or Closed retention"],
        ],
    ),
    h2("10.1 Verification Flow"),
]
for i, t in enumerate(
    [
        "Editor opens official source URL.",
        "Confirms dates, vacancies, PDF/official links.",
        "Clicks Mark Verified → stores verified_at, verified_by, source_url.",
        "Public trust box shows Source Verified + verification log.",
        "Nightly CheckOfficialLinks job → auto ErrorReport if HTTP broken.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("10.2 Frontend Report Error Flow"))
for i, t in enumerate(
    [
        "User clicks Report an error or broken link on detail page.",
        "Modal: optional email, issue type, message, current URL.",
        "POST /reports → error_reports table (HTML prototype already notes Laravel reports).",
        "Admin: open / investigating / fixed / rejected.",
        "On Fixed: optional thank-you email + Activity Log.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(page_break())

# ===================== 11 FLOWS =====================
parts += [
    h1("11. End-to-End Operational Flows"),
    h2("11.1 Flow A — Publish New Job (SSC CGL)"),
]
for i, t in enumerate(
    [
        "Login → /admin (role middleware).",
        "+ New Post → Job → Admin\\JobController@create.",
        "Select/create Exam Hub SSC CGL 2026; current_stage = application.",
        "Fill header, facts, dates, vacancy table, how-to-apply, official links, FAQs.",
        "Attach Notification PDF; set last_date (Closing Soon auto ≤7 days).",
        "SEO + JobPosting schema fields.",
        "Save draft → Submit review → Editor verifies → Publish.",
        "Public: /jobs listing + /jobs/{slug}; Blade uses prototype layout.",
        "Dispatch SendPostPublishedAlert for SSC/Graduate subscribers.",
        "LifecycleService marks Application = current on Exam Hub.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.2 Flow B — Admit Card Released"))
for i, t in enumerate(
    [
        "+ New Post → Admit Card; link same Exam Hub.",
        "Fill summary, download steps, documents, official download URLs.",
        "Exam Hub current_stage = admit_card; prior stages = done.",
        "Publish → related Job/Result pages show updated stepper; alerts fire.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.3 Flow C — Answer Key + Objection Window"))
for i, t in enumerate(
    [
        "Create Answer Key linked to Exam Hub.",
        "Set objection_start / objection_end → Objection Window Open pill while now() in range.",
        "After window: status Final Key / Closed; create Result post next.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.4 Flow D — Result Declared"))
for i, t in enumerate(
    [
        "Create Result; attach merit PDF; next-steps; DAF link if needed.",
        "Exam Hub stage = result; notify Result Declared.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.5 Flow E — Syllabus"))
for i, t in enumerate(
    [
        "Create Syllabus linked to Exam Hub; pattern tables + subjects + PDF.",
        "Other posts deep-link via Official Links (internal type).",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.6 Flow F — News / Calendar Notice"))
for i, t in enumerate(
    [
        "Create News (optional exam_id or department only).",
        "Flexible content blocks; publish to /news/{slug}.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.7 Flow G — Daily Editorial Routine"))
for i, t in enumerate(
    [
        "Morning Dashboard: closing-soon + broken links + open reports.",
        "Scan official boards; create/update posts; verify.",
        "Publish batch; digests/push if configured.",
        "Evening: Analytics + resolve reports.",
    ],
    1,
):
    parts.append(num(i, t))

parts.append(h2("11.8 Lifecycle State Machine"))
for line in [
    "notification → application → exam → admit_card → answer_key → result",
    "Each stage Done when corresponding post is published OR date passed.",
    "current = Exam.current_stage; later stages = Upcoming on public stepper.",
]:
    parts.append(mono(line))

parts.append(page_break())

# ===================== 12 SETTINGS =====================
parts += [
    h1("12. Settings Module (Amroha-style tabs)"),
    p("Reuse Admin\\SettingController + SeoSetting pattern. Same tab UI as screenshots."),
    table(
        ["Tab", "Key Settings"],
        [
            ["Basic Settings", "Site name FindAGovtJob, tagline, default language, IST, contact, disclaimer"],
            ["Logos & Images", "Logo, favicon, OG image, brand mark FG"],
            ["Analytics", "GA4, Search Console, custom head scripts"],
            ["Social Media", "X, Facebook, Telegram, WhatsApp"],
            ["JSON-LD Schema", "Organization defaults; auto JobPosting"],
            ["Email / SMTP", "Host, port, encryption, from-name (keep blank password = unchanged)"],
            ["Push Notifications", "Enable, VAPID public/private, subscriber stats, php artisan vapid:generate, notifications:send-push {id}"],
            ["Google AdSense", "Publisher ID; in-article / in-feed / sidebar slot codes"],
            ["Policy URLs", "About, Contact, Privacy, Disclaimer, Editorial Policy"],
        ],
    ),
    h1("13. Roles & Permissions (Spatie)"),
    table(
        ["Role", "Permissions"],
        [
            ["super-admin", "Full access: Settings, Users, delete, VAPID keys"],
            ["editor", "Publish, verify, reports, taxonomies, subscribers"],
            ["author", "Create/edit own drafts, submit review, upload media"],
            ["viewer", "Read-only dashboard & content lists"],
        ],
    ),
    p("Middleware example (from Amroha): auth, verified, role:super-admin|editor|author plus no-back-history on /admin/*."),
]

# ===================== 14 ROUTES =====================
parts += [
    h1("14. Public Route Map"),
    table(
        ["URL", "Controller"],
        [
            ["/", "Home widgets: featured jobs + latest results/admit/keys/news"],
            ["/jobs , /jobs/{slug}", "Public\\JobController"],
            ["/results , /results/{slug}", "Public\\ResultController"],
            ["/admit-card , /admit-card/{slug}", "Public\\AdmitCardController"],
            ["/answer-key , /answer-key/{slug}", "Public\\AnswerKeyController"],
            ["/news , /news/{slug}", "Public\\NewsController"],
            ["/syllabus , /syllabus/{slug}", "Public\\SyllabusController"],
            ["/exam/{slug}", "Public\\ExamController — hub overview"],
            ["/qualification|department|state/{slug}", "Taxonomy archives"],
            ["POST /subscribe , /api/push/*", "Alerts + push (Amroha pattern)"],
            ["POST /reports", "Error report intake"],
            ["/admin/*", "Admin panel"],
        ],
    ),
]

parts.append(page_break())

# ===================== 15-16 ALERTS ADS =====================
parts += [
    h1("15. Alerts & Notifications"),
]
for b in [
    "Sidebar Notify Me / Daily Digest → subscribers (exam_id / department_id / global).",
    "On publish of matching post → queue email + optional web push.",
    "Admin Subscribers: export CSV, deactivate bounces, push active/inactive counts.",
    "Unsubscribe link + consent timestamp.",
    "Artisan (Amroha-compatible): php artisan vapid:generate ; php artisan notifications:send-push {post_id}",
]:
    parts.append(bullet(b))

parts += [
    h1("16. AdSense Slot Control"),
    p("Slots already in HTML: after quick summary, between sections, in-feed after 3 job rows, sidebar 300×250. Settings toggles + stores client/slot IDs; Blade renders only when enabled. Keep Apply buttons ad-free."),
]

# ===================== 17 DB =====================
parts += [
    h1("17. Database Tables (Laravel Migrations)"),
    table(
        ["Table", "Key Columns"],
        [
            ["users", "id, name, email, role via Spatie, locale"],
            ["exams", "title, slug, department_id, cycle_year, current_stage, status"],
            ["posts", "type, exam_id, title, slug, lead, status, locale, published_at, last_date, vacancies, authority, objection_start/end"],
            ["post_translations", "post_id, locale, title, lead, body_json"],
            ["facts", "post_id, label, value, sort"],
            ["date_rows", "post_id, event, detail, is_highlight, sort"],
            ["table_blocks", "post_id, title, headers_json, rows_json, sort"],
            ["content_blocks", "post_id, type (richtext/list/steps), payload_json, sort"],
            ["official_links", "post_id, label, description, url, style, is_external, sort"],
            ["faqs + post_faq", "question, answer + pivot"],
            ["departments / qualifications / states / tags", "name, slug, meta, sort"],
            ["verifications", "post_id, source_url, verified_at, verified_by, notes"],
            ["media", "path, mime, alt"],
            ["subscribers", "email, topics_json, push endpoint fields, status"],
            ["push_subscriptions", "same pattern as Amroha PushSubscription"],
            ["error_reports", "post_id, url, type, message, status, reporter_email"],
            ["seo_settings / settings", "key-value / SeoSetting singleton like Amroha"],
            ["activity_logs", "user_id, action, subject, properties"],
            ["seo_meta", "post_id, title, description, schema_json"],
        ],
    ),
]

# ===================== 18 UX =====================
parts.append(h1("18. Admin UX Notes (from Amroha screenshots)"))
for b in [
    "Keep left sidebar + top HI/EN toggle + user dropdown + SUPER-ADMIN badge.",
    "Active menu color: brand blue #145da0 / navy #102b4e (match public CSS variables).",
    "Sticky Save bar on long forms; Preview opens public template in new tab.",
    "Repeatable field UIs for Facts, Dates, Tables, Links, FAQs (add/remove/reorder).",
    "Slug auto from title with lock; SoftDeletes + restore.",
    "+ New Post primary CTA opens type picker (Job / Result / Admit / Answer Key / News / Syllabus).",
]:
    parts.append(bullet(b))

parts.append(page_break())

# ===================== 19 PHASES =====================
parts += [
    h1("19. Implementation Phases"),
    table(
        ["Phase", "Deliverables", "Outcome"],
        [
            ["1 Foundation", "Clone Amroha admin shell: Auth, Spatie roles, Settings tabs, Media, Activity Log, Dashboard", "Admin shell live"],
            ["2 Taxonomies + Exam Hub + Jobs", "Jobs CRUD + dynamic /jobs listing & detail Blade", "Core pages live"],
            ["3 Remaining types", "Results, Admit Cards, Answer Keys, News, Syllabus CRUD + public pages", "All 7 prototypes dynamic"],
            ["4 Lifecycle + SEO", "LifecycleService, related sidebar, JSON-LD, EN/HI translations", "HTML UX parity"],
            ["5 Alerts + Reports + Ads + Push", "Subscribers, reports inbox, AdSense, VAPID", "Ops & monetization"],
            ["6 Hardening", "Analytics, link checker, cache, backups, acceptance tests", "Production ready"],
        ],
    ),
    h1("20. Acceptance Checklist"),
]
for b in [
    "Editor publishes a Job without code changes; it appears in filtered /jobs listing.",
    "Admit/Answer/Result under same Exam Hub update the public lifecycle stepper.",
    "Official links open gov portals; internal links resolve to FGJ posts.",
    "Verification log matches verified_at on public trust box.",
    "Report error creates Admin report row.",
    "EN/HI serves translations when present.",
    "AdSense and Push settings save like Amroha Settings tabs.",
    "Closing Soon pill auto from last_date.",
    "RBAC blocks Authors from Settings and Users.",
    "php artisan vapid:generate works; push stats show on Settings → Push.",
]:
    parts.append(bullet(b))

parts.append(h1("21. Risks & Guardrails"))
for b in [
    "Disclaimer: independent portal; apply only on official sites.",
    "Never host fake apply forms — outbound official links only.",
    "Encrypt/restrict VAPID private key; Super Admin only.",
    "Do not scrape/login gov portals from server; editors paste verified URLs/PDFs.",
    "Keep AdSense away from Apply buttons.",
    "Do not reuse Amroha JobPost salary/experience schema as-is — redesign for recruitment lifecycle.",
]:
    parts.append(bullet(b))

parts += [
    h1("22. Summary"),
    p("Build FindAGovtJob Admin by adapting the Amroha News Laravel admin shell (Dashboard, Spatie roles, Activity Log, multi-tab Settings including Push VAPID & AdSense), then replace news/video modules with recruitment-native modules: Jobs, Results, Admit Cards, Answer Keys, News/Notices, Syllabus, plus Exam Hub for the 6-step lifecycle. Every section in the seven HTML prototypes maps to structured, repeatable admin fields so the site is fully dynamic, verifiable, and alert-driven."),
    p("Primary deliverable of this plan: implement Laravel Admin CRUD → Blade public templates matching the provided HTML → Exam Hub workflow → Settings/Push/Ads parity with Amroha."),
    p("— End of Document —", True, 20, "526378", True),
]

body = "".join(parts)
document_xml = f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>
    {body}
    <w:sectPr><w:pgSz w:w="12240" w:h="15840"/><w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="864"/></w:sectPr>
  </w:body>
</w:document>"""

content_types = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>"""

rels = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>"""

word_rels = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"></Relationships>"""

if os.path.exists(out):
    os.remove(out)
with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
    z.writestr("[Content_Types].xml", content_types)
    z.writestr("_rels/.rels", rels)
    z.writestr("word/document.xml", document_xml)
    z.writestr("word/_rels/document.xml.rels", word_rels)

print("CREATED", out, os.path.getsize(out))
