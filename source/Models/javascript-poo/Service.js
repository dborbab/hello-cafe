export default class Service{
    constructor(id = null, category_id = null,name = null, description = null, message = null){
        this.id = id;
        this.category_id = category_id;
        this.name = name;
        this.description = description;
        this.message = message;
    }

    getId(){ return this.id}
    setId(id){ this.id = id}

    getCategoryId(){ return this.category = category_id}
    setCategoryId(category_id){ this.category_id = category_id}

    getName(){ return this.name}
    setName(name){ this.name = name}            

    getDescription(){ return this.description}
    setDescription(description){ this.description = description}

    getMessage(){ return this.message}  
    setMessage(message){ this.message = message}

async listById(id) {
    try {
      const response = await fetch(`/api/${this.entity}/${id}`);
      if (!response.ok) throw new Error("Erro ao buscar serviço.");
      const data = await response.json();
      this.id = data.id;
      this.name = data.name;
      this.description = data.description;
      this.categoryId = data.service_category_id;
      this.categoryName = data.category_name;
      return data;
    } catch (error) {
      console.error(error);
      return null;
    }
  }

  async listByCategory(categoryId) {
    try {
      const response = await fetch(`/api/${this.entity}/category/${categoryId}`);
      if (!response.ok) throw new Error("Erro ao buscar serviços por categoria.");
      const data = await response.json();
      return data;
    } catch (error) {
      console.error(error);
      return [];
    }
  }

  async insert() {
    try {
      const response = await fetch(`/api/${this.entity}`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          description: this.description,
          service_category_id: this.categoryId
        })
      });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || "Erro ao criar serviço.");
      this.id = data.id;
      console.log("Serviço criado com sucesso!");
      return this.id;
    } catch (error) {
      console.error(error);
      return null;
    }
  }

  async update() {
    try {
      const response = await fetch(`/api/${this.entity}/${this.id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          description: this.description,
          service_category_id: this.categoryId
        })
      });
      const data = await response.json();
      if (!response.ok) throw new Error(data.message || "Erro ao atualizar serviço.");
      console.log("Serviço atualizado com sucesso!");
      return true;
    } catch (error) {
      console.error(error);
      return false;
    }
  }

  async delete() {
    try {
      const response = await fetch(`/api/${this.entity}/${this.id}`, {
        method: "DELETE"
      });
      if (!response.ok) throw new Error("Erro ao excluir serviço.");
      console.log("Serviço excluído com sucesso!");
      return true;
    } catch (error) {
      console.error(error);
      return false;
    }
  }
}
