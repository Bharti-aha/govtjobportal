# Build FindAGovtJob Admin Panel Plan Word Document
$ErrorActionPreference = 'Stop'
$outPath = Join-Path $PSScriptRoot 'FindAGovtJob_Admin_Panel_Plan_and_Flow.docx'

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$doc = $word.Documents.Add()
$sel = $word.Selection

function Set-Style([string]$style) {
  try { $sel.Style = $style } catch {}
}
function H1([string]$t) { Set-Style 'Heading 1'; $sel.Font.Size = 18; $sel.Font.Bold = $true; $sel.Font.Color = 0x4E2B10; $sel.TypeText($t); $sel.TypeParagraph(); $sel.Font.Bold = $false; $sel.Font.Size = 11; $sel.Font.Color = 0x000000 }
function H2([string]$t) { Set-Style 'Heading 2'; $sel.Font.Size = 14; $sel.Font.Bold = $true; $sel.Font.Color = 0xA05D14; $sel.TypeText($t); $sel.TypeParagraph(); $sel.Font.Bold = $false; $sel.Font.Size = 11; $sel.Font.Color = 0x000000 }
function H3([string]$t) { Set-Style 'Heading 3'; $sel.Font.Size = 12; $sel.Font.Bold = $true; $sel.TypeText($t); $sel.TypeParagraph(); $sel.Font.Bold = $false; $sel.Font.Size = 11 }
function P([string]$t)  { Set-Style 'Normal'; $sel.Font.Size = 11; $sel.TypeText($t); $sel.TypeParagraph() }
function Bullet([string]$t) {
  $sel.Range.ListFormat.ApplyBulletDefault() | Out-Null
  $sel.TypeText($t)
  $sel.TypeParagraph()
  $sel.Range.ListFormat.RemoveNumbers() | Out-Null
}
function Numbered([string]$t) {
  $sel.Range.ListFormat.ApplyNumberDefault() | Out-Null
  $sel.TypeText($t)
  $sel.TypeParagraph()
  $sel.Range.ListFormat.RemoveNumbers() | Out-Null
}
function Add-Table([string[]]$headers, [string[][]]$rows) {
  $nRows = $rows.Count + 1
  $nCols = $headers.Count
  $range = $sel.Range
  $table = $doc.Tables.Add($range, $nRows, $nCols)
  $table.Borders.Enable = $true
  $table.Style = 'Table Grid'
  for ($c = 0; $c -lt $nCols; $c++) {
    $cell = $table.Cell(1, $c + 1)
    $cell.Range.Text = $headers[$c]
    $cell.Range.Font.Bold = $true
    $cell.Range.Font.Size = 10
    $cell.Shading.BackgroundPatternColor = 0x4E2B10
    $cell.Range.Font.Color = 0xFFFFFF
  }
  for ($r = 0; $r -lt $rows.Count; $r++) {
    for ($c = 0; $c -lt $nCols; $c++) {
      $cell = $table.Cell($r + 2, $c + 1)
      $cell.Range.Text = $rows[$r][$c]
      $cell.Range.Font.Size = 9
      $cell.Range.Font.Bold = $false
      $cell.Range.Font.Color = 0x000000
      if ($r % 2 -eq 1) { $cell.Shading.BackgroundPatternColor = 0xFBF7F4 }
    }
  }
  $sel.EndKey(6) | Out-Null  # wdStory
  $sel.TypeParagraph()
}

# Page setup
$doc.PageSetup.TopMargin = 54
$doc.PageSetup.BottomMargin = 54
$doc.PageSetup.LeftMargin = 64
$doc.PageSetup.RightMargin = 54

