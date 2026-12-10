// All the treats in the shop
// color = main color used in the drawing

const products = [
  { id: 1,  name: "Chocolate Chip",        category: "cookies",  price: 3.00,  color: "#c98b4e", bestSeller: true,
    desc: "Crispy edges, gooey middle, lots of chocolate." },
  { id: 2,  name: "Double Chocolate",      category: "cookies",  price: 3.25,  color: "#5a3424",
    desc: "Dark cocoa dough with milk chocolate chunks." },
  { id: 3,  name: "Strawberry Sugar",      category: "cookies",  price: 3.00,  color: "#f29bb8",
    desc: "Soft sugar cookie with real strawberry." },
  { id: 4,  name: "Oatmeal Raisin",        category: "cookies",  price: 2.75,  color: "#d9b27c",
    desc: "Cinnamon, oats and plump raisins." },
  { id: 5,  name: "Funfetti",              category: "cookies",  price: 3.00,  color: "#f6e3b4",
    desc: "Vanilla cookie packed with sprinkles." },

  { id: 6,  name: "Vanilla Bean Cupcake",  category: "cupcakes", price: 4.50,  color: "#fff3d6", bestSeller: true,
    desc: "Fluffy vanilla sponge, whipped vanilla frosting." },
  { id: 7,  name: "Red Velvet Cupcake",    category: "cupcakes", price: 4.75,  color: "#b8304f",
    desc: "Classic red velvet with cream cheese frosting." },
  { id: 8,  name: "Ube Cupcake",           category: "cupcakes", price: 5.00,  color: "#9b6bd1",
    desc: "Purple yam sponge with coconut frosting." },

  { id: 9,  name: "Fudge Brownie",         category: "brownies", price: 3.75,  color: "#4a2a1c", bestSeller: true,
    desc: "Dense, fudgy and very chocolatey." },
  { id: 10, name: "Salted Caramel Brownie", category: "brownies", price: 4.00, color: "#8a5530",
    desc: "Fudge brownie with a caramel swirl and sea salt." },

  { id: 11, name: "Lemon Drizzle Slice",   category: "cakes",    price: 5.50,  color: "#f7dc6f",
    desc: "Zesty lemon sponge with a sticky glaze." },
  { id: 12, name: "Pink Birthday Slice",   category: "cakes",    price: 6.00,  color: "#f6a5c0",
    desc: "Three layers of vanilla, pink buttercream, sprinkles." },
];

const BOX_SIZE = 6;
const BOX_PRICE = 15;
const FREE_DELIVERY_AT = 40;
