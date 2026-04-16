document.getElementById('formMensaje').addEventListener('submit', function(e) {
    e.preventDefault();
    const nombre = document.getElementById('nombre').value;
    const mensaje = document.getElementById('mensaje').value;

    // Crear un objeto con los datos
    const datos = new FormData();
    datos.append('nombre', nombre);
    datos.append('mensaje', mensaje);

    // Enviar a PHP
    fetch('save.php', {
        method: 'POST',
        body: datos
    })
