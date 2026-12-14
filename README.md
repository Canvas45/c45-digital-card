# C45 Digital Card

A digital business card plugin for WordPress, made by [Canvas 45 Web Design](https://canvas45webdesign.com).

Each card gets its own mobile page (`yoursite.com/card/their-name/`) and a QR code. Scanning the code or tapping an NFC card opens the page, and **Save contact** adds the person to the visitor's phone with their photo, phone, email, website, booking link and social profiles.

Built for web designers who want to give clients a digital card that lives on the client's own site, with no app and no monthly subscription.

## Features

- Mobile card page with Save contact, Call, Text, Email, Website, booking button and social links
- QR code download (SVG for print, PNG for screens) that never changes when details change
- Optional "Share your info with me" form: leads are emailed and saved in WordPress
- Brand color with automatic black or white button text for readability
- Light, Dim and Dark themes, plus Auto to match the visitor's phone
- Optional GA4 tracking for views, contact saves, booking clicks and leads
- **Card Editor role** so clients can log in and edit only their own card
- **Address lock** so a published card's address can't change and break printed QR codes
- Updates from this repository, shown on the Plugins screen like any other update

## Install

1. Download the zip from **Code → Download ZIP**, unzip it, rename the folder to `c45-digital-card`, and zip it again. (Or clone the repo into `wp-content/plugins/c45-digital-card`.)
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, upload the zip and activate it.
3. Go to **Digital Cards → Add New Card**, fill in the details and publish.

## Giving a client access

1. **Users → Add New**: create a user with the **Card Editor** role.
2. Open their card and choose them in the **Card owner** box, then Update.
3. When they log in, they land on their card. **Digital Cards → How to edit** has instructions written for clients.

## Notes

- The lead form needs working email on the site (an SMTP plugin).
- If a caching plugin is on, make sure `?vcard=1` and the card pages aren't served stale.
- Requires WordPress 6.0+ and PHP 7.4+.

## License

GPL-2.0-or-later. Includes [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (MIT).
