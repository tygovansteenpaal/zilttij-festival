# Golfslag Festival

A concept site for **Golfslag**, a fictional three day electronic music festival on the Dutch coast. The festival, the acts, the dates and the ticket prices are all made up.

**Live:** https://tygovansteenpaal.github.io/golfslag-festival/

![Golfslag Festival](public/images/gs-hero.jpg)

## Stack

- **Laravel 13** with Blade views and a single controller
- **Vite** for the CSS and JavaScript (plain ES modules, no framework)
- **GitHub Actions** renders every route to static HTML and deploys it to GitHub Pages

## Features

- Line-up reel: hover an act to swap the full screen photo, tint and details panel
- A page per act at `/lineup/{slug}`, with a link to the next act
- Animated gradient background on a canvas
- Staircase of act photos that builds while you scroll
- Counters, stage cards, ticket tiers and a genre marquee
- Works on phones

## Project structure

```
app/
  Console/Commands/ExportSite.php   renders all routes to dist/
  Http/Controllers/FestivalController.php
config/festival.php                 all festival content (acts, stages, tickets)
resources/
  views/layouts/app.blade.php
  views/partials/                   header and footer
  views/festival/                   index and act pages
  css/app.css
  js/                               app, background, reel and scroll modules
public/images/                      images generated with Higgsfield
.github/workflows/pages.yml         build and deploy
```

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev
php artisan serve
```

Open http://localhost:8000.

## Build the static version

```bash
npm run build
php artisan site:export
```

The static site is written to `dist/`.

## Credits

Concept, design and code by [Tygo van Steenpaal](https://github.com/tygovansteenpaal). Images generated with Higgsfield.
