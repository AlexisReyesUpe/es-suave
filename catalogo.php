<?php 
include 'Config/db.php'; // Carga tu conexión que declara el objeto $pdo
include 'includes/header.php'; 

try {
    // Consultamos únicamente los 4 productos de la base de datos para la interfaz limpia
    $query = "SELECT * FROM productos LIMIT 4";
    $stmt = $pdo->query($query);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='bg-red-100 text-red-800 p-4 rounded-xl text-center text-base font-bold'>Error al cargar el catálogo.</p>";
    exit;
}
?>

<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
    <div class="text-center space-y-2">
        <span class="text-nuvilaVerde font-bold uppercase tracking-widest text-base block animate-pulse">Punto de Venta Escolar</span>
        <h2 class="font-serif text-4xl md:text-5xl text-nuvilaVerdeOscuro font-bold">Catálogo de Productos</h2>
        <div class="w-16 h-1 bg-nuvilaVerde mx-auto mt-2"></div>
        <p class="text-gray-800 text-base font-medium pt-3">Inventario en tiempo real conectado a base de datos local mediante PDO.</p>
    </div>

    <div id="pos-alert" class="hidden max-w-4xl mx-auto p-4 rounded-xl text-center text-base font-bold"></div>

    <div class="grid lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-2 grid sm:grid-cols-2 gap-6">
            <?php foreach($productos as $row): ?>
                <div class="bg-white p-6 rounded-3xl border border-nuvilaHueso shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div>
                        <div class="rounded-2xl overflow-hidden bg-nuvilaHueso/20 mb-4 h-44 flex items-center justify-center border border-nuvilaHueso/30">
                            <img src="assets/css/img/<?php echo htmlspecialchars($row['imagen']); ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>" class="h-full w-full object-cover">
                        </div>
                        <h3 class="font-serif text-lg text-nuvilaVerdeOscuro font-bold"><?php echo htmlspecialchars($row['nombre']); ?></h3>
                        <p class="text-sm text-gray-700 mt-2 leading-relaxed"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                        
                        <div class="mt-4 flex justify-between items-center text-sm border-t border-gray-100 pt-3">
                            <span class="text-gray-800 font-semibold">Stock: <strong id="stock-display-<?php echo $row['id']; ?>" class="text-nuvilaVerde font-bold"><?php echo htmlspecialchars($row['stock']); ?> pzas</strong></span>
                            <span class="text-lg font-bold text-nuvilaVerdeOscuro">$<?php echo number_format($row['precio'], 2); ?> MXN</span>
                        </div>
                    </div>
                    
                    <button onclick="agregarAlCarrito(<?php echo $row['id']; ?>)" id="btn-add-<?php echo $row['id']; ?>" <?php echo $row['stock'] <= 0 ? 'disabled' : ''; ?> class="mt-5 w-full bg-nuvilaVerde hover:bg-nuvilaVerdeOscuro disabled:bg-gray-200 disabled:text-gray-400 text-white text-sm font-bold py-3 rounded-xl transition-all duration-200 shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i> <?php echo $row['stock'] <= 0 ? 'Agotado' : 'Agregar al Carrito'; ?>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-nuvilaHueso shadow-md space-y-4 h-fit sticky top-24">
            <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold border-b border-nuvilaHueso pb-3 flex items-center gap-2">
                <i class="fa-solid fa-receipt text-nuvilaVerde"></i> Ticket POS
            </h3>
            
            <div id="carrito-contenedor" class="space-y-3 max-h-60 overflow-y-auto py-2">
                <div id="carrito-vacio" class="text-center py-10 text-gray-500 text-sm space-y-2">
                    <i class="fa-solid fa-basket-shopping text-3xl text-nuvilaHueso"></i>
                    <p class="font-medium">Carrito vacío.<br>Agrega productos de la simulación.</p>
                </div>
            </div>

            <div class="border-t border-nuvilaHueso pt-4 text-sm space-y-2 text-gray-800 font-medium">
                <div class="flex justify-between"><span>Subtotal:</span><span id="ticket-subtotal">$0.00</span></div>
                <div class="flex justify-between font-bold text-base text-nuvilaVerdeOscuro"><span>Total:</span><span id="ticket-total">$0.00 MXN</span></div>
            </div>
            
            <button id="btn-confirmar" onclick="procesarVenta()" disabled class="w-full bg-gray-300 text-gray-500 disabled:cursor-not-allowed enabled:bg-nuvilaVerde enabled:text-white enabled:hover:bg-nuvilaVerdeOscuro text-sm font-bold py-3.5 rounded-xl transition duration-200">
                Confirmar Venta
            </button>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-8 pt-8 border-t border-nuvilaHueso text-sm text-gray-800">
        <div class="bg-white p-6 rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
            <h4 class="font-bold text-nuvilaVerdeOscuro text-base flex items-center gap-2">
                <i class="fa-solid fa-box-open text-nuvilaVerde"></i> Embalaje del Producto
            </h4>
            <p class="leading-relaxed font-normal">
                Envasado manual con jarras graduadas y tapas con cierre hermético para evitar mermas o derrames de líquido durante los traslados. Las botellas viajan protegidas de forma estrictamente vertical dentro de cajas de cartón reciclado hacia su distribución en la región.
            </p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
            <h4 class="font-bold text-nuvilaVerdeOscuro text-base flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-nuvilaVerde"></i> Políticas de Garantía
            </h4>
            <p class="leading-relaxed font-normal">
                Ofrecemos una reposición exprés ante cualquier desperfecto físico, abolladuras, fugas en las tapas o fallas de etiquetado al momento de la entrega. El equipo asume la responsabilidad brindando además soporte educativo personalizado por WhatsApp Business.
            </p>
        </div>
    </div>