# ========== COVER ==========
$sel.ParagraphFormat.Alignment = 1
$sel.Font.Size = 28; $sel.Font.Bold = $true; $sel.Font.Color = 0x4E2B10
$sel.TypeText('FindAGovtJob')
$sel.TypeParagraph()
$sel.Font.Size = 18; $sel.Font.Bold = $true; $sel.Font.Color = 0xA05D14
$sel.TypeText('Complete Dynamic Admin Panel')
$sel.TypeParagraph()
$sel.Font.Size = 16; $sel.Font.Bold = $false
$sel.TypeText('Architecture Plan, Modules & End-to-End Flow')
$sel.TypeParagraph()
$sel.TypeParagraph()
$sel.Font.Size = 11; $sel.Font.Color = 0x000000
$sel.TypeText('Document Type: Product & Technical Blueprint')
$sel.TypeParagraph()
$sel.TypeText('Based on: Frontend HTML prototypes (7 pages) + Amroha News Laravel Admin reference screenshots')
$sel.TypeParagraph()
$sel.TypeText('Prepared: 02 December 2026')
$sel.TypeParagraph()
$sel.TypeText('Stack Recommendation: Laravel Admin (same pattern as Amroha News) + Dynamic Public Frontend')
$sel.TypeParagraph()
$sel.ParagraphFormat.Alignment = 0
$sel.InsertBreak(7) | Out-Null  # page break

# ========== TOC-ISH ==========
H1 '1. Document Purpose'
P 'This document plans a complete, dynamic Admin Panel for FindAGovtJob.com so every public page (Latest Jobs listing, Job Detail, Results, Admit Cards, Answer Keys, News/Notices, Syllabus) is driven from the CMS — not hardcoded HTML.'
P 'Reference UI/UX for admin shell is taken from the existing Amroha News admin (Dashboard, CRUD modules, Roles, Settings tabs for Basic / Logos / Analytics / Social / JSON-LD / SMTP / Push / AdSense). Content modules are redesigned for government recruitment lifecycle content.'

H1 '2. Source Inputs Analysed'
H2 '2.1 Frontend Prototype Pages'
Add-Table @('File','Public Route','Purpose') @(
  @('latest-jobs.html','/jobs','Filterable listing of active recruitments'),
  @('job-detail.html','/jobs/{slug}','Full job notification with facts, dates, vacancy, apply links, FAQ, lifecycle'),
  @('result-detail.html','/results/{slug}','Result declared page with PDF links & next steps'),
  @('admit-card-detail.html','/admit-card/{slug}','Hall ticket download guide + official links'),
  @('answer-key-detail.html','/answer-key/{slug}','Provisional/final key + objection window'),
  @('news-detail.html','/news/{slug}','Official notices, calendars, policy updates'),
  @('syllabus-detail.html','/syllabus/{slug}','Exam pattern tables + subject-wise syllabus + PDF')
)

H2 '2.2 Shared Frontend Patterns (must be CMS-driven)'
Bullet 'Topbar: tagline, live date, EN/HI language toggle'
Bullet 'Sticky header: brand FindAGovtJob (FG), nav (Home, Latest Jobs, Results, Admit Cards, Answer Keys, News, Syllabus), Alerts CTA'
Bullet 'Breadcrumbs, status pills (Open / Closing / Verified / News), article header, meta strip'
Bullet 'Quick Facts grid (6 key-value boxes), data tables, How-to steps, Official Links box'
Bullet 'Exam Lifecycle stepper (6 stages), FAQ accordion, Verification log + Report error'
Bullet 'Sidebar: related links, AdSense slot, email alert box'
Bullet 'Footer: Quick Links, Browse (Qualification / State / Department), Policies'
Bullet 'Schema.org JobPosting JSON-LD on job pages; AdSense policy-safe placements'

H2 '2.3 Admin Reference (Amroha News Screenshots)'
Bullet 'Left sidebar: Dashboard, content modules, Users, Analytics, Activity Log, Settings'
Bullet 'HI/EN admin language toggle + SUPER-ADMIN role badge'
Bullet 'Primary action: + New Post'
Bullet 'Site Settings tabs: Basic, Logos & Images, Analytics, Social Media, JSON-LD Schema, Email/SMTP, Push Notifications (VAPID), Google AdSense'
Bullet 'Activity / subscriber stats widgets; php artisan style Laravel tooling'

