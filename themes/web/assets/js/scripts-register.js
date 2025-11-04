document.addEventListener("DOMContentLoaded", () => {
  const formRegister = document.querySelector("#formRegister");

  if (!formRegister) {
    console.error("Formulário não encontrado!");
    return;
  }

  formRegister.addEventListener("submit", async (event) => {
    event.preventDefault();

    const formData = new FormData(formRegister);

    try {
      const response = await fetch("http://localhost/mvc-project-tarde/users/create", {
        method: "POST",
        body: formData
      });

      console.log("Status da resposta:", response.status);
      const text = await response.text();
      console.log("Resposta bruta do servidor:", text);

      let result;
      try {
        result = JSON.parse(text);
      } catch (e) {
        console.error("Erro: resposta do servidor não é JSON válido.");
        alert("Resposta inesperada do servidor: " + text);
        return;
      }

      // Mostra a mensagem retornada pelo backend
      alert(result.message || "Nenhuma mensagem retornada.");

      // Se o backend retornar sucesso → redireciona
      if (result.type === "success") {
        // 🚨 ajuste aqui a URL correta do login
        window.location.href = "/mvc-project-tarde/web/login";
      }

    } catch (error) {
      console.error("Erro ao enviar dados:", error);
      alert("Erro na requisição.");
    }
  });
});
