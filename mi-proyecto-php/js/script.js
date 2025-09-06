async function enviar(operacion) {
  const datos = {
    numero1: document.getElementById("numero1").value,
    numero2: document.getElementById("numero2").value,
    operacion: operacion
  };

  try {
    const resp = await fetch("calculos.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(datos)
    });

    // esperamos respuesta en JSON
    const resultado = await resp.json();

    // mostramos el resultado
    document.getElementById("resultado").innerHTML =    
      `${resultado.mensaje}: <strong>${resultado.resultado}</strong>`;
  } catch (error) {
    document.getElementById("resultado").innerHTML =
      "Error al conectar con el servidor";
    console.error(error);
    } 
  }