H1 '3. Product Goals'
Bullet 'Make all 7 page types 100% dynamic from Admin (create / edit / publish / unpublish / schedule)'
Bullet 'Link every Job / Admit Card / Answer Key / Result / Syllabus under one Exam Hub lifecycle'
Bullet 'Support filters used on listing: Qualification, Department, State, Search, Sort, Pagination'
Bullet 'Verification workflow: Source Verified badge + verification log timestamp'
Bullet 'Bilingual public content (EN/HI) matching topbar language toggle'
Bullet 'Alerts: email digest + optional web push (reuse Amroha VAPID settings pattern)'
Bullet 'Monetization-ready AdSense slots controlled from Settings'
Bullet 'User error reports from frontend "Report broken link" → Admin Reports inbox'
Bullet 'RBAC for Super Admin / Editor / Author / Viewer'

$sel.InsertBreak(7) | Out-Null

H1 '4. Recommended Tech Architecture'
H2 '4.1 Stack'
Add-Table @('Layer','Choice','Why') @(
  @('Backend','Laravel 11+','Matches Amroha News admin pattern & artisan tooling'),
  @('Admin UI','Blade + Livewire/Inertia OR Filament','Fast CRUD, roles, settings; familiar sidebar layout'),
  @('Database','MySQL / MariaDB','Jobs, relations, filters, search indexes'),
  @('Public site','Blade / Next.js consuming APIs','Render dynamic listing + detail templates from DB'),
  @('Storage','Local / S3','Notification PDFs, syllabus PDFs, logos'),
  @('Cache','Redis','Listing filters, sidebar counts, homepage widgets'),
  @('Search','MySQL FULLTEXT or Meilisearch','Job search box on /jobs'),
  @('Queue','Laravel Queue','Push, email alerts, link checks'),
  @('Auth','Laravel Breeze/Fortify + Roles','Admin login + RBAC')
)

H2 '4.2 High-Level System Flow'
P 'Official Source (ssc.gov.in / upsc.gov.in / rrbapply.gov.in) → Editor creates/updates content in Admin → Reviewer verifies → Publish → Public pages regenerate from DB → Subscribers get Email/Push → Users can Report errors → Admin resolves.'

Numbered 'Admin authenticates (role checked).'
Numbered 'Creates or updates an Exam Hub (e.g., SSC CGL 2026) and related Posts of type Job / Result / Admit Card / Answer Key / Syllabus / News.'
Numbered 'Fills structured fields (facts, dates, tables, official links) + rich text sections.'
Numbered 'Attaches official PDF / external URLs; marks verification log.'
Numbered 'Sets status: Draft → Pending Review → Published (or Scheduled).'
Numbered 'Frontend routes load by slug; listing pages query filters + pagination.'
Numbered 'Lifecycle stepper auto-highlights current stage from linked posts + dates.'
Numbered 'Alerts engine notifies subscribers tagged to exam/department.'

$sel.InsertBreak(7) | Out-Null

H1 '5. Admin Panel Information Architecture (Sidebar)'
P 'Mirror Amroha News shell; rename content modules for FindAGovtJob.'

Add-Table @('Menu Item','Route (example)','Role Access','Purpose') @(
  @('Dashboard','/admin','All staff','KPIs, closing-soon, drafts, reports'),
  @('Jobs','/admin/jobs','Author+','CRUD job notifications'),
  @('Results','/admin/results','Author+','CRUD result pages'),
  @('Admit Cards','/admin/admit-cards','Author+','CRUD admit card pages'),
  @('Answer Keys','/admin/answer-keys','Author+','CRUD answer key pages'),
  @('News & Notices','/admin/news','Author+','CRUD news/circulars'),
  @('Syllabus','/admin/syllabus','Author+','CRUD syllabus & patterns'),
  @('Exam Hubs','/admin/exams','Editor+','Parent exam cycle linking all stages'),
  @('Taxonomies','/admin/taxonomies','Editor+','Departments, Qualifications, States, Tags'),
  @('Official Links','/admin/links','Author+','Reusable official URL library'),
  @('FAQs','/admin/faqs','Author+','Reusable / per-post FAQs'),
  @('Subscribers','/admin/subscribers','Editor+','Email alert lists'),
  @('Error Reports','/admin/reports','Editor+','Frontend report-an-error inbox'),
  @('Media / PDFs','/admin/media','Author+','Uploads library'),
  @('Users & Roles','/admin/users','Super Admin','RBAC'),
  @('Analytics','/admin/analytics','Editor+','Traffic + content performance'),
  @('Activity Log','/admin/activity','Editor+','Who changed what'),
  @('Settings','/admin/settings','Super Admin','Site-wide config tabs'),
  @('View Site / Profile / Logout','—','All','Same as Amroha bottom actions'),
  @('+ New Post','Quick create modal','Author+','Choose type → open create form')
)

