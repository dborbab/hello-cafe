export default class ProductImage {
  static IMAGE_DIR = "uploads/";

  constructor(id = null, productId = null, imagePath = null) {
    this.id = id;
    this.productId = productId;
    this.imagePath = imagePath ? this.normalizePath(imagePath) : null;
  }

  normalizePath(path) {
    path = path.replace(/^[/\\]+/, "");

    path = path.replace(/^uploads\/images\/?/, "");

    return ProductImage.IMAGE_DIR + path;
  }

  async insert() {
    try {
      const response = await fetch(`/api/product-images`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          product_id: this.productId,
          image_path: this.imagePath,
        }),
      });

      const data = await response.json();
      if (!response.ok) throw new Error(data.message || "Erro ao inserir imagem.");

      this.id = data.id;
      console.log("Imagem inserida com sucesso!");
      return this.id;
    } catch (error) {
      console.error("Erro ao inserir imagem:", error);
      return null;
    }
  }

  static async getByProduct(productId) {
    try {
      const response = await fetch(`/api/product-images/product/${productId}`);
      if (!response.ok) throw new Error("Erro ao buscar imagens.");
      const data = await response.json();

      return data.map(
        (img) => new ProductImage(img.id, img.product_id, img.image_path)
      );
    } catch (error) {
      console.error(error);
      return [];
    }
  }

  static async deleteByProduct(productId) {
    try {
      const response = await fetch(`/api/product-images/product/${productId}`, {
        method: "DELETE",
      });
      if (!response.ok) throw new Error("Erro ao excluir imagens do produto.");
      console.log("Imagens excluídas com sucesso!");
      return true;
    } catch (error) {
      console.error(error);
      return false;
    }
  }

  static async delete(id) {
    try {
      const response = await fetch(`/api/product-images/${id}`, {
        method: "DELETE",
      });
      if (!response.ok) throw new Error("Erro ao excluir imagem.");
      console.log("Imagem excluída com sucesso!");
      return true;
    } catch (error) {
      console.error(error);
      return false;
    }
  }
}
