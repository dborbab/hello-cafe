export default class Product {
  constructor(id = null, vendorId = null, name = null, description = null, price = null, stock = null, image = null, category_id = null) {
    this.id = id;
    this.vendorId = vendorId;
    this.name = name;
    this.description = description;
    this.price = price;
    this.stock = stock;
    this.image = image;
    this.category_id = category_id;
  }

  insert() {
    return fetch("/api/products", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(this)
    })
    .then(res => res.json())
    .catch(err => console.error("Erro ao inserir produto:", err));
  }

  update() {
    return fetch(`/api/products/${this.id}`, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(this)
    })
    .then(res => res.json());
  }

  delete() {
    return fetch(`/api/products/${this.id}`, { method: "DELETE" });
  }

  static async getById(id) {
    const res = await fetch(`/api/products/${id}`);
    const data = await res.json();
    return new Product(data.id, data.vendorId, data.name, data.description, data.price, data.stock, data.image, data.category_id);
  }

  static async selectAll() {
    const res = await fetch("/api/products");
    const list = await res.json();
    return list.map(p => new Product(p.id, p.vendorId, p.name, p.description, p.price, p.stock, p.image, p.category_id));
  }
}
