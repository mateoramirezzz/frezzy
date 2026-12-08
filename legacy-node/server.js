const express = require("express");
const path = require("path");
const fs = require("fs");
const Database = require("better-sqlite3");

const app = express();
const PORT = process.env.PORT || 3000;
const dataDir = path.join(__dirname, "data");
if (!fs.existsSync(dataDir)) fs.mkdirSync(dataDir);
const db = new Database(path.join(dataDir, "hielos.db"));

db.exec(`
  CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    unit TEXT NOT NULL DEFAULT 'bolsa',
    image TEXT,
    active INTEGER NOT NULL DEFAULT 1
  );
  CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name TEXT NOT NULL,
    phone TEXT NOT NULL,
    address TEXT NOT NULL,
    notes TEXT,
    total REAL NOT NULL,
    status TEXT NOT NULL DEFAULT 'Pendiente',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
  );
  CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL,
    unit_price REAL NOT NULL,
    FOREIGN KEY(order_id) REFERENCES orders(id),
    FOREIGN KEY(product_id) REFERENCES products(id)
  );
`);

const count = db.prepare("SELECT COUNT(*) AS n FROM products").get().n;
if (!count) {
  const insert = db.prepare("INSERT INTO products (name, description, price, unit, image) VALUES (?, ?, ?, ?, ?)");
  const seed = [
    ["Hielo en cubos", "Ideal para bebidas, eventos y uso diario.", 15, "bolsa de 3 kg", "🧊"],
    ["Hielo triturado", "Perfecto para conservar productos y preparar bebidas.", 18, "bolsa de 3 kg", "❄️"],
    ["Hielo premium", "Cubos cristalinos para restaurantes y celebraciones.", 25, "bolsa de 5 kg", "💎"]
  ];
  const tx = db.transaction(items => items.forEach(p => insert.run(...p)));
  tx(seed);
}

app.use(express.json());
app.use(express.static(path.join(__dirname, "public")));

app.get("/api/products", (req, res) => {
  res.json(db.prepare("SELECT id, name, description, price, unit, image FROM products WHERE active = 1 ORDER BY id").all());
});

app.post("/api/orders", (req, res) => {
  const { customer, items } = req.body || {};
  if (!customer || !customer.name || !customer.phone || !customer.address || !Array.isArray(items) || !items.length) {
    return res.status(400).json({ error: "Completa tus datos y agrega al menos un producto." });
  }
  const getProduct = db.prepare("SELECT id, name, price FROM products WHERE id = ? AND active = 1");
  const normalized = [];
  let total = 0;
  for (const item of items) {
    const product = getProduct.get(Number(item.productId));
    const quantity = Math.floor(Number(item.quantity));
    if (!product || !Number.isFinite(quantity) || quantity < 1 || quantity > 1000) {
      return res.status(400).json({ error: "Uno de los productos o cantidades no es válido." });
    }
    normalized.push({ product, quantity });
    total += product.price * quantity;
  }
  const createOrder = db.prepare("INSERT INTO orders (customer_name, phone, address, notes, total) VALUES (?, ?, ?, ?, ?)");
  const createItem = db.prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
  const transaction = db.transaction(() => {
    const result = createOrder.run(customer.name.trim(), customer.phone.trim(), customer.address.trim(), (customer.notes || "").trim(), total);
    normalized.forEach(({ product, quantity }) => createItem.run(result.lastInsertRowid, product.id, quantity, product.price));
    return result.lastInsertRowid;
  });
  const orderId = transaction();
  res.status(201).json({ message: "Pedido registrado correctamente.", orderId, total });
});

app.get("/api/health", (req, res) => res.json({ status: "ok", database: "connected" }));

app.get("*", (req, res) => res.sendFile(path.join(__dirname, "public", "index.html")));

app.listen(PORT, () => console.log(`FREEZY HIELOS disponible en http://localhost:${PORT}`));
