document.addEventListener("DOMContentLoaded", () => {

	const tipos = ['temp','humedad','viento','incendio'];

	function refreshAll() {
    tipos.forEach(t => refreshDatos(t));
  	}

  	refreshAll();
  	refreshId = setInterval(refreshAll, 10000);
})
function refreshDatos(tipo){
let valor = document.querySelector(`#${tipo}-int`)
valor.innerHTML = (parseInt(valor.innerHTML) + 1)
}
