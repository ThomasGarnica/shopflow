window.addEventListener('DOMContentLoaded', event => {
    // Simple-DataTables
    // https://github.com/fiduswriter/Simple-DataTables/wiki

    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple, {
            i18n: {

                languaje:{
                    url:'cdn.datatables.net/plug-ins/2.1.8/i18n/es-ES.json',
                },
                pagination: {
                    first: "Primera",      // Primera página
                    previous: "Anterior",  // Página anterior
                    next: "Siguiente",     // Página siguiente
                    last: "Última"         // Última página
                },
                search: "Buscar:",                      // Texto del campo de búsqueda
                lengthMenu: "Mostrar _MENU_ entradas por página", // Texto para la cantidad de entradas por página
                info: "Mostrando _START_ a _END_ de _TOTAL_ entradas", // Texto de la información de la tabla
                infoEmpty: "No hay entradas disponibles",  // Texto cuando no hay datos
                infoFiltered: "(filtrado de _MAX_ entradas totales)" // Texto de filtrado
            }
        });
    }
});