H1 '6. Dashboard Widgets'
Bullet 'Counts: Active Jobs, Closing in 7 days, Results today, Admit Cards available, Open objection windows'
Bullet 'Drafts awaiting review; Scheduled posts'
Bullet 'Unverified posts (missing verification log)'
Bullet 'Open error reports'
Bullet 'Top viewed posts (7 days)'
Bullet 'Subscriber totals (email + push active/inactive — same pattern as Amroha push stats)'
Bullet 'Quick actions: New Job, New Result, New Admit Card, New Answer Key, New News, New Syllabus'

$sel.InsertBreak(7) | Out-Null

H1 '7. Core Domain Model (Exam Hub Centric)'
H2 '7.1 Why Exam Hub?'
P 'Frontend shows a 6-step lifecycle on Job / Admit Card / Answer Key / Result pages. Admin must treat one recruitment cycle as a parent "Exam" so related pages stay linked and the stepper stays accurate.'

H2 '7.2 Entity Relationships'
P 'Exam (1) → has many Posts (Job, Result, AdmitCard, AnswerKey, Syllabus, News)'
P 'Post → belongs to Department, Qualification(s), State(s), Tags'
P 'Post → has many Facts, ImportantDates, TableBlocks, OfficialLinks, FAQs, LifecycleSteps'
P 'Post → has VerificationLog, SEO meta, translations (en/hi)'
P 'User → creates/updates posts; ActivityLog records changes'
P 'Subscriber → follows Exam / Department / Qualification'
P 'ErrorReport → points to Post + URL + message'

H2 '7.3 Exam Hub Fields'
Add-Table @('Field','Type','Notes') @(
  @('title','string','e.g. SSC CGL Examination 2026'),
  @('slug','string unique','ssc-cgl-2026 → /exam/ssc-cgl'),
  @('authority / department_id','FK','SSC, UPSC, RRB, IBPS…'),
  @('cycle_year','int','2026'),
  @('status','enum','upcoming / ongoing / closed'),
  @('current_stage','enum','notification, application, exam, admit_card, answer_key, result'),
  @('cover_image','nullable','optional'),
  @('seo_title / seo_description','string','for exam hub page')
)

H1 '8. Content Modules — Field Specs Mapped from HTML'

H2 '8.1 Jobs Module (from job-detail.html + latest-jobs.html)'
H3 'List columns in Admin'
Bullet 'Title, Authority, Vacancies, Qualification, State, Last Date, Status (Open/Closing/Closed), Verified?, Updated At, Actions'

H3 'Create / Edit form sections'
Add-Table @('Section','Fields (dynamic)') @(
  @('Header','title, slug, lead/summary, status pills (auto+manual), authority, reviewed_by, published_at, language versions'),
  @('Listing card','vacancies_count, qualification_ids, state_ids, department_id, badges (NEW, Closing soon), last_date'),
  @('Quick Facts','repeatable key-value pairs (Total Vacancies, Qualification, Age Limit, Fee, Last Date, Selection Mode)'),
  @('Important Dates table','repeatable rows: Event / Schedule (highlight last date)'),
  @('Fee breakdown','rich text / bullet list'),
  @('Eligibility & Vacancy table','repeatable rows: Post Group, Pay Level, Age, Qualification'),
  @('How to Apply','ordered list / rich text'),
  @('Official Links','repeatable: label, description, URL, button style (primary/outline/light), internal or external'),
  @('Lifecycle','link to Exam Hub + override step dates/status'),
  @('FAQs','repeatable Q&A; option to pull from FAQ library'),
  @('Verification','source_url, verified_at, verified_by, notes'),
  @('SEO & Schema','meta title/desc, JobPosting JSON-LD fields (datePosted, validThrough, employmentType, hiringOrganization)'),
  @('Sidebar','related posts picker / auto by exam'),
  @('Alerts','enable alert topic tags for this job'),
  @('Publishing','Draft / Review / Schedule / Publish / Unpublish')
)

