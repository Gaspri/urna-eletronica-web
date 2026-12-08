const btnToken = document.querySelector(".validar-token");
const input = document.querySelector("input");
const erro = document.querySelector(".erro");
let token = null;

btnToken.addEventListener("click", async () => {
  try {
    token = input.value;
    const status = await validarToken(token);

    if (status === 200) {
      window.location.href = "index.php";
    } else if (status === 404) {
      erro.textContent = "Token inválido !";
      erro.classList.remove("oculto");
    } else if (status === 409) {
      erro.textContent = "Token já utilizado !";
      erro.classList.remove("oculto");
    } else {
      erro.textContent = "Erro no servidor !";
      erro.classList.remove("oculto");
    }
  } catch {
    erro.textContent = "Erro de conexão";
    erro.classList.remove("oculto");
  }
});
