// Little SVG drawings for each kind of treat.
// I draw them in code so the site has no image files to load.

function drawCookie(color) {
  return `
    <svg viewBox="0 0 120 120">
      <circle cx="60" cy="62" r="44" fill="${color}" stroke="#3a2418" stroke-width="3"/>
      <circle cx="44" cy="48" r="6" fill="#3a2418"/>
      <circle cx="72" cy="44" r="5" fill="#3a2418"/>
      <circle cx="60" cy="68" r="6" fill="#3a2418"/>
      <circle cx="80" cy="74" r="5" fill="#3a2418"/>
      <circle cx="40" cy="78" r="4" fill="#3a2418"/>
    </svg>`;
}

function drawCupcake(color) {
  return `
    <svg viewBox="0 0 120 120">
      <path d="M30 62 h60 l-9 44 h-42z" fill="#f2c4a0" stroke="#3a2418" stroke-width="3"/>
      <path d="M44 66 l4 38 M60 66 v38 M76 66 l-4 38" stroke="#3a2418" stroke-width="2" opacity=".4"/>
      <path d="M24 64 q0 -22 20 -24 q6 -20 24 -16 q20 2 20 20 q12 4 8 20 z" fill="${color}" stroke="#3a2418" stroke-width="3"/>
      <circle cx="62" cy="18" r="7" fill="#e0218a" stroke="#3a2418" stroke-width="3"/>
      <rect x="44" y="46" width="6" height="3" rx="1" fill="#8b2fc9" transform="rotate(20 47 47)"/>
      <rect x="70" y="40" width="6" height="3" rx="1" fill="#3bb5a0" transform="rotate(-30 73 41)"/>
    </svg>`;
}

function drawBrownie(color) {
  return `
    <svg viewBox="0 0 120 120">
      <path d="M22 50 l38 -18 l38 18 l-38 18z" fill="${color}" stroke="#3a2418" stroke-width="3" filter="brightness(1.2)"/>
      <path d="M22 50 v26 l38 18 v-26z" fill="${color}" stroke="#3a2418" stroke-width="3"/>
      <path d="M98 50 v26 l-38 18 v-26z" fill="${color}" stroke="#3a2418" stroke-width="3" opacity=".85"/>
      <path d="M40 48 q10 -6 20 0 t20 0" stroke="#f3d3a3" stroke-width="3" fill="none"/>
    </svg>`;
}

function drawCake(color) {
  return `
    <svg viewBox="0 0 120 120">
      <path d="M20 84 l70 -40 l10 14 v34 l-80 0z" fill="#fff3d6" stroke="#3a2418" stroke-width="3"/>
      <path d="M20 84 l70 -40 l10 14 l-80 26z" fill="${color}" stroke="#3a2418" stroke-width="3"/>
      <path d="M20 96 h80" stroke="${color}" stroke-width="5"/>
      <circle cx="78" cy="44" r="6" fill="#e0218a" stroke="#3a2418" stroke-width="3"/>
    </svg>`;
}

function drawFunfetti(color) {
  return `
    <svg viewBox="0 0 120 120">
      <circle cx="60" cy="62" r="44" fill="${color}" stroke="#3a2418" stroke-width="3"/>
      <rect x="40" y="44" width="12" height="5" rx="2.5" fill="#e0218a" transform="rotate(30 46 46)"/>
      <rect x="66" y="40" width="12" height="5" rx="2.5" fill="#8b2fc9" transform="rotate(-20 72 42)"/>
      <rect x="54" y="64" width="12" height="5" rx="2.5" fill="#3bb5a0" transform="rotate(70 60 66)"/>
      <rect x="76" y="72" width="12" height="5" rx="2.5" fill="#f7c948" transform="rotate(10 82 74)"/>
      <rect x="34" y="74" width="12" height="5" rx="2.5" fill="#3bb5a0" transform="rotate(-40 40 76)"/>
      <rect x="60" y="88" width="12" height="5" rx="2.5" fill="#e0218a" transform="rotate(50 66 90)"/>
    </svg>`;
}

// the box picker only knows the color, so funfetti gets its own check
function drawCookieFor(product) {
  return product.name === "Funfetti" ? drawFunfetti(product.color) : drawCookie(product.color);
}

function drawTreat(product) {
  if (product.category === "cookies") return drawCookieFor(product);
  if (product.category === "cupcakes") return drawCupcake(product.color);
  if (product.category === "brownies") return drawBrownie(product.color);
  return drawCake(product.color);
}

// bigger pictures for the hero, story and footer
function drawHero() {
  return `
    <div class="hero-blob"></div>
    <div class="float one">${drawCupcake("#f6a5c0")}</div>
    <div class="float two">${drawCookie("#c98b4e")}</div>
    <div class="float three">${drawBrownie("#4a2a1c")}</div>
    <div class="float four">${drawCookie("#f29bb8")}</div>`;
}

function drawOven() {
  return `
    <svg viewBox="0 0 220 200">
      <rect x="20" y="30" width="180" height="150" rx="14" fill="#fff" stroke="#3a2418" stroke-width="4"/>
      <circle cx="55" cy="55" r="9" fill="#e0218a" stroke="#3a2418" stroke-width="3"/>
      <circle cx="85" cy="55" r="9" fill="#8b2fc9" stroke="#3a2418" stroke-width="3"/>
      <rect x="40" y="80" width="140" height="80" rx="8" fill="#ffd9a8" stroke="#3a2418" stroke-width="4"/>
      <circle cx="80" cy="125" r="14" fill="#c98b4e" stroke="#3a2418" stroke-width="3"/>
      <circle cx="120" cy="125" r="14" fill="#c98b4e" stroke="#3a2418" stroke-width="3"/>
      <circle cx="155" cy="125" r="10" fill="#c98b4e" stroke="#3a2418" stroke-width="3"/>
      <path d="M92 24 q-6 -6 0 -12 t0 -12 M110 24 q-6 -6 0 -12 t0 -12 M128 24 q-6 -6 0 -12 t0 -12" stroke="#3a2418" stroke-width="3" fill="none" stroke-linecap="round"/>
    </svg>`;
}

function drawSprinkles() {
  const colors = ["#e0218a", "#8b2fc9", "#3bb5a0", "#f7c948", "#f29bb8"];
  let bits = "";
  for (let i = 0; i < 40; i++) {
    const x = (i * 53) % 1000;
    const y = (i * 37) % 60 + 10;
    const angle = (i * 47) % 180;
    bits += `<rect x="${x}" y="${y}" width="14" height="5" rx="2.5" fill="${colors[i % 5]}" transform="rotate(${angle} ${x} ${y})"/>`;
  }
  return `<svg viewBox="0 0 1000 80" preserveAspectRatio="none">${bits}</svg>`;
}
