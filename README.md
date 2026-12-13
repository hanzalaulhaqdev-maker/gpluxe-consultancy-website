# GPLuxe

A one-page portfolio website for a luxury communication consultant, with a cinematic video hero, a consultation request form and a private admin dashboard for incoming inquiries.

| | |
|---|---|
| **Author** | Hanzala ul haq |
| **Date** | August 2026 |
| **Built with** | PHP, MySQL, Bootstrap 5, JavaScript |

## 1. About the project

GPLuxe is the online presence of a consultant who works with luxury hotels, private events, restaurant launches and high-profile clients across Monaco, Dubai and Paris. The site has one job: to make a strong first impression and turn interest into a consultation request.

I kept the design restrained and editorial. A dark palette with gold accents, elegant serif headings and slow reveal animations set the tone. A short intro video flows into a looping one behind the opening headline. Everything lives on a single page, so a visitor can read the story, see the work and get in touch without clicking away.

## 2. What it does

### For visitors

- A full-screen hero that plays an intro video and then hands over to a seamless loop.
- An About section introducing the consultant.
- Four services: Luxury Hospitality Consulting, Private Event Curation, Restaurant Opening Strategy and VIP Lifestyle & Concierge.
- An Experience section showing selected projects.
- A Testimonials section with client quotes.
- A consultation request form with name, email, phone, service, preferred date and a message. It submits in the background and confirms on the page, with no reload.
- Smooth scrolling navigation, scroll-reveal animations and a layout that works on phones, tablets and desktops.

### For the consultant (admin dashboard)

- A password-protected dashboard.
- Summary cards for total inquiries, new requests, testimonials and portfolio items.
- A table of the 50 most recent consultation requests, each with a status: new, contacted, scheduled or completed.
- Overviews of the testimonials and portfolio entries stored in the database.

### Behind the scenes

- Every request is saved to the database and also emailed to the consultant.
- The site is built to keep working even if the database is not connected, which makes it easy to demo.

## 3. Tech stack

| Layer | What I used |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (Fetch API), Bootstrap 5, Font Awesome, Google Fonts |
| Backend | PHP, PDO with prepared statements |
| Database | MySQL / MariaDB |
| Media | Two MP4 videos for the hero, remote photos for the placeholders |
| Local server | XAMPP (or any Apache, PHP and MySQL stack) |

## 4. Folder structure

```
gpluxe/
  index.php               the whole public site
  admin/
    index.php             login and dashboard
  includes/
    config.php            database connection
    functions.php         helpers and the email notification
    submit_contact.php    form handler (returns JSON)
  assets/
    hero-intro.mp4        opening video
    hero-loop.mp4         looping background video
  database.sql            schema and sample data
```

## 5. Running it locally

1. Install XAMPP and start Apache and MySQL.
2. Copy the `gpluxe` folder into `htdocs`.
3. Open phpMyAdmin and import `database.sql`. It creates a database called `gpluxe_db` with three tables.
4. Check `includes/config.php`. The defaults are user `root` with an empty password, which is what XAMPP uses out of the box.
5. Open the site:

```
http://localhost/gpluxe/
```

The public site also loads without a database. The contact form and the admin dashboard need one.

## 6. Admin access

The dashboard is at:

```
http://localhost/gpluxe/admin/
```

Access is protected by a single password, which is set at the top of `admin/index.php`. Change it before putting the site anywhere public.

### Contact emails

Notifications are sent with PHP's `mail()` function to the address set in `includes/functions.php`. A default XAMPP install has no mail server, so nothing is delivered locally. The request is still saved to the database either way. For a live site, set the recipient address and configure your host's mail settings or an SMTP service.

## 7. Database

There are three tables.

| Table | Purpose |
|---|---|
| `contacts` | Consultation requests, with a status and timestamps |
| `testimonials` | Client quotes with name, company, rating and sort order |
| `portfolio` | Selected projects with category, location, year and scope |

## 8. Known limitations and next steps

This version is a working prototype, and a few areas are deliberately kept simple. These are the items I would tackle first before a real launch.

- **Placeholder content.** The consultant's name, biography, testimonials and projects are sample text, and the photos load from Unsplash. All of it should be replaced with real material.
- **Database-driven content.** The Experience and Testimonials sections are written directly into `index.php`. The tables and helper functions are in place, so connecting the page to them is a small step.
- **Admin features.** The dashboard is read-only. Updating an inquiry's status, and adding or editing testimonials and projects, would be the natural next additions.
- **Admin sign-in.** A single shared password is fine for a demo. A live site should use individual accounts with hashed passwords, and the logout link needs a handler.
- **Form reliability.** The form is designed to keep working when the database is unavailable, so a failed save is not reported to the visitor. The optional date field should be stored as empty when left blank.
- **Spam protection.** The form has no CAPTCHA or rate limiting.
- **Email delivery.** `mail()` needs a configured server. SMTP through a library such as PHPMailer would be more dependable.
- **Page weight.** The hero videos and remote images could be compressed and served locally.
- **No automated tests.** Everything was checked by hand.

## 9. Credits

- Bootstrap, Font Awesome and Google Fonts, loaded from public CDNs.
- Placeholder photographs from Unsplash.
