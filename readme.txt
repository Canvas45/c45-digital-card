=== C45 Digital Card ===
Version: 1.2.1
Stable tag: 1.2.1
Requires at least: 6.0
Requires PHP: 7.4

A digital business card for WordPress. Each card gets its own mobile page (yoursite.com/card/your-name/)
and a QR code. Scanning the code opens the page, and "Save contact" adds you to the person's phone
with your photo, phone, email, website, booking link and social profiles.

== Setup ==
1. Plugins > Add New > Upload Plugin, choose the zip, then Activate.
2. Go to Digital Cards > Add New Card.
3. Type the card name at the top (it sets the web address, e.g. /card/sheila-mcrae/). Once the card is
   published, the address is locked for everyone except administrators, so printed QR codes keep working.
4. Fill in your details, choose a headshot and logo, pick your brand color and theme (Light, Dim, Dark or Auto), then Publish.
5. In the "QR code" box on the right, download the SVG (for print) or PNG (for screens and email signatures).

== Using it ==
- Edit your details anytime. The QR code doesn't change, so printed cards keep working.
- In person: open your card page on your phone and tap "Show QR code" for the other person to scan.
- Leads from the "Share your info with me" form are emailed to you and saved under Digital Cards > Leads.
  The site needs working email (an SMTP plugin, which most of your sites already have).
- Optional: add a GA4 Measurement ID to track views, save_contact, book_click and lead_submit.
- "Test contact file" in the cards list downloads the .vcf so you can check what gets saved.

== Client logins ==
1. Users > Add New: create a user for the client with the "Card Editor" role.
2. Open their card and pick them in the "Card owner" box on the right, then Update.
3. When they log in, they go straight to their card. They can change their details, headshot, logo
   and color, and download their QR code. They can't create or delete cards, change the address,
   see other cards, see leads, or edit anything else on the site.
4. Digital Cards > How to edit has short instructions written for clients.
Give clients a Card Editor login for card changes, even if they also have an administrator login,
because administrators can still change the card address.

== Updates ==
Sites check GitHub (Canvas45/c45-digital-card) for new versions and show them on the Plugins screen
like any other update. To release one:
1. Raise the Version line in c45-digital-card.php and the Stable tag here, and merge that into main
   through a pull request.
2. On GitHub, open a new pull request from main into stable ("base: stable", "compare: main"),
   then merge it. Both branches are protected, so changes only go in through pull requests.
Sites only follow "stable", so work in progress on main never reaches them.
If the repository is ever made private, each site needs a read-only GitHub token in wp-config.php:
  define( 'C45DC_GITHUB_TOKEN', 'github_pat_...' );

== Caching ==
If a caching plugin is on, exclude "?vcard=1" from the cache (most skip query strings by default).

== Changelog ==
= 1.2.1 =
* Security: leads (visitor names, emails and phone numbers) are now visible to administrators only.
* Security: the lead form's spam limit reads the visitor's real IP address behind Cloudflare, and ignores a faked header from anyone else.
* Security: card users can only put images they uploaded themselves on a card.
= 1.2.0 =
* New Theme setting: Light, Dim, Dark, or Auto (follows the visitor's phone). Existing cards stay Light.
= 1.1.1 =
* Card pages are hidden from search engines (robots noindex tag and header) and left out of the WordPress, Yoast and Rank Math sitemaps.
= 1.1.0 =
* Card address locks once a card is published (administrators can still change it, with a warning).
* New Card Editor role so clients can edit only their own card.
* "Card owner" box to assign a card to a user, and a "How to edit" help page.
* Updates from GitHub (the stable branch).
= 1.0.1 =
* Larger logo on the card.
= 1.0.0 =
* First version.
