const registros = [];
const form = document.getElementById('registroForm');
const lista = document.getElementById('listaRegistros');
const verBtn = document.getElementById('verRegistrosBtn');

form.addEventListener('submit', function(e) {
    e.preventDefault();
    const apellidos = form.Apellidos.value;
    const nombres = form.Nombres.value;
    const matricula = form.Matricula.value;
    const correo = form.CorreoUTSC.value;
    registros.push({ apellidos, nombres, matricula, correo });
    form.reset();
    alert('Registro guardado');
});

verBtn.addEventListener('click', function() {
    if (registros.length === 0) {
        lista.innerHTML = "<p>No hay registros.</p>";
    } else {
        let html = "<h3>Registros:</h3><ul>";
        registros.forEach(r => {
            html += `<li>${r.apellidos}, ${r.nombres} - Matrícula: ${r.matricula} - Correo: ${r.correo}</li>`;
        });
        html += "</ul>";
        lista.innerHTML = html;
    }
    lista.style.display = 'block';
});