<?php
/**
 * Front Page Template for DTW Consult (Astra Child Theme)
 *
 * @package Astra Child
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!defined('DTW_PLAY_STORE_URL')) {
  define('DTW_PLAY_STORE_URL', 'https://play.google.com/store/apps/details?id=com.dtwconsult.app');
}
if (!defined('DTW_APP_STORE_URL')) {
  define('DTW_APP_STORE_URL', 'https://apps.apple.com/app/dtw-consult/id0000000000');
}

function dtw_default_media_map() {
  $theme_uri = trailingslashit(get_stylesheet_directory_uri());
  $defaults = array(
    'default'        => $theme_uri . 'assets/img/hero-pathways.jpg',
    'hero'           => $theme_uri . 'assets/img/hero-pathways.jpg',
    'education'      => $theme_uri . 'assets/img/pillar-education.jpg',
    'global'         => $theme_uri . 'assets/img/pillar-global.jpg',
    'tech'           => $theme_uri . 'assets/img/pillar-tech.jpg',
    'enterprise'     => $theme_uri . 'assets/img/pillar-enterprise.jpg',
    'teacher'        => $theme_uri . 'assets/img/persona-teacher.jpg',
    'cbt'            => $theme_uri . 'assets/img/pillar-education.jpg',
    'insight-global' => $theme_uri . 'assets/img/insight-global.jpg',
    'insight-ai'     => $theme_uri . 'assets/img/insight-ai.jpg',
    'insight-cbt'    => $theme_uri . 'assets/img/insight-cbt.jpg',
  );

  if (function_exists('dtw_get_page_images')) {
    $custom = dtw_get_page_images();
    if (is_array($custom)) {
      $defaults = array_merge($defaults, $custom);
    }
  }

  return $defaults;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DTW Consult — Your Potential. Your Pathway. Your Future.</title>
  <meta name="description" content="DTW Consult bridges education, technology, and global pathways—helping students, educators, professionals, and businesses unlock real-world opportunities." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            forest: "#0D412B",
            mint: "#A9EB83",
            lemon: "#E3F29B",
            ivory: "#FBF9F6",
            mist: "#F3F6EE",
            blush: "#EFEAE1",
            coral: "#EC7A49",
            wine: "#421114",
            ink: "#171A1C",
            sage: "#6F786C",
          },
          fontFamily: {
            heading: ["Instrument Sans", "system-ui", "sans-serif"],
            body: ["Inter", "system-ui", "sans-serif"],
          },
        },
      },
    };
    window.DTW_CRM_CONFIG = <?php echo wp_json_encode(array(
      'webhook'    => defined('DTW_CRM_WEBHOOK_URL') ? DTW_CRM_WEBHOOK_URL : '',
      'action'     => 'dtw_capture_inquiry',
      'ajax'       => admin_url('admin-ajax.php'),
      'themeUri'   => trailingslashit(get_stylesheet_directory_uri()),
      'pageImages' => dtw_default_media_map(),
    )); ?>;
  </script>
  <style>
    html { scroll-behavior: smooth; }
    body {
      font-family: "Inter", system-ui, sans-serif;
      background: #FBF9F6;
      color: #171A1C;
      margin: 0;
      -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3, h4, .font-heading {
      font-family: "Instrument Sans", system-ui, sans-serif;
      letter-spacing: -0.025em;
    }
    .hairline { border-width: 1px; }
    .viz {
      position: relative;
      overflow: hidden;
      background-image:
        radial-gradient(rgba(255, 255, 255, .14) 1px, transparent 1px),
        linear-gradient(155deg, var(--v1), var(--v2));
      background-size: 16px 16px, 100% 100%;
    }
    .viz::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 80% 18%, var(--v3), transparent 58%);
      pointer-events: none;
    }
    .viz-mint  { --v1: #0D412B; --v2: #154E37; --v3: rgba(169, 235, 131, .42); }
    .viz-blush { --v1: #243831; --v2: #0D412B; --v3: rgba(239, 234, 225, .28); }
    .viz-cocoa { --v1: #2F1616; --v2: #421114; --v3: rgba(236, 122, 73, .36); }
    .viz-ivory { --v1: #E9EFE2; --v2: #F3F6EE; --v3: rgba(169, 235, 131, .35); }

    .nav-panel {
      opacity: 0;
      visibility: hidden;
      transform: translateY(8px);
      transition: opacity .22s ease, transform .22s ease, visibility .22s;
    }
    .nav-item.is-open .nav-panel,
    .nav-item:hover .nav-panel,
    .nav-item:focus-within .nav-panel {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .drawer { transform: translateX(100%); transition: transform .3s cubic-bezier(.22, 1, .36, 1); }
    .drawer.is-open { transform: translateX(0); }

    .modal-overlay { opacity: 0; visibility: hidden; transition: opacity .22s ease, visibility .22s; }
    .modal-overlay.is-open { opacity: 1; visibility: visible; }

    .reveal { opacity: 0; transform: translateY(16px); transition: opacity .5s ease, transform .5s ease; }
    .reveal.is-visible { opacity: 1; transform: none; }

    .view-hidden { display: none; }

    .field {
      width: 100%;
      border-radius: 12px;
      border: 1px solid rgba(23, 26, 28, .15);
      background: #fff;
      padding: 11px 14px;
      font-size: .92rem;
    }
    .field:focus {
      outline: 2px solid #A9EB83;
      outline-offset: 1px;
    }

    .store-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      border-radius: 9999px;
      padding: 0.65rem 1.25rem;
      border: 1px solid rgba(255, 255, 255, 0.22);
      transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }
    .store-badge:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.16);
    }

    .footer-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      border-radius: 9999px;
      padding: 0.5rem 1rem;
      background: #171A1C;
      color: #FBF9F6;
      border: 1px solid rgba(23, 26, 28, 0.2);
      transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .footer-pill:hover {
      background: #0D412B;
      transform: translateY(-1px);
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
    }
  </style>
  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-ivory text-ink selection:bg-mint selection:text-forest'); ?>>
  <?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>

  <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-28 right-0 h-[420px] w-[420px] rounded-full bg-mint/30 blur-3xl"></div>
    <div class="absolute top-[520px] -left-28 h-[360px] w-[360px] rounded-full bg-lemon/30 blur-3xl"></div>
  </div>

  <!-- HEADER -->
  <header class="sticky top-0 z-50 border-b hairline border-ink/10 bg-ivory/85 backdrop-blur-md">
    <div class="mx-auto flex h-[74px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
      <a href="/" class="flex items-center gap-3 text-ink focus:outline-none">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-forest text-lemon shadow-sm">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </span>
        <span class="font-heading text-base font-bold uppercase tracking-[0.12em] text-ink">DTW CONSULT</span>
      </a>

      <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
        <div class="nav-item relative" data-nav>
          <button type="button" data-nav-btn class="flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">Education <span class="text-xs opacity-60">▾</span></button>
          <div class="nav-panel absolute left-0 top-full mt-2 w-[620px] rounded-2xl bg-white p-6 shadow-xl hairline border border-ink/10">
            <div class="grid grid-cols-2 gap-6">
              <div>
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-forest">Programmes</p>
                <ul class="space-y-1 text-sm">
                  <li><a href="/academic-coaching-exam-prep" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Academic Coaching &amp; Exam Prep</a></li>
                  <li><a href="/cbt-practice" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">DTW CBT Apps &amp; Exam Classes</a></li>
                  <li><a href="/teacher-development" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Teacher Development &amp; Training</a></li>
                  <li><a href="/ai-for-education" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">AI for Education</a></li>
                  <li><a href="/cbt-digital-classroom" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">CBT &amp; Digital Classroom Setup</a></li>
                  <li><a href="/stem-labs" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">STEM Labs &amp; Clubs</a></li>
                  <li><a href="/curriculum-innovation" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Curriculum Innovation Support</a></li>
                  <li><a href="/learning-hub" class="block rounded-lg px-2.5 py-1.5 font-medium text-forest hover:bg-mist">Learning Resources &amp; CBT Practice</a></li>
                </ul>
              </div>
              <div class="flex flex-col justify-between rounded-xl bg-mist p-5">
                <div>
                  <span class="inline-block rounded-full bg-mint px-2.5 py-0.5 text-xs font-semibold text-forest">Exams &amp; Classrooms</span>
                  <h3 class="font-heading mt-3 text-lg leading-snug">Structured learning for exam results and modern schools.</h3>
                  <p class="mt-2 text-xs leading-relaxed text-ink/70">JAMB, WAEC, GCE, CBT labs, and educator workshops.</p>
                </div>
                <a href="/academic-coaching-exam-prep" class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-forest">Explore Education →</a>
              </div>
            </div>
          </div>
        </div>

        <div class="nav-item relative" data-nav>
          <button type="button" data-nav-btn class="flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">Global Pathways <span class="text-xs opacity-60">▾</span></button>
          <div class="nav-panel absolute left-0 top-full mt-2 w-[620px] rounded-2xl bg-white p-6 shadow-xl hairline border border-ink/10">
            <div class="grid grid-cols-2 gap-6">
              <div>
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-forest">Pathways &amp; Exams</p>
                <ul class="space-y-1 text-sm">
                  <li><a href="/study-abroad" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Study Abroad Funnel</a></li>
                  <li><a href="/admissions-support" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Admissions Support</a></li>
                  <li><a href="/scholarships" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Scholarships</a></li>
                  <li><a href="/international-exams" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">International Exams (IELTS, TOEFL, SAT, GRE)</a></li>
                  <li><a href="/career-pathways" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Career Pathways Advisory</a></li>
                </ul>
                <div class="mt-3 flex flex-wrap gap-1.5 px-2.5">
                  <a href="/study-uk" class="rounded-full bg-blush px-2.5 py-1 text-xs font-medium">UK</a>
                  <a href="/study-canada" class="rounded-full bg-blush px-2.5 py-1 text-xs font-medium">Canada</a>
                  <a href="/study-australia" class="rounded-full bg-blush px-2.5 py-1 text-xs font-medium">Australia</a>
                  <a href="/study-nz" class="rounded-full bg-blush px-2.5 py-1 text-xs font-medium">New Zealand</a>
                  <a href="/study-germany" class="rounded-full bg-blush px-2.5 py-1 text-xs font-medium">Germany</a>
                </div>
              </div>
              <div class="flex flex-col justify-between rounded-xl bg-blush p-5">
                <div>
                  <span class="inline-block rounded-full bg-lemon px-2.5 py-0.5 text-xs font-semibold text-ink">Honest Mobility</span>
                  <h3 class="font-heading mt-3 text-lg leading-snug">Destinations, funding, and timelines compared clearly.</h3>
                  <p class="mt-2 text-xs leading-relaxed text-ink/70">No guaranteed admission or visa promises made.</p>
                </div>
                <a href="/study-abroad" class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-forest">Check Eligibility →</a>
              </div>
            </div>
          </div>
        </div>

        <div class="nav-item relative" data-nav>
          <button type="button" data-nav-btn class="flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">Technology <span class="text-xs opacity-60">▾</span></button>
          <div class="nav-panel absolute left-0 top-full mt-2 w-[620px] rounded-2xl bg-white p-6 shadow-xl hairline border border-ink/10">
            <div class="grid grid-cols-2 gap-6">
              <div>
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-forest">Skills &amp; Digital</p>
                <ul class="space-y-1 text-sm">
                  <li><a href="/technology" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Workforce Training</a></li>
                  <li><a href="/ai-automation" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">AI &amp; Automation</a></li>
                  <li><a href="/cybersecurity" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Cybersecurity</a></li>
                  <li><a href="/coding" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Coding &amp; Software</a></li>
                  <li><a href="/digital-marketing" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Digital Marketing</a></li>
                  <li><a href="/graphic-design" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Graphic Design</a></li>
                  <li><a href="/video-production" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Video Production</a></li>
                  <li><a href="/ecommerce" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">E-Commerce</a></li>
                </ul>
              </div>
              <div class="flex flex-col justify-between rounded-xl bg-forest p-5 text-ivory">
                <div>
                  <span class="inline-block rounded-full bg-mint px-2.5 py-0.5 text-xs font-semibold text-forest">Job-Ready Cohorts</span>
                  <h3 class="font-heading mt-3 text-lg leading-snug text-white">Hands-on tracks built around portfolio proof.</h3>
                  <p class="mt-2 text-xs leading-relaxed text-white/75">Evening and weekend options for students and teams.</p>
                </div>
                <a href="/technology" class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-lemon">Explore Tech Tracks →</a>
              </div>
            </div>
          </div>
        </div>

        <div class="nav-item relative" data-nav>
          <button type="button" data-nav-btn class="flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">Enterprise <span class="text-xs opacity-60">▾</span></button>
          <div class="nav-panel absolute right-0 top-full mt-2 w-[620px] rounded-2xl bg-white p-6 shadow-xl hairline border border-ink/10">
            <div class="grid grid-cols-2 gap-6">
              <div>
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-forest">Organisations</p>
                <ul class="space-y-1 text-sm">
                  <li><a href="/assessment-center" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Assessment Center</a></li>
                  <li><a href="/tech-bootcamps" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Tech Bootcamps</a></li>
                  <li><a href="/digital-transformation" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Digital Transformation</a></li>
                  <li><a href="/innovation-hub" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Innovation Hub</a></li>
                  <li><a href="/sme-solutions" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">SME Digital Solutions</a></li>
                  <li><a href="/creative-studio" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Creative Studio</a></li>
                  <li><a href="/workspace-support" class="block rounded-lg px-2.5 py-1.5 hover:bg-mist">Workspace &amp; Business Support</a></li>
                </ul>
              </div>
              <div class="flex flex-col justify-between rounded-xl bg-mist p-5">
                <div>
                  <span class="inline-block rounded-full bg-coral/20 px-2.5 py-0.5 text-xs font-semibold text-wine">Scale &amp; Systems</span>
                  <h3 class="font-heading mt-3 text-lg leading-snug">Tools, talent, and systems for schools and SMEs.</h3>
                  <p class="mt-2 text-xs leading-relaxed text-ink/70">Practical rollout without bloated retainers.</p>
                </div>
                <a href="/digital-transformation" class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-forest">Explore Enterprise →</a>
              </div>
            </div>
          </div>
        </div>

        <div class="nav-item relative" data-nav>
          <button type="button" data-nav-btn class="flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">We Serve <span class="text-xs opacity-60">▾</span></button>
          <div class="nav-panel absolute right-0 top-full mt-2 w-[360px] rounded-2xl bg-white p-5 shadow-xl hairline border border-ink/10">
            <ul class="space-y-1 text-sm">
              <li><a href="/we-serve/students" class="block rounded-lg px-3 py-2 hover:bg-mist">Students</a></li>
              <li><a href="/we-serve/parents" class="block rounded-lg px-3 py-2 hover:bg-mist">Parents</a></li>
              <li><a href="/we-serve/schools-educators" class="block rounded-lg px-3 py-2 hover:bg-mist">Schools &amp; Educators</a></li>
              <li><a href="/we-serve/business" class="block rounded-lg px-3 py-2 hover:bg-mist">Business &amp; Corporate Organizations</a></li>
              <li><a href="/we-serve/professionals" class="block rounded-lg px-3 py-2 hover:bg-mist">Professionals</a></li>
              <li><a href="/we-serve/institutions" class="block rounded-lg px-3 py-2 hover:bg-mist">Public &amp; Private Institutions</a></li>
            </ul>
          </div>
        </div>

        <a href="/insights" class="rounded-full px-3.5 py-2 text-sm font-medium text-ink/80 hover:bg-mist hover:text-ink">Insights</a>
      </nav>

      <div class="hidden items-center gap-2.5 lg:flex">
        <button type="button" data-open-auth class="rounded-full bg-white px-4 py-2 text-sm font-medium text-ink hairline border border-ink/15 hover:border-ink">Sign In</button>
        <a href="/start-your-journey" class="rounded-full bg-lemon px-5 py-2.5 text-sm font-semibold text-ink hover:bg-mint">Start Your Journey</a>
      </div>

      <button type="button" id="menuBtn" class="grid h-10 w-10 place-items-center rounded-xl bg-white hairline border border-ink/15 lg:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="drawer">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
        </svg>
      </button>
    </div>
  </header>

  <!-- MOBILE DRAWER -->
  <div id="drawerOverlay" class="fixed inset-0 z-50 hidden bg-ink/40 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>
  <aside id="drawer" class="drawer fixed inset-y-0 right-0 z-[60] flex w-full max-w-sm flex-col bg-ivory shadow-2xl lg:hidden" aria-label="Mobile Navigation" aria-hidden="true">
    <div class="flex h-[74px] items-center justify-between border-b hairline border-ink/10 px-5">
      <a href="/" class="flex items-center gap-2.5 text-ink">
        <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest text-lemon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </span>
        <span class="font-heading text-sm font-bold uppercase tracking-[0.12em]">DTW CONSULT</span>
      </a>
      <button type="button" id="drawerClose" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-mist" aria-label="Close menu">✕</button>
    </div>
    <div class="flex-1 overflow-y-auto px-5 py-5">
      <details class="border-b hairline border-ink/10 py-3">
        <summary class="cursor-pointer list-none font-heading text-base font-semibold">Education</summary>
        <ul class="mt-2 space-y-2 pl-2 text-sm text-ink/75">
          <li><a href="/academic-coaching-exam-prep">Academic Coaching &amp; Exam Prep</a></li>
          <li><a href="/cbt-practice">DTW CBT Apps &amp; Exam Classes</a></li>
          <li><a href="/teacher-development">Teacher Development</a></li>
          <li><a href="/ai-for-education">AI for Education</a></li>
          <li><a href="/cbt-digital-classroom">CBT &amp; Digital Classroom Setup</a></li>
          <li><a href="/stem-labs">STEM Labs/Clubs</a></li>
          <li><a href="/curriculum-innovation">Curriculum Innovation</a></li>
          <li><a href="/learning-hub">Learning Resources &amp; CBT Practice</a></li>
        </ul>
      </details>
      <details class="border-b hairline border-ink/10 py-3">
        <summary class="cursor-pointer list-none font-heading text-base font-semibold">Global Pathways</summary>
        <ul class="mt-2 space-y-2 pl-2 text-sm text-ink/75">
          <li><a href="/study-abroad">Study Abroad Funnel</a></li>
          <li><a href="/admissions-support">Admissions Support</a></li>
          <li><a href="/scholarships">Scholarships</a></li>
          <li><a href="/international-exams">International Exams</a></li>
          <li><a href="/career-pathways">Career Pathways Advisory</a></li>
          <li><a href="/study-uk">UK</a> · <a href="/study-canada">Canada</a> · <a href="/study-australia">Australia</a> · <a href="/study-nz">New Zealand</a> · <a href="/study-germany">Germany</a></li>
        </ul>
      </details>
      <details class="border-b hairline border-ink/10 py-3">
        <summary class="cursor-pointer list-none font-heading text-base font-semibold">Technology</summary>
        <ul class="mt-2 space-y-2 pl-2 text-sm text-ink/75">
          <li><a href="/technology">Workforce Training</a></li>
          <li><a href="/ai-automation">AI &amp; Automation</a></li>
          <li><a href="/cybersecurity">Cybersecurity</a></li>
          <li><a href="/coding">Coding &amp; Software</a></li>
          <li><a href="/digital-marketing">Digital Marketing</a></li>
          <li><a href="/graphic-design">Graphic Design</a></li>
          <li><a href="/video-production">Video Production</a></li>
          <li><a href="/ecommerce">E-Commerce</a></li>
        </ul>
      </details>
      <details class="border-b hairline border-ink/10 py-3">
        <summary class="cursor-pointer list-none font-heading text-base font-semibold">Enterprise</summary>
        <ul class="mt-2 space-y-2 pl-2 text-sm text-ink/75">
          <li><a href="/assessment-center">Assessment Center</a></li>
          <li><a href="/tech-bootcamps">Tech Bootcamps</a></li>
          <li><a href="/digital-transformation">Digital Transformation</a></li>
          <li><a href="/innovation-hub">Innovation Hub</a></li>
          <li><a href="/sme-solutions">SME Digital Solutions</a></li>
          <li><a href="/creative-studio">Creative Studio</a></li>
          <li><a href="/workspace-support">Workspace &amp; Business Support</a></li>
        </ul>
      </details>
      <details class="border-b hairline border-ink/10 py-3">
        <summary class="cursor-pointer list-none font-heading text-base font-semibold">We Serve</summary>
        <ul class="mt-2 space-y-2 pl-2 text-sm text-ink/75">
          <li><a href="/we-serve/students">Students</a></li>
          <li><a href="/we-serve/parents">Parents</a></li>
          <li><a href="/we-serve/schools-educators">Schools &amp; Educators</a></li>
          <li><a href="/we-serve/business">Business &amp; Corporate</a></li>
          <li><a href="/we-serve/professionals">Professionals</a></li>
          <li><a href="/we-serve/institutions">Public &amp; Private Institutions</a></li>
        </ul>
      </details>
      <a href="/insights" class="block border-b hairline border-ink/10 py-3 font-heading text-base font-semibold">Insights</a>
      <div class="mt-6 space-y-3" id="drawerSocial"></div>
    </div>
    <div class="space-y-2.5 border-t hairline border-ink/10 p-5">
      <button type="button" data-open-auth class="w-full rounded-full bg-white py-3 text-sm font-medium hairline border border-ink/15">Sign In / Register</button>
      <a href="/start-your-journey" class="block w-full rounded-full bg-lemon py-3 text-center text-sm font-semibold text-ink">Start Your Journey</a>
    </div>
  </aside>

  <!-- HOME VIEW -->
  <div id="homeView">
    <main class="relative z-10">

      <!-- HERO -->
      <section class="relative overflow-hidden bg-forest py-16 text-ivory sm:py-24">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-mint opacity-30 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-medium text-lemon hairline border border-white/15">
              <span class="h-2 w-2 rounded-full bg-lemon"></span>
              Education · Technology · Global Pathways
            </span>
            <h1 class="font-heading mt-5 max-w-2xl text-4xl font-semibold leading-[1.08] text-white sm:text-5xl lg:text-[3.4rem]">
              Your Potential. Your Pathway. Your Future.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
              DTW Consult bridges education, technology, and global pathways—helping students, educators, professionals, and businesses unlock real-world opportunities.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
              <a href="/start-your-journey" class="rounded-full bg-lemon px-6 py-3.5 text-sm font-semibold text-ink transition hover:bg-mint">Start Your Journey</a>
              <a href="/#pathways" class="rounded-full px-6 py-3.5 text-sm font-semibold text-white hairline border border-white/25 transition hover:bg-white/10">Explore Pathways</a>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div id="heroVisual" class="relative overflow-hidden rounded-[28px] bg-white/10 p-4 backdrop-blur-md hairline border border-white/15 shadow-[0_24px_60px_rgba(0,0,0,0.28)] transition-transform duration-300">
              <div class="viz viz-mint relative h-[320px] rounded-2xl p-6 text-white sm:h-[360px]">
                <img id="heroPhoto" src="" alt="Students and young professionals studying together with laptops and tablets in a bright learning hub" class="absolute inset-0 h-full w-full object-cover opacity-55" />
                <div class="relative z-10 flex h-full flex-col justify-between">
                  <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-black/50 px-3 py-1 text-xs text-lemon backdrop-blur-xs">CBT &amp; Exam Prep</span>
                    <span class="rounded-full bg-black/50 px-3 py-1 text-xs text-white backdrop-blur-xs">Tech &amp; AI</span>
                    <span class="rounded-full bg-black/50 px-3 py-1 text-xs text-white backdrop-blur-xs">Study Abroad</span>
                  </div>
                  <svg viewBox="0 0 360 150" class="w-full" aria-hidden="true">
                    <path d="M18 118 C95 118, 120 42, 185 48 C250 54, 265 18, 342 22" fill="none" stroke="#E3F29B" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="18" cy="118" r="7" fill="#A9EB83"/>
                    <circle cx="185" cy="48" r="7" fill="#E3F29B"/>
                    <circle cx="342" cy="22" r="8" fill="#EC7A49"/>
                  </svg>
                  <div class="grid grid-cols-3 gap-2 rounded-xl bg-black/55 p-3 text-center backdrop-blur-xs hairline border border-white/15">
                    <div><p class="font-heading text-lg font-bold text-lemon">4</p><p class="text-[11px] text-white/80">Pillars</p></div>
                    <div><p class="font-heading text-lg font-bold text-white">5</p><p class="text-[11px] text-white/80">Destinations</p></div>
                    <div><p class="font-heading text-lg font-bold text-mint">CBT</p><p class="text-[11px] text-white/80">Practice Hub</p></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- AUTHORITY STRIP -->
      <section class="relative z-20 mx-auto -mt-8 max-w-7xl px-4 sm:px-6" aria-label="Credibility highlights">
        <div class="grid gap-3 rounded-3xl bg-white p-5 shadow-lg hairline border border-ink/10 sm:grid-cols-2 lg:grid-cols-4">
          <div class="flex items-center gap-3.5 rounded-2xl p-2"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-mist font-heading text-sm font-bold text-forest">01</span><p class="text-sm font-medium text-ink">Years of Educational &amp; Digital Impact</p></div>
          <div class="flex items-center gap-3.5 rounded-2xl p-2"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-mist font-heading text-sm font-bold text-forest">02</span><p class="text-sm font-medium text-ink">Thousands of Learners Guided</p></div>
          <div class="flex items-center gap-3.5 rounded-2xl p-2"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-mist font-heading text-sm font-bold text-forest">03</span><p class="text-sm font-medium text-ink">Global Study &amp; Career Pathways</p></div>
          <div class="flex items-center gap-3.5 rounded-2xl p-2"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-mist font-heading text-sm font-bold text-forest">04</span><p class="text-sm font-medium text-ink">Trusted Across Schools &amp; Organizations</p></div>
        </div>
      </section>

      <!-- 4 CORE PILLARS -->
      <section id="pathways" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal mx-auto mb-10 max-w-2xl text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.12em] text-forest">What we do</p>
            <h2 class="font-heading text-3xl leading-tight sm:text-[2.15rem]">Four Pathways. One Ecosystem.</h2>
            <p class="mt-3 text-ink/70">Whether you're preparing for exams, exploring global opportunities, learning tech skills, or transforming an organization—DTW provides the structure to move forward.</p>
          </div>

          <div class="grid gap-4 md:grid-cols-2">
            <a href="/academic-coaching-exam-prep" class="reveal group overflow-hidden rounded-[24px] bg-white hairline border border-ink/10 transition hover:-translate-y-1 hover:shadow-xl">
              <div class="viz viz-mint relative flex h-44 flex-col justify-between p-5 text-white">
                <img data-card-img="education" src="" alt="Students and young professionals studying together with laptops and tablets" class="absolute inset-0 h-full w-full object-cover opacity-50 transition-transform duration-500 group-hover:scale-105" />
                <span class="relative z-10 w-fit rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-lemon backdrop-blur-xs">Pillar 01</span>
                <p class="relative z-10 font-heading text-xs uppercase tracking-widest text-white/90">JAMB · WAEC · GCE · CBT · AI</p>
              </div>
              <div class="p-6"><h3 class="font-heading text-xl leading-tight">Education</h3><p class="mt-2 text-sm leading-relaxed text-ink/70">Exam prep, teacher development, digital classrooms, STEM labs, and AI for learning.</p><span class="mt-4 inline-flex text-sm font-semibold text-forest">Explore Education →</span></div>
            </a>

            <a href="/study-abroad" class="reveal group overflow-hidden rounded-[24px] bg-white hairline border border-ink/10 transition hover:-translate-y-1 hover:shadow-xl">
              <div class="viz viz-blush relative flex h-44 flex-col justify-between p-5 text-white">
                <img data-card-img="global" src="" alt="Students collaborating with books and global study maps" class="absolute inset-0 h-full w-full object-cover opacity-50 transition-transform duration-500 group-hover:scale-105" />
                <span class="relative z-10 w-fit rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-lemon backdrop-blur-xs">Pillar 02</span>
                <p class="relative z-10 font-heading text-xs uppercase tracking-widest text-white/90">UK · Canada · Australia · NZ · Germany</p>
              </div>
              <div class="p-6"><h3 class="font-heading text-xl leading-tight">Global Pathways</h3><p class="mt-2 text-sm leading-relaxed text-ink/70">Study abroad guidance, admissions support, scholarships, and international exams.</p><span class="mt-4 inline-flex text-sm font-semibold text-forest">Explore Global Pathways →</span></div>
            </a>

            <a href="/technology" class="reveal group overflow-hidden rounded-[24px] bg-white hairline border border-ink/10 transition hover:-translate-y-1 hover:shadow-xl">
              <div class="viz viz-cocoa relative flex h-44 flex-col justify-between p-5 text-white">
                <img data-card-img="tech" src="" alt="Developers and creators working on monitors and digital workflows" class="absolute inset-0 h-full w-full object-cover opacity-50 transition-transform duration-500 group-hover:scale-105" />
                <span class="relative z-10 w-fit rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-lemon backdrop-blur-xs">Pillar 03</span>
                <p class="relative z-10 font-heading text-xs uppercase tracking-widest text-white/90">AI · Cybersecurity · Code · Media</p>
              </div>
              <div class="p-6"><h3 class="font-heading text-xl leading-tight">Technology</h3><p class="mt-2 text-sm leading-relaxed text-ink/70">Practical training in AI, cybersecurity, coding, digital marketing, design, and video.</p><span class="mt-4 inline-flex text-sm font-semibold text-forest">Explore Technology →</span></div>
            </a>

            <a href="/digital-transformation" class="reveal group overflow-hidden rounded-[24px] bg-white hairline border border-ink/10 transition hover:-translate-y-1 hover:shadow-xl">
              <div class="viz viz-mint relative flex h-44 flex-col justify-between p-5 text-white">
                <img data-card-img="enterprise" src="" alt="Business team reviewing digital strategy and analytics dashboards" class="absolute inset-0 h-full w-full object-cover opacity-50 transition-transform duration-500 group-hover:scale-105" />
                <span class="relative z-10 w-fit rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-lemon backdrop-blur-xs">Pillar 04</span>
                <p class="relative z-10 font-heading text-xs uppercase tracking-widest text-white/90">Assessments · Bootcamps · SMEs</p>
              </div>
              <div class="p-6"><h3 class="font-heading text-xl leading-tight">Enterprise</h3><p class="mt-2 text-sm leading-relaxed text-ink/70">Assessments, tech bootcamps, digital transformation, innovation labs, and business support.</p><span class="mt-4 inline-flex text-sm font-semibold text-forest">Explore Enterprise →</span></div>
            </a>
          </div>
        </div>
      </section>

      <!-- BENTO CAPABILITY GRID -->
      <section class="pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="grid gap-4 md:grid-cols-12">
            <a href="/cbt-practice" class="reveal group rounded-[24px] bg-mist p-7 hairline border border-ink/10 md:col-span-6">
              <span class="inline-block rounded-full bg-mint px-3 py-1 text-xs font-semibold text-forest">Exam Readiness</span>
              <h3 class="font-heading mt-4 max-w-md text-2xl leading-tight">DTW CBT Apps &amp; Exam Prep</h3>
              <p class="mt-2 max-w-md text-sm text-ink/70">JAMB, WAEC, and GCE mastery through timed CBT practice, analytics, and coached revision.</p>
              <div class="mt-6 rounded-2xl bg-white p-4 hairline border border-ink/10">
                <div class="flex items-center justify-between text-xs text-ink/60"><span>Timed CBT Simulation</span><span class="font-semibold text-forest">Live scoring</span></div>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-mist"><div class="h-full w-4/5 rounded-full bg-forest"></div></div>
              </div>
            </a>

            <a href="/study-abroad" class="reveal rounded-[24px] bg-blush p-7 hairline border border-ink/10 md:col-span-6">
              <span class="inline-block rounded-full bg-white px-3 py-1 text-xs font-semibold text-ink">Global Destinations</span>
              <h3 class="font-heading mt-4 max-w-md text-2xl leading-tight">Study Abroad &amp; Mobility</h3>
              <p class="mt-2 max-w-md text-sm text-ink/70">Compare UK, Canada, Australia, New Zealand, and Germany with transparent timelines and costs.</p>
              <div class="mt-6 flex flex-wrap gap-2">
                <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium">UK</span>
                <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium">Canada</span>
                <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium">Australia</span>
                <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium">New Zealand</span>
                <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium">Germany</span>
              </div>
            </a>

            <a href="/for-schools" class="reveal rounded-[24px] bg-white p-7 hairline border border-ink/10 md:col-span-4">
              <span class="inline-block rounded-full bg-mist px-3 py-1 text-xs font-semibold text-forest">Institutions</span>
              <h3 class="font-heading mt-4 text-xl leading-tight">For Schools &amp; Educators</h3>
              <p class="mt-2 text-sm text-ink/70">Teacher upskilling, CBT labs, STEM clubs, and curriculum innovation.</p>
            </a>

            <a href="/digital-transformation" class="reveal rounded-[24px] bg-forest p-7 text-ivory md:col-span-8">
              <span class="inline-block rounded-full bg-mint px-3 py-1 text-xs font-semibold text-forest">Enterprise &amp; Workforce</span>
              <h3 class="font-heading mt-4 max-w-lg text-2xl leading-tight text-white">Workforce &amp; Enterprise Digital</h3>
              <p class="mt-2 max-w-lg text-sm text-white/75">Assessments, tech bootcamps, SME digital transformation, and creative production.</p>
              <div class="mt-6 rounded-2xl bg-white/10 p-4 hairline border border-white/15">
                <svg viewBox="0 0 520 74" class="h-14 w-full" aria-hidden="true">
                  <path d="M8 58 C80 54 120 30 180 28 C250 26 280 44 340 22 C400 4 450 18 512 8" fill="none" stroke="#E3F29B" stroke-width="4" stroke-linecap="round"/>
                  <path d="M8 58 C80 54 120 30 180 28 C250 26 280 44 340 22 C400 4 450 18 512 8 V70 H8 Z" fill="#A9EB83" opacity=".35"/>
                </svg>
              </div>
            </a>
          </div>
        </div>
      </section>

      <!-- PERSONAS ("WHERE ARE YOU NOW?") -->
      <section id="personas" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal mx-auto mb-8 max-w-2xl text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.12em] text-forest">Start here</p>
            <h2 class="font-heading text-3xl leading-tight sm:text-[2.15rem]">Where Are You Now?</h2>
            <p class="mt-3 text-ink/70">Tell us who you are, and we'll show you the path that fits.</p>
          </div>
          <div class="flex flex-wrap justify-center gap-2" id="personaTabs">
            <button type="button" class="persona-tab is-active rounded-full px-4 py-2 text-sm font-semibold hairline border border-forest bg-white" data-persona="student">I'm a Student</button>
            <button type="button" class="persona-tab rounded-full px-4 py-2 text-sm font-medium hairline border border-ink/15 bg-white/70 text-ink/70" data-persona="parent">I'm a Parent</button>
            <button type="button" class="persona-tab rounded-full px-4 py-2 text-sm font-medium hairline border border-ink/15 bg-white/70 text-ink/70" data-persona="teacher">I'm a Teacher</button>
            <button type="button" class="persona-tab rounded-full px-4 py-2 text-sm font-medium hairline border border-ink/15 bg-white/70 text-ink/70" data-persona="school">I'm a School</button>
            <button type="button" class="persona-tab rounded-full px-4 py-2 text-sm font-medium hairline border border-ink/15 bg-white/70 text-ink/70" data-persona="professional">I'm a Professional</button>
            <button type="button" class="persona-tab rounded-full px-4 py-2 text-sm font-medium hairline border border-ink/15 bg-white/70 text-ink/70" data-persona="business">I'm a Business Owner</button>
          </div>
          <div class="mt-8 grid overflow-hidden rounded-[28px] bg-white hairline border border-ink/10 md:grid-cols-2">
            <div id="personaViz" class="viz viz-blush relative min-h-[16rem] md:min-h-[22rem]" role="img" aria-label="Learner pathway visual">
              <img id="personaPhoto" src="" alt="Learner pathway" class="absolute inset-0 h-full w-full object-cover" />
              <div class="absolute inset-0 bg-gradient-to-t from-ink/45 via-transparent to-transparent"></div>
            </div>
            <div class="flex flex-col justify-center p-7 sm:p-9">
              <h3 class="font-heading max-w-xl text-2xl leading-tight" id="personaTitle">Student pathway</h3>
              <p class="mt-3 max-w-xl text-ink/70" id="personaBody">Assess strengths, practise CBT under exam conditions, and build a learning plan that moves grades and confidence together.</p>

              <div id="personaCountries" class="mt-5 space-y-2">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-ink/50">Select Country Pathway:</span>
                <div class="flex flex-wrap gap-2">
                  <a href="/study-uk" class="inline-flex items-center gap-1.5 rounded-full bg-ivory px-3.5 py-1.5 text-xs font-semibold hairline border border-ink/15 hover:border-ink"><span>🇬🇧</span> UK</a>
                  <a href="/admissions-support" class="inline-flex items-center gap-1.5 rounded-full bg-ivory px-3.5 py-1.5 text-xs font-semibold hairline border border-ink/15 hover:border-ink"><span>🇺🇸</span> USA</a>
                  <a href="/study-canada" class="inline-flex items-center gap-1.5 rounded-full bg-ivory px-3.5 py-1.5 text-xs font-semibold hairline border border-ink/15 hover:border-ink"><span>🇨🇦</span> Canada</a>
                  <a href="/academic-coaching-exam-prep" class="inline-flex items-center gap-1.5 rounded-full bg-ivory px-3.5 py-1.5 text-xs font-semibold hairline border border-ink/15 hover:border-ink"><span>🇳🇬</span> Nigeria</a>
                  <a href="/study-australia" class="inline-flex items-center gap-1.5 rounded-full bg-ivory px-3.5 py-1.5 text-xs font-semibold hairline border border-ink/15 hover:border-ink"><span>🇦🇺</span> Australia</a>
                </div>
              </div>

              <div class="mt-6">
                <a id="personaCta" href="/we-serve/students" class="inline-flex rounded-full bg-lemon px-5 py-3 text-sm font-semibold text-ink">Start as a student</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- TRANSFORMATION MODEL -->
      <section id="model" class="relative overflow-hidden bg-forest py-16 text-ivory sm:py-20">
        <div class="pointer-events-none absolute -left-16 top-8 h-72 w-72 rounded-full bg-mint opacity-30 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal mx-auto mb-12 max-w-2xl text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.12em] text-lemon">Method</p>
            <h2 class="font-heading text-3xl leading-tight text-white sm:text-[2.15rem]">The DTW Transformation Model</h2>
          </div>
          <div class="relative grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="pointer-events-none absolute left-[8%] right-[8%] top-7 hidden h-px bg-white/20 lg:block"></div>
            <article class="reveal">
              <div class="relative z-10 mb-4 grid h-14 w-14 place-items-center rounded-full font-heading text-lemon hairline border border-white/20">01</div>
              <h3 class="font-heading text-lg text-white">Root</h3>
              <p class="mt-2 text-sm text-white/70">Build the foundation. Strong academic and personal groundwork.</p>
            </article>
            <article class="reveal">
              <div class="relative z-10 mb-4 grid h-14 w-14 place-items-center rounded-full font-heading text-lemon hairline border border-white/20">02</div>
              <h3 class="font-heading text-lg text-white">Skill</h3>
              <p class="mt-2 text-sm text-white/70">Develop relevant capabilities. Practical, future-ready skills.</p>
            </article>
            <article class="reveal">
              <div class="relative z-10 mb-4 grid h-14 w-14 place-items-center rounded-full font-heading text-lemon hairline border border-white/20">03</div>
              <h3 class="font-heading text-lg text-white">Global Reach</h3>
              <p class="mt-2 text-sm text-white/70">Connect to opportunities. Access to global education and careers.</p>
            </article>
            <article class="reveal">
              <div class="relative z-10 mb-4 grid h-14 w-14 place-items-center rounded-full font-heading text-lemon hairline border border-white/20">04</div>
              <h3 class="font-heading text-lg text-white">Leadership &amp; Innovation</h3>
              <p class="mt-2 text-sm text-white/70">Create impact. Lead, build, and innovate in your field.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- WHY DTW -->
      <section id="why" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal mx-auto mb-10 max-w-2xl text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.12em] text-forest">Advantage</p>
            <h2 class="font-heading text-3xl leading-tight sm:text-[2.15rem]">Why DTW</h2>
            <p class="mt-3 text-ink/70">We're not just a training center. We're a pathway partner.</p>
          </div>
          <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Professional guidance</h3><p class="mt-2 text-sm text-ink/70">Advisors who understand Nigerian and global systems and tell you the truth about both.</p></article>
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Outcome-focused learning</h3><p class="mt-2 text-sm text-ink/70">Every programme is built around a next step: a score, a skill, an application, a launch.</p></article>
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Tech-enabled delivery</h3><p class="mt-2 text-sm text-ink/70">CBT labs, digital classrooms, and tools that scale support without losing the human layer.</p></article>
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Transparent processes</h3><p class="mt-2 text-sm text-ink/70">No false promises. Clear fees, realistic timelines, and honest odds on admissions and visas.</p></article>
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Experienced educators</h3><p class="mt-2 text-sm text-ink/70">Practitioners who have taught, coached, and placed learners across exams, tech, and mobility.</p></article>
            <article class="reveal rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">Student-centered support</h3><p class="mt-2 text-sm text-ink/70">Parents, teachers, and learners stay aligned so no one walks the pathway alone.</p></article>
          </div>
        </div>
      </section>

      <!-- INSIGHTS -->
      <section id="insights" class="pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal mx-auto mb-10 max-w-2xl text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.12em] text-forest">Content hub</p>
            <h2 class="font-heading text-3xl leading-tight sm:text-[2.15rem]">DTW Insights</h2>
            <p class="mt-3 text-ink/70">Ideas, guidance, and honest advice on education, careers, and technology.</p>
          </div>
          <div class="grid gap-4 md:grid-cols-3">
            <article class="reveal overflow-hidden rounded-[24px] bg-white hairline border border-ink/10">
              <div class="viz viz-blush relative h-44">
                <img data-card-img="insight-global" src="" alt="Students collaborating with books and global study maps" class="absolute inset-0 h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-ink/65 via-transparent to-transparent"></div>
                <div class="relative z-10 flex h-full items-end p-3">
                  <div class="flex gap-1.5">
                    <span class="rounded-md bg-white px-1.5 py-1" title="United Kingdom"><svg class="h-4 w-6" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/><path stroke="#fff" stroke-width="6" d="M30 0v30M0 15h60"/><path stroke="#C8102E" stroke-width="3" d="M30 0v30M0 15h60"/></svg></span>
                    <span class="rounded-md bg-white px-1.5 py-1" title="Canada"><svg class="h-4 w-6" viewBox="0 0 60 30"><rect width="15" height="30" fill="#FF0000"/><rect x="45" width="15" height="30" fill="#FF0000"/><rect x="15" width="30" height="30" fill="#fff"/></svg></span>
                    <span class="rounded-md bg-white px-1.5 py-1" title="Australia"><svg class="h-4 w-6" viewBox="0 0 60 30"><rect width="60" height="30" fill="#012169"/></svg></span>
                    <span class="rounded-md bg-white px-1.5 py-1" title="New Zealand"><svg class="h-4 w-6" viewBox="0 0 60 30"><rect width="60" height="30" fill="#00247D"/></svg></span>
                    <span class="rounded-md bg-white px-1.5 py-1" title="Germany"><svg class="h-4 w-6" viewBox="0 0 60 30"><rect width="60" height="10" fill="#000"/><rect y="10" width="60" height="10" fill="#D00"/><rect y="20" width="60" height="10" fill="#FFCE00"/></svg></span>
                  </div>
                </div>
              </div>
              <div class="p-6"><p class="text-xs font-semibold uppercase tracking-wider text-forest">Global pathways</p><h3 class="font-heading mt-2 text-lg leading-snug">UK vs Canada: What Nigerian Students Should Actually Compare</h3><p class="mt-2 text-sm text-ink/70">Cost, work rights, and fit beyond the brochure talking points.</p></div>
            </article>
            <article class="reveal overflow-hidden rounded-[24px] bg-white hairline border border-ink/10">
              <div class="viz viz-mint relative h-44" role="img" aria-label="AI classroom technology visual">
                <img data-card-img="insight-ai" src="" alt="Developers and creators working on monitors and digital workflows" class="absolute inset-0 h-full w-full object-cover" />
              </div>
              <div class="p-6"><p class="text-xs font-semibold uppercase tracking-wider text-forest">Technology</p><h3 class="font-heading mt-2 text-lg leading-snug">How AI Is Changing Nigerian Classrooms</h3><p class="mt-2 text-sm text-ink/70">Practical uses for teachers without replacing the relationship that learning needs.</p></div>
            </article>
            <article class="reveal overflow-hidden rounded-[24px] bg-white hairline border border-ink/10">
              <div class="viz viz-cocoa relative h-44" role="img" aria-label="Digital testing lab visual">
                <img data-card-img="insight-cbt" src="" alt="Students and young professionals studying together with laptops and tablets" class="absolute inset-0 h-full w-full object-cover" />
              </div>
              <div class="p-6"><p class="text-xs font-semibold uppercase tracking-wider text-forest">Education</p><h3 class="font-heading mt-2 text-lg leading-snug">CBT Exam Prep: Common Mistakes and How to Avoid Them</h3><p class="mt-2 text-sm text-ink/70">Pacing, practice conditions, and the traps that drop otherwise ready candidates.</p></div>
            </article>
          </div>
        </div>
      </section>

      <!-- MOBILE APP SHOWCASE (TALLER PHONE FRAME) -->
      <section id="dtw-app" class="pb-14 sm:pb-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal relative overflow-hidden rounded-[28px] bg-ink text-ivory hairline border border-ink/15 shadow-[0_24px_60px_rgba(23,26,28,.14)]">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-mint/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-lemon/20 blur-3xl"></div>
            <div class="relative z-10 grid items-center gap-8 px-6 py-10 sm:px-10 lg:grid-cols-12 lg:py-12">
              <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] text-lemon hairline border border-white/15">
                  <span class="h-2 w-2 rounded-full bg-lemon"></span>
                  DTW Mobile App · Android &amp; iOS
                </span>
                <h2 class="font-heading mt-4 max-w-2xl text-3xl leading-tight text-white sm:text-[2.15rem]">
                  Learn, Practise CBT &amp; Track Your Pathway Anywhere
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                  Download the DTW Consult app for exam-condition CBT drills, study streaks, coaching reminders, tech cohort updates, and global pathway checklists—right on your phone.
                </p>

                <div class="mt-6 flex flex-wrap gap-3.5">
                  <a href="<?php echo esc_url(DTW_PLAY_STORE_URL); ?>" target="_blank" rel="noopener noreferrer" aria-label="Download DTW App on Google Play" class="store-badge bg-lemon text-ink hover:bg-mint">
                    <svg class="h-7 w-7 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path d="M3.61 1.814L13.793 12 3.61 22.186a1.96 1.96 0 0 1-.49-1.31V3.124c0-.496.185-.966.49-1.31zm10.89 10.893l2.688 2.688-10.99 6.327 8.302-9.015zm3.574-2.062l2.92 1.68c.84.484.84 1.276 0 1.76l-2.92 1.68-2.98-2.98 2.98-2.22zM6.198 2.17l10.99 6.327-2.688 2.688L6.198 2.17z"/>
                    </svg>
                    <span class="text-left leading-tight">
                      <span class="block text-[10px] font-semibold uppercase tracking-wider text-ink/75">Get it on</span>
                      <span class="font-heading text-sm font-bold text-ink sm:text-base">Google Play</span>
                    </span>
                  </a>

                  <a href="<?php echo esc_url(DTW_APP_STORE_URL); ?>" target="_blank" rel="noopener noreferrer" aria-label="Download DTW App on the Apple App Store" class="store-badge bg-white/10 text-white hover:bg-white hover:text-ink">
                    <svg class="h-7 w-7 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.33c.64-.78 1.08-1.86.96-2.94-.93.04-2.06.62-2.72 1.4-.58.68-1.1 1.79-.96 2.84 1.04.08 2.08-.52 2.72-1.3z"/>
                    </svg>
                    <span class="text-left leading-tight">
                      <span class="block text-[10px] font-semibold uppercase tracking-wider opacity-80">Download on the</span>
                      <span class="font-heading text-sm font-bold sm:text-base">App Store</span>
                    </span>
                  </a>
                </div>
              </div>

              <div class="flex justify-center lg:col-span-5">
                <div class="relative w-[284px] rounded-[2.7rem] bg-gradient-to-b from-white/25 to-white/10 p-2.5 shadow-[0_24px_50px_rgba(0,0,0,0.5)] backdrop-blur-md hairline border border-white/25">
                  <div class="flex min-h-[540px] flex-col justify-between overflow-hidden rounded-[2.15rem] bg-ivory text-ink">
                    <div>
                      <div class="flex items-center justify-between bg-forest px-5 pt-3.5 pb-2.5 text-[10px] font-semibold text-white">
                        <span>9:41</span>
                        <span class="h-3.5 w-16 rounded-full bg-ink"></span>
                        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-lemon"></span>5G</span>
                      </div>

                      <div class="flex items-center justify-between border-b hairline border-ink/10 bg-white px-4 py-2.5">
                        <span class="font-heading text-[11px] font-bold tracking-[0.1em] text-ink">DTW CONSULT</span>
                        <span class="rounded-full bg-lemon px-2.5 py-0.5 text-[10px] font-semibold text-ink">App Live</span>
                      </div>

                      <div class="space-y-3 p-3.5">
                        <div class="rounded-2xl bg-forest p-3.5 text-white">
                          <p class="text-[10px] font-semibold uppercase tracking-wider text-lemon">Your Pathway</p>
                          <p class="font-heading mt-1 text-sm leading-snug text-white">CBT Drills &amp; Study Abroad Tracker</p>
                          <div class="mt-3 flex items-center justify-between text-[10px] text-white/80">
                            <span>Mock CBT Readiness</span>
                            <span class="font-bold text-lemon">86%</span>
                          </div>
                          <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/15">
                            <div class="h-full w-[86%] rounded-full bg-lemon"></div>
                          </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                          <div class="rounded-xl bg-white p-2.5 hairline border border-ink/10">
                            <span class="text-[10px] font-bold uppercase text-forest">JAMB / WAEC</span>
                            <p class="mt-0.5 text-[11px] font-semibold text-ink">Timed CBT</p>
                            <p class="text-[10px] text-ink/60">120+ Mock Sets</p>
                          </div>
                          <div class="rounded-xl bg-white p-2.5 hairline border border-ink/10">
                            <span class="text-[10px] font-bold uppercase text-wine">Global</span>
                            <p class="mt-0.5 text-[11px] font-semibold text-ink">Study Abroad</p>
                            <p class="text-[10px] text-ink/60">UK · CA · AU · DE</p>
                          </div>
                        </div>

                        <div class="rounded-xl bg-white p-2.5 hairline border border-ink/10">
                          <div class="flex items-center justify-between text-[10px]">
                            <span class="font-semibold text-ink">Weekly Study Streak</span>
                            <span class="font-bold text-forest">7 Days Active</span>
                          </div>
                          <p class="mt-1 text-[10px] text-ink/65">Next advisor check-in: Thursday, 4:00 PM WAT</p>
                        </div>

                        <div class="rounded-xl bg-mist p-2.5 hairline border border-ink/10">
                          <div class="flex items-center justify-between">
                            <div>
                              <p class="text-[10px] font-semibold text-forest">Tech &amp; AI Cohorts</p>
                              <p class="text-[11px] font-medium text-ink">Next intake open</p>
                            </div>
                            <a href="/start-your-journey" class="rounded-full bg-ink px-2.5 py-1 text-[10px] font-semibold text-lemon">Open</a>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="flex justify-center bg-ivory pb-3 pt-1">
                      <span class="h-1 w-24 rounded-full bg-ink/25"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FINAL CTA -->
      <section class="pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal relative overflow-hidden rounded-[28px] bg-forest px-8 py-12 text-white hairline border border-mint/40 sm:px-12">
            <h2 class="font-heading max-w-2xl text-3xl leading-tight text-white sm:text-[2.15rem]">Not sure where to start? We'll help you figure it out.</h2>
            <p class="mt-3 max-w-xl text-white/75">Tell us where you are today. We'll match you with the right pathway and a clear first step.</p>
            <a href="/start-your-journey" class="mt-8 inline-flex rounded-full bg-lemon px-6 py-3 text-sm font-semibold text-ink">Start Your Journey</a>
          </div>
        </div>
      </section>

    </main>
  </div>

  <!-- DYNAMIC SPA PAGE CONTAINER -->
  <div id="pageView" class="view-hidden relative z-10"></div>

  <!-- FOOTER -->
  <footer class="relative z-10 border-t hairline border-ink/10 bg-white/70">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-5">
      <div class="lg:col-span-2">
        <a href="/" class="inline-flex items-center gap-3 text-ink">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-forest text-lemon shadow-sm">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </span>
          <span class="font-heading text-base font-bold uppercase tracking-[0.12em] text-ink">DTW CONSULT</span>
        </a>
        <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink/70">
          DTW Consult leverages educators, technology, and global pathways to deliver accessible learning, exam prep, and career opportunities for students and institutions.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="<?php echo esc_url(DTW_PLAY_STORE_URL); ?>" target="_blank" rel="noopener noreferrer" class="footer-pill">
            <svg class="h-5 w-5 shrink-0 text-lemon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M3.61 1.814L13.793 12 3.61 22.186a1.96 1.96 0 0 1-.49-1.31V3.124c0-.496.185-.966.49-1.31zm10.89 10.893l2.688 2.688-10.99 6.327 8.302-9.015zm3.574-2.062l2.92 1.68c.84.484.84 1.276 0 1.76l-2.92 1.68-2.98-2.98 2.98-2.22zM6.198 2.17l10.99 6.327-2.688 2.688L6.198 2.17z"/>
            </svg>
            <span class="text-left leading-tight">
              <span class="block text-[9px] uppercase tracking-wider opacity-75">Download on</span>
              <span class="block text-xs font-semibold">Google Play</span>
            </span>
          </a>

          <a href="/learning-hub" class="footer-pill">
            <svg class="h-5 w-5 shrink-0 text-mint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <circle cx="12" cy="12" r="9"/>
              <circle cx="12" cy="12" r="3.5"/>
              <path d="M12 8.5h8.2M8.97 13.75L4.87 6.65M15.03 13.75l-4.1 7.1"/>
            </svg>
            <span class="text-left leading-tight">
              <span class="block text-[9px] uppercase tracking-wider opacity-75">Signup on</span>
              <span class="block text-xs font-semibold">Chrome</span>
            </span>
          </a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2.5" id="footerSocial"></div>
      </div>

      <div>
        <h4 class="font-heading text-sm">Education</h4>
        <ul class="mt-3 space-y-2 text-sm text-ink/70">
          <li><a href="/academic-coaching-exam-prep">Academic Coaching &amp; Exam Preparatory</a></li>
          <li><a href="/teacher-development">Teacher Development and Training</a></li>
          <li><a href="/ai-for-education">AI for Education</a></li>
          <li><a href="/cbt-digital-classroom">CBT &amp; Digital Classroom Setup</a></li>
          <li><a href="/stem-labs">STEM Labs/Clubs</a></li>
          <li><a href="/curriculum-innovation">Curriculum Innovation Support</a></li>
          <li><a href="/learning-hub">Learning Resources &amp; CBT Practice</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-heading text-sm">Global Pathways</h4>
        <ul class="mt-3 space-y-2 text-sm text-ink/70">
          <li><a href="/study-abroad">Study Abroad Funnel</a></li>
          <li><a href="/admissions-support">Admissions Support</a></li>
          <li><a href="/scholarships">Scholarships</a></li>
          <li><a href="/international-exams">International Exams</a></li>
          <li><a href="/career-pathways">Career Pathways Advisory</a></li>
        </ul>
        <h4 class="font-heading mt-6 text-sm">Technology</h4>
        <ul class="mt-3 space-y-2 text-sm text-ink/70">
          <li><a href="/technology">Workforce Training</a></li>
          <li><a href="/ai-automation">AI &amp; Automation</a></li>
          <li><a href="/cybersecurity">Cybersecurity</a></li>
          <li><a href="/coding">Coding &amp; Software</a></li>
          <li><a href="/digital-marketing">Digital Marketing</a></li>
          <li><a href="/graphic-design">Graphic Design</a></li>
          <li><a href="/video-production">Video Production</a></li>
          <li><a href="/ecommerce">E-Commerce</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-heading text-sm">Enterprise</h4>
        <ul class="mt-3 space-y-2 text-sm text-ink/70">
          <li><a href="/assessment-center">Assessment Center</a></li>
          <li><a href="/tech-bootcamps">Tech Bootcamps</a></li>
          <li><a href="/digital-transformation">Digital Transformation</a></li>
          <li><a href="/innovation-hub">Innovation Hub</a></li>
          <li><a href="/sme-solutions">SME Digital Solutions</a></li>
          <li><a href="/creative-studio">Creative Studio</a></li>
          <li><a href="/workspace-support">Workspace and Business Support</a></li>
        </ul>
      </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 pb-10 sm:px-6">
      <p class="rounded-2xl bg-blush px-4 py-3 text-xs leading-relaxed text-ink/70 hairline border border-ink/10"><strong class="text-ink">Trust disclaimer:</strong> No guaranteed admission or visa promises made. Honest guidance and transparent processes.</p>
      <p class="mt-4 text-xs text-ink/40">© <span id="year"></span> DTW Consult. All rights reserved.</p>
    </div>
  </footer>

  <!-- AUTH MODAL -->
  <div id="authModal" class="modal-overlay fixed inset-0 z-[70] grid place-items-center bg-forest/60 p-4 backdrop-blur-md" role="dialog" aria-modal="true">
    <div class="w-full max-w-md rounded-3xl bg-ivory p-6 shadow-2xl hairline border border-white">
      <div class="mb-5 flex items-center justify-between">
        <h2 class="font-heading text-xl leading-tight" id="authTitle">Welcome back</h2>
        <button type="button" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-white" data-close-auth aria-label="Close">✕</button>
      </div>
      <button type="button" id="googleSso" class="flex w-full items-center justify-center gap-3 rounded-full bg-white py-3 text-sm font-semibold hairline border border-ink/15">
        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.3-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.3C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.7-6.6 7.2l.1.1 6.3 5.3C36.9 41.4 44 36 44 24c0-1.2-.1-2.3-.4-3.5z"/></svg>
        Continue with Google
      </button>
      <div class="my-5 flex items-center gap-3 text-xs text-ink/40"><span class="h-px flex-1 bg-ink/10"></span>or email<span class="h-px flex-1 bg-ink/10"></span></div>
      <div class="mb-4 grid grid-cols-2 rounded-full bg-white p-1 hairline border border-ink/10">
        <button type="button" id="tabSignin" class="rounded-full bg-forest py-2 text-sm font-semibold text-ivory">Sign In</button>
        <button type="button" id="tabRegister" class="rounded-full py-2 text-sm font-semibold text-ink/60">Create Account</button>
      </div>
      <form id="authForm" class="space-y-3">
        <div id="nameField" class="hidden"><label class="mb-1 block text-xs font-medium">Full Name</label><input name="fullName" type="text" class="field" placeholder="Ada Okafor" /></div>
        <div><label class="mb-1 block text-xs font-medium">Email Address</label><input name="email" type="email" required class="field" /></div>
        <div><label class="mb-1 block text-xs font-medium">Password</label><input name="password" type="password" required minlength="8" class="field" /></div>
        <div>
          <label class="mb-1 block text-xs font-medium">Persona Role</label>
          <select name="role" required class="field">
            <option value="">Select role</option>
            <option>Student</option>
            <option>Parent</option>
            <option>Educator</option>
            <option>School</option>
            <option>Business</option>
            <option>Professional</option>
          </select>
        </div>
        <p id="authMsg" class="hidden text-sm text-forest"></p>
        <button type="submit" id="authSubmit" class="w-full rounded-full bg-lemon py-3 text-sm font-semibold text-ink">Sign In</button>
      </form>
    </div>
  </div>

  <!-- CLIENT ROUTING, INTERACTIVITY & CRM LOGIC -->
  <script>
    (function () {
      var CRM = window.DTW_CRM_CONFIG || {
        webhook: "",
        action: "dtw_capture_inquiry",
        ajax: "",
        themeUri: "/wp-content/themes/astra-child/",
        pageImages: {}
      };

      window.addEventListener("error", function (event) {
        var el = event.target;
        if (!el || el.tagName !== "IMG") return;
        el.onerror = null;
        el.remove();
      }, true);

      function esc(s) {
        return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
          return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
        });
      }

      function resolveImage(slug, layout) {
        var map = CRM.pageImages || {};
        var raw = (slug && map[slug]) || (layout && map[layout]) || map.default || "";
        if (!raw) return "";
        if (/^(https?:\/\/|\/|data:)/i.test(raw)) return raw;
        return (CRM.themeUri || "/wp-content/themes/astra-child/").replace(/\/?$/, "/") + raw.replace(/^\/+/, "");
      }

      function applyHomeImages() {
        var heroPhoto = document.getElementById("heroPhoto");
        var heroUrl = resolveImage("hero", "default");
        if (heroPhoto && heroUrl) heroPhoto.src = heroUrl;

        document.querySelectorAll("[data-card-img]").forEach(function (img) {
          var key = img.getAttribute("data-card-img");
          var url = resolveImage(key, "");
          if (url) img.src = url;
        });
      }

      function crmFields(extra) {
        return (extra || "") +
          '<label class="block text-xs font-medium">Full name<input class="field mt-1" name="fullName" required /></label>' +
          '<label class="block text-xs font-medium">Email<input class="field mt-1" name="email" type="email" required /></label>' +
          '<label class="block text-xs font-medium">Phone / WhatsApp<input class="field mt-1" name="phone" required /></label>';
      }

      function formCard(source, title, extra) {
        return '<div class="rounded-3xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-xl leading-tight">' + esc(title) + '</h3><form class="crm-form mt-4 space-y-3" data-source="' + esc(source) + '">' + crmFields(extra) + '<button type="submit" class="w-full rounded-full bg-lemon py-3 text-sm font-semibold text-ink">Submit inquiry</button><p class="crm-status text-sm" role="status"></p></form></div>';
      }

      function banner(kicker, title, lead, tone, imgUrl) {
        var mediaHtml = imgUrl
          ? '<img src="' + esc(imgUrl) + '" alt="' + esc(title) + '" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-35" />'
          : "";
        return '<section class="viz ' + (tone || "viz-mint") + ' px-4 py-16 text-white sm:px-6 sm:py-20">' +
          mediaHtml +
          '<div class="relative z-10 mx-auto max-w-3xl"><p class="text-xs font-semibold uppercase tracking-[0.14em] text-lemon">' + esc(kicker) + '</p><h1 class="font-heading mt-3 max-w-3xl text-3xl leading-tight sm:text-5xl">' + esc(title) + '</h1><p class="mt-4 max-w-2xl text-white/80">' + esc(lead) + '</p></div></section>';
      }

      function submitInquiry(payload, statusEl) {
        payload.timestamp = new Date().toISOString();
        payload.page = (location.hash || location.pathname || "/");
        var queue = [];
        try { queue = JSON.parse(localStorage.getItem("dtw_inquiry_queue") || "[]"); } catch (err) { queue = []; }
        if (!Array.isArray(queue)) queue = [];
        queue.push(payload);
        try { localStorage.setItem("dtw_inquiry_queue", JSON.stringify(queue.slice(-50))); } catch (err) {}
        var body = JSON.stringify(payload);
        var jobs = [];
        if (CRM.webhook) {
          jobs.push(fetch(CRM.webhook, { method: "POST", headers: { "Content-Type": "application/json" }, body: body }).then(function (r) { return r.ok; }).catch(function () { return false; }));
        }
        jobs.push(fetch(window.location.pathname + "?dtw_crm=capture", { method: "POST", headers: { "Content-Type": "application/json" }, body: body }).then(function (r) { return r.ok; }).catch(function () { return false; }));
        if (CRM.ajax) {
          var fd = new FormData();
          fd.append("action", CRM.action || "dtw_capture_inquiry");
          fd.append("payload", body);
          jobs.push(fetch(CRM.ajax, { method: "POST", body: fd }).then(function (r) { return r.ok; }).catch(function () { return false; }));
        }
        return Promise.all(jobs).then(function (results) {
          var sent = results.some(Boolean);
          var msg = sent
            ? "Thank you. Your inquiry is with DTW Consult. We will reply by email or WhatsApp."
            : "Your inquiry is saved on this device. If it does not reach us automatically, WhatsApp +234 803 873 2879 so no detail is lost.";
          if (statusEl) statusEl.textContent = msg;
          return sent;
        });
      }

      function bindCrm(root) {
        root.querySelectorAll(".crm-form").forEach(function (form) {
          form.addEventListener("submit", function (e) {
            e.preventDefault();
            var data = { source: form.getAttribute("data-source") || "inquiry" };
            new FormData(form).forEach(function (value, key) { data[key] = value; });
            var status = form.querySelector(".crm-status");
            if (status) status.textContent = "Sending…";
            submitInquiry(data, status).then(function () {
              form.reset();
            });
          });
        });
      }

      var PROGRAMS = [
        { country: "UK", name: "Undergraduate pathway", level: "undergraduate", intake: "september", note: "Foundation or year-one entry with a realistic cost model." },
        { country: "UK", name: "Postgraduate taught", level: "postgraduate", intake: "september", note: "Masters shortlist, SOP, and CAS timeline without an offer promise." },
        { country: "Canada", name: "College diploma", level: "undergraduate", intake: "january", note: "Study-permit document plan and city-of-study trade-offs." },
        { country: "Canada", name: "University degree", level: "undergraduate", intake: "september", note: "Proof-of-funds briefing and program fit before application fees." },
        { country: "Australia", name: "Bachelor or packaged course", level: "undergraduate", intake: "february", note: "Genuine Student narrative, OSHC, and COE sequence." },
        { country: "Australia", name: "Masters coursework", level: "postgraduate", intake: "july", note: "Course, city, and work-hour context stated plainly." },
        { country: "New Zealand", name: "Diploma to degree", level: "undergraduate", intake: "february", note: "Pastoral-care and visa evidence in one plan." },
        { country: "Germany", name: "Public university route", level: "undergraduate", intake: "october", note: "Language plan, blocked account, and Uni-Assist reality." },
        { country: "Germany", name: "Masters (English or German)", level: "postgraduate", intake: "october", note: "APS where relevant, plus a living-cost model." }
      ];

      var EXAMS = [
        { name: "IELTS", group: "English", detail: "Academic and General Training with mock speaking and writing review." },
        { name: "TOEFL", group: "English", detail: "iBT timing, integrated tasks, and score-use planning." },
        { name: "PTE", group: "English", detail: "Computer-scored practice with template-free technique." },
        { name: "SAT", group: "Admissions", detail: "Digital SAT pacing, math, and reading-writing cycles." },
        { name: "GRE", group: "Admissions", detail: "Quant, verbal, and analytical writing for graduate files." },
        { name: "GMAT", group: "Admissions", detail: "Focus edition strategy for business-school applicants." },
        { name: "Professional certifications", group: "Professional", detail: "Project, digital, and sector certificates matched to a job target." }
      ];

      var TRACKS = [
        { id: "ai", name: "AI & Automation", format: "Weekday evenings · 10 weeks", outcome: "A working automation you can show an employer." },
        { id: "cyber", name: "Cybersecurity", format: "Weekend cohort · 12 weeks", outcome: "Hygiene, identity, and a first-response playbook." },
        { id: "code", name: "Software Development", format: "Hybrid · 16 weeks", outcome: "A portfolio project with Git history and a demo." },
        { id: "data", name: "Digital Marketing", format: "Evening · 8 weeks", outcome: "A 90-day channel plan tied to a real offer." },
        { id: "bootcamp", name: "Tech Bootcamp", format: "Full-time sprint · 6 weeks", outcome: "Job-search assets: CV, project, and interview drill." },
        { id: "transform", name: "Digital Transformation", format: "Team cohort · 8 weeks", outcome: "A staff-ready stack and operating cadence." }
      ];

      var SUBJECTS = [
        { id: "math", name: "Mathematics", topics: ["Algebra", "Geometry", "Statistics", "Calculus basics"] },
        { id: "english", name: "English", topics: ["Comprehension", "Summary", "Essay", "Lexis"] },
        { id: "science", name: "Sciences", topics: ["Biology", "Chemistry", "Physics", "Practicals"] },
        { id: "cbt", name: "CBT skills", topics: ["Timing", "Navigation", "Flag for review", "Full mock"] }
      ];

      function viewStudy(p, imgUrl) {
        var cards = PROGRAMS.map(function (item) {
          var show = !p.country || item.country === p.country;
          return '<article data-program data-country="' + esc(item.country) + '" data-level="' + esc(item.level) + '" data-intake="' + esc(item.intake) + '" class="' + (show ? "" : "hidden ") + 'rounded-2xl bg-white p-5 hairline border border-ink/10"><p class="text-xs font-semibold uppercase tracking-wider text-forest">' + esc(item.country) + '</p><h3 class="font-heading mt-2 text-lg leading-tight">' + esc(item.name) + '</h3><p class="mt-2 text-sm text-ink/70">' + esc(item.note) + '</p></article>';
        }).join("");
        return banner("Study abroad", p.title, p.lead, "viz-blush", imgUrl) +
          '<section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[1.4fr_.8fr]">' +
          '<div><div class="grid gap-3 rounded-2xl bg-mist p-4 sm:grid-cols-3 hairline border border-ink/10">' +
          '<label class="text-xs font-medium">Study level<select data-filter name="level" class="field mt-1"><option value="">Any</option><option value="undergraduate">Undergraduate</option><option value="postgraduate">Postgraduate</option></select></label>' +
          '<label class="text-xs font-medium">Intake<select data-filter name="intake" class="field mt-1"><option value="">Any</option><option value="january">January</option><option value="february">February</option><option value="july">July</option><option value="september">September</option><option value="october">October</option></select></label>' +
          '<label class="text-xs font-medium">Destination<select data-filter name="country" class="field mt-1"><option value="">Any</option><option>UK</option><option>Canada</option><option>Australia</option><option>New Zealand</option><option>Germany</option></select></label></div>' +
          '<div id="programGrid" class="mt-4 grid gap-3 sm:grid-cols-2">' + cards + '</div>' +
          '<ol class="mt-8 grid gap-3 sm:grid-cols-4"><li class="rounded-2xl bg-forest p-4 text-ivory"><span class="text-xs text-lemon">01</span><h3 class="font-heading mt-1 text-base text-white">Profile Audit</h3></li><li class="rounded-2xl bg-white p-4 hairline border border-ink/10"><span class="text-xs text-forest">02</span><h3 class="font-heading mt-1 text-base">Course/School Match</h3></li><li class="rounded-2xl bg-white p-4 hairline border border-ink/10"><span class="text-xs text-forest">03</span><h3 class="font-heading mt-1 text-base">Offer/CAS/LOA</h3></li><li class="rounded-2xl bg-white p-4 hairline border border-ink/10"><span class="text-xs text-forest">04</span><h3 class="font-heading mt-1 text-base">Visa &amp; Pre-Departure</h3></li></ol>' +
          '<p class="mt-4 text-xs text-ink/60">No guaranteed admission or visa promises made. Honest guidance and transparent processes.</p></div>' +
          formCard(p.source, "Check eligibility", '<label class="block text-xs font-medium">Destination country<select class="field mt-1" name="country"><option>UK</option><option>Canada</option><option>Australia</option><option>New Zealand</option><option>Germany</option><option>Not sure</option></select></label><label class="block text-xs font-medium">Intended intake<input class="field mt-1" name="intake" placeholder="September 2026" /></label>') +
          '</section><p class="pb-10 text-center"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p>';
      }

      function viewExams(p, imgUrl) {
        var cards = EXAMS.map(function (exam) {
          return '<article class="rounded-2xl bg-white p-5 hairline border border-ink/10"><p class="text-xs font-semibold uppercase tracking-wider text-coral">' + esc(exam.group) + '</p><h3 class="font-heading mt-2 text-lg">' + esc(exam.name) + '</h3><p class="mt-2 text-sm text-ink/70">' + esc(exam.detail) + '</p></article>';
        }).join("");
        var stages = ["Diagnostic & Advisory", "Tailored Roadmap", "Prep & Mock Testing", "Official Registration", "Admission & Post-Score Guidance"];
        return banner("Consultancy", p.title, p.lead, "viz-cocoa", imgUrl) +
          '<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6"><div class="rounded-2xl bg-lemon px-4 py-3 text-sm font-medium text-ink">Standards strip: documented advice, mock evidence, and no score or admission guarantee.</div>' +
          '<ol class="mt-6 grid gap-3 md:grid-cols-5">' + stages.map(function (stage, i) {
            return '<li class="rounded-2xl bg-white p-4 hairline border border-ink/10"><span class="text-xs font-semibold text-forest">0' + (i + 1) + '</span><h3 class="font-heading mt-2 text-base leading-tight">' + esc(stage) + '</h3></li>';
          }).join("") + '</ol><div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">' + cards + '</div>' +
          '<div class="mt-8 max-w-xl">' + formCard(p.source, "Book a counselor consultation", '<label class="block text-xs font-medium">Exam or assessment<select class="field mt-1" name="exam"><option>IELTS</option><option>TOEFL</option><option>SAT</option><option>GRE</option><option>PTE</option><option>GMAT</option><option>Professional certification</option></select></label>') + '</div>' +
          '<p class="mt-8"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p></section>';
      }

      function viewCbt(p, imgUrl) {
        var modes = [
          ["Online Classes", "Live lessons with recordings and weekly tasks."],
          ["Physical Classes", "Ago Palaceway studio sessions with timed drills."],
          ["Private Coaching", "A named coach, a gap list, and a weekly plan."],
          ["CBT App Practice", "Exam-screen timing, review flags, and score logs."]
        ];
        return banner("Exam preparatory", p.title, p.lead, "viz-mint", imgUrl) +
          '<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6"><div class="flex flex-wrap gap-2" id="cbtTabs">' +
          ["JAMB", "WAEC", "GCE", "Academic Coaching", "CBT Apps"].map(function (tab, i) {
            return '<button type="button" data-cbt-tab="' + esc(tab) + '" class="rounded-full px-4 py-2 text-sm hairline border ' + (i === 0 ? "border-forest bg-white font-semibold" : "border-ink/15 bg-white/70") + '">' + esc(tab) + '</button>';
          }).join("") + '</div><p id="cbtCopy" class="mt-4 max-w-2xl text-ink/70">JAMB track: syllabus map, CBT timing, and error logs before the official window.</p>' +
          '<div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">' + modes.map(function (mode) {
            return '<article class="rounded-2xl bg-white p-5 hairline border border-ink/10"><h3 class="font-heading text-lg leading-tight">' + esc(mode[0]) + '</h3><p class="mt-2 text-sm text-ink/70">' + esc(mode[1]) + '</p></article>';
          }).join("") + '</div><div class="mt-8 grid gap-6 lg:grid-cols-2"><a class="rounded-3xl bg-forest p-6 text-ivory" href="/learning-hub"><h3 class="font-heading text-2xl text-white">Open the practice hub</h3><p class="mt-2 text-sm text-white/75">Log topics, scores, and a study streak.</p></a>' +
          formCard(p.source, "Enrollment or trial", '<label class="block text-xs font-medium">Exam track<select class="field mt-1" name="exam"><option>JAMB</option><option>WAEC</option><option>GCE</option><option>Academic Coaching</option><option>CBT Apps</option></select></label>') +
          '</div><p class="mt-8"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p></section>';
      }

      function viewWorkforce(p, imgUrl) {
        var cards = TRACKS.map(function (track) {
          return '<article class="rounded-2xl bg-white p-5 hairline border border-ink/10"><h3 class="font-heading text-lg leading-tight">' + esc(track.name) + '</h3><p class="mt-2 text-sm text-ink/70">' + esc(track.format) + '</p><p class="mt-2 text-sm">' + esc(track.outcome) + '</p><button type="button" data-track="' + esc(track.name) + '" class="mt-4 text-sm font-semibold text-forest">Apply to this cohort</button></article>';
        }).join("");
        return banner("Workforce", p.title, p.lead, "viz-cocoa", imgUrl) +
          '<section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[1.3fr_.7fr]"><div class="grid gap-3 sm:grid-cols-2">' + cards + '</div>' +
          formCard(p.source, "Cohort application", '<label class="block text-xs font-medium">Track<select class="field mt-1" name="track" id="trackField"><option>AI & Automation</option><option>Cybersecurity</option><option>Software Development</option><option>Digital Marketing</option><option>Tech Bootcamp</option><option>Digital Transformation</option></select></label><label class="block text-xs font-medium">Preferred schedule<input class="field mt-1" name="schedule" placeholder="Evenings or weekends" /></label>') +
          '</section><p class="pb-10 text-center"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p>';
      }

      function viewSchools(p, imgUrl) {
        return banner("Institutions", p.title, p.lead, "viz-mint", imgUrl) +
          '<section class="mx-auto grid max-w-7xl gap-4 px-4 py-12 sm:px-6 lg:grid-cols-2">' +
          '<article class="rounded-3xl bg-white p-6 hairline border border-ink/10"><h2 class="font-heading text-2xl leading-tight">For schools</h2><ul class="mt-4 space-y-2 text-sm text-ink/70"><li>CBT and digital classroom setup.</li><li>STEM labs and clubs with a term plan.</li><li>Curriculum innovation support leadership can adopt.</li><li>Shared reporting without extra admin chaos.</li></ul></article>' +
          '<article class="rounded-3xl bg-blush p-6 hairline border border-ink/10"><h2 class="font-heading text-2xl leading-tight">For teachers</h2><ul class="mt-4 space-y-2 text-sm text-ink/70"><li>Development and training that fits a teaching week.</li><li>AI-for-education practice with classroom boundaries.</li><li>Conversation tools for counselling time.</li><li>A community of practice after the first pilot.</li></ul></article>' +
          '</section><section class="mx-auto max-w-xl px-4 pb-12 sm:px-6">' +
          formCard(p.source, "School / teacher partnership inquiry", '<label class="block text-xs font-medium">I am a<select class="field mt-1" name="role"><option>School leader</option><option>Teacher</option><option>Institution</option></select></label><label class="block text-xs font-medium">School or organisation<input class="field mt-1" name="school" required /></label><label class="block text-xs font-medium">What do you need?<textarea class="field mt-1" name="need" rows="3"></textarea></label>') +
          '<p class="mt-6"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p></section>';
      }

      function viewLearning(p, imgUrl) {
        var cards = SUBJECTS.map(function (subject) {
          return '<button type="button" data-subject="' + esc(subject.id) + '" class="subject-card rounded-2xl bg-white p-5 text-left hairline border border-ink/10"><h3 class="font-heading text-lg">' + esc(subject.name) + '</h3><p class="mt-2 text-sm text-ink/70">' + subject.topics.length + ' topics to mark complete</p></button>';
        }).join("");
        var topics = SUBJECTS.map(function (subject) {
          return subject.topics.map(function (topic) {
            return '<label class="flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-sm hairline border border-ink/10" data-topic-row="' + esc(subject.id) + '"><input type="checkbox" data-topic="' + esc(subject.id + ":" + topic) + '" /> ' + esc(topic) + '</label>';
          }).join("");
        }).join("");
        return banner("Learning workspace", p.title, p.lead, "viz-ivory", imgUrl) +
          '<section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 text-ink sm:px-6 lg:grid-cols-[1fr_.9fr]"><div><div class="grid gap-3 sm:grid-cols-2">' + cards + '</div><div id="topicList" class="mt-4 grid gap-2 sm:grid-cols-2">' + topics + '</div><a href="/academic-coaching-exam-prep" class="mt-6 inline-flex rounded-full bg-forest px-5 py-3 text-sm font-semibold text-ivory">Enter CBT practice enrollment</a></div>' +
          '<div class="rounded-3xl bg-white p-6 hairline border border-ink/10"><h2 class="font-heading text-2xl leading-tight">Academic progress tracker</h2><p class="mt-2 text-sm text-ink/70">Saved on this device. Toggle topics, log a score, and watch readiness.</p><p class="mt-4 font-heading text-4xl" id="readyPct">0%</p><p class="text-sm text-ink/70">Mastery / readiness · streak <span id="streakCount">0</span> day(s)</p><form id="scoreForm" class="mt-4 space-y-3"><input class="field" name="sessionScore" type="number" min="0" max="100" required placeholder="Practice score (0-100)" /><button class="rounded-full bg-lemon px-4 py-2 text-sm font-semibold" type="submit">Log session</button></form><ul id="scoreLog" class="mt-4 space-y-1 text-sm text-ink/70"></ul></div></section><p class="pb-10 text-center"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p>';
      }

      function viewJourney(p, imgUrl) {
        return banner("Start", p.title, p.lead, "viz-blush", imgUrl) +
          '<section class="mx-auto max-w-xl px-4 py-12 sm:px-6">' +
          formCard("start-your-journey", "Tell us where you are", '<label class="block text-xs font-medium">What are you looking for?<select class="field mt-1" name="goal" required><option value="">Select</option><option>Academic Performance</option><option>Study Abroad</option><option>Tech Skills</option><option>Build Career</option><option>Transform School</option><option>Scale Business</option></select></label><label class="block text-xs font-medium">Destination or exam<input class="field mt-1" name="country" placeholder="Country, exam, or school" /></label><label class="block text-xs font-medium">Budget range<select class="field mt-1" name="budget"><option>Under ₦250,000</option><option>₦250,000 – ₦1,000,000</option><option>₦1,000,000 – ₦5,000,000</option><option>Above ₦5,000,000 / exploring funding</option><option>Prefer to discuss</option></select></label>') +
          '<p class="mt-4 text-xs text-ink/60">No guaranteed admission or visa promises made. Honest guidance and transparent processes.</p><p class="mt-6"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p></section>';
      }

      function viewPersona(p, imgUrl) {
        return banner(p.kicker || "We serve", p.title, p.lead, "viz-mint", imgUrl) +
          '<section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2"><div class="grid gap-3"><article class="rounded-2xl bg-white p-5 hairline border border-ink/10"><h2 class="font-heading text-xl">What you get</h2><p class="mt-2 text-sm text-ink/70">' + esc(p.offer) + '</p></article><article class="rounded-2xl bg-mist p-5 hairline border border-ink/10"><h2 class="font-heading text-xl">First step</h2><p class="mt-2 text-sm text-ink/70">' + esc(p.first) + '</p></article><a href="/start-your-journey" class="inline-flex w-fit rounded-full bg-lemon px-5 py-3 text-sm font-semibold">Start Your Journey</a></div>' +
          formCard(p.source, "Continue as " + p.short, '<input type="hidden" name="persona" value="' + esc(p.short) + '" /><label class="block text-xs font-medium">Focus<input class="field mt-1" name="focus" placeholder="Exam, country, school, or team goal" /></label>') +
          '</section><p class="pb-10 text-center"><a class="text-sm font-semibold underline" href="/">Back to Home</a></p>';
      }

      function viewDefault(p, imgUrl) {
        var g1 = resolveImage("education", "viz-mint");
        var g2 = resolveImage("global", "viz-blush");
        var g3 = resolveImage("tech", "viz-cocoa");
        return banner(p.kicker || "DTW Consult", p.title, p.lead, "viz-mint", imgUrl) +
          '<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6"><div class="grid gap-4 md:grid-cols-3">' +
          (p.cards || []).map(function (card) {
            return '<article class="rounded-2xl bg-white p-6 hairline border border-ink/10"><h3 class="font-heading text-lg">' + esc(card.h) + '</h3><p class="mt-2 text-sm text-ink/70">' + esc(card.t) + '</p></article>';
          }).join("") + '</div><div class="mt-8 grid gap-4 md:grid-cols-3">' +
          '<div class="viz viz-mint h-44 rounded-2xl">' + (g1 ? '<img src="' + esc(g1) + '" alt="" class="h-full w-full object-cover opacity-80" />' : '') + '</div>' +
          '<div class="viz viz-blush h-44 rounded-2xl">' + (g2 ? '<img src="' + esc(g2) + '" alt="" class="h-full w-full object-cover opacity-80" />' : '') + '</div>' +
          '<div class="viz viz-cocoa h-44 rounded-2xl">' + (g3 ? '<img src="' + esc(g3) + '" alt="" class="h-full w-full object-cover opacity-80" />' : '') + '</div>' +
          '</div><div class="mt-8 flex flex-wrap gap-3"><a href="/start-your-journey" class="rounded-full bg-lemon px-5 py-3 text-sm font-semibold">Start Your Journey</a><a href="/" class="rounded-full bg-white px-5 py-3 text-sm font-semibold hairline border border-ink/15">Back to Home</a></div></section>';
      }

      function trio(a, b, c) {
        return [{ h: "Benefits", t: a }, { h: "Curriculum", t: b }, { h: "Advisory steps", t: c }];
      }

      var PAGES = {
        "study-abroad": { layout: "study", title: "Study abroad, matched with care", lead: "Filter by level, intake, and country, then send an eligibility inquiry. We compare options. We do not promise visas or offers.", source: "study-abroad" },
        "study-uk": { layout: "study", country: "UK", title: "Study in the United Kingdom", lead: "Course fit, living cost, and a CAS timeline discussed before you pay application fees.", source: "study-uk" },
        "study-canada": { layout: "study", country: "Canada", title: "Study in Canada", lead: "Program fit and study-permit documents, with work-right context stated plainly.", source: "study-canada" },
        "study-australia": { layout: "study", country: "Australia", title: "Study in Australia", lead: "Genuine Student planning, OSHC, and COE steps without hype.", source: "study-australia" },
        "study-nz": { layout: "study", country: "New Zealand", title: "Study in New Zealand", lead: "A smaller system mapped with living-cost realism and visa evidence.", source: "study-nz" },
        "study-germany": { layout: "study", country: "Germany", title: "Study in Germany", lead: "Public-university and language routes, including blocked-account realities.", source: "study-germany" },
        "admissions-support": { layout: "study", title: "Admissions support", lead: "Documents, deadlines, and narrative. An offer is never guaranteed.", source: "admissions-support" },
        "scholarships": { layout: "study", title: "Scholarships", lead: "Awards matched to your real profile and timeline, not miracle lists.", source: "scholarships" },
        "career-pathways": { layout: "default", kicker: "Careers", title: "Career pathways advisory", lead: "Study choices tied to work, not only to university brand names.", cards: trio("Labour-market context for Nigeria and destination countries.", "Skills, internships, and credential sequence.", "Discovery, options, a 12-month plan, then review."), source: "career-pathways" },
        "international-exams": { layout: "exams", title: "International exams and professional assessments", lead: "A structured journey from diagnostic to registration, with counselor time when you need it.", source: "international-exams" },
        "assessment-center": { layout: "exams", title: "Assessment Center", lead: "Diagnostics that inform a plan: aptitude, academic standing, and professional assessments.", source: "assessment-center" },
        "academic-coaching-exam-prep": { layout: "cbt", title: "Academic coaching and exam preparatory", lead: "JAMB, WAEC, GCE, coaching, and CBT practice in one familiar hub.", source: "cbt-prep" },
        "cbt-practice": { layout: "cbt", title: "DTW CBT apps and exam classes", lead: "Choose a track, compare how you want to study, and request a trial.", source: "cbt-practice" },
        "cbt-apps": { layout: "cbt", title: "CBT apps", lead: "Practice on an exam-like screen before the official day.", source: "cbt-apps" },
        "technology": { layout: "workforce", title: "Technology and workforce training", lead: "Cohorts with a schedule, a skill track, and a job-readiness outcome.", source: "technology" },
        "tech-bootcamps": { layout: "workforce", title: "Tech bootcamps", lead: "Short, serious sprints for people who need a portfolio and a search plan.", source: "tech-bootcamps" },
        "digital-transformation": { layout: "workforce", title: "Digital transformation", lead: "Team training that leaves a stack people will actually use.", source: "digital-transformation" },
        "ai-automation": { layout: "workforce", title: "AI and automation", lead: "Practical literacy and small automations for learners and teams.", source: "ai-automation" },
        "cybersecurity": { layout: "workforce", title: "Cybersecurity", lead: "Defensive fundamentals for students and SMEs.", source: "cybersecurity" },
        "coding": { layout: "workforce", title: "Coding and software development", lead: "Build software you can demo.", source: "coding" },
        "digital-marketing": { layout: "workforce", title: "Digital marketing", lead: "Measurement-first campaigns for a real offer.", source: "digital-marketing" },
        "graphic-design": { layout: "default", kicker: "Technology", title: "Graphic design", lead: "Brand systems that stay consistent across print and digital.", cards: trio("Identity that scales.", "Typography, layout, and brand kits.", "Brief, concepts, system, handoff."), source: "graphic-design" },
        "video-production": { layout: "default", kicker: "Technology", title: "Video production", lead: "Story, shoot, and edit for education, brand, and social.", cards: trio("A publishable cadence.", "Script, camera, edit, captions.", "Concept, production, cut, distribution."), source: "video-production" },
        "ecommerce": { layout: "default", kicker: "Technology", title: "E-commerce", lead: "Storefront, payments, and fulfilment basics.", cards: trio("A live store with conversion hygiene.", "Catalogue, checkout, ads, and ops.", "Offer, build, launch, iterate."), source: "ecommerce" },
        "innovation-hub": { layout: "default", kicker: "Enterprise", title: "Innovation hub", lead: "Test ideas with decision gates before budget disappears.", cards: trio("Experiments with a stop rule.", "Sprints, prototypes, reviews.", "Challenge, sprint, pilot, scale or stop."), source: "innovation-hub" },
        "sme-solutions": { layout: "workforce", title: "SME digital solutions", lead: "Practical upgrades for growing businesses.", source: "sme-solutions" },
        "creative-studio": { layout: "default", kicker: "Enterprise", title: "Creative studio", lead: "Campaigns, brand, and content under one roof.", cards: trio("A consistent presence.", "Identity, photo, video, kits.", "Brief, creative, production, launch."), source: "creative-studio" },
        "workspace-support": { layout: "default", kicker: "Enterprise", title: "Workspace and business support", lead: "Structure around people, process, and the next 90 days.", cards: trio("A clear operating cadence.", "Hiring support and partner intros.", "Diagnostic, plan, implementation."), source: "workspace-support" },
        "for-schools": { layout: "schools", title: "For schools and teachers", lead: "Institutional partnership for campuses and the educators inside them.", source: "for-schools" },
        "for-educators": { layout: "schools", title: "For educators", lead: "Training and classroom tools that respect a teaching week.", source: "for-educators" },
        "teacher-development": { layout: "schools", title: "Teacher development and training", lead: "Professional learning for educators, with a partnership path for the school.", source: "teacher-development" },
        "cbt-digital-classroom": { layout: "schools", title: "CBT and digital classroom setup", lead: "Labs, devices, and routines a school can run after we leave.", source: "cbt-digital-classroom" },
        "stem-labs": { layout: "schools", title: "STEM labs and clubs", lead: "A term plan for labs and clubs, not a one-off exhibition.", source: "stem-labs" },
        "curriculum-innovation": { layout: "schools", title: "Curriculum innovation support", lead: "Help leadership adopt changes teachers can actually teach.", source: "curriculum-innovation" },
        "ai-for-education": { layout: "learning", title: "AI for education", lead: "Practice classroom uses of AI, then track what you have mastered.", source: "ai-for-education" },
        "learning-hub": { layout: "learning", title: "Learning resources and CBT practice", lead: "Filter a subject, mark topics, and keep a readiness score on this device.", source: "learning-hub" },
        "digital-learning": { layout: "learning", title: "Digital learning", lead: "A workspace for progress, not a pile of untracked content.", source: "digital-learning" },
        "start-your-journey": { layout: "journey", title: "Start your journey", lead: "Share your goal, contact details, and budget. A DTW advisor follows up on WhatsApp or email.", source: "start-your-journey" },
        "we-serve/students": { layout: "persona", short: "Student", title: "Students", lead: "Coaching, CBT, and a plan that respects how you actually study.", offer: "Exam tracks, practice logs, and a coach when the syllabus gets noisy.", first: "Tell us the exam and the date. We reply with a first-week plan.", source: "persona-student", kicker: "We serve" },
        "we-serve/parents": { layout: "persona", short: "Parent", title: "Parents", lead: "Timelines and trade-offs you can follow without taking over.", offer: "Progress notes and honest options at exam and application season.", first: "Book a joint conversation. Decisions stay with the learner.", source: "persona-parent", kicker: "We serve" },
        "we-serve/schools-educators": { layout: "schools", title: "Schools and educators", lead: "Partnership support for campuses and the teachers who run them.", source: "persona-schools" },
        "we-serve/business": { layout: "persona", short: "Business", title: "Business and corporate organizations", lead: "Workforce cohorts and digital support sized for a real team.", offer: "A track, a schedule, and an outcome your managers can see.", first: "Name the team size and the skill gap.", source: "persona-business", kicker: "We serve" },
        "we-serve/professionals": { layout: "persona", short: "Professional", title: "Professionals", lead: "Credentials and assessments that fit a working week.", offer: "Exam strategy plus a career use for the result.", first: "Pick the exam or certification and your target date.", source: "persona-professional", kicker: "We serve" },
        "we-serve/institutions": { layout: "persona", short: "Institution", title: "Public and private institutions", lead: "Assessment, training, and classroom systems for institutional partners.", offer: "A scoped pilot with reporting your leadership can read.", first: "Tell us the institution and the term you want to start.", source: "persona-institution", kicker: "We serve" }
      };

      PAGES["academic-coaching"] = PAGES["academic-coaching-exam-prep"];
      PAGES["exam-preparation"] = PAGES["international-exams"];
      PAGES["business-support"] = PAGES["workspace-support"];
      PAGES["for-parents"] = PAGES["we-serve/parents"];

      var homeView = document.getElementById("homeView");
      var pageView = document.getElementById("pageView");
      var CBT_COPY = {
        "JAMB": "JAMB track: syllabus map, CBT timing, and error logs before the official window.",
        "WAEC": "WAEC track: paper technique, practicals, and a calm revision calendar.",
        "GCE": "GCE track: subject clinics and past-paper cycles with honest pacing.",
        "Academic Coaching": "Coaching track: a named plan, weekly accountability, and parent notes when useful.",
        "CBT Apps": "CBT apps: exam-screen drills, flag-for-review habits, and score history."
      };

      function showHome(scrollId) {
        homeView.classList.remove("view-hidden");
        pageView.classList.add("view-hidden");
        pageView.innerHTML = "";
        applyHomeImages();
        document.title = "DTW Consult — Your Potential. Your Pathway. Your Future.";
        if (scrollId) {
          var el = document.getElementById(scrollId);
          if (el) setTimeout(function () { el.scrollIntoView({ behavior: "smooth" }); }, 40);
        }
      }

      function renderPage(key) {
        var page = PAGES[key];
        if (!page) { showHome(); return; }
        var imgUrl = resolveImage(key, page.layout);
        var html = "";
        if (page.layout === "study") html = viewStudy(page, imgUrl);
        else if (page.layout === "exams") html = viewExams(page, imgUrl);
        else if (page.layout === "cbt") html = viewCbt(page, imgUrl);
        else if (page.layout === "workforce") html = viewWorkforce(page, imgUrl);
        else if (page.layout === "schools") html = viewSchools(page, imgUrl);
        else if (page.layout === "learning") html = viewLearning(page, imgUrl);
        else if (page.layout === "journey") html = viewJourney(page, imgUrl);
        else if (page.layout === "persona") html = viewPersona(page, imgUrl);
        else html = viewDefault(page, imgUrl);
        homeView.classList.add("view-hidden");
        pageView.classList.remove("view-hidden");
        pageView.innerHTML = html;
        bindCrm(pageView);
        if (page.layout === "study") initStudy(pageView, page.country || "");
        if (page.layout === "cbt") initCbt(pageView);
        if (page.layout === "workforce") initTracks(pageView);
        if (page.layout === "learning") initProgress(pageView);
        document.title = page.title + " — DTW Consult";
        window.scrollTo(0, 0);
      }

      function initStudy(root, preset) {
        var country = root.querySelector('[name="country"]');
        if (country && preset) country.value = preset;
        function apply() {
          var level = root.querySelector('[name="level"]').value;
          var intake = root.querySelector('[name="intake"]').value;
          var dest = root.querySelector('[name="country"]').value;
          root.querySelectorAll("[data-program]").forEach(function (card) {
            var ok = (!level || card.getAttribute("data-level") === level) && (!intake || card.getAttribute("data-intake") === intake) && (!dest || card.getAttribute("data-country") === dest);
            card.classList.toggle("hidden", !ok);
          });
        }
        root.querySelectorAll("[data-filter]").forEach(function (el) { el.addEventListener("change", apply); });
        apply();
      }

      function initCbt(root) {
        var copy = root.querySelector("#cbtCopy");
        root.querySelectorAll("[data-cbt-tab]").forEach(function (btn) {
          btn.addEventListener("click", function () {
            root.querySelectorAll("[data-cbt-tab]").forEach(function (tab) {
              tab.className = "rounded-full px-4 py-2 text-sm hairline border border-ink/15 bg-white/70";
            });
            btn.className = "rounded-full px-4 py-2 text-sm hairline border border-forest bg-white font-semibold";
            var key = btn.getAttribute("data-cbt-tab");
            if (copy) copy.textContent = CBT_COPY[key] || "";
            var select = root.querySelector('[name="exam"]');
            if (select) select.value = key;
          });
        });
      }

      function initTracks(root) {
        root.querySelectorAll("[data-track]").forEach(function (btn) {
          btn.addEventListener("click", function () {
            var select = root.querySelector("#trackField");
            if (select) select.value = btn.getAttribute("data-track");
            var form = root.querySelector(".crm-form");
            if (form) form.scrollIntoView({ behavior: "smooth", block: "center" });
          });
        });
      }

      function initProgress(root) {
        var KEY = "dtw_learning_progress";
        var state = { topics: {}, scores: [], streak: 0, lastDay: "" };
        try {
          var saved = JSON.parse(localStorage.getItem(KEY) || "{}");
          if (saved && typeof saved === "object") state = Object.assign(state, saved);
        } catch (err) {}
        function save() { localStorage.setItem(KEY, JSON.stringify(state)); paint(); }
        function paint() {
          var boxes = root.querySelectorAll("[data-topic]");
          var done = 0;
          boxes.forEach(function (box) {
            var on = !!state.topics[box.getAttribute("data-topic")];
            box.checked = on;
            if (on) done += 1;
          });
          var pct = boxes.length ? Math.round((done / boxes.length) * 100) : 0;
          var pctEl = root.querySelector("#readyPct");
          if (pctEl) pctEl.textContent = pct + "%";
          var streakEl = root.querySelector("#streakCount");
          if (streakEl) streakEl.textContent = String(state.streak || 0);
          var log = root.querySelector("#scoreLog");
          if (log) {
            log.innerHTML = (state.scores || []).slice(-5).reverse().map(function (row) {
              return "<li>" + esc(row.day) + " · " + esc(row.score) + "%</li>";
            }).join("");
          }
        }
        root.querySelectorAll("[data-topic]").forEach(function (box) {
          box.addEventListener("change", function () {
            state.topics[box.getAttribute("data-topic")] = box.checked;
            save();
          });
        });
        root.querySelectorAll("[data-subject]").forEach(function (card) {
          card.addEventListener("click", function () {
            var id = card.getAttribute("data-subject");
            root.querySelectorAll("[data-topic-row]").forEach(function (row) {
              row.classList.toggle("hidden", row.getAttribute("data-topic-row") !== id);
            });
          });
        });
        var scoreForm = root.querySelector("#scoreForm");
        if (scoreForm) {
          scoreForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var value = Number(scoreForm.sessionScore.value);
            if (Number.isNaN(value)) return;
            var day = new Date().toISOString().slice(0, 10);
            state.scores = state.scores || [];
            state.scores.push({ day: day, score: value });
            if (state.lastDay !== day) {
              var yesterday = new Date(Date.now() - 86400000).toISOString().slice(0, 10);
              state.streak = state.lastDay === yesterday ? (state.streak || 0) + 1 : 1;
              state.lastDay = day;
            }
            scoreForm.reset();
            save();
          });
        }
        paint();
      }

      function routeFromHash() {
        var raw = (location.hash || "").replace(/^#/, "");
        if (!raw || raw === "/" || raw === "/#") { showHome(); return; }
        var path = raw.split("?")[0];
        if (path.charAt(0) === "/") path = path.slice(1);
        if (path === "insights") { showHome("insights"); return; }
        if (path === "pathways") { showHome("pathways"); return; }
        if (path === "dtw-app" || path === "app") { showHome("dtw-app"); return; }
        if (PAGES[path]) renderPage(path);
        else showHome();
      }

      document.addEventListener("click", function (e) {
        var link = e.target.closest("a");
        if (!link) return;
        var href = link.getAttribute("href") || "";
        if (href === "/insights" || href === "/#pathways" || href.indexOf("/#") === 0) {
          e.preventDefault();
          var id = href.indexOf("#") >= 0 ? href.split("#")[1] : "insights";
          if ((location.hash || "") !== "#/") location.hash = "/";
          showHome(id);
          setDrawer(false);
          return;
        }
        if (href.charAt(0) === "/" && href.indexOf("//") !== 0 && link.getAttribute("target") !== "_blank") {
          e.preventDefault();
          if (location.hash !== "#" + href) location.hash = href;
          else routeFromHash();
          setDrawer(false);
        }
      });

      window.addEventListener("hashchange", routeFromHash);

      document.getElementById("year").textContent = String(new Date().getFullYear());

      var social = [
        { n: "X", h: "https://x.com", p: "M17.6 3h2.6l-5.7 6.5L21.5 21h-5.4l-4.2-5.5L7 21H4.4l6.1-7L2.7 3h5.5l3.8 5L17.6 3zm-.9 16.2h1.4L7.4 4.7H5.9l10.8 14.5z" },
        { n: "Facebook", h: "https://facebook.com", p: "M14 8h3V4h-3c-2.8 0-5 2.2-5 5v3H6v4h3v8h4v-8h3.2l.8-4H13V9c0-.6.4-1 1-1z" },
        { n: "YouTube", h: "https://youtube.com", p: "M23 8.2s-.2-1.5-.8-2.2c-.8-.8-1.6-.8-2-.9C17.2 4.8 12 4.8 12 4.8h0s-5.2 0-8.2.3c-.4 0-1.2.1-2 .9C1.2 6.7 1 8.2 1 8.2S.8 10 .8 11.8v1.7c0 1.8.2 3.6.2 3.6s.2 1.5.8 2.2c.8.8 1.8.8 2.2.9 1.6.1 7 .2 7 .2s5.2 0 8.2-.3c.4 0 1.2-.1 2-.9.6-.7.8-2.2.8-2.2s.2-1.8.2-3.6v-1.7C23.2 10 23 8.2 23 8.2zM9.8 15.2V8.8l6.2 3.2-6.2 3.2z" },
        { n: "Instagram", h: "https://instagram.com", p: "M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zm5 5.2A3.8 3.8 0 1012 16a3.8 3.8 0 000-7.6z" }
      ];
      function socialHtml() {
        return social.map(function (s) {
          return '<a aria-label="' + s.n + '" href="' + s.h + '" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-white text-forest hairline border border-ink/15 hover:bg-lemon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="' + s.p + '"/></svg></a>';
        }).join("");
      }
      document.getElementById("footerSocial").innerHTML = socialHtml();
      document.getElementById("drawerSocial").innerHTML = '<p class="mb-2 text-xs font-semibold uppercase tracking-wider text-ink/50">Follow</p><div class="flex flex-wrap gap-2">' + socialHtml() + "</div>";

      document.querySelectorAll("[data-nav]").forEach(function (item) {
        var btn = item.querySelector("[data-nav-btn]");
        btn.addEventListener("click", function (e) {
          e.stopPropagation();
          var open = item.classList.contains("is-open");
          document.querySelectorAll("[data-nav]").forEach(function (n) { n.classList.remove("is-open"); });
          if (!open) item.classList.add("is-open");
        });
      });
      document.addEventListener("click", function () {
        document.querySelectorAll("[data-nav]").forEach(function (n) { n.classList.remove("is-open"); });
      });

      var drawer = document.getElementById("drawer");
      var overlay = document.getElementById("drawerOverlay");
      var menuBtn = document.getElementById("menuBtn");
      function setDrawer(open) {
        drawer.classList.toggle("is-open", open);
        overlay.classList.toggle("hidden", !open);
        drawer.setAttribute("aria-hidden", open ? "false" : "true");
        menuBtn.setAttribute("aria-expanded", open ? "true" : "false");
        document.body.style.overflow = open ? "hidden" : "";
      }
      menuBtn.addEventListener("click", function () { setDrawer(!drawer.classList.contains("is-open")); });
      document.getElementById("drawerClose").addEventListener("click", function () { setDrawer(false); });
      overlay.addEventListener("click", function () { setDrawer(false); });

      var personas = {
        student: { title: "Student pathway", body: "Assess strengths, practise CBT under exam conditions, and build a learning plan that moves grades and confidence together.", cta: "Continue as a student", href: "/we-serve/students", tone: "viz-blush", imgKey: "education", showCountries: true },
        parent: { title: "Parent pathway", body: "See options, timelines, and honest trade-offs so you can support the next move without taking over.", cta: "Continue as a parent", href: "/we-serve/parents", tone: "viz-ivory", imgKey: "hero", showCountries: false },
        teacher: { title: "Teacher pathway", body: "Training and classroom tools that make advising time more focused.", cta: "Continue as an educator", href: "/we-serve/schools-educators", tone: "viz-mint", imgKey: "teacher", showCountries: false },
        school: { title: "School pathway", body: "Shared guidance, CBT capacity, and digital classrooms with a partnership inquiry.", cta: "Open the school pathway", href: "/we-serve/schools-educators", tone: "viz-cocoa", imgKey: "cbt", showCountries: false },
        professional: { title: "Professional pathway", body: "Assessments and credentials that fit a working week.", cta: "Continue as a professional", href: "/we-serve/professionals", tone: "viz-blush", imgKey: "tech", showCountries: false },
        business: { title: "Business pathway", body: "Align talent, tools, and a cohort plan so the organisation grows with intention.", cta: "Continue as a business", href: "/we-serve/business", tone: "viz-mint", imgKey: "enterprise", showCountries: false }
      };

      function setPersona(key) {
        var copy = personas[key] || personas.student;
        document.querySelectorAll(".persona-tab").forEach(function (tab) {
          var active = tab.getAttribute("data-persona") === key;
          tab.className = "persona-tab rounded-full px-4 py-2 text-sm hairline border " + (active ? "is-active font-semibold border-forest bg-white" : "font-medium border-ink/15 bg-white/70 text-ink/70");
        });
        document.getElementById("personaTitle").textContent = copy.title;
        document.getElementById("personaBody").textContent = copy.body;
        var cta = document.getElementById("personaCta");
        cta.textContent = copy.cta;
        cta.setAttribute("href", copy.href);
        document.getElementById("personaViz").className = "viz " + copy.tone + " relative min-h-[16rem] md:min-h-[22rem]";
        var countries = document.getElementById("personaCountries");
        if (countries) countries.classList.toggle("hidden", !copy.showCountries);
        var pImg = document.getElementById("personaPhoto");
        var pUrl = resolveImage(copy.imgKey, "persona");
        if (pImg && pUrl) pImg.src = pUrl;
      }

      document.querySelectorAll(".persona-tab").forEach(function (btn) {
        btn.addEventListener("click", function () {
          setPersona(btn.getAttribute("data-persona"));
        });
      });

      var auth = document.getElementById("authModal");
      function closeAuth() {
        auth.classList.remove("is-open");
        if (!drawer.classList.contains("is-open")) document.body.style.overflow = "";
      }
      document.querySelectorAll("[data-open-auth]").forEach(function (el) {
        el.addEventListener("click", function () { setDrawer(false); auth.classList.add("is-open"); document.body.style.overflow = "hidden"; });
      });
      document.querySelectorAll("[data-close-auth]").forEach(function (el) { el.addEventListener("click", closeAuth); });
      auth.addEventListener("click", function (e) { if (e.target === auth) closeAuth(); });
      document.addEventListener("keydown", function (e) { if (e.key === "Escape") { closeAuth(); setDrawer(false); } });

      var authMode = "signin";
      function setAuthMode(mode) {
        authMode = mode;
        var register = mode === "register";
        document.getElementById("nameField").classList.toggle("hidden", !register);
        document.getElementById("nameField").querySelector("input").required = register;
        document.getElementById("authTitle").textContent = register ? "Create your account" : "Welcome back";
        document.getElementById("authSubmit").textContent = register ? "Create Account" : "Sign In";
        document.getElementById("tabSignin").className = register ? "rounded-full py-2 text-sm font-semibold text-ink/60" : "rounded-full bg-forest py-2 text-sm font-semibold text-ivory";
        document.getElementById("tabRegister").className = register ? "rounded-full bg-forest py-2 text-sm font-semibold text-ivory" : "rounded-full py-2 text-sm font-semibold text-ink/60";
        document.getElementById("authMsg").classList.add("hidden");
      }
      document.getElementById("tabSignin").addEventListener("click", function () { setAuthMode("signin"); });
      document.getElementById("tabRegister").addEventListener("click", function () { setAuthMode("register"); });
      document.getElementById("authForm").addEventListener("submit", function (e) {
        e.preventDefault();
        var msg = document.getElementById("authMsg");
        msg.textContent = authMode === "register" ? "Account created for this preview. Continue with your pathway." : "Signed in for this preview.";
        msg.classList.remove("hidden");
      });
      document.getElementById("googleSso").addEventListener("click", function () {
        var msg = document.getElementById("authMsg");
        msg.textContent = "Google SSO is ready for production OAuth. Continue with email in this preview.";
        msg.classList.remove("hidden");
      });

      var visual = document.getElementById("heroVisual");
      if (visual && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        visual.addEventListener("pointermove", function (e) {
          var rect = visual.getBoundingClientRect();
          var x = (e.clientX - rect.left) / rect.width - 0.5;
          var y = (e.clientY - rect.top) / rect.height - 0.5;
          visual.style.transform = "perspective(900px) rotateY(" + (x * 7) + "deg) rotateX(" + (-y * 7) + "deg)";
        });
        visual.addEventListener("pointerleave", function () { visual.style.transform = ""; });
      }

      var reveals = document.querySelectorAll(".reveal");
      if ("IntersectionObserver" in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) { entry.target.classList.add("is-visible"); io.unobserve(entry.target); }
          });
        }, { threshold: 0.12 });
        reveals.forEach(function (el) { io.observe(el); });
      } else {
        reveals.forEach(function (el) { el.classList.add("is-visible"); });
      }

      applyHomeImages();
      setPersona("student");
      routeFromHash();
    })();
  </script>
  <?php wp_footer(); ?>
</body>
</html>