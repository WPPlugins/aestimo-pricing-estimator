=== Aestimo Pricing Estimator ===
Contributors: aestimo
Tags: pricing calculator, bookkeeping, payroll, quote, lead generation
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A pricing estimator for bookkeeping and payroll firms. Prospects see a monthly price range based on your rates and send you their details.

== Description ==

Most bookkeeping and payroll firms hide their prices, so prospects either guess or leave. Aestimo puts a short pricing estimator on your website instead.

Prospects answer a few questions (payroll, bookkeeping, number of employees, pay frequency, provinces or states, monthly transactions, bank and card accounts) and instantly see an estimated monthly price range built from **your own rates**. If they want it by email, they leave their name and email, and you get the lead straight away.

* **Your rates, never shown.** Prospects see a range, not your rate card. Your rates stay on Aestimo's server.
* **A range, not a quote.** Every estimate clearly says the final price is confirmed after you review their payroll and books.
* **Your brand.** Your firm name and brand colour, in USD or CAD.
* **Leads by email.** Each request goes to your inbox and your Aestimo dashboard.
* **Works with any theme.** The estimator is isolated from your theme's styles, so it looks the same everywhere and won't break your layout.

This plugin is a connector: it adds the estimator to your pages with a block or a shortcode. You set up your rates and branding in your Aestimo account at [getaestimo.com](https://getaestimo.com/). New accounts get a 14-day free trial; after that there is a free plan (up to 5 leads a month) and paid plans for unlimited leads.

= How to use =

1. Create your Aestimo account at [getaestimo.com/app](https://getaestimo.com/app/) and set your rates.
2. In WordPress, go to **Settings > Aestimo** and enter your firm code (shown in your Aestimo dashboard).
3. Add the **Aestimo Pricing Estimator** block to any page, or paste the shortcode `[aestimo]`.

To show a different firm's estimator on one page (for agencies managing several firms), use `[aestimo firm="their-firm-code"]` or set the code in the block's settings.

== External services ==

This plugin connects to the Aestimo service, operated by 14430948 Canada Inc. at getaestimo.com, to show the pricing estimator. It is needed for the plugin to work.

* **When:** on any page where you place the Aestimo block or shortcode, the visitor's browser loads the estimator script from `https://getaestimo.com/w.js`. No connection is made on pages without the estimator, and the plugin makes no connections from your server.
* **What is sent:** to load the estimator, your firm code and the standard information any browser sends when loading a file (such as IP address and browser type). As the visitor uses the estimator, their answers (services, employee count, pay frequency, provinces or states, transaction range, number of accounts) are sent to calculate the price range. Only if the visitor chooses to receive the estimate by email are their name, email address, optional company name, and the page address sent, so the estimate can be emailed to them and the lead delivered to you.
* **What is not done:** the estimator sets no cookies and includes no advertising or analytics tracking.

Aestimo [Terms of Service](https://getaestimo.com/terms) and [Privacy Policy](https://getaestimo.com/privacy).

== Installation ==

1. In WordPress, go to **Plugins > Add New**, search for "Aestimo Pricing Estimator", then install and activate it. (Or upload the plugin folder to `/wp-content/plugins/` and activate it.)
2. Go to **Settings > Aestimo** and enter your firm code.
3. Add the **Aestimo Pricing Estimator** block, or the `[aestimo]` shortcode, to a page.

== Frequently Asked Questions ==

= Do I need an Aestimo account? =

Yes. The estimator uses the rates and branding you set in Aestimo. You can [start a free trial](https://getaestimo.com/app/) with no card.

= Where do I find my firm code? =

In your Aestimo dashboard, under "Add it to your website". It's the `data-firm` value in the embed code, for example `smith-bookkeeping`.

= Can prospects see my rates? =

No. They only see the estimated range and rounded line items.

= Will it slow my site down? =

The estimator script is small and loads asynchronously, so it doesn't hold up the rest of your page. It loads only on pages where you've placed it.

= Can I use it with page builders like Elementor or Divi? =

Yes. Use the `[aestimo]` shortcode in a shortcode or text module.

= Can I put more than one estimator on a page? =

Yes. Each block or shortcode shows its own estimator.

= Who sees the leads? =

Leads are emailed to the address set in your Aestimo account and listed in your Aestimo dashboard. They are not stored in your WordPress database.

== Screenshots ==

1. The estimator on a firm's pricing page.
2. Settings > Aestimo: enter your firm code.
3. The Aestimo Pricing Estimator block in the editor.

== Changelog ==

= 1.0.0 =
* First release: block, shortcode, and settings page.

== Upgrade Notice ==

= 1.0.0 =
First release.