H2 '8.2 Results Module (result-detail.html)'
Add-Table @('Section','Fields') @(
  @('Header','title, lead, result status pill, authority, declared_at, format (PDF/Scorecard)'),
  @('Highlights facts','Recruiting Body, Exam Stage, Result Date, Shortlisted count, Next Stage, Marks/Cut-off note'),
  @('How to check','ordered steps'),
  @('Next steps','bullet list for shortlisted candidates'),
  @('Official links','Result PDF, DAF portal, related syllabus'),
  @('Lifecycle','Exam Hub link'),
  @('Verification + SEO','same pattern as Jobs')
)

H2 '8.3 Admit Cards Module (admit-card-detail.html)'
Add-Table @('Section','Fields') @(
  @('Header','title, lead, availability status, stage (Tier-I etc.)'),
  @('Summary facts','Exam Name, Admit Card Status, Exam Dates, Login Credentials, Shift Duration, Official Portal'),
  @('How to download','ordered steps'),
  @('Mandatory documents','bullet list'),
  @('Official links','Download, Exam city status, Syllabus'),
  @('Lifecycle + Verification','same pattern')
)

H2 '8.4 Answer Keys Module (answer-key-detail.html)'
Add-Table @('Section','Fields') @(
  @('Header','title, lead, objection window pill'),
  @('Summary facts','Exam Name, Key Status (Provisional/Final), Objection Window dates, Challenge Fee, Negative Marking, Portal'),
  @('How to calculate / raise objection','ordered steps + fee refund note'),
  @('Official links','Response sheet, Notice PDF, Syllabus'),
  @('Lifecycle + Verification','same pattern')
)

H2 '8.5 News & Notices Module (news-detail.html)'
Add-Table @('Section','Fields') @(
  @('Header','title, lead, notice type pill, department, author desk'),
  @('Body blocks','flexible: rich text, tables (e.g. quarter-wise calendar), bullet takeaways'),
  @('Official links','circular PDF + related department hub'),
  @('Verification','same')
)

H2 '8.6 Syllabus Module (syllabus-detail.html)'
Add-Table @('Section','Fields') @(
  @('Header','title, lead, cycle year badge, mode'),
  @('Selection overview facts','Stage 1/2, Skill Test, Marks, Duration, Negative Marking'),
  @('Exam pattern tables','repeatable table blocks (Tier-I, Tier-II…)'),
  @('Subject-wise syllabus','nested headings + bullet topics'),
  @('Downloads','Syllabus PDF + related Job notification link'),
  @('Verification','same')
)

$sel.InsertBreak(7) | Out-Null

H1 '9. Taxonomies & Filters (power /jobs listing)'
Add-Table @('Taxonomy','Examples from HTML','Used For') @(
  @('Departments','SSC, Railway, Police/Defence, Banking, UPSC, IBPS','Filter + sidebar + alerts'),
  @('Qualifications','10th/ITI, 12th, Graduate, Diploma','Filter chips + job meta'),
  @('States','All India, UP, Maharashtra/Gujarat…','Filter + location meta'),
  @('Tags','Closing soon, NEW UPDATE, Verified','Badges'),
  @('Post Type','job, result, admit_card, answer_key, news, syllabus','Routing & menus')
)
P 'Admin Taxonomies screen: CRUD name, slug, icon, SEO text, show_in_sidebar, sort_order. Counts on public sidebar are live queries.'

H1 '10. Publishing & Editorial Workflow'
Add-Table @('Status','Who','What happens') @(
  @('Draft','Author','Saved, not public'),
  @('Pending Review','Author → Editor','Appears in Dashboard queue'),
  @('Changes Requested','Editor','Author fixes'),
  @('Scheduled','Editor','Auto-publish at datetime'),
  @('Published','Editor/Super','Live on site; optional push/email'),
  @('Unpublished','Editor','Hidden but retained'),
  @('Archived','Editor','Closed recruitments; still URL-accessible with Closed pill')
)

