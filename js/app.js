// ---------- cart (saved in the browser) ----------

let cart = loadCart();
let box = []; // ids of cookies picked for the box

function loadCart() {
  try {
    return JSON.parse(localStorage.getItem("sugarlane-cart")) || [];
  } catch (e) {
    return [];
  }
}

function saveCart() {
  try {
    localStorage.setItem("sugarlane-cart", JSON.stringify(cart));
  } catch (e) {
    // storage blocked, cart still works until refresh
  }
}

function money(n) {
  return "$" + n.toFixed(2);
}

function findProduct(id) {
  return products.find((p) => p.id === id);
}

// ---------- shop grid ----------

const grid = document.getElementById("product-grid");

function showProducts(category) {
  const list = category === "all" ? products : products.filter((p) => p.category === category);

  grid.innerHTML = list.map((p) => `
    <article class="product-card" style="--treat:${p.color}">
      ${p.bestSeller ? '<span class="badge">Best seller</span>' : ""}
      <div class="product-art">${drawTreat(p)}</div>
      <h3>${p.name}</h3>
      <p class="desc">${p.desc}</p>
      <div class="card-bottom">
        <span class="price">${money(p.price)}</span>
        <button class="add-btn" data-id="${p.id}">Add +</button>
      </div>
    </article>
  `).join("");
}

grid.addEventListener("click", (e) => {
  const btn = e.target.closest(".add-btn");
  if (!btn) return;
  addToCart(Number(btn.dataset.id));
});

// filter chips
const chips = document.querySelectorAll(".chip");

function setFilter(category) {
  chips.forEach((c) => c.classList.toggle("active", c.dataset.category === category));
  showProducts(category);
}

chips.forEach((chip) => {
  chip.addEventListener("click", () => setFilter(chip.dataset.category));
});

// links in the Shop menu jump to a category
document.querySelectorAll("[data-jump]").forEach((link) => {
  link.addEventListener("click", () => setFilter(link.dataset.jump));
});

// ---------- adding things to the cart ----------

function addToCart(id) {
  const item = cart.find((i) => i.id === id);
  if (item) {
    item.qty++;
  } else {
    cart.push({ id: id, qty: 1 });
  }
  saveCart();
  updateCart();
  showToast(findProduct(id).name + " added to cart");
}

function addBoxToCart() {
  const names = box.map((id) => findProduct(id).name);
  cart.push({ id: "box-" + Date.now(), qty: 1, box: names });
  saveCart();
  updateCart();
  box = [];
  updateBox();
  showToast("Cookie box added to cart 🎉");
}

function changeQty(id, amount) {
  const item = cart.find((i) => String(i.id) === String(id));
  if (!item) return;
  item.qty += amount;
  if (item.qty <= 0) {
    cart = cart.filter((i) => i !== item);
  }
  saveCart();
  updateCart();
}

// ---------- cart drawer ----------

const cartItems = document.getElementById("cart-items");

function itemInfo(item) {
  if (item.box) {
    return { name: "Cookie box (6)", price: BOX_PRICE, extra: item.box.join(", "), art: drawCookie("#c98b4e") };
  }
  const p = findProduct(item.id);
  return { name: p.name, price: p.price, extra: "", art: drawTreat(p) };
}

