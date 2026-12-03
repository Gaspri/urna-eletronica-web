async function votar(numero, voto) {
  try {
    const response = await fetch(`receber_voto.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json; charset=UTF-8" },
      body: JSON.stringify({
        numero,
        voto,
      }),
    });
    if (!response.ok) {
      throw new Error("Erro na requisição");
    }
    
  } catch (erro) {
    console.error(erro);
    throw erro;
  }
}