H2 '10.1 Verification Flow (Trust Box)'
Numbered 'Editor opens official source URL.'
Numbered 'Confirms dates, vacancies, PDF links.'
Numbered 'Clicks Mark Verified → stores verified_at, verified_by, source_url.'
Numbered 'Public shows "✓ Source Verified" + verification log sentence.'
Numbered 'Optional nightly job re-checks HTTP status of official links; broken links open an Error Report automatically.'

H2 '10.2 Frontend Report Error Flow'
Numbered 'User clicks "Report an error or broken link" on any detail page.'
Numbered 'Modal collects email (optional), issue type, message, current URL.'
Numbered 'Saved to reports table (HTML prototype already notes Laravel reports table).'
Numbered 'Admin Error Reports: Open / Investigating / Fixed / Rejected.'
Numbered 'On Fixed, optional thank-you email; Activity Log entry.'

$sel.InsertBreak(7) | Out-Null

H1 '11. End-to-End Operational Flows'

H2 '11.1 Flow A — Publish a New Job (SSC CGL example)'
Numbered 'Admin → + New Post → choose Job.'
Numbered 'Select/create Exam Hub "SSC CGL 2026"; set current_stage = Application.'
Numbered 'Fill header, facts, dates, vacancy table, how-to-apply, official apply + PDF links, FAQs.'
Numbered 'Upload/link Notification PDF; set last_date; auto Closing Soon if ≤7 days.'
Numbered 'SEO + JobPosting schema fields.'
Numbered 'Save Draft → Submit for Review → Editor verifies → Publish.'
Numbered 'Public: appears on /jobs listing with filters; detail at /jobs/ssc-cgl-examination-2026.'
Numbered 'Subscribers of SSC / Graduate receive alert (if enabled).'
Numbered 'Lifecycle stepper: Application = current; later stages Upcoming.'

H2 '11.2 Flow B — Advance Lifecycle (Admit Card released)'
Numbered 'When hall tickets open, Admin → + New Post → Admit Card, link same Exam Hub.'
Numbered 'Fill summary facts, download steps, documents, official download URLs.'
Numbered 'Update Exam Hub current_stage = Admit Card; mark previous stages Done.'
Numbered 'Publish → Job page stepper updates; Admit Card listing + detail go live; alerts fire.'

H2 '11.3 Flow C — Answer Key with Objection Window'
Numbered 'Create Answer Key post linked to Exam Hub.'
Numbered 'Set objection_start / objection_end; UI shows Objection Window Open pill while active.'
Numbered 'After window closes, edit status to Final Key / Closed; optional Result post next.'

H2 '11.4 Flow D — Result Declared'
Numbered 'Create Result post; attach merit PDF URL; next-steps content; DAF link if UPSC-like.'
Numbered 'Exam Hub stage = Result; notify subscribers "Result Declared".'

H2 '11.5 Flow E — Syllabus Page'
Numbered 'Create Syllabus linked to Exam Hub; pattern tables + subject blocks + PDF.'
Numbered 'Job / Admit / Answer pages can deep-link to this syllabus via Official Links "internal" type.'

H2 '11.6 Flow F — News / Calendar Notice'
Numbered 'Create News post (may optionally link Exam Hub or only Department).'
Numbered 'Flexible content blocks (table + takeaways); publish to /news.'

H2 '11.7 Flow G — Daily Editorial Routine'
Numbered 'Morning: Dashboard → Closing soon + broken links + open reports.'
Numbered 'Scan official boards; create/update posts; verify.'
Numbered 'Publish batch; send digest if configured.'
Numbered 'Evening: check Analytics; respond to reports.'

$sel.InsertBreak(7) | Out-Null

