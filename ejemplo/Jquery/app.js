$(document).ready(function() {
    $('#form').on('submit', function(e) {
        e.preventDefault();

        const nombre = $('#nombre').val().trim();
        const cantidad = $('#cantidad').val().trim();
        const precio = $('#precio').val().trim();
        const stock = $('#stock').val().trim();

        if (!nombre || !cantidad || !precio || !stock) {
            alert('Por favor complete todos los campos');
            return;
        }

        console.log({
            nombre: nombre,
            cantidad: cantidad,
            precio: precio,
            stock: stock
        });

        alert(`Plato "${nombre}" registrado correctamente.`);
        $('#form')[0].reset(); // Corregido a #form
    });
});