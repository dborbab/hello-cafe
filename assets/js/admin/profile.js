import {
    showToast,
    getBackendUrlApi,
    getBackendUrl
} from "./../_shared/functions.js";

// Recupera dados da empresa logada
const userAuth = JSON.parse(localStorage.getItem("enterpriseAuth"));

if (!userAuth || !userAuth.token) {
    showToast("Você precisa estar logado para acessar o perfil", "error");
    setTimeout(() => {
        window.location.href = getBackendUrl("login");
    }, 2000);
}

// Busca dados da empresa logada
fetch(getBackendUrlApi("enterprises/me"), {
    method: "GET",
    headers: {
        token: userAuth.token
    }
})
    .then(async (response) => {
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            console.error("Resposta não é JSON:", text);
            throw new Error("Resposta inválida do servidor");
        }
    })
    .then((data) => {
        if (data.type === "error") {
            showToast(data.message, "error");
            setTimeout(() => {
                // window.location.href = getBackendUrl("login");
            }, 3000);
            return;
        }

        const enterprise = data.enterprise || data;

        // Preenche inputs
        document.querySelector("#name").value = enterprise.name || "";
        document.querySelector("#email").value = enterprise.email || "";
        document.querySelector("#address").value = enterprise.address || "";

        // Foto
        const avatar = document.querySelector("#imagePreview");
        if (enterprise.photo) {
            avatar.innerHTML = `<img src="${getBackendUrl(enterprise.photo)}" class="profile-image">`;
        } else {
            avatar.innerHTML = "Clique para<br>adicionar foto";
        }
    })
    .catch((error) => {
        console.error("Erro ao carregar dados:", error);
        showToast("Erro ao carregar perfil", "error");
    });

/**
 * Atualizar dados da empresa (JSON)
 */
const formUserUpdate = document.querySelector("#profileForm");

if (formUserUpdate) {
    formUserUpdate.addEventListener("submit", (e) => {
        e.preventDefault();

        // Coleta os dados do formulário
        const name = document.querySelector("#name").value.trim();
        const email = document.querySelector("#email").value.trim();
        const address = document.querySelector("#address").value.trim();

        console.log("Dados coletados:", { name, email, address });

        // Verifica se os campos estão preenchidos no frontend
        if (!name || !email || !address) {
            showToast("Todos os campos são obrigatórios", "error");
            return;
        }

        // OPÇÃO 1: Como URLSearchParams (o que seu backend provavelmente espera)
        const formData = new URLSearchParams();
        formData.append('name', name);
        formData.append('email', email);
        formData.append('address', address);

        console.log("Enviando como form-urlencoded:", formData.toString());

        fetch(getBackendUrlApi("enterprises/update"), {
            method: "PUT",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'token': userAuth.token
            },
            body: formData
        })
        .then(async (res) => {
            console.log("Response status:", res.status);
            
            const text = await res.text();
            console.log("Response text:", text);
            
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error("Erro ao parsear JSON:", e);
                throw new Error(`Resposta inválida do servidor: ${text}`);
            }
        })
        .then(data => {
            console.log("Response data:", data);
            
            if (data.type === "error") {
                showToast(data.message, "error");
                return;
            }

            showToast("Perfil atualizado com sucesso!", "success");

            // Atualiza localStorage
            Object.assign(userAuth, { name, email, address });
            localStorage.setItem("enterpriseAuth", JSON.stringify(userAuth));
        })
        .catch(err => {
            console.error("Erro completo:", err);
            showToast(`Erro ao atualizar perfil: ${err.message}`, "error");
        });
    });
}


/**
 * Atualizar foto
 */
const formPhoto = document.querySelector("#formPhoto");
if (formPhoto) {
    formPhoto.addEventListener("submit", (e) => {
        e.preventDefault();

        const formData = new FormData(formPhoto);

        fetch(getBackendUrlApi("enterprises/photo"), {
            method: "POST",
            body: formData,
            headers: {
                token: userAuth.token
            }
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.type === "error") {
                    showToast(data.message, "error");
                    return;
                }

                showToast("Foto atualizada com sucesso!", "success");

                // Atualiza preview
                document.querySelector("#imagePreview").innerHTML =
                    `<img src="${getBackendUrl(data.enterprise.photo)}" class="profile-image">`;

                // Atualiza storage
                userAuth.photo = data.enterprise.photo;
                localStorage.setItem("enterpriseAuth", JSON.stringify(userAuth));
            })
            .catch((error) => {
                console.error("Erro upload foto:", error);
                showToast("Erro ao enviar foto", "error");
            });
    });
}

/**
 * Mostrar nome do arquivo no input de foto
 */
const profileImageInput = document.querySelector("#profileImageInput");
if (profileImageInput) {
    profileImageInput.addEventListener("change", function () {
        const fileName = this.files[0]?.name;
        if (fileName) {
        const label = document.querySelector(".file-upload-label");
        if (label) {
            label.textContent = `📷 ${fileName}`;
        }

        }
    });
}