H1 '12. Settings Module (match Amroha tabs, FGJ branding)'
Add-Table @('Tab','Key Settings') @(
  @('Basic Settings','Site name FindAGovtJob, tagline, default language, timezone IST, contact email, footer disclaimer text'),
  @('Logos & Images','Logo, favicon, default OG image, brand mark FG'),
  @('Analytics','GA4 ID, Search Console verification, custom head scripts'),
  @('Social Media','Twitter/X, Facebook, Telegram, WhatsApp channel URLs'),
  @('JSON-LD Schema','Organization schema defaults; enable JobPosting auto'),
  @('Email / SMTP','Host, port, encryption, from-name for alerts & digests'),
  @('Push Notifications','Enable toggle, VAPID public/private keys, subscriber stats, send test (same Amroha pattern)'),
  @('Google AdSense','Publisher ID, enable/disable per slot (in-article, in-feed, sidebar 300x250)'),
  @('Editorial Policy URLs','About, Contact, Privacy, Disclaimer, Editorial Policy links')
)

H1 '13. Roles & Permissions'
Add-Table @('Role','Permissions') @(
  @('Super Admin','Full access including Settings, Users, delete anything'),
  @('Editor','Publish, verify, manage reports, taxonomies, subscribers; no Settings secrets'),
  @('Author','Create/edit own drafts, submit for review, upload media'),
  @('Viewer','Read-only dashboard & content list')
)

H1 '14. Public Route Map (Dynamic)'
Add-Table @('URL','Source') @(
  @('/','Featured jobs, latest results/admit/keys/news widgets'),
  @('/jobs','Filtered paginated jobs'),
  @('/jobs/{slug}','Job detail template'),
  @('/results','Results listing'),
  @('/results/{slug}','Result detail'),
  @('/admit-card','Admit cards listing'),
  @('/admit-card/{slug}','Admit card detail'),
  @('/answer-key','Answer keys listing'),
  @('/answer-key/{slug}','Answer key detail'),
  @('/news','News listing'),
  @('/news/{slug}','News detail'),
  @('/syllabus','Syllabus listing'),
  @('/syllabus/{slug}','Syllabus detail'),
  @('/exam/{slug}','Exam Hub overview + all linked stages'),
  @('/qualification/{slug}','Taxonomy archive'),
  @('/department/{slug}','Taxonomy archive'),
  @('/state/{slug}','Taxonomy archive'),
  @('/admin/*','Admin panel')
)

H1 '15. Alerts & Notifications Flow'
Bullet 'User submits email on sidebar "Notify Me" / Daily Digest → subscribers table with topic (exam_id / department_id / global).'
Bullet 'On Publish of matching post → queue email job + optional web push (VAPID).'
Bullet 'Admin Subscribers: export CSV, deactivate bounces, view push active/inactive counts.'
Bullet 'Respect unsubscribe links; store consent timestamp for compliance.'

H1 '16. AdSense Slot Control'
P 'Slots already designed in HTML: after quick summary, between sections, in-feed after 3 job rows, sidebar 300×250. Admin Settings → Google AdSense toggles each slot and stores client/slot IDs so frontend renders only when enabled (policy-safe spacing preserved).'

$sel.InsertBreak(7) | Out-Null

H1 '17. Database Tables (Concise Schema Plan)'
Add-Table @('Table','Key Columns') @(
  @('users','id, name, email, role, locale'),
  @('exams','id, title, slug, department_id, cycle_year, current_stage, status'),
  @('posts','id, type, exam_id, title, slug, lead, status, locale, published_at, last_date, vacancies, authority_text…'),
  @('post_translations','post_id, locale, title, lead, body_json'),
  @('facts','post_id, label, value, sort'),
  @('date_rows','post_id, event, detail, is_highlight, sort'),
  @('table_blocks','post_id, title, headers_json, rows_json, sort'),
  @('content_blocks','post_id, type (richtext/list/steps), payload_json, sort'),
  @('official_links','post_id, label, description, url, style, is_external, sort'),
  @('faqs','id, question, answer; post_faq pivot'),
  @('departments / qualifications / states / tags','id, name, slug, meta'),
  @('post_taxonomy pivots','post_id + taxonomy_id'),
  @('verifications','post_id, source_url, verified_at, verified_by, notes'),
  @('media','id, path, mime, alt'),
  @('subscribers','email, topics_json, push_endpoint, status'),
  @('reports','post_id, url, type, message, status, reporter_email'),
  @('settings','key, value_json'),
  @('activity_logs','user_id, action, subject_type, subject_id, properties'),
  @('seo_meta','post_id, title, description, schema_json')
)

