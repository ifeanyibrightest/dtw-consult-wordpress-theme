### DTW Consult Platform · Multi-Funnel Lead Engine · CRM & Auth Infrastructure

*A custom WordPress Astra child theme engineered for DTW Consult to unify multi-funnel lead generation, automated FluentCRM segmentation, and modal-based user authentication. Built with clean PHP 8+ AJAX endpoints, zero-reload Fetch pipelines, and structured administrative alerting.*

---

### 🚀 Core Architecture & Capabilities

* **Multi-Funnel Lead Capture Pipeline** — Intercepts `.crm-form` submissions asynchronously over `admin-ajax.php` (`dtw_capture_inquiry`) using Vanilla JS Fetch requests, eliminating page reloads and preserving user flow across landing funnels.
* **Automated FluentCRM List & Tag Routing** — Evaluates incoming `source`, `goal`, `country`, and `exam` payloads to route contacts into five targeted FluentCRM lists (`Study Abroad`, `Exam prep & CBT`, `Tech & Workforce`, `Schools & Educators`, `General Inquiries`) while attaching persona and intent tags (`Student`, `Parent`, `Teacher`, `School`, `Professional`, `Business Owner`, `UK`, `Canada`, `JAMB`).
* **Structured CRM Activity Timeline** — Serializes secondary form metadata (target country, intake window, exam type, tech track, schedule, budget, institution, and inquiry notes) into `\FluentCrm\App\Models\SubscriberNote` records on each contact profile.
* **Modal User Authentication & Provisioning** — Powers unified `Sign In` and `Create Account` workflows (`dtw_auth_user`) using `wp_insert_user()`, `wp_signon()`, and `wp_set_auth_cookie()`, storing persona metadata (`dtw_persona_role`) and syncing new subscribers directly into FluentCRM.
* **Real-Time Administrative Alerting** — Dispatches formatted plain-text email notifications via `wp_mail()` with `Reply-To` headers bound to the lead's email address on every inquiry submission and account registration.

---

### 💻 Tech Stack

**Backend & CMS**

![PHP 8+](https://img.shields.io/badge/PHP_8+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![WordPress](https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white)
![Astra Theme](https://img.shields.io/badge/Astra_Child_Theme-5D3FD3?style=for-the-badge&logo=wordpress&logoColor=white)
![WP AJAX](https://img.shields.io/badge/WP_AJAX_API-0073AA?style=for-the-badge&logo=wordpress&logoColor=white)

**Frontend & Interaction**

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript_ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Fetch API](https://img.shields.io/badge/Fetch_API-2EA44F?style=for-the-badge&logo=json&logoColor=white)

**CRM, Data & Delivery**

![FluentCRM](https://img.shields.io/badge/FluentCRM_API-7C3AED?style=for-the-badge&logo=databricks&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![WP Mail / SMTP](https://img.shields.io/badge/WP_Mail_%2F_SMTP-D93025?style=for-the-badge&logo=gmail&logoColor=white)

---

### 📂 Repository Structure

* **`functions.php`** — Enqueues parent Astra styles, registers `dtw_capture_inquiry` and `dtw_auth_user` AJAX actions, executes FluentCRM list/tag lookups, writes contact timeline notes, and triggers `wp_mail()` notifications.
* **`page-dtw-home.php`** — Custom front-page template housing multi-persona inquiry funnels, dynamic form attributes (`data-source`), and the `Sign In` / `Create Account` authentication modal.
* **`style.css`** — Astra child theme declaration and custom stylesheet overrides.

---

### ⚙️ Deployment & Setup

* **Theme Installation** — Place the child theme files inside `/wp-content/themes/astra-child/` alongside an active **Astra** parent theme and activate in **Appearance → Themes**.
* **CRM Prerequisites** — Activate **FluentCRM** and create the matching Lists (`Study Abroad`, `Exam prep & CBT`, `Tech & Workforce`, `Schools & Educators`, `General Inquiries`) and persona/intent Tags.
* **Template & Mail Routing** — Assign **DTW Home** (`page-dtw-home.php`) to the homepage and configure **Settings → General → Administration Email Address** with an authenticated SMTP provider (such as FluentSMTP) for reliable inbox delivery.
