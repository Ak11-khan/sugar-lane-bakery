# Sugar Lane Bakery 🍪

A small online bakery shop made with plain HTML, CSS and JavaScript. You can browse treats, filter them, build your own cookie box and use a cart that remembers what you added.

> Practice project. Sugar Lane is a made-up bakery, and checkout does not take any payment.

![Home page](docs/screenshots/home.png)

## Features

- **Shop with filters**: Cookies, Cupcakes, Brownies, Cakes, with "Best seller" tags
- **Build your own box**: pick any 6 cookies for $15, with a progress bar. Click a cookie in the box to take it out.
- **Cart drawer**: change quantities, see the subtotal and how far you are from free delivery
- **Cart is saved** in the browser (localStorage), so it's still there after a refresh
- **Sticky header** with a Shop dropdown menu
- **Works on phones**
- **No image files**: all the treats are small SVG drawings made in `js/art.js`

## Screenshots

| Shop | Build a box | Cart |
|---|---|---|
| ![Shop](docs/screenshots/shop.png) | ![Build a box](docs/screenshots/build-a-box.png) | ![Cart](docs/screenshots/cart.png) |

## How I built it

I wanted a shop that feels fun and friendly, not plain. So I went with bold colors, thick outlines, a cookbook-style font and little hand-drawn treats. The "build your own box" idea came from how bakeries sell mixed boxes of cookies.

I built it step by step:

1. `index.html`: page sections (header, hero, shop, build a box, story, footer, cart drawer)
2. `js/products.js`: all products in one array, so the page is drawn from data
3. `js/art.js`: functions that return an SVG drawing for each type of treat
4. `js/app.js`: shop grid, filters, cart (add, change quantity, save), box builder and the popup message
5. `css/style.css`: colors as CSS variables, thick outlines and "hard" shadows for the playful look, and a phone layout at the end

### Things I learned

- Drawing the page from an array instead of writing each card by hand
- Event delegation: one click listener on the grid instead of one per button
- Saving and loading data with `localStorage` and `JSON`
- CSS Grid for the product cards, and a media query for phones

## Run it

Download or clone the repo and open `index.html` in your browser.

## Folders

```
index.html
css/style.css
js/products.js   product list
js/art.js        SVG drawings
js/app.js        shop, cart and box logic
docs/screenshots
old-version-2023/   my first e-commerce site (PHP + MySQL, March 2023)
```

The `old-version-2023` folder keeps my first version of this repo. Its newer, cleaned-up version is [grocery-store-php](https://github.com/Ak11-khan/grocery-store-php).
