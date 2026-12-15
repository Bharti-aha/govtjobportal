<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Post;
use App\Models\Qualification;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FindAGovtJobSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@findagovtjob.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        $ssc = Department::query()->updateOrCreate(['slug' => 'ssc'], ['name' => 'SSC', 'sort_order' => 1]);
        $railway = Department::query()->updateOrCreate(['slug' => 'railway'], ['name' => 'Railway', 'sort_order' => 2]);
        $police = Department::query()->updateOrCreate(['slug' => 'police'], ['name' => 'Police / Defence', 'sort_order' => 3]);
        $banking = Department::query()->updateOrCreate(['slug' => 'banking'], ['name' => 'Banking', 'sort_order' => 4]);
        $upsc = Department::query()->updateOrCreate(['slug' => 'upsc'], ['name' => 'UPSC', 'sort_order' => 5]);

        $grad = Qualification::query()->updateOrCreate(['slug' => 'graduate'], ['name' => 'Graduate', 'sort_order' => 3]);
        $twelfth = Qualification::query()->updateOrCreate(['slug' => '12th'], ['name' => '12th Pass', 'sort_order' => 2]);
        Qualification::query()->updateOrCreate(['slug' => '10th'], ['name' => '10th Pass / ITI', 'sort_order' => 1]);

        $allIndia = State::query()->updateOrCreate(['slug' => 'all-india'], ['name' => 'All India', 'sort_order' => 1]);
        $up = State::query()->updateOrCreate(['slug' => 'uttar-pradesh'], ['name' => 'Uttar Pradesh', 'sort_order' => 2]);

        $cglExam = Exam::query()->updateOrCreate(['slug' => 'ssc-cgl-2026'], [
            'title' => 'SSC CGL Examination 2026',
            'department_id' => $ssc->id,
            'cycle_year' => 2026,
            'status' => 'ongoing',
            'current_stage' => 'application',
            'lifecycle' => [
                ['label' => 'Notification', 'date' => '28 Nov 2026', 'state' => 'done'],
                ['label' => 'Application', 'date' => 'Ends 18 Dec', 'state' => 'current'],
                ['label' => 'Exam Date', 'date' => 'Feb–Mar 2027', 'state' => 'upcoming'],
                ['label' => 'Admit Card', 'date' => 'Upcoming', 'state' => 'upcoming'],
                ['label' => 'Answer Key', 'date' => 'Upcoming', 'state' => 'upcoming'],
                ['label' => 'Result', 'date' => 'Upcoming', 'state' => 'upcoming'],
            ],
        ]);

        $chslExam = Exam::query()->updateOrCreate(['slug' => 'ssc-chsl-2026'], [
            'title' => 'SSC CHSL 2026',
            'department_id' => $ssc->id,
            'cycle_year' => 2026,
            'status' => 'ongoing',
            'current_stage' => 'admit_card',
            'lifecycle' => [
                ['label' => 'Notification', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Application', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Exam Date', 'date' => '10–19 Dec', 'state' => 'current'],
                ['label' => 'Admit Card', 'date' => 'Available', 'state' => 'current'],
                ['label' => 'Answer Key', 'date' => 'Upcoming', 'state' => 'upcoming'],
                ['label' => 'Result', 'date' => 'Upcoming', 'state' => 'upcoming'],
            ],
        ]);

        $rrbTech = Exam::query()->updateOrCreate(['slug' => 'rrb-technician-2026'], [
            'title' => 'RRB Technician 2026',
            'department_id' => $railway->id,
            'cycle_year' => 2026,
            'status' => 'ongoing',
            'current_stage' => 'answer_key',
            'lifecycle' => [
                ['label' => 'Notification', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Application', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Exam Date', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Admit Card', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Answer Key', 'date' => 'Open', 'state' => 'current'],
                ['label' => 'Result', 'date' => 'Upcoming', 'state' => 'upcoming'],
            ],
        ]);

        $upscExam = Exam::query()->updateOrCreate(['slug' => 'upsc-cse-2026'], [
            'title' => 'UPSC CSE 2026',
            'department_id' => $upsc->id,
            'cycle_year' => 2026,
            'status' => 'ongoing',
            'current_stage' => 'result',
            'lifecycle' => [
                ['label' => 'Notification', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Application', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Exam Date', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Admit Card', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Answer Key', 'date' => 'Done', 'state' => 'done'],
                ['label' => 'Result', 'date' => 'Declared', 'state' => 'current'],
            ],
        ]);

        Post::query()->updateOrCreate(['slug' => 'ssc-cgl-examination-2026'], [
            'type' => 'job',
            'exam_id' => $cglExam->id,
            'department_id' => $ssc->id,
            'qualification_id' => $grad->id,
            'state_id' => $allIndia->id,
            'author_id' => $admin->id,
            'title' => 'SSC Combined Graduate Level (CGL) Examination 2026 – Apply Online for 8,240 Posts',
            'lead' => 'The Staff Selection Commission (SSC) has published the official notification for CGL 2026 recruitment across Group B and Group C ministries. Eligible graduates can submit online applications at ssc.gov.in until 18 December 2026.',
            'authority' => 'Staff Selection Commission',
            'status' => 'published',
            'vacancies' => 8240,
            'last_date' => '2026-12-18',
            'published_at' => now()->subDays(2),
            'is_verified' => true,
            'verified_at' => now()->subDay(),
            'verified_by' => 'Editorial Desk',
            'source_url' => 'https://ssc.gov.in',
            'badge_label' => 'NEW UPDATE',
            'facts' => [
                ['label' => 'Total Vacancies', 'value' => '8,240 Posts'],
                ['label' => 'Qualification', 'value' => "Bachelor's Degree"],
                ['label' => 'Age Limit', 'value' => '18 – 32 Years (Post-wise)'],
                ['label' => 'Application Fee', 'value' => '₹100 (Women/SC/ST: Nil)'],
                ['label' => 'Last Date to Apply', 'value' => '18 Dec 2026'],
                ['label' => 'Selection Mode', 'value' => 'Tier-I & Tier-II CBT'],
            ],
            'important_dates' => [
                ['event' => 'Notification Published', 'detail' => '28 November 2026'],
                ['event' => 'Online Application Start Date', 'detail' => '28 November 2026'],
                ['event' => 'Last Date to Apply Online', 'detail' => '18 December 2026 (up to 11:00 PM)', 'highlight' => true],
                ['event' => 'Last Date for Online Fee Payment', 'detail' => '19 December 2026'],
                ['event' => 'Application Correction Window', 'detail' => '22 – 23 December 2026'],
                ['event' => 'Tier-I Examination Date (Tentative)', 'detail' => 'February – March 2027'],
            ],
            'tables' => [[
                'title' => '🎓 Eligibility & Vacancy Breakdown',
                'headers_csv' => 'Post Group / Cadre,Pay Level,Age Limit,Essential Qualification',
                'rows_pipe' => "Assistant Audit Officer / Accounts Officer|Level-8 (₹47,600 – ₹1,51,100)|18 – 30 yrs|Bachelor's Degree (CA/CMA/MBA desirable)\nASO (CSS, MEA, Railway, AFHQ)|Level-7 (₹44,900 – ₹1,42,400)|20 – 30 yrs|Bachelor's Degree in any discipline\nInspector (Income Tax, GST, Excise)|Level-7 (₹44,900 – ₹1,42,400)|18 – 30 yrs|Bachelor's Degree + Physical Standards (for CBIC)\nJunior Statistical Officer (JSO)|Level-6 (₹35,400 – ₹1,12,400)|18 – 32 yrs|Bachelor's Degree with 60% in Maths in 12th or Statistics subject\nAuditor / Accountant / Tax Assistant|Level-4 & Level-5|18 – 27 yrs|Bachelor's Degree (Data Entry speed test for TA)",
            ]],
            'steps' => [
                ['text' => 'Visit the official Staff Selection Commission portal at ssc.gov.in and complete One-Time Registration (OTR) if you have not already registered.'],
                ['text' => 'Log in using your Registration Number and password, then open the Combined Graduate Level Examination 2026 application link.'],
                ['text' => 'Verify pre-filled personal details, select your preferred examination centers, and enter educational qualification particulars.'],
                ['text' => 'Capture a live photograph as per SSC guidelines and upload a clear scanned signature (10 KB to 20 KB in JPEG format).'],
                ['text' => 'Pay the ₹100 application fee (if applicable), submit the form, and download the confirmation PDF for your records.'],
            ],
            'bullets' => [
                ['text' => '<strong>General / OBC / EWS:</strong> ₹100/- (Payable online via BHIM UPI, Net Banking, or Debit/Credit Card).'],
                ['text' => '<strong>SC / ST / PwBD / Ex-Servicemen / All Female Candidates:</strong> ₹0 (Exempted from fee payment).'],
            ],
            'official_links' => [
                ['label' => 'Apply Online (SSC OTR Portal)', 'description' => 'Official destination: ssc.gov.in · External government portal', 'url' => 'https://ssc.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'Download Official Notification PDF', 'description' => 'Detailed advertisement, syllabus & annexures (PDF)', 'url' => 'https://ssc.gov.in', 'style' => 'outline', 'external' => true],
                ['label' => 'SSC CGL Syllabus & Exam Pattern', 'description' => 'Internal guide · Tier-I & Tier-II marking scheme', 'url' => '/syllabus/ssc-cgl-syllabus-2026', 'style' => 'light', 'external' => false],
            ],
            'meta_title' => 'SSC CGL Examination 2026 – Apply Online for 8,240 Posts',
            'meta_description' => 'Apply online for SSC CGL 2026. Check 8,240 vacancies, eligibility, age limit, fee, important dates, and official notification PDF.',
        ]);

        Post::query()->updateOrCreate(['slug' => 'rrb-ntpc-graduate-posts-2026'], [
            'type' => 'job', 'exam_id' => null, 'department_id' => $railway->id, 'qualification_id' => $grad->id, 'state_id' => $allIndia->id,
            'author_id' => $admin->id, 'title' => 'Railway Recruitment Board – NTPC Graduate Posts 2026',
            'lead' => 'RRB invites applications for NTPC graduate-level posts across Indian Railways zones.',
            'authority' => 'Railway Recruitment Board', 'status' => 'published', 'vacancies' => 5810, 'last_date' => '2026-12-27',
            'published_at' => now()->subDays(3), 'is_verified' => true, 'verified_at' => now()->subDays(2), 'verified_by' => 'Editorial Desk',
            'badge_label' => 'NEW', 'facts' => [['label' => 'Vacancies', 'value' => '5,810'], ['label' => 'Qualification', 'value' => 'Graduate']],
            'official_links' => [['label' => 'Apply Online', 'description' => 'rrbapply.gov.in', 'url' => 'https://www.rrbapply.gov.in', 'style' => 'primary', 'external' => true]],
        ]);

        Post::query()->updateOrCreate(['slug' => 'up-police-constable-recruitment-2026'], [
            'type' => 'job', 'department_id' => $police->id, 'qualification_id' => $twelfth->id, 'state_id' => $up->id,
            'author_id' => $admin->id, 'title' => 'Uttar Pradesh Police Constable Recruitment 2026',
            'lead' => 'UPPRB opens constable vacancies for 12th-pass candidates in Uttar Pradesh.',
            'authority' => 'UP Police Recruitment Board', 'status' => 'published', 'vacancies' => 3200, 'last_date' => '2027-01-05',
            'published_at' => now()->subDays(4), 'is_verified' => true, 'verified_at' => now()->subDays(3), 'verified_by' => 'Editorial Desk',
            'facts' => [['label' => 'Vacancies', 'value' => '3,200'], ['label' => 'Qualification', 'value' => '12th Pass']],
            'official_links' => [['label' => 'Official Portal', 'url' => 'https://uppbpb.gov.in', 'style' => 'primary', 'external' => true]],
        ]);

        Post::query()->updateOrCreate(['slug' => 'ibps-specialist-officer-so-2026'], [
            'type' => 'job', 'department_id' => $banking->id, 'qualification_id' => $grad->id, 'state_id' => $allIndia->id,
            'author_id' => $admin->id, 'title' => 'IBPS Specialist Officer (SO) Recruitment 2026',
            'lead' => 'IBPS announces Specialist Officer recruitment for participating public sector banks.',
            'authority' => 'Institute of Banking Personnel', 'status' => 'published', 'vacancies' => 900, 'last_date' => '2027-01-12',
            'published_at' => now()->subDays(5), 'is_verified' => true, 'verified_at' => now()->subDays(4), 'verified_by' => 'Editorial Desk',
            'facts' => [['label' => 'Vacancies', 'value' => '900'], ['label' => 'Qualification', 'value' => 'Graduate']],
            'official_links' => [['label' => 'IBPS Portal', 'url' => 'https://www.ibps.in', 'style' => 'primary', 'external' => true]],
        ]);

        Post::query()->updateOrCreate(['slug' => 'upsc-cse-prelims-result-2026'], [
            'type' => 'result', 'exam_id' => $upscExam->id, 'department_id' => $upsc->id, 'author_id' => $admin->id,
            'title' => 'UPSC Civil Services Preliminary Result 2026 Declared – Download Roll Number Merit List PDF',
            'lead' => 'UPSC has declared the Civil Services Preliminary Examination 2026 result. Shortlisted candidates can download the roll-number-wise PDF and prepare for Mains DAF-I.',
            'authority' => 'Union Public Service Commission', 'status' => 'published', 'declared_at' => '2026-11-20',
            'published_at' => now()->subDays(1), 'is_verified' => true, 'verified_at' => now(), 'verified_by' => 'Editorial Desk',
            'source_url' => 'https://www.upsc.gov.in',
            'facts' => [
                ['label' => 'Recruiting Body', 'value' => 'UPSC'],
                ['label' => 'Exam Stage', 'value' => 'Preliminary Exam 2026'],
                ['label' => 'Shortlisted', 'value' => '14,627 Candidates'],
                ['label' => 'Next Stage', 'value' => 'CSE Mains (DAF-I)'],
                ['label' => 'Marks & Cut-Off', 'value' => 'After Final Result'],
            ],
            'steps' => [
                ['text' => 'Open the official UPSC website and go to the Examination → Written Results section.'],
                ['text' => 'Download the Civil Services (Preliminary) Examination 2026 result PDF.'],
                ['text' => 'Search your roll number using Ctrl+F in the PDF reader.'],
            ],
            'bullets' => [
                ['text' => 'Fill DAF-I within the notified window if shortlisted.'],
                ['text' => 'Prepare for CSE Mains as per the official syllabus.'],
            ],
            'official_links' => [
                ['label' => 'Download Prelims Result PDF', 'description' => 'Roll number wise', 'url' => 'https://www.upsc.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'UPSC CSE Mains DAF-I Portal', 'url' => 'https://www.upsc.gov.in', 'style' => 'outline', 'external' => true],
            ],
        ]);

        Post::query()->updateOrCreate(['slug' => 'ssc-chsl-tier-i-admit-card-2026'], [
            'type' => 'admit_card', 'exam_id' => $chslExam->id, 'department_id' => $ssc->id, 'author_id' => $admin->id,
            'title' => 'SSC CHSL Tier-I Admit Card 2026 Released – Download Regional Hall Ticket & Check Exam City',
            'lead' => 'SSC has released Tier-I admit cards for CHSL 2026. Candidates can download regional hall tickets using registration number / roll number and date of birth.',
            'authority' => 'Staff Selection Commission', 'status' => 'published', 'published_at' => now()->subHours(12),
            'is_verified' => true, 'verified_at' => now(), 'verified_by' => 'Editorial Desk', 'source_url' => 'https://ssc.gov.in',
            'facts' => [
                ['label' => 'Exam Name', 'value' => 'SSC CHSL (10+2) 2026'],
                ['label' => 'Admit Card Status', 'value' => '10 Dec – 19 Dec 2026'],
                ['label' => 'Login Credentials', 'value' => 'Reg. No. / Roll No. + DOB'],
                ['label' => 'Shift Duration', 'value' => '60 Minutes (100 Qs)'],
                ['label' => 'Official Portal', 'value' => 'ssc.gov.in'],
            ],
            'steps' => [
                ['text' => 'Visit ssc.gov.in and open your regional SSC website link for admit card download.'],
                ['text' => 'Enter registration number / roll number and date of birth.'],
                ['text' => 'Download and print the hall ticket; verify exam city, shift and reporting time.'],
            ],
            'bullets' => [
                ['text' => 'Printed admit card'],
                ['text' => 'Original valid photo ID proof'],
                ['text' => 'Passport-size photographs as specified'],
            ],
            'official_links' => [
                ['label' => 'Download Admit Card (Candidate Login)', 'url' => 'https://ssc.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'Check Exam City & Application Status', 'url' => 'https://ssc.gov.in', 'style' => 'outline', 'external' => true],
            ],
        ]);

        Post::query()->updateOrCreate(['slug' => 'rrb-technician-answer-key-2026'], [
            'type' => 'answer_key', 'exam_id' => $rrbTech->id, 'department_id' => $railway->id, 'author_id' => $admin->id,
            'title' => 'RRB Technician Grade-I & Grade-III Provisional Answer Key 2026 Released',
            'lead' => 'RRB has released the provisional answer key and response sheet for Technician CBT 2026. Candidates can raise objections within the notified window.',
            'authority' => 'Railway Recruitment Board', 'status' => 'published', 'published_at' => now()->subHours(6),
            'is_verified' => true, 'verified_at' => now(), 'verified_by' => 'Editorial Desk',
            'objection_start' => now()->toDateString(), 'objection_end' => now()->addDays(5)->toDateString(),
            'facts' => [
                ['label' => 'Exam Name', 'value' => 'RRB Technician CBT 2026'],
                ['label' => 'Key Status', 'value' => 'Provisional'],
                ['label' => 'Challenge Fee', 'value' => '₹50 per Question + Bank Charges'],
                ['label' => 'Negative Marking', 'value' => '1/3rd Mark per Wrong Answer'],
                ['label' => 'Official Portal', 'value' => 'rrbapply.gov.in'],
            ],
            'steps' => [
                ['text' => 'Login to the RRB candidate portal and download your response sheet with provisional key.'],
                ['text' => 'Calculate tentative score using official marking scheme and negative marking.'],
                ['text' => 'Raise objections online with supporting proof before the window closes.'],
            ],
            'official_links' => [
                ['label' => 'Download Response Sheet & Provisional Answer Key', 'url' => 'https://www.rrbapply.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'Download Official Objection Window Notice (PDF)', 'url' => 'https://www.rrbapply.gov.in', 'style' => 'outline', 'external' => true],
            ],
        ]);

        Post::query()->updateOrCreate(['slug' => 'rrb-annual-recruitment-calendar-2027'], [
            'type' => 'news', 'department_id' => $railway->id, 'author_id' => $admin->id,
            'title' => 'RRB Releases Revised Annual Recruitment Calendar 2027 for ALP, Technician, NTPC & Group D Posts',
            'lead' => 'Railway Recruitment Boards have published a revised annual calendar outlining tentative notification windows for major examinations in 2027.',
            'authority' => 'Railway Recruitment Board', 'status' => 'published', 'published_at' => now()->subDays(1),
            'is_verified' => true, 'verified_at' => now()->subDay(), 'verified_by' => 'News Desk',
            'tables' => [[
                'title' => '📋 Quarter-Wise RRB Recruitment Schedule',
                'headers_csv' => 'Quarter,Exams Planned,Tentative Window',
                'rows_pipe' => "Q1 2027|ALP / Technician|Jan – Mar 2027\nQ2 2027|NTPC Graduate|Apr – Jun 2027\nQ3 2027|Group D / Level-1|Jul – Sep 2027\nQ4 2027|Ministerial & Isolated Categories|Oct – Dec 2027",
            ]],
            'bullets' => [
                ['text' => 'Dates are tentative and subject to revision by RRBs.'],
                ['text' => 'Candidates should keep documents and OTR profiles ready before notifications.'],
            ],
            'official_links' => [
                ['label' => 'Download Official RRB Calendar Notice (PDF)', 'url' => 'https://www.rrbapply.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'Explore All Active Railway Vacancies', 'url' => '/jobs?department=railway', 'style' => 'light', 'external' => false],
            ],
        ]);

        Post::query()->updateOrCreate(['slug' => 'ssc-cgl-syllabus-2026'], [
            'type' => 'syllabus', 'exam_id' => $cglExam->id, 'department_id' => $ssc->id, 'author_id' => $admin->id,
            'title' => 'SSC CGL Syllabus & Exam Pattern 2026 – Subject-Wise Topics, Marking Scheme & PDF',
            'lead' => 'Complete Tier-I and Tier-II exam pattern with subject-wise syllabus topics and negative marking details for SSC CGL 2026.',
            'authority' => 'Staff Selection Commission', 'status' => 'published', 'published_at' => now()->subDays(2),
            'is_verified' => true, 'verified_at' => now()->subDays(2), 'verified_by' => 'Editorial Desk',
            'facts' => [
                ['label' => 'Stage 1', 'value' => 'Tier-I CBT (Qualifying)'],
                ['label' => 'Stage 2', 'value' => 'Tier-II CBT (Merit Deciding)'],
                ['label' => 'Skill Test', 'value' => 'DEST (Data Entry Speed Test)'],
                ['label' => 'Tier-I Marks', 'value' => '200 Marks (100 Questions)'],
                ['label' => 'Tier-I Duration', 'value' => '60 Minutes'],
                ['label' => 'Negative Marking', 'value' => '0.50 (Tier-I) / 1.00 (Tier-II)'],
            ],
            'tables' => [[
                'title' => '📊 SSC CGL Tier-I Exam Pattern (Qualifying)',
                'headers_csv' => 'Subject,Questions,Marks',
                'rows_pipe' => "General Intelligence & Reasoning|25|50\nGeneral Awareness|25|50\nQuantitative Aptitude|25|50\nEnglish Comprehension|25|50",
            ]],
            'official_links' => [
                ['label' => 'Download Official SSC CGL Syllabus PDF', 'url' => 'https://ssc.gov.in', 'style' => 'primary', 'external' => true],
                ['label' => 'SSC CGL 2026 Active Recruitment Notification', 'url' => '/jobs/ssc-cgl-examination-2026', 'style' => 'light', 'external' => false],
            ],
        ]);

        foreach (self::postFaqs() as $slug => $faqs) {
            Post::query()->where('slug', $slug)->first()?->update(['faqs' => $faqs]);
        }

        Setting::put('site', Setting::siteDefaults());

        $policyPages = [
            [
                'slug' => 'about',
                'title' => 'About FindAGovtJob',
                'sort_order' => 1,
                'body_html' => '<p>FindAGovtJob is an independent portal that publishes verified Indian government job notifications, results, admit cards, answer keys, news and syllabus updates in one place.</p><p>Our goal is to help candidates discover openings quickly and always apply on the official websites.</p>',
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'sort_order' => 2,
                'body_html' => '<p>We collect limited information such as email addresses when you subscribe to free job alerts, and error-report details when you submit feedback.</p><p>We do not sell personal data. Alert emails are used only to share exam and vacancy updates. You may unsubscribe at any time.</p>',
            ],
            [
                'slug' => 'disclaimer',
                'title' => 'Disclaimer',
                'sort_order' => 3,
                'body_html' => '<p>FindAGovtJob is not affiliated with any government body, recruiting agency or examination authority.</p><p>Information is compiled from public notifications for convenience. Always verify dates, fees and eligibility on the official website before applying.</p>',
            ],
            [
                'slug' => 'editorial-policy',
                'title' => 'Editorial Policy',
                'sort_order' => 4,
                'body_html' => '<p>We prioritize official sources, clear summaries and timely updates for Jobs, Results, Admit Cards, Answer Keys, News and Syllabus.</p><p>Corrections are welcome via the error-report form on post pages. Significant updates are reviewed before publishing.</p>',
            ],
            self::faqPage(),
            self::contactPage(),
        ];

        foreach ($policyPages as $page) {
            SitePage::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'body_html' => $page['body_html'],
                    'meta_title' => $page['title'],
                    'meta_description' => Str::limit(strip_tags($page['body_html']), 155, ''),
                    'is_published' => true,
                    'sort_order' => $page['sort_order'],
                ]
            );
        }

        Banner::query()->updateOrCreate(['title' => 'FindAGovtJob Alerts', 'position' => 'header'], [
            'subtitle' => 'Get latest Sarkari Naukri, Results & Admit Cards — free alerts',
            'link_url' => '/jobs',
            'button_text' => 'Browse Jobs',
            'bg_color' => '#7c3aed',
            'image_path' => 'images/ads/header-728x90.svg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::query()->updateOrCreate(['title' => 'SSC Test Series Header', 'position' => 'header'], [
            'subtitle' => 'SSC & Banking Test Series — Start Free',
            'link_url' => 'https://www.findagovtjob.com',
            'button_text' => 'Try Now',
            'bg_color' => '#f97316',
            'image_path' => 'images/ads/header-orange-728x90.svg',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Banner::query()->updateOrCreate(['title' => 'Sidebar Promo', 'position' => 'sidebar'], [
            'subtitle' => 'Verified notifications · Official links only',
            'link_url' => '/?alerts=1',
            'button_text' => 'Notify Me',
            'bg_color' => '#ea580c',
            'image_path' => 'images/ads/sidebar-300x250.svg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::query()->updateOrCreate(['title' => 'UPSC Crash Course', 'position' => 'sidebar'], [
            'subtitle' => 'Live classes · Notes · Mocks',
            'link_url' => 'https://www.findagovtjob.com',
            'button_text' => 'Join Free',
            'bg_color' => '#059669',
            'image_path' => 'images/ads/sidebar-green-300x250.svg',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Banner::query()->updateOrCreate(['title' => 'Tall Sidebar Course Ad', 'position' => 'sidebar'], [
            'subtitle' => 'Bank PO Crash Course',
            'link_url' => 'https://www.findagovtjob.com',
            'button_text' => 'Enroll',
            'bg_color' => '#4f46e5',
            'image_path' => 'images/ads/sidebar-tall-300x600.svg',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Banner::query()->updateOrCreate(['title' => 'In-article Banner', 'position' => 'in_article'], [
            'subtitle' => 'Download syllabus & track exam lifecycle in one place',
            'link_url' => '/syllabus',
            'button_text' => 'View Syllabus',
            'bg_color' => '#2563eb',
            'image_path' => 'images/ads/inarticle-728x90.svg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::query()->updateOrCreate(['title' => 'In-feed App Promo', 'position' => 'in_feed'], [
            'subtitle' => 'Download Job Alert App — Never Miss a Vacancy',
            'link_url' => 'https://www.findagovtjob.com',
            'button_text' => 'Get App',
            'bg_color' => '#4f46e5',
            'image_path' => 'images/ads/infeed-468x60.svg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::query()->updateOrCreate(['title' => 'Footer Wide Banner', 'position' => 'footer'], [
            'subtitle' => 'FindAGovtJob.com — Sarkari Naukri | Results | Admit Card | Answer Key | Syllabus',
            'link_url' => '/',
            'button_text' => 'Visit Home',
            'bg_color' => '#102b4e',
            'image_path' => 'images/ads/footer-970x120.svg',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    /**
     * @return array<string, list<array{question: string, answer: string}>>
     */
    public static function postFaqs(): array
    {
        return [
            'ssc-cgl-examination-2026' => [
                ['question' => 'What is the last date to apply for SSC CGL 2026?', 'answer' => 'The online application window closes on 18 December 2026 at 11:00 PM, while online fee payment remains open until 19 December 2026.'],
                ['question' => 'Can final-year graduation students apply for SSC CGL 2026?', 'answer' => 'Yes, candidates appearing in the final year of their Bachelor\'s degree can apply, provided they acquire the essential qualification on or before the cut-off date mentioned in the official SSC notification.'],
                ['question' => 'Is there any application fee for female candidates?', 'answer' => 'No. All female candidates are exempted from the ₹100 application fee for SSC CGL 2026.'],
            ],
            'rrb-ntpc-graduate-posts-2026' => [
                ['question' => 'What is the last date to apply for RRB NTPC Graduate Posts 2026?', 'answer' => 'The online application closes on 27 December 2026. Apply only through the official RRB portal at rrbapply.gov.in.'],
                ['question' => 'Who is eligible for RRB NTPC Graduate Posts 2026?', 'answer' => 'Candidates holding a Bachelor\'s degree from a recognised university can apply. Post-wise age limits and relaxations are listed in the official RRB notification.'],
                ['question' => 'How many vacancies are announced?', 'answer' => 'A total of 5,810 graduate-level vacancies have been announced across Indian Railways zones.'],
                ['question' => 'What is the selection process?', 'answer' => 'Selection is generally through CBT-1, CBT-2, a typing skill test or aptitude test where applicable, document verification and medical examination, as per the official notification.'],
            ],
            'up-police-constable-recruitment-2026' => [
                ['question' => 'What is the last date to apply for UP Police Constable 2026?', 'answer' => 'The online application closes on 05 January 2027. Apply only through the official UPPRB portal.'],
                ['question' => 'What qualification is required?', 'answer' => 'Candidates must have passed Class 12 (Intermediate) from a recognised board. Age limits and category-wise relaxations are given in the official notification.'],
                ['question' => 'How many constable vacancies are available?', 'answer' => 'A total of 3,200 constable vacancies have been announced for Uttar Pradesh.'],
                ['question' => 'What are the stages of selection?', 'answer' => 'Selection usually includes a written examination, document verification, physical standards test and physical efficiency test, as notified by UPPRB.'],
            ],
            'ibps-specialist-officer-so-2026' => [
                ['question' => 'What is the last date to apply for IBPS SO 2026?', 'answer' => 'The online application closes on 12 January 2027. Apply only through the official IBPS website at ibps.in.'],
                ['question' => 'Who can apply for IBPS Specialist Officer posts?', 'answer' => 'Graduates with the post-specific professional qualification (for example IT, Law, HR, Marketing or Agriculture) can apply. Exact eligibility for each post is in the official notification.'],
                ['question' => 'How many vacancies are there?', 'answer' => 'A total of 900 Specialist Officer vacancies have been announced for participating public sector banks.'],
                ['question' => 'What is the selection process for IBPS SO?', 'answer' => 'Selection is through a Preliminary exam, Main exam and Interview, followed by provisional allotment to participating banks.'],
            ],
            'upsc-cse-prelims-result-2026' => [
                ['question' => 'How can I check the UPSC CSE Prelims Result 2026?', 'answer' => 'Visit upsc.gov.in, open Examination → Written Results, download the Civil Services (Preliminary) Examination 2026 PDF and search your roll number using Ctrl+F.'],
                ['question' => 'How many candidates have qualified for Mains?', 'answer' => 'A total of 14,627 candidates have been shortlisted for the Civil Services Mains Examination.'],
                ['question' => 'What should shortlisted candidates do next?', 'answer' => 'Shortlisted candidates must fill the Detailed Application Form (DAF-I) within the notified window and prepare for CSE Mains.'],
                ['question' => 'When will marks and cut-off be released?', 'answer' => 'UPSC releases Prelims marks and cut-off only after the final result of the Civil Services Examination is declared.'],
            ],
            'ssc-chsl-tier-i-admit-card-2026' => [
                ['question' => 'How do I download the SSC CHSL Tier-I Admit Card 2026?', 'answer' => 'Visit ssc.gov.in, open your regional admit card link, log in with your registration number or roll number and date of birth, then download and print the hall ticket.'],
                ['question' => 'What documents should I carry to the exam centre?', 'answer' => 'Carry a printed admit card, an original valid photo ID proof and passport-size photographs as specified in the admit card instructions.'],
                ['question' => 'What should I do if there is a mistake on my admit card?', 'answer' => 'Contact your SSC regional office immediately using the helpline or email listed on the regional website, before the exam date.'],
                ['question' => 'How long is the Tier-I exam?', 'answer' => 'The SSC CHSL Tier-I exam is 60 minutes long with 100 questions.'],
            ],
            'rrb-technician-answer-key-2026' => [
                ['question' => 'How do I download the RRB Technician Answer Key 2026?', 'answer' => 'Log in to the RRB candidate portal at rrbapply.gov.in and download your response sheet along with the provisional answer key.'],
                ['question' => 'How can I raise an objection?', 'answer' => 'Log in to the RRB portal during the objection window, select the question, submit your answer with supporting proof and pay the challenge fee online.'],
                ['question' => 'What is the objection fee?', 'answer' => 'The challenge fee is ₹50 per question plus applicable bank charges. The fee is refunded for objections found valid.'],
                ['question' => 'Is there negative marking?', 'answer' => 'Yes. One-third of a mark is deducted for each wrong answer in the RRB Technician CBT.'],
            ],
            'rrb-annual-recruitment-calendar-2027' => [
                ['question' => 'Are the dates in the RRB Calendar 2027 final?', 'answer' => 'No. The dates are tentative and can be revised by the Railway Recruitment Boards. Always check the official notification for confirmed dates.'],
                ['question' => 'Which exams are covered in the RRB Calendar 2027?', 'answer' => 'The calendar covers ALP, Technician, NTPC Graduate, Group D (Level-1) and Ministerial & Isolated Categories recruitments.'],
                ['question' => 'How should I prepare before notifications are released?', 'answer' => 'Keep your educational documents, category certificates and RRB registration profile ready so you can apply as soon as applications open.'],
            ],
            'ssc-cgl-syllabus-2026' => [
                ['question' => 'What are the stages of the SSC CGL 2026 exam?', 'answer' => 'SSC CGL 2026 has Tier-I CBT (qualifying), Tier-II CBT (merit deciding) and a Data Entry Speed Test (DEST) for applicable posts.'],
                ['question' => 'How many questions and marks are in Tier-I?', 'answer' => 'Tier-I has 100 questions for 200 marks across Reasoning, General Awareness, Quantitative Aptitude and English, with a duration of 60 minutes.'],
                ['question' => 'Is there negative marking in SSC CGL?', 'answer' => 'Yes. 0.50 marks are deducted per wrong answer in Tier-I and 1.00 mark in Tier-II.'],
                ['question' => 'Where can I download the official syllabus PDF?', 'answer' => 'The official SSC CGL syllabus PDF is available on ssc.gov.in. Use the Official Website / Documents section on this page for the direct link.'],
            ],
        ];
    }

    /**
     * @return array{slug: string, title: string, sort_order: int, body_html: string}
     */
    public static function contactPage(): array
    {
        return [
            'slug' => 'contact',
            'title' => 'Contact Us',
            'sort_order' => 6,
            'body_html' => '<p>Have a question, suggestion or correction? We would love to hear from you. Reach out using any of the options below and our team will get back to you as soon as possible.</p>'
                .'<h3>Report incorrect information</h3><p>If you notice a wrong date, broken link or outdated detail on any post, use the <strong>Report an error</strong> option on that post page so our editorial team can review and fix it quickly.</p>'
                .'<h3>Please note</h3><p>FindAGovtJob is an independent information portal and is not affiliated with any government body. For application status, fees, admit cards or results, please contact the official recruiting organisation directly.</p>',
        ];
    }

    /**
     * @return array{slug: string, title: string, sort_order: int, body_html: string}
     */
    public static function faqPage(): array
    {
        $faqs = [
            ['Is FindAGovtJob an official government website?', 'No. FindAGovtJob is an independent information portal and is not affiliated with any government body, recruiting agency or examination authority.'],
            ['Where should I apply for a government job?', 'Always apply only on the official website of the recruiting organisation. Every post on FindAGovtJob includes direct links to the official portal and notification.'],
            ['How are the updates verified?', 'Our editorial team cross-checks each update against the official notification or website before publishing. Verified posts show a "Source verified" note with the date of verification.'],
            ['Do I need to pay to use FindAGovtJob?', 'No. All job notifications, results, admit cards, answer keys, syllabus updates and email alerts on FindAGovtJob are completely free.'],
            ['How do free job alerts work?', 'Click "Alerts" on any page, enter your email and choose the categories you want, such as Jobs, Results or Admit Cards. You will receive updates only for the topics you select.'],
            ['How do I unsubscribe from email alerts?', 'Use the unsubscribe link in any alert email to stop receiving updates at any time.'],
            ['I found incorrect information on a post. What should I do?', 'Use the "Report an error" option on the post page. Our team reviews every report and corrects verified issues quickly.'],
            ['How often is the website updated?', 'New jobs, results, admit cards and answer keys are published daily as soon as official notifications are released.'],
        ];

        $body = '<p>Answers to common questions about using FindAGovtJob, job alerts and how our updates are verified.</p>';
        foreach ($faqs as [$question, $answer]) {
            $body .= '<h3>'.e($question).'</h3><p>'.e($answer).'</p>';
        }

        return [
            'slug' => 'faq',
            'title' => 'Frequently Asked Questions',
            'sort_order' => 5,
            'body_html' => $body,
        ];
    }
}
