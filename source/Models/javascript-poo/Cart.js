
export default class Cart {
    constructor(id = null, user_id, total = 0.0, status = "pending", created_at = null) {
        this.id = id;
        this.user_id = user_id;
        this.total = total;
        this.status = status;
        this.created_at = created_at || new Date().toISOString();
    }


    getId() {
        return this.id ?? null;
    }
    async insert() {
        try {
            const response = await fetch('/api/carts', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    user_id: this.user_id,
                    total: this.total,
                    status: this.status,
                    created_at: this.created_at
                })
            });

            if (!response.ok) throw new Error('Erro ao inserir o carrinho');
            const data = await response.json();

            this.id = data.id;
            return this.id;
        } catch (error) {
            console.error(error);
            return null;
        }
    }

    async update() {
        if (!this.id) return false;

        try {
            const response = await fetch(`/api/carts/${this.id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    user_id: this.user_id,
                    total: this.total,
                    status: this.status,
                    created_at: this.created_at
                })
            });

            return response.ok;
        } catch (error) {
            console.error(error);
            return false;
        }
    }

    async updateTotal(newTotal) {
        if (!this.id) return false;

        try {
            const response = await fetch(`/api/carts/${this.id}/total`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ total: newTotal })
            });

            if (response.ok) {
                this.total = newTotal;
                return true;
            }
            return false;
        } catch (error) {
            console.error(error);
            return false;
        }
    }

    static async delete(id) {
        try {
            const response = await fetch(`/api/carts/${id}`, {
                method: 'DELETE'
            });
            return response.ok;
        } catch (error) {
            console.error(error);
            return false;
        }
    }

    static async getById(id) {
        try {
            const response = await fetch(`/api/carts/${id}`);
            if (!response.ok) return null;

            const data = await response.json();
            return new Cart(data.id, data.user_id, data.total, data.status, data.created_at);
        } catch (error) {
            console.error(error);
            return null;
        }
    }

    static async selectAll() {
        try {
            const response = await fetch(`/api/carts`);
            if (!response.ok) return [];

            const data = await response.json();
            return data.map(c => new Cart(c.id, c.user_id, c.total, c.status, c.created_at));
        } catch (error) {
            console.error(error);
            return [];
        }
    }

    static async getByUser(user_id) {
        try {
            const response = await fetch(`/api/carts/user/${user_id}`);
            if (!response.ok) return [];

            const data = await response.json();
            return data.map(c => new Cart(c.id, c.user_id, c.total, c.status, c.created_at));
        } catch (error) {
            console.error(error);
            return [];
        }
    }
}
