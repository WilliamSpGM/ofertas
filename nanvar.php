<?php
session_start();

// Verificar si el cliente está autenticado
$clienteAutenticado = isset($_SESSION['cliente_id']);
?>
<script>
    // Función para agregar producto al carrito
    window.addToCart = function(productId) {
        console.log('Intentando agregar producto al carrito:', productId); // Depuración
        document.getElementById('spinner').classList.add('show'); // Mostrar spinner

        // Obtener el producto desde el servidor
        fetch(`get_product.php?id=${productId}`)
            .then(response => response.json())
            .then(producto => {
                console.log('Detalles del producto:', producto); // Depuración

                // Enviar los datos del producto al servidor de carrito
                return fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(producto),
                });
            })
            .then(response => response.json())
            .then(data => {
                console.log('Respuesta del servidor:', data); // Depuración
                if (data.status === 'success') {
                    alert('Producto añadido al carrito!');
                    // Actualizar el contador del carrito
                    updateCartCount();
                } else {
                    alert('Error: ' + data.message); // Mostrar el mensaje de error
                }
                document.getElementById('spinner').classList.remove('show'); // Ocultar el spinner
            })
            .catch(error => {
                console.error('Error al añadir el producto al carrito:', error);
                document.getElementById('spinner').classList.remove('show'); // Ocultar el spinner en caso de error
            });
    }

    // Función para actualizar el contador del carrito
    function updateCartCount() {
        fetch('get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('cart-count').textContent = data.count;
                }
            })
            .catch(error => {
                console.error('Error al obtener el conteo del carrito:', error);
            });
    }

    // Inicializar el contador del carrito y configurar el evento de cambio en el filtro
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar el contador del carrito al cargar la página
        updateCartCount();

        const fruitsElement = document.getElementById('fruits');
        const searchFormElement = document.getElementById('searchForm');

        if (fruitsElement && searchFormElement) {
            fruitsElement.addEventListener('change', function() {
                searchFormElement.submit();
            });
        }
    });
</script>

<?php
function isActive($page) {
    return basename($_SERVER['PHP_SELF']) == $page ? 'active' : '';
}
?>


<div class="container-fluid fixed-top">
    <div class="container px-0">
        <nav class="navbar navbar-light bg-white navbar-expand-xl">
            <a href="index.php" class="navbar-brand">
                <h1 class="display-6">W Soluciones</h1>
            </a>
            <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="index.php" class="nav-item nav-link <?php echo isActive('index.php'); ?>">Inicio</a>
                    <a href="shop.php" class="nav-item nav-link <?php echo isActive('shop.php'); ?>">Comprar</a>
                    <a href="cart.php" class="nav-item nav-link <?php echo isActive('cart.php'); ?>">Carrito</a>
                    <a href="contact.php" class="nav-item nav-link <?php echo isActive('contact.php'); ?>">Contactanos</a>
                </div>
                <div class="d-flex m-3 me-0">
                    <a href="#" class="position-relative me-4 my-auto">
                        <i class="fa fa-shopping-cart fa-2x"></i>
                        <span id="cart-count" class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1" style="top: -5px; left: 15px; height: 20px; min-width: 20px;">0</span>
                    </a>
                    <?php if ($clienteAutenticado): ?>
                        <a href="logout.php" class="btn btn-danger my-auto">Cerrar Sesión</a>
                    <?php else: ?>
                        <a href="login.php" class="my-auto">
                            <i class="fas fa-user fa-2x"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</div>
