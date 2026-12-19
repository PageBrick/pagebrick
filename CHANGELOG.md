# Changelog

Versions follow [semantic versioning](https://semver.org/). Within API version 1, nothing in [core/api.php](core/api.php) is removed or changed ([docs/en/compatibility.md](docs/en/compatibility.md)). Any change to the HTML the core prints for themes is listed under **HTML changes**.

## 1.13.0

- **Italian.** The panel, the installer, the default theme and the two official plugins now speak Italian, from a community contribution ([pull request 21](https://github.com/PageBrick/pagebrick/pull/21), by mrCabez). It is a language like the other three: the installer offers it, a person picks it in the panel's language menu (the sign-in screen follows an Italian browser), and a site can have it as its main language or as an extra one under `/it-it`, with `og:locale` `it_IT`. A text that is still missing shows in Portuguese, as in any language. The documentation stays in Portuguese, English and Spanish.
- No change in the public API and nothing in the HTML the core prints. A site that does not use Italian prints exactly what it printed before. The default theme (1.1.1) is renewed by the update, as always.
- For developers: `PB_LOCALES` and `PB_LOCALE_PATHS` have a fourth entry. Code that loops over them (the pickers do) offers Italian by itself; code that assumed three languages should not.

## Blog plugin 1.2.1 and Contact form plugin 1.3.1

Both are official plugins, so a site that already has them gets these versions from the catalog (**Plugins → Update**). They only add their Italian texts and their Italian name and description; nothing else changes.

## 1.12.0

- **An additional catalog, for plugins and themes that are not in the public store.** **Settings → Updates → Additional catalog** (administrators), or `'extra_catalog_url'` in `config.php`, takes a second address. Its plugins and themes join the public ones with the same **Install** and **Update** buttons (a new version of an installed plugin shows on the Updates and Plugins screens within the hour), and with the same check: a package that the project's key did not sign is refused. It can add packages and nothing else: never PageBrick itself, never a package the public catalog already has, at most 50 of each. Each catalog keeps its own last good copy, so one that is down never takes the other's entries off the list. The address is a secret (whoever runs the catalog puts the site's key in it), so after saving the panel shows only its host and no message repeats it; it is asked once before it is saved. Made for an agency's closed plugins: a site that leaves it empty works exactly as before. Nothing changes in `core/api.php` or in the HTML printed for themes.

## 1.11.2

- **The panel's forms can be saved on a host whose firewall refuses what looks like an attack.** On some hosts the web server's firewall (Mod_Security) answers "Not Acceptable" to a form that carries a link to another site (a LinkedIn address in **Settings** was refused), `<script` or a few words of a database command, and nothing is saved. Every form of the panel now sends what was written as one field (`pb_form`: the fields as a query string, in base64), which the server opens before the screen reads it; the CSRF token and the files travel outside it, only a signed-in person can use it, and the sign-in screen is unchanged. The page editor's draft, preview and sections do the same, including the preview it sends as it opens. Without script in the browser the forms go as before. Nothing changes for themes, plugins or the public site. Checked in a real browser behind the OWASP Core Rule Set at paranoia levels 1 and 2. A plugin screen that sends a form with a script of its own can build the body with `window.pbSeal(formData)`.

## 1.11.1

- **The Path Ranker box can be saved on a host whose firewall refuses `<script`.** On some hosts the web server's firewall (Mod_Security) answers "Not Acceptable" to any form that carries the text `<script`, so pasting the collector's snippet in **Settings → Tracking** ended on the host's error page and nothing was saved. The panel now sends that box with its `<` and `>` written as the quotation marks `‹` and `›`, and PageBrick writes them back before it checks anything: the snippet is checked exactly as before (one `<script>`, its address, its key), and the box still shows the tag as PageBrick wrote it. Without script in the browser the text goes as typed. Nothing else changes.

## 1.11.0

- **The Path Ranker behaviour collector, from the panel.** **Settings → Tracking** has a new field, **Behaviour collector (Path Ranker)**, for the snippet that Path Ranker gives for each domain (under Integrations): `<script src="https://…/pr-collect.js" data-site="…" data-key="…" defer></script>`. It goes into every public page, so it is checked strictly: it must be exactly one `<script>` whose `src` is https (http only for localhost) and ends in `/pr-collect.js`, with a `data-key`; `data-site` is optional, and no other attribute is accepted (no `onload`, no `type`…). PageBrick takes the three values out and writes the tag again, escaped, always deferred: what was typed is never printed back. Anything else (another script, loose HTML, code inside the tag) is refused with a message, and nothing is saved.
- **Only where it should be.** In the `<head>` of public pages of a live site, for people who are not signed in to the panel; never in the panel, the editor or a preview. An empty field prints nothing. The collector uses no cookies (Path Ranker says so, and that it respects Do Not Track and Global Privacy Control), so it does not wait for the cookie notice of Google and Meta.
- For developers: new option `track_pathranker` (the three checked values, checked again whenever the tag is written). No change in the public API and no new table.

## 1.10.0

- **Google Analytics 4 and the Meta pixel, from the panel.** **Settings → Tracking** (administrators) has a field for the GA4 measurement ID (`G-…`) and one for the Meta pixel number. Only the code: PageBrick writes the official snippet itself (checked before it is saved: an old `UA-…` or a Tag Manager `GTM-…` code is refused with a plain explanation), and it comes out through `pb_head()` and `pb_footer()`, which every theme already calls, so no theme has to change.
- **The visitor is asked first, by default.** A plain "Accept / Decline" notice (HTML with inline styles, like the bars) appears, Google and Meta are loaded only after "Accept", and the choice is kept in the browser. The switch **Ask for the visitor's consent** can be turned off, for a site that already has another cookie-notice tool; the screen then warns that the law (the LGPD, for one) usually asks for consent. A theme or plugin can draw its own notice with the new `consent_html` filter; any element with `data-pb-consent="yes"` or `"no"` is a button, and `data-pb-consent="ask"` on a link shows the notice again.
- **Nobody signed in to the panel is counted, and nothing is counted while the site is not live** (under construction or in maintenance). A preview is not counted either.
- **The contact form counts as a lead.** New function `pb_track($event, $once = '')` (only `'lead'` exists: `generate_lead` in Google, `Lead` in Meta); the Contact form plugin 1.3.0 uses it when a message was stored, with a signed mark in the thank-you address, so a reload, a typed-by-hand `?enviado=1` or a robot counts nothing.
- **HTML changes.** A site with no code saved prints exactly what it printed before. With a code saved, `pb_head()` and `pb_footer()` also print the snippet and, by default, the notice. The promise "the core adds no JavaScript and no cookies" now has the owner's own exception, said in the themes guide and in the README.
- For developers: new function `pb_track()` and new filter `consent_html` in the public API (additions only); options `track_ga4`, `track_meta`, `track_consent`.

## Contact form plugin 1.3.0

It is an official plugin, so a site that already has it gets this version from the catalog (**Plugins → Update**). It reports each stored message as a lead to `pb_track()` (PageBrick 1.10.0 or newer; on an older one nothing happens). The thank-you address now carries `&l=` with a signed mark. Nothing else changes.

## 1.9.0

The panel now says what is easy to forget when a site opens to everybody. It only says: nothing is changed on its own, and nothing in the HTML of the site changes.

- **A card on the dashboard, "Before you announce the site".** While the site is live (**No ar**), an administrator sees the published pages that still carry the example text the installer wrote ("Say here, in one sentence, what your company does…", the privacy-policy template with its [brackets]). Each one has **Edit**, **Turn into a draft** (not offered for the home page, which has to stay published) and **Leave it as it is**, which is remembered for that page. The example text is recognised in Portuguese, English and Spanish whatever the panel's language is, and a page counts as done as soon as the example sentences are gone from it. Pages the installer did not write are never listed. Nothing is said while the site is under construction or in maintenance.
- **The same card says when the site still opens without the padlock.** If nothing makes it open only over https (the rules of **Settings → Address and languages → Secure connection**), the card says so, with **Use https only** (it goes to that card) and **Leave it as it is**, for the sites whose host or CDN already does it. The host can answer on http:// and on the address without www with the same page until someone sets this up; the notice is the reminder.
- **A line in the bell for each thing** ("There are 5 pages on the air with example text", "The site still opens without the padlock (https)"), for administrators only.
- For developers: a new option `launch_ack` (what the owner said is fine) and `sample_texts` (the example sentences, rebuilt once per version). No new table or column, and no change to the public API.

## 1.8.0

Two things the PageSpeed test of a PageBrick site complained about.

- **A switch for the browser cache of the site's files.** A host that sends no `Cache-Control` makes the browser download the photos, fonts, styles and scripts again at every visit. **Settings → Address and languages → Speed: file cache** puts a few lines at the end of `.htaccess` (a week for pictures, styles and scripts; a year for what has another address when it changes: files asked for with `?v=…`, the uploaded files and the fonts) and takes them out again. A copy of the file is kept in the backups first, the site is asked once afterwards, and the lines go out by themselves if the host answers with an error; a host without `mod_headers` ignores them. A new installation already carries them. The update never touches `.htaccess`, so a site installed before gets them only by pressing the button. If the file cannot be written, the card shows the lines to paste.
- **Photos come in three sizes, and a theme can ask for the right one.** Every photo sent now also keeps a 960-pixel copy (besides the 480 thumbnail and the full one, up to 1920), and `->img(sizes: '…')` prints a `srcset` so a phone downloads the middle or the small one instead of the large one. The default theme and the core's own sections (photo with text, cards, gallery) use it. **Media** offers **Redo the sizes** for the photos sent before this version (12 at a time, one click each).
- **HTML changes.** `img()` got a fourth optional argument, `$sizes`. Without it the `<img>` is byte for byte the one of 1.7.1, so a theme prints the same HTML until its author passes `sizes`. The default theme's hero, about, page and services pictures, and the core's photo with text, cards and gallery sections now print `srcset` and `sizes` (`sizes="auto, 100vw"` for the ones below the first screen, `100vw` for the full-width ones at the top) when the photo has a smaller copy. Nothing else in the printed HTML changes.
- For developers: new optional trailing parameter of `PbValue::img()` (nothing in the public API is removed or changed). Internal helpers `pb_htaccess_block()`, `pb_cache_*()` and `pb_media_*mid*()` are not part of the API.

## 1.7.1

- **The panel is kept out of `/robots.txt` on every site.** The file said only "allow everything"; it now starts with `Disallow: /admin/` (and `/admin$`, the bare address, for the readers that know the end mark) before `Allow: /`, so readers that take the first matching rule, like Python's, agree with Google's most-specific rule. A page whose address only starts with "admin" is not shut out. The panel already sent a "do not index" header; this is the same said in the place crawlers look first.
- **A theme or plugin can add lines to it** with the new `robots_txt` filter (it receives the text and returns it), with no file in the site's root; an agent with a group of its own ignores the `*` one, so such a group repeats the `Disallow` lines. A real `robots.txt` file in the site's root still wins over the generated one.

## 1.7.0

- **Messages from the contact form tell the client when they arrive.** The bell at the top of the panel, which only administrators had, is now for everyone who signs in: it says "You have 2 new messages from the contact form", and the **Messages** item of the menu gets a number beside it (the dot of the Content icon lights too). Opening the screen clears them. For this PageBrick gives plugins two filters, `panel_badges` (a number beside a plugin screen in the menu) and `panel_notices` (lines in the bell); they only add: nothing that existed changes, and a plugin that uses them on an older PageBrick just never has them asked. The administrators' own notices (an update, a plugin switched off) stay for administrators. The contact form (plugin 1.2.0, from the catalog) uses them.
- **A photo beside your name.** **My account** has a **Photo** card: choose a picture (JPG, PNG, WebP or GIF, up to 5 MB), drag it and zoom into place inside a circle, and send; what is inside the circle is what is kept, as a small square (160 pixels), and it takes the place of the initials at the top of the panel. **Remove photo** brings the initials back. It asks for no password. Without script in the browser the picture goes as it is and is cut from the centre. The file lives under `uploads/avatars/` with a random name, the one it replaces is deleted, and so is a photo whose person is deleted. One new column in the database.

## Blog plugin 1.2.0 and Contact form plugin 1.2.0

Both are official plugins, so a site that already has them gets these versions from the catalog (**Plugins → Update**).

- **The Blog and the messages of the contact form are in the Content list of the menu** (and the contact form, from 1.2.0, tells when a message arrives: a number beside **Messages** and a line in the bell, on a PageBrick 1.7.0 or newer), after Contact (a pencil and an envelope), instead of behind the Plugins icon: they are what the client opens every week. They use the two optional arguments `pb_add_admin_page()` has had since PageBrick 1.6.0; on an older PageBrick the arguments are ignored and the screens stay under Plugins, as before. Nothing else changes.

## Blog plugin 1.1.0

The Blog is an official plugin, so a site that already has it gets this one from the catalog (**Plugins → Update**), not from the PageBrick update; a new installation carries it from the next PageBrick release on.

- **The Blog imports posts and categories from a JSON file** (a new **Import** tab, administrators only). Upload the file or paste its content: everything is checked first, and one message lists what to fix (the first eight problems, with the number and title of the post); then it is written all or nothing. A post whose address already exists is skipped, so importing the same file twice changes nothing; categories that already exist are kept as they are. A post without `status` comes in as a draft, so nothing goes public by accident. The text goes through the same cleaning as the editor's. Up to 2 MB and 500 posts per file; photos are not imported. The tab offers an example file to download. No change in the public API or in the tables.

## 1.6.0

- **A plugin can put its screen in the Content list of the menu.** `pb_add_admin_page()` takes two new optional arguments at the end: `$section` (`'plugins'`, the default, or `'content'`) and `$icon` (the name of one of the panel's own icons, such as `'megaphone'`; an unknown name gives the plug). A screen the client uses every day, like a notices or events screen, can now sit beside Pages, Media, Menus and Contact instead of behind the Plugins icon. Every plugin that calls it as before is listed where it was: nothing existing changes, and a plugin that passes the new arguments to an older PageBrick is simply listed under Plugins (PHP ignores the extra arguments).

## 1.5.0

- **Add a person by name, e-mail and role, and they choose their own password.** Settings → Users: leave **Password (optional)** empty and the person gets an e-mail with a link; they open it, choose a password and go straight into the panel, with no second step. The link works once and for 7 days (the one of "I forgot my password" lasts 1 hour), only its hash is stored, and until it is used the account has a password nobody knows. Typing a password still makes the account at once, as before.
- **Pending invitations are on the list.** A person who has not chosen a password yet shows **Invitation pending**, with **Resend invitation** (the new link replaces the old one). The e-mail is written in the language of the site, whatever language the panel of the person inviting is in.
- **If the e-mail cannot go, the link comes to the screen.** The panel says so and shows the link with a **Copy the link** button, once, to send some other way, such as WhatsApp. An administrator who types a password for a pending person, or a person who uses "I forgot my password", also ends the invitation.

## 1.4.1

- **The installer puts back the `.htaccess` files an upload left out.** Many FTP and file-manager programs skip the files whose names start with a dot, and a host's own `.htaccess` (the one that picks the PHP version) can sit there instead: with no PageBrick rules in it every address of the panel was a 404 from the host, right after a finished installation. Now, from its first screen, the installer creates the missing `.htaccess` (and the two inside `content/uploads` and `content/backups`), or puts the PageBrick lines on top of the one the host made, leaving its lines as they were. If the file cannot be written, step 2 shows the lines to paste by hand, in words that fit a file manager (show hidden files, open or create `.htaccess`), and hides "Let's go" until the check turns green.
- **The last screen of the installer looks at the panel before opening it.** It tries the `/admin` address, opens the panel by itself when it answers, and, when it gets a 404, says why (the lines to paste, or "ask your host to turn on mod_rewrite and AllowOverride") with a "Try again" button, instead of ending on the host's bare 404 page.

- **The e-mail settings explain a refused login.** "SMTP Error: Could not authenticate." now says in plain words that the server refused the username or the password, and, for Titan, to turn on "Enable Titan on other apps" and turn off two-step verification; a server that cannot be reached says to check the address, the port and the security (587 with TLS, or 465 with SSL); a refused sender says to use the address of the SMTP username. The original text stays at the end of the message for whoever helps. The "SMTP server" help names Titan's (`smtp.titan.email`).
- **The test e-mail hints at SMTP when it cannot arrive.** With no SMTP set, a message sent to an address of the site's own domain stays on the server, and when that domain's mailboxes live at another service (Titan, Google, Zoho…) it is lost; the confirmation now says what to fill in when that happens.

## 1.4.0

- **A button that makes the site open only over https://.** Settings → Address and languages has a new card, **Secure connection (https)**. For a site that was installed before its domain had an SSL certificate, one click puts the redirect rules at the top of `.htaccess` (a copy of the file is kept in the backups folder first), and **Turn off** takes them out again, leaving the file exactly as it was. Opened over plain http, the page first makes the browser try the https:// address, so a certificate that is not there can never lock anyone out; the rules do not redirect a visit that a proxy or CDN says is already https (no loop with a "flexible" SSL), nor the certificate authority's own checks (`.well-known`); and the official address of the site becomes https://. If the file cannot be written, the card shows the lines to paste by hand.

## 1.3.2

- **The message about a refused request says "code or a command".** A host's security filter can refuse a form that has PHP code inside HTML (not only a command like `curl https://…`), and the panel's message named only the command. It now says "a text that looks like code or a command, such as `<?php` or `curl https://…`", and suggests changing or deleting it.

## 1.3.1

- **An update also renews the default theme.** Until now an update replaced only `core/`, `vendor/` and `index.php`, so a site that was already installed kept the files of the default theme it was born with, and the new things of a release that live in the theme (like the sections the client adds, in 1.3.0) never reached it. The default theme is PageBrick's own (it is what a site falls back to when its theme breaks), so it now travels with the core: every release carries a copy in `core/default-theme/`, and the first request after an update, before the pages are checked, puts it in `content/themes/default`. What was there is kept in the backups (**Themes** can put it back), and the automatic undo and **Back to the previous version** bring it back too. It is renewed even when the update was applied by an older version, because `core/` always comes along. Only the theme called "default" is renewed: to change it, copy its folder under another name ([docs](docs/en/themes.md)).
- **A clear message when the host refuses what the panel sends.** Some hosts' security filters refuse a form with a text that looks like a command (for example `curl https://…`), answering "Not Acceptable" with no explanation. The page beside the form, the draft that saves itself and the new sections now say that the host refused the request, with its error code and the likely cause, instead of showing the error page or "no connection".

## 1.3.0

- **The page editor shows the page as visitors will see it, and sections can be dragged.** Pages → a page now has the form on the left and the page itself on the right, redrawn about half a second after every change, on a computer or phone screen. The line between them can be dragged (or moved with the arrow keys, a double click puts it back) to give more room to the form or to the page, and both sides follow the width they get; the choice is remembered. Both sides scroll with the design system's thin scrollbar: a line of 2px in the brick colour, with no arrows (the page beside the form always has one, even when its theme hides its own). Where the theme allows it (the default theme does, for the home page), the sections are rows in a list: drag the handle to a new place, or focus it and use the arrow keys, and the page follows at once. On the page itself, hovering a section shows its name and a handle to drag, and clicking it opens its fields. A theme chooses which sections can move ([docs/en/themes.md](docs/en/themes.md#letting-the-client-reorder-the-sections)); a theme that says nothing keeps its fixed order and everything works as before.
- **The client adds sections.** In the page editor, **Add section** (and a "+" between sections, in the list and on the page itself) opens a gallery of nine kinds with a drawing of each: text, photo with text, cards, questions and answers, testimonials, call to action, numbers, photo gallery and YouTube video. A section can be moved like any other, duplicated, switched off or removed (with **Undo**); a section of the theme that holds the same thing as one of the kinds can be duplicated too. The core prints them as plain HTML with no CSS and no script and with stable class names, and a theme draws them its own way with a file in `templates/blocks/`; a theme turns them on per page type with `'blocks' => true` and prints a page with `pb_sections()`. New in the API: `pb_sections()`, `pb_block()`, `pb_youtube_id()` and `PbGroup::piece()`/`type()`; the content API gives `blocks`. A page that never chose an order no longer stores one (it is "the theme's own"), so its draft equals the page.
- **The sign-in pages have a wall of bricks fading into the background**, in the colour of the text: dark lines on the light theme, light lines on the dark one.
- **The page beside the form follows almost at once.** A section that is moved shows its new place in about a hundredth of a second, with no page loaded; typing shows in about a quarter of a second, because only the sections that changed are replaced in the page that is already there (the rest keeps its scroll and its pictures). A page that cannot be patched is loaded again behind the old one and takes its place without a flash, and a request that is no longer the latest is dropped, so the page never gets stuck on an old state. A theme can switch off what waits for a scroll to show itself while the client edits: `<html>` has class `pb-editing` in the preview.
- **Menus are a split screen too.** Pages → Menus is redone: a card for each menu with one line for each item (drag the handle, or use the arrow keys on it), a list to add a page with one click, a note on an item whose page is a draft, and the site beside it showing the menus as they are being typed, on any page of the site you choose, scrolled to the menu being edited (top or bottom). Like pages, menus save a draft by themselves and only change for visitors when you click **Publish menus**; a draft can be thrown away.
- **Draft and Publish for every page.** Nothing a person types reaches visitors until they click **Publish**. The changes of a published page save themselves as a draft a moment after each change (the bar says when), survive closing the browser, and can be thrown away (**More actions → Discard unpublished changes**); the version that was on the site goes to the history each time. A page that was never published is simply saved, as before, and **More actions** can take a published page off the site. The pages list marks the pages that have changes waiting.
- **A new text editor in the panel**, replacing the old one. It has a toolbar, a floating menu over the selected text and a "/" menu (type `/` at the start of a line to insert a heading, list, quote, divider, picture or table). New in it: **tables** (with a header row and tools to add and remove rows and columns), **dividers**, underline, strikethrough and **pictures from the media library**, which it asks you to describe for people who cannot see them. It works with the keyboard, on a phone and in light or dark. Text written with the old editor opens as it was and stays exactly as saved until someone edits it.
- **HTML changes.** Rich text can now contain `table`, `thead`, `tbody`, `tr`, `th`, `td`, `hr`, `s` and `img`. A list item or table cell with a single paragraph holds just its text, without the `<p>`. A picture's `<img>` is written by PageBrick from the media library (`alt`, `width`, `height`, lazy loading) and follows the site if it moves. Text that uses none of this is printed exactly as before. A theme should style tables and pictures inside its text ([how](docs/en/themes.md#rich-text-style-what-your-client-can-write)); the default theme already does.
- The content API gives the pictures inside rich text full addresses, so they work on another domain.
- For themes: `$page->order([...])` and `pb_section($name, $html)` (new in the API, nothing existing changes); the content API adds `section_order` to a page only when the client chose an order. Visitors get exactly the same HTML as before, in the same order, until a client moves something.
- For developers: the editor is TipTap on ProseMirror (MIT), built from [tools/editor](tools/editor) into one file (`core/assets/editor.js`); nobody needs Node to run a site.

## 1.2.3

- The front page of the repository now shows badges, a short film of the panel, the five pillars behind the update promise and a guide for contributors ([CONTRIBUTING.md](CONTRIBUTING.md)). Only texts and pictures changed; nothing in a site changes.

## 1.2.2

- **A theme sent again shows its new picture on the Themes screen.** The picture's address never changed, so the browser (or the hosting in front of the site) kept showing the old one even though the file had been replaced, and it looked as if the theme had to be sent twice. The address now carries the file's time, like the theme's CSS and scripts.

## 1.2.1

- PageBrick is now described as what it is: a simple, open-source CMS for any kind of website, for anyone to install and for developers to extend. Only the texts of the README and of the package changed; nothing in a site changes.

## 1.2.0

- PageBrick is now released under the MIT License ([LICENSE](LICENSE)): use it, change it and share it in any project, as long as the notice stays. Nothing changes for the sites that already run it: no setting, no theme and no plugin is touched by the update.

## 1.1.2

- On the Updates screen, "Continue" and "Go back to version X" now sit side by side as buttons, and after an update "Go back" names the version it will really bring back. On Themes and Plugins "Go back" is a button with an icon too, not a link.
- A new PageBrick version shows up by itself, in the bell, on the dashboard and in the side menu, within about an hour, without pressing "Check now": the check PageBrick already ran every hour now asks the catalog instead of reading a copy up to 12 hours old.
- A theme or a plugin that is sent from a .zip, installed from the catalog or put back, and PageBrick itself, are seen at once by every PHP process of the host. On hosts that run several, some visitors kept getting the old version for a few minutes after an update, which looked like an upload that did nothing until it was sent again. Now, for 15 minutes after files are replaced, every request makes PHP's code cache check the files, and the files get the time of the install.
- A .zip is sent once per install instead of on every step; when a step gets an answer that is not PageBrick's (a firewall page, a time-out), the log says the HTTP status; after a stopped install the form comes back with the file still chosen.

## 1.1.1

- The "Continue" under the steps of an install or an update (a theme, a plugin or PageBrick itself) is now a main button with an arrow, like the buttons of the rest of the panel, instead of a bare link; it takes the focus, so Enter goes on.

## 1.1.0

- A new, cleaner panel. A narrow bar of icons (Content, Plugins, Settings) with the screens of the section you are in beside it, and a header with only the PageBrick icon, the site's name and whether it is on the air, "View site", a bell for administrators (a new version, a plugin that was switched off) and the account menu. On a phone the bar and the list open from a button in the header. The sign-in screen and the installer keep the whole logo.
- The sign-in, forgot-my-password and new-password screens are redone: a card in the middle of the screen with the site's name, icons in the fields and a way back to the site, in light or dark. They do not show the PageBrick version to people who have not signed in.
- "Appearance & contact" is now two screens. **Contact** (WhatsApp, phone, e-mail, address, opening hours, social links and footer) stays under Content, for whoever edits the site, at the same address as before. **Appearance** (the site's name, logo, icon, color, font style and share image) moves to Settings and is for administrators only: editors can no longer change the look. Saving one screen never touches what the other holds. A theme can send one of its own setting groups to Appearance with `'screen' => 'appearance'`; without it the group stays in Contact, where it was (an addition: themes keep working as they are).
- The dashboard shows how many pages are published and how many are drafts, how many files are in the media library and how many languages the site has, the pages edited last and shortcuts.
- A discreet bar at the bottom of the site, only for people signed in to the panel (visitors never get it, and nothing changes in what they receive): the PageBrick brick takes them back to the panel in the same tab, and there are quick actions: edit the page being seen, reload, a live view and the site in a phone-sized window. With the live view on, the page reloads by itself a few seconds after something is saved in the panel (a page, the contact details, a menu, a photo, the appearance, a blog post), unless someone is typing on it; it can be switched off. It also says when the site is under construction or in maintenance, in place of the old strip. A theme or plugin turns it off with `pb_add_filter('admin_bar', fn() => false);`; plugins can add what they own to what the bar watches with the `live_stamp` filter (an addition to the API).
- Light, dark or the system's, chosen in the account menu with three icons (sun, moon and a computer screen). The system's is where everyone starts, and it follows the computer on its own; the choice is kept with the account and never handed to the next person on a shared computer.
- Plugins keep working as they were: their screens appear under the Plugins section, and the colors and classes they draw with (`--bg`, `--card`, `--accent`, `.card`, `.help`, `.badge`…) are all still there. Nothing changes in the database or in what the site shows visitors.
- Easier to use: a "skip to content" link, headings and names for what a screen reader reads, colors checked in both themes, and link-like buttons large enough to tap.

## 1.0.6

- The page editor fits a phone's width: on pages with a rich text field, the toolbar no longer makes the whole page wider than the screen (the browser zoomed out and the text turned tiny); its buttons wrap instead.

## 1.0.5

- E-mails now leave from `no-reply@yourdomain` unless a sender is set in Settings → E-mail.
- Plugins have their own icon in the top bar (a plug), apart from the gear: their screens are listed there, for whoever each plugin allows. Editors can use plugin screens and plugin settings; only administrators install, switch on and off, update and delete plugins ("Manage plugins" in that same menu).
- Each person's preferences are kept with their account and follow them to any browser: the light/dark choice (new) and the panel's language. A new person starts in the site's language. What a browser remembers is never handed to the next person who signs in on it (whoever chose dark before 1.0.5 chooses once more).
- The installer's language choices line up (the round button sat in the middle of each box).
- For plugins (API, only additions): `pb_http()` makes a request to another service (https only, with headers, an optional POST body, a size limit, and a way for tests to answer instead of the network).

## 1.0.4

- Sending a theme or plugin (.zip), updating one or installing one from the catalog shows each step as it happens, like PageBrick's own updates: sending or downloading, checking the signature or the package, keeping a copy, installing and, when it's the one in use, opening every page with it. If a page breaks, the previous version is put back right there and the screen says why.
- Backups made in the same second are told apart by version, so "Roll back" always takes the newest.

## 1.0.3

- The panel's language is independent of the site's: each account has its own (set when it is made, changed with the new globe in the top bar or in My account), and "the same as the site" is gone. Accounts that never chose one keep the language they saw. The sign-in screen follows the browser's language.
- Importing a theme's content written in another language offers "Import and make English the site's language": one click, and the panel stays as it is.
- Updating PageBrick on the Updates screen shows each step as it really happens (download, signature, copy, swap, every page opened), like the demo on pagebrick.org.
- Automatic updates also hand the page over first on LiteSpeed servers (as on PHP-FPM), so no visitor waits for the check or the update. Settings → Updates says whether this server makes a visitor wait.

## 1.0.2

- Password fields have an eye: open to show the password, closed to hide it again (sign-in, account, users, e-mail, installer).
- Changing the site's main language no longer changes the panel's: whoever never picked a panel language keeps the one they had.
- Ready-made content can say which language it is written in (`'locale' => 'en'`); importing it on a site with another main language is refused with a clear message, instead of putting English texts where the Portuguese ones belong.
- Themes that can't be deleted say why: the active one (activate another first) and the default one (the safety net).

## 1.0.1

- The dashboard announces new versions, and the gear icon gets a dot. Settings → Updates chooses how PageBrick updates: manual, automatic for fixes only (1.0.x, the default) or automatic for everything. An automatic update has the same backup, page check and undo as the button, never retries a version that was undone, and e-mails the administrators. It runs after a request, at most once an hour.
- Settings move behind a gear icon (administrators only): Address and languages, Themes, Plugins, Updates, E-mail, Users.
- The site's official address can be changed (to https:// after installing without a certificate).
- The main language can change after installing: ready-made content finds the pages at their old addresses (/sobre on a site switched to English) and moves them, instead of making copies.

## 1.0.0

First public version.

- Step-by-step installer (language, server check, database with readable errors, site), in Portuguese, English or Spanish, with a finished example site.
- Pages with fields, hideable sections, history, drafts and preview; media library with WebP; menus; SEO basics.
- "Forgot my password" on the sign-in screen: an e-mailed link that works once, for one hour (only its hash is stored), with the same answer whether the e-mail has an account or not.
- Sites in more than one language: extra languages under /pt-br, /es-es or /en-us, page translations, translated menus and Appearance & contact texts, `hreflang` tags, and `pb_language_links()` for themes.
- Light/dark switch in the panel header (remembered per browser; follows the system until used).
- Default theme; themes as packages with preview, test before activation and circuit breaker.
- Plugins with hooks, slots, routes, panel screens, settings and their own tables; circuit breakers and safe mode.
- Official plugins: contact form and blog with categories.
- Signed catalog, .zip upload, backups, roll back, automatic undo of broken updates, and core updates that check the whole site.
- Themes can replace any template or stylesheet a plugin shows on the site, and bring ready-made content (`demo.php`) with translations, which can also turn a standard page into another one (`'replaces'`).
- "Under construction" and "Maintenance" switches on the dashboard; themes can draw the notice in `templates/closed.php`.
- Content API (JSON) for headless front ends: `/api/v1/site`, `/api/v1/pages`, `/api/v1/pages/{slug}` and, with the Blog, `/api/v1/blog`.
- Public API version 1 frozen in `tests/fixtures/api-v1.json`.