H1 '18. Admin UX Notes (from Amroha screenshots)'
Bullet 'Keep left sidebar + top HI/EN toggle + user dropdown.'
Bullet 'Highlight active menu in brand blue (#145da0 / navy #102b4e to match public CSS variables).'
Bullet 'Sticky Save bar on long forms; Preview button opens public template in new tab.'
Bullet 'Repeatable field UIs for Facts, Dates, Tables, Links, FAQs (add/remove/reorder).'
Bullet 'Slug auto from title with lock toggle.'
Bullet 'Danger zone: soft delete + restore.'

H1 '19. Implementation Phases'
Add-Table @('Phase','Deliverables','Outcome') @(
  @('Phase 1 — Foundation','Auth, Roles, Settings tabs, Media, Activity Log, Dashboard shell','Admin shell live like Amroha'),
  @('Phase 2 — Taxonomies + Exam Hub + Jobs','Jobs CRUD + /jobs listing & detail dynamic','Core revenue/content pages live'),
  @('Phase 3 — Remaining post types','Results, Admit Cards, Answer Keys, News, Syllabus','All 7 prototypes dynamic'),
  @('Phase 4 — Lifecycle + Related + SEO','Stepper sync, related sidebar, JSON-LD, EN/HI','Parity with HTML UX'),
  @('Phase 5 — Alerts + Reports + Ads + Push','Subscribers, reports inbox, AdSense, VAPID','Ops & monetization complete'),
  @('Phase 6 — Analytics & Hardening','Analytics views, link checker, caches, backups','Production ready')
)

H1 '20. Acceptance Checklist'
Bullet 'Editor can publish a Job without touching code; it appears in filtered listing.'
Bullet 'Admit Card / Answer Key / Result created under same Exam Hub update the public lifecycle stepper.'
Bullet 'Official links open external gov portals; internal links resolve to other FGJ posts.'
Bullet 'Verification log text matches verified_at on public trust box.'
Bullet 'Report error creates Admin report row.'
Bullet 'EN/HI toggle serves translated fields when present.'
Bullet 'AdSense and Push settings save like Amroha Settings tabs.'
Bullet 'Closing soon pill auto-calculates from last_date.'
Bullet 'RBAC blocks Authors from Settings and user management.'

H1 '21. Risks & Guardrails'
Bullet 'Always show disclaimer: independent portal; apply only on official sites.'
Bullet 'Never host fake apply forms — only outbound official links.'
Bullet 'Store VAPID private key encrypted; Super Admin only.'
Bullet 'Do not scrape/login to government portals from server; editors paste verified public URLs/PDFs.'
Bullet 'Keep AdSense slots away from Apply buttons (already designed in HTML).'

H1 '22. Summary'
P 'FindAGovtJob Admin should reuse the proven Amroha News Laravel admin shell (Dashboard, Users, Analytics, Activity Log, multi-tab Settings including Push & AdSense), but replace news/video modules with recruitment-native modules: Jobs, Results, Admit Cards, Answer Keys, News/Notices, Syllabus, plus an Exam Hub that powers the 6-step lifecycle shown across the HTML prototypes. Every public section observed in the seven HTML files maps to structured, repeatable admin fields so the site stays fully dynamic, verifiable, and alert-driven.'

P '— End of Document —'

# Save
if (Test-Path $outPath) { Remove-Item $outPath -Force }
$savePath = [string]$outPath
$wdFormatXMLDocument = 12
$doc.SaveAs2($savePath, $wdFormatXMLDocument) | Out-Null
$doc.Close($false) | Out-Null
$word.Quit() | Out-Null
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($sel) | Out-Null
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($doc) | Out-Null
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
[GC]::Collect()
[GC]::WaitForPendingFinalizers()

Write-Output "CREATED: $savePath"
Get-Item $savePath | Select-Object FullName, Length, LastWriteTime