function updateCart() {
  let total = 0;
  let count = 0;

  if (cart.length === 0) {
    cartItems.innerHTML = '<p class="empty-cart">Your cart is empty. Go grab a cookie!</p>';
  } else {
    cartItems.innerHTML = cart.map((item) => {
      const info = itemInfo(item);
      return `
        <div class="cart-item">
          <div class="cart-art">${info.art}</div>
          <div class="cart-info">
            <p class="cart-name">${info.name}</p>
            ${info.extra ? `<p class="cart-extra">${info.extra}</p>` : ""}
            <div class="qty">
              <button data-id="${item.id}" data-change="-1">−</button>
              <span>${item.qty}</span>
              <button data-id="${item.id}" data-change="1">+</button>
            </div>
          </div>
          <span class="cart-price">${money(info.price * item.qty)}</span>
        </div>`;
    }).join("");
  }

  cart.forEach((item) => {
    total += itemInfo(item).price * item.qty;
    count += item.qty;
  });

  document.getElementById("cart-total").textContent = money(total);
  document.getElementById("cart-count").textContent = count;
  document.getElementById("checkout-note").textContent = "";

  // free delivery bar
  const left = FREE_DELIVERY_AT - total;
  const percent = Math.min(100, (total / FREE_DELIVERY_AT) * 100);
  document.getElementById("free-delivery").innerHTML = `
    <p>${left > 0 ? `You're <b>${money(left)}</b> away from free delivery` : "Yay! You get <b>free delivery</b> 🎉"}</p>
    <div class="progress small"><div class="progress-bar" style="width:${percent}%"></div></div>`;
}

cartItems.addEventListener("click", (e) => {
  const btn = e.target.closest("[data-change]");
  if (!btn) return;
  changeQty(btn.dataset.id, Number(btn.dataset.change));
});

const drawer = document.getElementById("cart-drawer");
const overlay = document.getElementById("overlay");

function openCart() {
  drawer.classList.add("open");
  overlay.classList.add("show");
}

function closeCart() {
  drawer.classList.remove("open");
  overlay.classList.remove("show");
}

document.getElementById("open-cart").addEventListener("click", openCart);
document.getElementById("close-cart").addEventListener("click", closeCart);
overlay.addEventListener("click", closeCart);

document.getElementById("checkout").addEventListener("click", () => {
  const note = document.getElementById("checkout-note");
  note.textContent = cart.length === 0
    ? "Add something first 🙂"
    : "This is a demo store, so checkout stops here. No payment is taken.";
});

// ---------- build your own box ----------

const boxCookies = document.getElementById("box-cookies");
const cookies = products.filter((p) => p.category === "cookies");

boxCookies.innerHTML = cookies.map((c) => `
  <button class="box-cookie" data-id="${c.id}">
    ${drawCookieFor(c)}
    <span>${c.name}</span>
    <small class="picked" id="picked-${c.id}"></small>
  </button>
`).join("");

boxCookies.addEventListener("click", (e) => {
  const btn = e.target.closest(".box-cookie");
  if (!btn || box.length >= BOX_SIZE) return;
  box.push(Number(btn.dataset.id));
  updateBox();
});

document.getElementById("box-slots").addEventListener("click", (e) => {
  const slot = e.target.closest(".slot.filled");
  if (!slot) return;
  box.splice(Number(slot.dataset.index), 1);
  updateBox();
});

document.getElementById("clear-box").addEventListener("click", () => {
  box = [];
  updateBox();
});

document.getElementById("add-box").addEventListener("click", addBoxToCart);

function updateBox() {
  let slots = "";
  for (let i = 0; i < BOX_SIZE; i++) {
    const id = box[i];
    slots += id
      ? `<div class="slot filled" data-index="${i}" title="Click to remove">${drawCookieFor(findProduct(id))}</div>`
      : `<div class="slot"></div>`;
  }
  document.getElementById("box-slots").innerHTML = slots;

  document.getElementById("box-progress").style.width = (box.length / BOX_SIZE) * 100 + "%";
  document.getElementById("box-status").textContent =
    box.length === BOX_SIZE ? "Your box is full! 🎉" : `${box.length} of ${BOX_SIZE} picked`;
  document.getElementById("add-box").disabled = box.length !== BOX_SIZE;

  // how many of each cookie
  cookies.forEach((c) => {
    const n = box.filter((id) => id === c.id).length;
    document.getElementById("picked-" + c.id).textContent = n ? "× " + n : "";
  });
  boxCookies.classList.toggle("full", box.length >= BOX_SIZE);
}

// ---------- small popup message ----------

let toastTimer;
function showToast(text) {
  const toast = document.getElementById("toast");
  toast.textContent = text;
  toast.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove("show"), 2000);
}

// ---------- start ----------

document.getElementById("hero-art").innerHTML = drawHero();
document.getElementById("story-art").innerHTML = drawOven();
document.getElementById("footer-art").innerHTML = drawSprinkles();

showProducts("all");
updateBox();
updateCart();
