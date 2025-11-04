export default class User {
  constructor(id = null, name = null, email = null, password = null, address = null, photo = null) {
    this.id = id;
    this.name = name;
    this.email = email;
    this.password = password;
    this.address = address;
    this.photo = photo;
    this.token_recuperacao = null;
    this.token_expira = null;
    this.message = null;
  }

  getId() { return this.id; }
  setId(id) { this.id = id; }

  getName() { return this.name; }
  setName(name) { this.name = name; }

  getEmail() { return this.email; }
  setEmail(email) { this.email = email; }

  getPassword() { return this.password; }
  setPassword(password) { this.password = password; }

  getAddress() { return this.address; }
  setAddress(address) { this.address = address; }

  getPhoto() { return this.photo; }
  setPhoto(photo) { this.photo = photo; }

  getTokenRecuperacao() { return this.token_recuperacao; }
  setTokenRecuperacao(token) { this.token_recuperacao = token; }

  getTokenExpira() { return this.token_expira; }
  setTokenExpira(expira) { this.token_expira = expira; }

  getMessage() { return this.message; }

  async findByEmail(email) {
    try {
      const response = await fetch(`/api/users/email/${email}`);
      if (!response.ok) throw new Error("Erro ao buscar usuário.");
      const data = await response.json();
      Object.assign(this, data);
      return this;
    } catch (error) {
      this.message = error.message;
      return null;
    }
  }

  async login(email, password) {
    try {
      const response = await fetch(`/api/users/login`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (!response.ok) throw new Error(data.message || "Falha no login.");

      Object.assign(this, data.user);
      this.message = "Usuário logado com sucesso!";
      return true;
    } catch (error) {
      this.message = error.message;
      return false;
    }
  }

  async insert() {
    try {
      const response = await fetch(`/api/users`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          email: this.email,
          password: this.password,
          address: this.address,
          photo: this.photo
        })
      });

      const data = await response.json();

      if (!response.ok) throw new Error(data.message || "Erro ao cadastrar.");

      this.id = data.id;
      this.message = "Usuário cadastrado com sucesso!";
      return this.id;
    } catch (error) {
      this.message = error.message;
      return null;
    }
  }

  async update() {
    try {
      const response = await fetch(`/api/users/${this.id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          email: this.email,
          address: this.address
        })
      });

      const data = await response.json();

      if (!response.ok) throw new Error(data.message || "Erro ao atualizar.");

      this.message = "Usuário atualizado com sucesso!";
      return true;
    } catch (error) {
      this.message = error.message;
      return false;
    }
  }

  async delete() {
    try {
      const response = await fetch(`/api/users/${this.id}`, {
        method: "DELETE"
      });

      if (!response.ok) throw new Error("Erro ao excluir usuário.");

      this.message = "Usuário excluído com sucesso!";
      return true;
    } catch (error) {
      this.message = error.message;
      return false;
    }
  }
}
