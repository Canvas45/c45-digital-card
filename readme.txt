=== C45 Digital Card ===
Version: 1.0.1
Requires at least: 6.0
Requires PHP: 7.4

A digital business card for WordPress. Each card gets its own mobile page (yoursite.com/card/your-name/)
and a QR code. Scanning the code opens the page, and "Save contact" adds you to the person's phone
with your photo, phone, email, website, booking link and social profiles.

== Setup ==
1. Plugins > Add New > Upload Plugin, choose the zip, then Activate.
2. Go to Digital Cards > Add New Card.
3. Type the card name at the top (it sets the web address, e.g. /card/sheila-mcrae/). Set it once and leave it,
   because changing it can change the address your printed QR codes point to.
4. Fill in your details, choose a headshot and logo, pick your brand color, then Publish.
5. In the "QR code" box on the right, download the SVG (for print) or PNG (for screens and email signatures).

== Using it ==
- Edit your details anytime. The QR code doesn't change, so printed cards keep working.
- In person: open your card page on your phone and tap "Show QR code" for the other person to scan.
- Leads from the "Share your info with me" form are emailed to you and saved under Digital Cards > Leads.
  The site needs working email (an SMTP plugin, which most of your sites already have).
- Optional: add a GA4 Measurement ID to track views, save_contact, book_click and lead_submit.
- "Test contact file" in the cards list downloads the .vcf so you can check what gets saved.

== Clients later ==
Each card is its own entry, so add a card per person, or install the plugin on a client's own site.

== Caching ==
If a caching plugin is on, exclude "?vcard=1" from the cache (most skip query strings by default).
