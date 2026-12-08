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

async function buscarCandidato(numero, signal) {
  try {
    const response = await fetch(`buscar_candidato.php?numero=${numero}`, {
      method: "GET",
      signal: signal,
    });

    if (response.status === 404) {
      return { status: null };
    }

    if (!response.ok) {
      throw new Error(`HTTP erro! ${response.status}`);
    }
    return await response.json();
  } catch (erro) {
    console.error(erro);
    throw erro;
  }
}

async function validarToken(token) {
  const response = await fetch(`valida_token.php`, {
    method: "POST",
    headers: { "Content-Type": "application/json; charset=UTF-8" },
    body: JSON.stringify({
      token,
    }),
  });
  return response.status;
}
