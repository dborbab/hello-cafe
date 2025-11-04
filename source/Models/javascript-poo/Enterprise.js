export default class Enterprise {
  constructor(id = null, name = null, email = null, password = null, address = null, photo = null) {
    this.id = id;
    this.name = name;
    this.email = email;
    this.password = password;
    this.address = address;
    this.photo = photo;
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

  getMessage() { return this.message; }


  async insert() {
    if (!this.email.includes("@")) {
      this.message = "E-mail inválido!";
      return false;
    }

    try {
      const response = await fetch("/api/enterprises", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          email: this.email,
          password: this.password,
          address: this.address
        })
      });

      const data = await response.json();

      if (!response.ok) {
        this.message = data.message || "Erro ao cadastrar!";
        return false;
      }

      this.id = data.id;
      this.message = "Empresa cadastrada com sucesso!";
      return true;
    } catch (err) {
      this.message = "Erro na requisição: " + err.message;
      return false;
    }
  }

  async login(email, password) {
    try {
      const response = await fetch("/api/enterprises/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (!response.ok) {
        this.message = data.message || "Falha no login!";
        return false;
      }

      this.id = data.id;
      this.name = data.name;
      this.email = data.email;
      this.message = "Empresa logada com sucesso!";
      return true;
    } catch (err) {
      this.message = "Erro no login: " + err.message;
      return false;
    }
  }

  async update() {
    try {
      const response = await fetch(`/api/enterprises/${this.id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: this.name,
          email: this.email,
          address: this.address
        })
      });

      const data = await response.json();

      if (!response.ok) {
        this.message = data.message || "Erro ao atualizar!";
        return false;
      }

      this.message = "Empresa atualizada com sucesso!";
      return true;
    } catch (err) {
      this.message = "Erro na atualização: " + err.message;
      return false;
    }
  }

  async updatePhoto(photoPath) {
    try {
      const formData = new FormData();
      formData.append("photo", photoPath);

      const response = await fetch(`/api/enterprises/${this.id}/photo`, {
        method: "POST",
        body: formData
      });

      const data = await response.json();

      if (!response.ok) {
        this.message = data.message || "Erro ao atualizar foto!";
        return false;
      }

      this.photo = data.photo;
      this.message = "Foto atualizada com sucesso!";
      return true;
    } catch (err) {
      this.message = "Erro ao atualizar foto: " + err.message;
      return false;
    }
  }

  async updatePassword(oldPassword, newPassword, confirmPassword) {
    try {
      const response = await fetch(`/api/enterprises/${this.id}/password`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          password: oldPassword,
          newPassword,
          confirmNewPassword: confirmPassword
        })
      });

      const data = await response.json();

      if (!response.ok) {
        this.message = data.message || "Erro ao alterar senha!";
        return false;
      }

      this.message = "Senha atualizada com sucesso!";
      return true;
    } catch (err) {
      this.message = "Erro na atualização de senha: " + err.message;
      return false;
    }
  }

  static async deleteById(id) {
    try {
      const response = await fetch(`/api/enterprises/${id}`, { method: "DELETE" });
      if (response.ok) return true;
      return false;
    } catch {
      return false;
    }
  }
}
