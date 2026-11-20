/* data.js - demonstration product catalogue for Roots & Leaves */
const RL_DELIVERY_FEE = 350; // LKR flat delivery fee

const RL_CATEGORIES = [
  { id: "indoor",      name: "Indoor Plants" },
  { id: "seedlings",   name: "Seedlings" },
  { id: "tools",       name: "Gardening Tools" },
  { id: "watering",    name: "Watering Kits" },
  { id: "fertilizers", name: "Fertilizers" }
];

const RL_PRODUCTS = [
  { id: 1,  name: "Red Hybrid Rose Plant",     cat: "indoor",      price: 850,  stock: 12, icon: "🌹", img: "images/prod-01-rose.jpg",              desc: "A healthy potted hybrid rose with deep red blooms. Suitable for patios and sunny windows.", care: "Water every 2 days. Needs 5-6 hours of sunlight. Use well-drained soil." },
  { id: 2,  name: "Money Plant in Clay Pot",   cat: "indoor",      price: 700,  stock: 20, icon: "🪴", img: "images/prod-02-money-plant.jpg",       desc: "Easy-care climbing plant in a small clay pot. Ideal for beginners and shaded rooms.", care: "Water once a week. Grows in indirect light. Wipe leaves monthly." },
  { id: 3,  name: "Green Chilli Pack (x5)",    cat: "seedlings",   price: 300,  stock: 30, icon: "🌶️", img: "images/prod-03-chilli-seedlings.jpg",  desc: "Pack of five green chilli seedlings, ready to transplant into a garden bed or grow bag.", care: "Water daily in dry weather. Full sun. Transplant after 2 weeks." },
  { id: 4,  name: "Tomato Seedling Pack (x4)", cat: "seedlings",   price: 350,  stock: 4,  icon: "🍅", img: "images/prod-04-tomato-seedlings.jpg",  desc: "Four strong tomato seedlings. Stake the plants once they reach 30 cm.", care: "Water at the base. Full sun. Feed every 2 weeks." },
  { id: 5,  name: "Steel Pruning Shears",      cat: "tools",       price: 1650, stock: 0,  icon: "✂️", img: "images/prod-05-pruning-shears.jpg",    desc: "Hardened steel pruning shears with a comfortable non-slip grip.", care: "Wipe dry after use and oil the blade monthly." },
  { id: 6,  name: "Steel Trowel & Fork Set",   cat: "tools",       price: 1200, stock: 7,  icon: "🧰", img: "images/prod-06-trowel-fork.jpg",       desc: "Two-piece hand trowel and fork set for planting and loosening soil.", care: "Rinse and dry after use to prevent rust." },
  { id: 7,  name: "Heavy Duty Hose 15m",       cat: "watering",    price: 2400, stock: 2,  icon: "🚿", img: "images/prod-07-garden-hose.jpg",       desc: "15 metre reinforced garden hose with brass connector.", care: "Drain after use and keep out of direct sun when stored." },
  { id: 8,  name: "Copper Watering Can",       cat: "watering",    price: 1850, stock: 9,  icon: "🪣", img: "images/prod-08-watering-can.jpg",      desc: "Two-litre copper-finish watering can with a long spout for indoor plants.", care: "Empty after use. Wipe with a dry cloth." },
  { id: 9,  name: "Organic Compost 5kg",       cat: "fertilizers", price: 450,  stock: 25, icon: "🌱", img: "images/prod-09-organic-compost.jpg",   desc: "Rich organic compost made from garden waste. Improves soil structure.", care: "Mix 1 part compost with 3 parts soil." },
  { id: 10, name: "Liquid Plant Food 500ml",   cat: "fertilizers", price: 520,  stock: 15, icon: "🧴", img: "images/prod-10-liquid-plant-food.jpg", desc: "Balanced liquid feed for flowering and leafy plants.", care: "Dilute 10 ml in 1 litre of water. Use every 2 weeks." },
  { id: 11, name: "Orchid in Ceramic Pot",     cat: "indoor",      price: 2100, stock: 5,  icon: "🌸", img: "images/prod-11-orchid-pot.jpg",        desc: "Flowering orchid in a decorative ceramic pot.", care: "Water weekly. Bright indirect light. Do not let roots sit in water." },
  { id: 12, name: "Drip Irrigation Kit",       cat: "watering",    price: 3200, stock: 6,  icon: "💧", img: "images/prod-12-drip-irrigation.jpg",   desc: "Starter drip irrigation kit for up to 20 plants, with tubing and emitters.", care: "Flush tubing monthly. Check emitters for blockages." }
];

const RL_DEMO_ORDERS = [
  { ref: "#RL-000123", customer: "Nimal Perera",  date: "2026-11-11", total: 4750, status: "Pending",    items: "Rose Plant x1, Garden Hose x1, Chilli Pack x2" },
  { ref: "#RL-000122", customer: "Kamal Silva",   date: "2026-11-10", total: 2750, status: "Processing", items: "Trowel & Fork Set x1, Compost x2" },
  { ref: "#RL-000089", customer: "Sunethra B.",   date: "2026-11-02", total: 1500, status: "Delivered",  items: "Liquid Plant Food x2" }
];
const RL_STATUS_FLOW = ["Pending", "Processing", "Dispatched", "Delivered", "Cancelled"];

function rlStockInfo(stock) {
  if (stock <= 0) return { label: "Out of stock", cls: "badge-out" };
  if (stock <= 5) return { label: "Low stock (" + stock + " left)", cls: "badge-low" };
  return { label: "In stock", cls: "badge-in" };
}
function rlFormat(n) { return "LKR " + Number(n).toLocaleString("en-US"); }
function rlCategoryName(id) { const c = RL_CATEGORIES.find(c => c.id === id); return c ? c.name : id; }
