# Denominators Recipes 🍽️

A simple **static recipe website** (HTML/CSS/JS) built from the **HTML Codex “Restoran” Bootstrap template** and customized as **Denominators Recipes**.

The site includes:
- Main pages (Home, Menu, About, Team, Testimonials, Contact)
- Individual recipe pages (Malay + chicken recipes, etc.)
- Terms & Privacy pages
- A basic contact form that posts to `feedback.php`

---

## Pages

### Main pages
- `index.html` — Home
- `menu.html` — Menu / recipe listing
- `about.html` — About
- `team.html` — Team
- `testimonial.html` — Testimonials
- `contact.html` — Contact form (POST → `feedback.php`)
- `terms.html` — Terms
- `privacy.html` — Privacy

### Recipe pages
- `ayammasaklemakciliapi.html`
- `buttermilkchicken.html`
- `chickenchopmalaysia.html`
- `chickensatay.html`
- `eggsinanest.html`
- `honeygarlicchicken.html`
- `malaysianlaksa.html`
- `nasilemak.html`

---

## Tech Stack

- **HTML / CSS / JavaScript**
- **Bootstrap** (local: `css/bootstrap.min.css`)
- Vendor libraries (in `/lib`):
  - `animate/` + `wow/` (animations)
  - `owlcarousel/` (carousel)
  - `waypoints/` + `counterup/` (scroll counters)
  - `easing/`
  - `tempusdominus/` (assets referenced by template)

---

## Project Structure

```text
Denominators Recipes/
├─ index.html
├─ menu.html
├─ about.html
├─ team.html
├─ testimonial.html
├─ contact.html
├─ terms.html
├─ privacy.html
├─ *.html (recipe pages)
├─ feedback.php
├─ css/
│  ├─ bootstrap.min.css
│  └─ style.css
├─ js/
│  └─ main.js
├─ img/
│  └─ (images used by the site)
└─ lib/
   └─ (vendor libraries used by the template)