</section>

<script>
const productosBD = <?php echo json_encode($productos); ?>;
let carrito = [];

function agregarAlCarrito(id) {
    const producto = productosBD.find(p => p.id == id);
    if (!producto) return;

    const itemCarrito = carrito.find(item => item.id == id);
    const cantidadEnCarrito = itemCarrito ? itemCarrito.cantidad : 0;

    // Validación reactiva contra el stock en memoria local antes de enviar
    if (cantidadEnCarrito >= producto.stock) {
        alert("¡Atención! No hay suficiente stock físico de este producto en este momento.");
        return;
    }

    if (itemCarrito) {
        itemCarrito.cantidad++;
    } else {
        carrito.push({
            id: producto.id,
            nombre: producto.nombre,
            precio: parseFloat(producto.precio),
            cantidad: 1
        });
    }
    actualizarInterfazTicket();
}

function actualizarInterfazTicket() {
    const contenedor = document.getElementById('carrito-contenedor');
    const ticketSubtotal = document.getElementById('ticket-subtotal');
    const ticketTotal = document.getElementById('ticket-total');
    const btnConfirmar = document.getElementById('btn-confirmar');

    if (carrito.length === 0) {
        contenedor.innerHTML = `
            <div id="carrito-vacio" class="text-center py-10 text-gray-500 text-sm space-y-2">
                <i class="fa-solid fa-basket-shopping text-3xl text-nuvilaHueso"></i>
                <p class="font-medium">Carrito vacío.<br>Agrega productos de la simulación.</p>
            </div>`;
        ticketSubtotal.innerText = "$0.00";
        ticketTotal.innerText = "$0.00 MXN";
        btnConfirmar.disabled = true;
        return;
    }

    let html = '';
    let total = 0;

    carrito.forEach((item, index) => {
        const subtotalItem = item.precio * item.cantidad;
        total += subtotalItem;
        html += `
            <div class="flex justify-between items-center bg-nuvilaHueso/10 p-2.5 rounded-xl border border-nuvilaHueso/30 text-sm animate-fadeIn">
                <div class="flex-1">
                    <p class="font-bold text-nuvilaVerdeOscuro">${item.nombre}</p>
                    <p class="text-xs text-gray-500">${item.cantidad} x $${item.precio.toFixed(2)}</p>
                </div>
                <div class="text-right flex items-center gap-3">
                    <span class="font-bold text-gray-800">$${subtotalItem.toFixed(2)}</span>
                    <button onclick="eliminarDelCarrito(${index})" class="text-red-500 hover:text-red-700 transition">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>`;
    });

    contenedor.innerHTML = html;
    ticketSubtotal.innerText = `$${total.toFixed(2)}`;
    ticketTotal.innerText = `$${total.toFixed(2)} MXN`;
    btnConfirmar.disabled = false;
}

function eliminarDelCarrito(index) {
    carrito.splice(index, 1);
    actualizarInterfazTicket();
}

function procesarVenta() {
    if (carrito.length === 0) return;

    const btnConfirmar = document.getElementById('btn-confirmar');
    btnConfirmar.disabled = true;
    btnConfirmar.innerText = "Registrando...";

    // Enviamos el carrito vía asíncrona (Fetch API) a procesar_venta.php
    fetch('procesar_venta.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ productos: carrito })
    })
    .then(res => res.json())
    .then(data => {
        const alertBox = document.getElementById('pos-alert');
        alertBox.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800');
        
        if (data.success) {
            alertBox.classList.add('bg-green-100', 'text-green-800');
            alertBox.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${data.message}`;
            
            // Restamos el stock localmente en pantalla de inmediato
            carrito.forEach(item => {
                const prodRef = productosBD.find(p => p.id == item.id);
                if (prodRef) {
                    prodRef.stock -= item.cantidad;
                    document.getElementById(`stock-display-${item.id}`).innerText = `${prodRef.stock} pzas`;
                    if (prodRef.stock <= 0) {
                        const btnAdd = document.getElementById(`btn-add-${item.id}`);
                        if(btnAdd) {
                            btnAdd.disabled = true;
                            btnAdd.innerHTML = `<i class="fa-solid fa-box"></i> Agotado`;
                        }
                    }
                }
            });
            
            carrito = [];
            actualizarInterfazTicket();
        } else {
            alertBox.classList.add('bg-red-100', 'text-red-800');
            alertBox.innerHTML = `<i class="fa-solid fa-circle-xmark"></i> Error: ${data.message}`;
        }
        
        btnConfirmar.innerText = "Confirmar Venta";
        setTimeout(() => alertBox.classList.add('hidden'), 5000);
    })
    .catch(err => {
        console.error(err);
        alert("Error de red al sincronizar la venta con el servidor.");
        btnConfirmar.disabled = false;
        btnConfirmar.innerText = "Confirmar Venta";
    });
}
</script>

<?php include 'includes/footer.php'; ?>