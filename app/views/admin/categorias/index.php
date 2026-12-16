<?php require __DIR__ . '/../../layouts/header.php'; ?>
<?php if(\Core\Auth::esAdmin()): ?>
    <div class="card p-2">
        <h4>Categorías</h4>
        <div class="col-md-2 mb-2">
            <a href="<?= BASE_URL ?>/admin/categorias/nuevo" class="btn btn-success"> + Nueva Categoría</a>
        </div>
        <style>
            .category-table-wrap {
                width: 100%;
                min-width: 0;
                max-width: 100%;
                overflow-x: hidden;
            }

            #tabla-categoria_wrapper {
                min-width: 0;
                max-width: 100%;
                overflow-x: hidden;
            }

            #tabla-categoria_wrapper > .row {
                margin-right: 0;
                margin-left: 0;
            }

            #tabla-categoria {
                width: 100% !important;
                table-layout: fixed;
            }

            #tabla-categoria th:nth-child(1),
            #tabla-categoria td:nth-child(1) {
                width: 7% !important;
            }

            #tabla-categoria th:nth-child(2),
            #tabla-categoria td:nth-child(2) {
                width: 20% !important;
            }

            #tabla-categoria th:nth-child(3),
            #tabla-categoria td:nth-child(3) {
                width: 35% !important;
                white-space: normal;
                overflow-wrap: anywhere;
            }

            #tabla-categoria th:nth-child(4),
            #tabla-categoria td:nth-child(4) {
                width: 14% !important;
            }

            #tabla-categoria th:nth-child(5),
            #tabla-categoria td:nth-child(5) {
                width: 24% !important;
                white-space: normal;
            }

            .category-actions {
                display: flex;
                flex-wrap: wrap;
                gap: .35rem;
            }

            .category-actions form {
                margin: 0;
            }
        </style>
        <div class="category-table-wrap">
            <table id="tabla-categoria" class="table table-bordered table-hover align-middle tabla-sm">
                <thead class="table-light">
                    <tr>
                        <th>Nro</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Será datatable con AJAX JS -->
                </tbody>
            </table>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const tablaCategoria = $('#tabla-categoria').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                lengthChange: false,
                paging: false,
                pageLength: -1,
                autoWidth: false,
                dom: "<'row'<'col-sm-12'tr>>",
                ajax: {
                    url: '<?= BASE_URL ?>/admin/categorias/datatable',
                    type: 'GET',
                    data: function(d) {
                        // Puedes agregar parámetros adicionales aquí si es necesario
                    }
                },
                columns: [
                    { data: null, render: function(data, type, row, meta){
                        return meta.row + 1; // Números de fila
                    } },
                    { data: 'nombre'},
                    { data: 'descripcion'},
                    { data: 'estado_text'},
                    { 
                        data: null, 
                        orderable: false, 
                        searchable: false,
                        render: function(data, type, row){
                            return `
                                <div class="category-actions">
                                <a href="<?= BASE_URL ?>/admin/categorias/editar/${row.id}" class="btn btn-sm btn-primary">Editar</a>
                                <form action="<?= BASE_URL ?>/admin/categorias/eliminar/${row.id}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de desactivar esta categoría?');">
                                    <button type="submit" class="btn btn-sm btn-danger">Desactivar</button>
                                </form>
                                </div>
                            `;
                        } 
                    }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
                }
            });
        });
    </script>
<?php else: ?>
    <div class="alert alert-danger" role="alert">
        No tienes permisos para acceder a esta página.
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>