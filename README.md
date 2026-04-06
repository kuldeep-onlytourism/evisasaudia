# Saudi Visa Theme

Custom WordPress child theme for a Saudi eVisa landing and application flow.

This theme is built as an Astra child theme and includes:
- A custom `front-page.php` with visa eligibility and conversion sections
- A quick form flow that routes users to the `/application/` page with prefilled query params
- Custom page and single templates for consistent layout
- Frontend behavior for navigation, form logic, region/country UI, and FAQ interactions
- A thank-you shortcode for application confirmation UX

## Theme Details

- Theme name: `Saudi Visa`
- Parent theme: `Astra`
- Author: `Only Tourism`
- Child theme stylesheet: `style.css`
- Additional frontend assets: `static.css`, `static.js`

## Requirements

- WordPress (active site)
- Astra parent theme installed and available
- This child theme activated
- WPForms (used by the application page flow in `static.js`)
- Internet access from client browser for `Choices.js` CDN assets

## Installation

1. Place this theme in:
   `wp-content/themes/visa-saudi`
2. Ensure Astra parent theme is installed.
3. Activate `Saudi Visa` from WordPress admin.
4. Set the homepage to a static page that uses the front page template behavior (`front-page.php`).
5. Create or confirm an `/application/` page containing the expected WPForms form (form id `14` in current JS logic).

## Important Behavior

- `functions.php` enqueues:
  - `style.css` (child theme styles)
  - `static.css` and `static.js` on front page/pages/single views
  - `Choices.js` CSS/JS from jsDelivr
- On front/page/single routes, Astra parent frontend styles are dequeued to let custom styles control layout.
- Template forcing:
  - Pages use this theme's `page.php`
  - Posts use this theme's `single.php`

## Shortcode

- `[visa_application_thankyou]`
  - Implemented in `inc/shortcodes.php`
  - Reads `application_number` and `total` from query string
  - Shows a thank-you summary and copy-to-clipboard action
  - Redirects to home if required values are invalid

## Project Structure

- `functions.php`: Theme bootstrap, enqueue logic, template forcing, shortcode include
- `front-page.php`: Main landing page sections and quick visa form
- `page.php`: Custom page template wrapper
- `single.php`: Custom single post template
- `404.php`: Custom not found template
- `static.css`: Main custom styles
- `static.js`: Main custom interactive logic
- `inc/all_country.php`: Country data used in eligibility UI
- `inc/shortcodes.php`: Thank-you shortcode output and validation logic
- `img/`, `src/assets/`: Logos and visual assets

## Cache Busting

Asset cache version is controlled by:

- `VISA_SAUDI_ASSET_VERSION` in `functions.php`

Increase that value when you want browsers/CDNs to fetch updated CSS/JS.

## Development Notes

- The quick form sends selected values as GET params:
  - `wpf14_185` (visa type)
  - `wpf14_5` (nationality)
  - `wpf14_217` (alternate visa condition, when applicable)
- JavaScript currently contains page-specific logic for `/application/` and WPForms field IDs used in the current implementation.

## Repository

Remote configured for this project:

- `https://github.com/kuldeep-onlytourism/evisasaudia.git`
