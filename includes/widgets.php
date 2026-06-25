<div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 items-center">
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
            title="Volver al inicio de forma segura"
            class="w-12 h-12 bg-nuvilaVerdeOscuro hover:bg-nuvilaVerde text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 border border-white/20 group">
        <i class="fa-solid fa-arrow-up text-base transition-transform group-hover:-translate-y-0.5"></i>
    </button>

    <!--<button id="userwayCustomTrigger"
            title="Menú de Accesibilidad" 
            class="w-12 h-12 bg-blue-600 hover:bg-blue-700 rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 border border-white/20 p-2.5">
        <img class="w-full h-full object-contain filter invert" role="presentation" alt="Accesibilidad UserWay" src="https://cdn.userway.org/widgetapp/images/body_wh.svg">
    </button>-->

    <a href="https://wa.me/527779608886" target="_blank" 
       title="Soporte Técnico WhatsApp"
       class="w-12 h-12 bg-[#25D366] hover:bg-[#20ba5a] text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 border border-white/20">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
    </a>

    <div class="flex flex-col gap-2 bg-white/90 backdrop-blur-sm p-2 rounded-3xl shadow-xl border border-nuvilaHueso items-center">
        <a href="https://www.tiktok.com" target="_blank" class="w-10 h-10 rounded-full bg-nuvilaCrema/50 flex items-center justify-center text-nuvilaVerde hover:bg-nuvilaVerde hover:text-white transition-all duration-200">
            <i class="fa-brands fa-tiktok text-sm"></i>
        </a>
        <a href="https://www.mercadolibre.com.mx" target="_blank" title="Mercado Libre" class="w-10 h-10 rounded-full bg-nuvilaCrema/50 flex items-center justify-center text-nuvilaVerde hover:bg-nuvilaVerde hover:text-white transition-all duration-200">
            <i class="fa-solid fa-handshake text-xs"></i>
        </a>
        <a href="https://www.facebook.com" target="_blank" class="w-10 h-10 rounded-full bg-nuvilaCrema/50 flex items-center justify-center text-nuvilaVerde hover:bg-nuvilaVerde hover:text-white transition-all duration-200">
            <i class="fa-brands fa-facebook-f text-sm"></i>
        </a>
        <a href="https://www.instagram.com" target="_blank" class="w-10 h-10 rounded-full bg-nuvilaCrema/50 flex items-center justify-center text-nuvilaVerde hover:bg-nuvilaVerde hover:text-white transition-all duration-200">
            <i class="fa-brands fa-instagram text-sm"></i>
        </a>
    </div>
</div>

<script>
    window.userway_config = { account: 'kjnkkEfZy1' };

    window.addEventListener('userway:ready', function () {
        const customBtn = document.getElementById('userwayCustomTrigger');
        if (customBtn) {
            customBtn.addEventListener('click', function () {
                if (typeof userwayTrigger === 'function') { userwayTrigger(); }
            });
        }
    });
</script>
<script src="https://cdn.userway.org/widget.js" data-account="kjnkkEfZy1" data-account-user-trigger="false"></script>