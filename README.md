<p align="center">
  <img src="Munches/images/munches-icon.png" alt="Munches logo" width="110">
</p>

<h1 align="center">Munches</h1>

<p align="center"><em>Bring the bunch. Let’s munch.</em></p>

<p align="center">
  <a href="https://munches.byethost7.com/"><strong>Live site</strong></a> ·
  <a href="https://munches.byethost7.com/Students_Profiles/nour-damouny.html">Nour Damouny</a> ·
  <a href="https://munches.byethost7.com/Students_Profiles/noya-krispin.html">Noya Krispin</a>
</p>

---

## Live site

- **Website:** https://munches.byethost7.com/
- **Nour Damouny's page:** https://munches.byethost7.com/Students_Profiles/nour-damouny.html
- **Noya Krispin's page:** https://munches.byethost7.com/Students_Profiles/noya-krispin.html

## Overview

Munches is a casual restaurant in downtown Haifa where friends and families can meet for a bite or share a meal. It serves smash burgers, hot honey crispy chicken, toasted wraps, wings and sides, to eat in, pick up or have delivered.

The website brings the restaurant online: visitors can get to know the place, see the food and opening hours, and will be able to order for pickup or delivery, book a table and ask about events. Payment is by cash or card on pickup or delivery. The website does not take online payments.

This is our project for the Integrative Software Engineering Workshop at Ruppin Academic Center.

## Website structure

### Navigation

Home · Menu · Reservations · Contact &nbsp;|&nbsp; Bag · Sign In

Sign In will change to My Account once a customer is signed in. Links to pages that are not built yet are inactive.

### Pages

| Page | File | What it holds | Status |
|---|---|---|---|
| Home | `index.php` | Video, featured food, about, opening hours, contact | Complete |
| Menu | `menu.php` | The full menu by category, with search | Local preview |
| Bag | `order.php` | Bag layout and totals | Local preview |
| My Account | `account.php` | Sign in, create account, order history, reservations and saved details | Local preview |
| Reservations | `reservations.php` | Interactive seating plan and party size selection | Local preview |
| Contact & Events | `contact.php` | Questions, feedback and event requests | Local preview |

### Home page layout

1. **Header:** logo and main navigation
2. **Opening section:** slogan and food video
3. **Featured food:** eight items with category filters
4. **About Munches:** the restaurant and its opening hours
5. **Footer:** opening hours, contact details and links to our profile pages

## File structure

```
.
├── index.php                      Home page
├── README.md
├── Munches/                        Restaurant site files
│   ├── menu.php, order.php         Menu and Bag
│   ├── catalog.php                 Items, prices and options
│   ├── header.php, footer.php      Shared navigation and footer
│   ├── menu-item.php               Home and Menu cards
│   ├── item-dialog.php             Shared item options
│   ├── css/                        Styles and responsive layout
│   ├── js/                         Filters, options and totals
│   ├── images/                     Logo, food and restaurant pictures
│   │   └── toppings/               Ingredient and sauce pictures
│   └── media/
│       └── munches-promo.mp4       Food video
└── Students_Profiles/              Personal pages
    ├── nour-damouny.html
    ├── noya-krispin.html
    ├── css/Students_Profiles.css
    ├── js/Students_Profiles.js
    └── images/
```

## Database structure *(planned)*

One MySQL database with five tables. The menu and the seating plan will be kept in PHP.

| Table | Stores | Linked to |
|---|---|---|
| `customers` | Account details, saved address and preferred payment | |
| `orders` | Each order, with pickup or delivery details and total | `customers` |
| `order_items` | The food in each order, with its price and quantity | `orders` |
| `order_item_choices` | Extras and changes for each item | `order_items` |
| `reservations` | Table, date, time and party size | `customers` |

## Technology

| Technology | Role |
|---|---|
| HTML | Page structure and forms |
| CSS | Visual design and responsive layout |
| JavaScript | Interactive features and price calculation |
| PHP and planned MySQL | Orders, accounts and reservations |

## Getting started

### Run locally

```bash
git clone https://github.com/VDD307/ISEW.git
```

Use a PHP web server with only `index.php`, `Munches/` and `Students_Profiles/` in its document root. Open the server address in a browser. No database is required for the current layouts.

### Deploy

Upload `index.php`, `Munches/` and `Students_Profiles/` to the `htdocs` directory of the web host.

### Database

The current layouts run without a database. Bag storage, checkout and SQL setup are pending.

## Team

| Contribution | Team member |
|---|---|
| Architecture | Nour Damouny and Noya Krispin |
| Home page | Nour Damouny |
| Student profile pages | Noya Krispin |

---

<sub>Munches is a fictional restaurant. Its phone number, prices and opening hours are for demonstration only.</sub>
