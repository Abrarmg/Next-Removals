# Next Removals WordPress Theme

This repository contains the custom WordPress theme for **Next Removals**, converted from the original React/Vite web application. It features premium styling (via Tailwind CSS utility classes) and vanilla JavaScript animations, fully responsive components, and custom page templates.

## Features

- **Performance & SEO**: Static, fast-loading, valid semantic structure, schema JSON-LD metadata for LocalBusiness and FAQ pages included directly.
- **Vibrant & Premium Aesthetics**: Responsive, interactive layouts with custom animations using CSS transitions and Lucide icons.
- **Custom WordPress Page Templates**:
  - `front-page.php`: Main home page.
  - `page-about.php`: About Us page.
  - `page-services.php`: Services catalog.
  - `page-areas-covered.php`: Location targeting landing page.
  - `page-contact.php`: Get a quote / Contact page.
  - `page-faq.php`: FAQs.
  - **Service-Specific Templates**:
    - `page-house-removals.php` (House Removals)
    - `page-packing-services.php` (Packing Services)
    - `page-commercial-moving.php` (Commercial Moving)
    - `page-furniture-moving.php` (Furniture Moving)
    - `page-same-day-removals.php` (Same Day Removal)
    - `page-man-and-van.php` (Man & Van Manchester)
  - **Location-Specific Templates**:
    - `page-removals-salford.php`
    - `page-removals-stockport.php`
    - `page-removals-altrincham.php`
    - `page-removals-bolton.php`
    - `page-removals-oldham.php`

## Installation

1. **Download/Clone the Theme**:
   Download the zip file of this repository or clone it directly into your WordPress theme directory:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/Abrarmg/Next-Removals.git next-removals
   ```

2. **Activate the Theme**:
   - Go to your WordPress Admin Dashboard.
   - Navigate to **Appearance > Themes**.
   - Find **Next Removals** and click **Activate**.

3. **Configure Navigation Menus**:
   - Go to **Appearance > Menus**.
   - Create a menu named "Primary Menu" and assign it to the **Primary Menu** display location.
   - Add links to your pages (e.g. Home, About Us, Services, FAQ, Contact).

4. **Set Up the Home Page**:
   - Go to **Pages > Add New** and create a page named `Home`.
   - Go to **Settings > Reading**.
   - Set **Your homepage displays** to **A static page**.
   - Choose `Home` as your Homepage.

5. **Set Up Permalinks**:
   - Go to **Settings > Permalinks**.
   - Choose **Post name** (e.g., `/%postname%/`) to ensure clean URLs matching the template file names (e.g., `/about/`, `/contact/`, `/house-removals/`).
