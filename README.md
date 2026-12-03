# DTW Consult — Custom WordPress Astra Child Theme

A custom WordPress child theme built on **Astra** for **DTW Consult**, engineered to unify multi-funnel lead generation, automated **FluentCRM** contact segmentation, and modal-based WordPress user authentication over `admin-ajax.php`.

---

## Architecture & File Structure

```text
dtw-consult-wordpress-theme/
├── functions.php        # Parent stylesheet enqueue, AJAX endpoints, FluentCRM sync & wp_mail() alerts
├── page-dtw-home.php    # Custom multi-funnel landing page template, inquiry forms & auth modal
└── style.css            # Astra child theme header and custom style overrides
