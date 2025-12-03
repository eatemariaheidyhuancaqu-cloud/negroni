<?php
include 'Configuracion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Negroni | Helados y Waffles</title>
  <link rel="stylesheet" href="estilo.css">
  <link href="https://fonts.googleapis.com/css2?family=Leelawadee+UI&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<style>
.logo {
  height: 30px;
  object-fit: contain;
  margin-right: 2rem;
}



.menu-header {
  text-align: center;
  padding: 3rem 1rem;
  background-image: url("img/banner.png"); 
  background-size: cover;       
  background-position: center;  
  background-repeat: no-repeat; 
  border-bottom: 0px solid #B42B6F;
  position: relative;
}


.menu-header::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.23); 
  backdrop-filter: blur(1px);
  z-index: 0;
}


.menu-header h1,
.filter-nav {
  position: relative;
  z-index: 1;
}

.menu-header {
  text-align: center;
  padding: 3rem 1rem;
  background-image: url("img/texturas chocolate.png"); 
  background-size: cover;       
  background-position: center;  
  background-repeat: no-repeat; 
  border-bottom: 0px solid #B42B6F;
  position: relative;
}


.menu-header::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0); 
  backdrop-filter: blur(0px);
  z-index: 0;
}


.menu-header h1,
.filter-nav {
  position: relative;
  z-index: 1;
}
.menu-header .menu-banner {
  width: 30%;
  height: auto; 
  display: block;
}












        .menu-container {
  max-width: 1200px;
  margin: auto;
  padding: 20px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 25px;
}

.menu-item {
  text-align: center;
  padding: 15px;
  cursor: pointer;
  transition: 0.3s;
}


.menu-item img {
  width: 100%;
  height: 200px;        
  object-fit: contain;  
  display: block;
  border-radius: 8px;
}



.menu-item:hover img {
  transform: scale(1.08);
}

.menu-item h3 {
  margin-top: 10px;
  font-size: 18px;
}



.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}

.modal.show {
    display: flex;
}

.modal-content {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    width: 320px;
    text-align: center;
    animation: aparecer .3s ease;
}

.close {
    cursor: pointer;
    float: right;
    font-size: 24px;
}

@keyframes aparecer {
    from { transform: scale(.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}


</style>

<body>

  <header class="main-header">
    <div class="header-container">
      <div class="logo-area">
        <img src="img/logo.png" alt="Negroni Logo" class="logo">
      </div>
      <nav class="main-nav">
        <ul>
          <li><a href="index.html ">Promociones</a></li>
          <li><a href="index.php"class="active">Menú</a></li>
          <li><a href="nosotros.html">Nosotros</a></li>
          <li><a href="contacto.html">Contacto</a></li>
        </ul>
      </nav>
      <button class="nav-toggle" aria-label="Abrir menú">☰</button>
    </div>
  </header>

   <section class="menu-header">
    <center><img src="img/log.png" alt="Menú Negroni" class="menu-banner"></center>
    <nav class="filter-nav">
      <button class="filter-btn active">
    <a href="index.php" style="color: inherit; text-decoration: none;">
        Todo
    </a></button>


     <button class="filter-btn active">
    <a href="cafes.php" style="color: inherit; text-decoration: none;">
        Cafés
    </a></button>

     <button class="filter-btn active">
    <a href="helados.php" style="color: inherit; text-decoration: none;">
        Helados
    </a></button>

     <button class="filter-btn active">
    <a href="waffles.php" style="color: inherit; text-decoration: none;">
        Waffles
    </a></button>

     <button class="filter-btn active">
    <a href="jugos.php" style="color: inherit; text-decoration: none;">
        Jugos
    </a></button>

   


      
    </nav>
  </section>


<main class="menu-container">

    <div class="menu-item" data-category="cafes" 
         data-desc="Café intenso, puro y aromático, ideal para los amantes del sabor fuerte.">
      <img src="img/cafes/espresso.png" alt="Café Espresso">
      <h3>Café Espresso</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Café con leche suave y cremoso, perfecto para cualquier momento del día.">
      <img src="img/cafes/latte.png" alt="Café Latte">
      <h3>Café Latte</h3>
    </div>

    <div class="menu-item" data-category="cafes" 
         data-desc="Café clásico americano, ligero pero con sabor equilibrado.">
      <img src="img/cafes/cafeamericano.png" alt="Café Americano">
      <h3>Café Americano</h3>
    </div>

    <div class="menu-item" data-category="cafes" 
         data-desc="Café espresso con leche espumada, cremoso y aromático.">
      <img src="img/cafes/capuccino.png" alt="Café Capuchino">
      <h3>Café Capuchino</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Café espresso con una pequeña capa de leche para suavizar su intensidad.">
      <img src="img/cafes/cortado.png" alt="Café Cortado">
      <h3>Café Cortado</h3>
    </div>

    <div class="menu-item" data-category="cafes" 
         data-desc="Café italiano servido con una bola de helado de vainilla bañada en espresso caliente.">
      <img src="img/cafes/affogato.png" alt="Café Affogato">
      <h3>Café Affogato</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Espresso con microespuma sedosa, textura cremosa y sabor equilibrado.">
      <img src="img/cafes/flatwhite.png" alt="Café Flat White">
      <h3>Café Flat White</h3>
    </div>

        <div class="menu-item" data-category="cafes" 
         data-desc="Refrescante café americano servido con hielo. Suave y ligero.">
      <img src="img/cafes/americanofrio.png" alt="Café Americano Frío">
      <h3>Café Americano Frío</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Café con leche suave y cremoso, perfecto para cualquier momento del día.">
      <img src="img/cafes/latte.png" alt="Café Latte">
      <h3>Café Latte</h3>
    </div>


    <div class="menu-item" data-category="cafes"
         data-desc="Café espresso con un toque de espuma de leche. Intenso y elegante.">
      <img src="img/cafes/machiatto.png" alt="Café Macchiato">
      <h3>Café Macchiato</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Deliciosa mezcla de café espresso con chocolate y leche.">
      <img src="img/cafes/mocha.png" alt="Café Mocha">
      <h3>Café Mocha</h3>
    </div>

        <div class="menu-item" data-category="cafes"
         data-desc="Versión fría del clásico latte, refrescante y ligera.">
      <img src="img/cafes/lattefrio.png" alt="Café Latte Frío">
      <h3>Café Latte Frío</h3>
    </div>

    <div class="menu-item" data-category="cafes"
         data-desc="Versión fría del mocha, dulce, refrescante y perfecta para los días cálidos.">
      <img src="img/cafes/mochafrio.png" alt="Café Mocha Frío">
      <h3>Café Mocha Frío</h3>
    </div>

</main>



     <div class="modal" id="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2 id="modal-title"></h2>
      <p id="modal-desc">Descripción del producto.</p>
    </div>
  </div>


  
 <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-section">
        <h4>Enlaces Rápidos</h4>
        <a href="#">Menú</a>
        <a href="#">Promociones</a>
        <a href="#">Nosotros</a>
        <a href="#">Contacto</a>
      </div>
      <div class="footer-section">
        <h4>Políticas</h4>
        <a href="#">Política de Privacidad</a>
    <a href="#">Términos y Condiciones</a>
      </div>
          <div class="footer-section siganos">
           <div class="social-links">
        <a href="https://wa.me/XXXXXXXXXX" target="_blank"><i class="fab fa-whatsapp"></i></a>
        <a href="https://www.tiktok.com/@tuperfil" target="_blank"><i class="fab fa-tiktok"></i></a>
        <a href="https://www.facebook.com/tupagina" target="_blank"><i class="fab fa-facebook"></i></a>
    </div>

      </div>
    </div>
    <p class="copy">© 2025 Negroni — Todos los derechos reservados.</p>
  </footer>








  <script>
  const modal = document.getElementById("modal");
  const modalTitle = document.getElementById("modal-title");
  const modalDesc = document.getElementById("modal-desc");
  const closeBtn = document.querySelector(".close");

  document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', () => {
      const title = item.querySelector('h3').textContent;
      const desc  = item.getAttribute('data-desc');

      modalTitle.textContent = title;
      modalDesc.textContent = desc;

      modal.classList.add("show"); 
    });
  });

  closeBtn.addEventListener("click", () => {
    modal.classList.remove("show");
  });

  window.addEventListener("click", (e) => {
    if (e.target === modal) modal.classList.remove("show");
  });
</script>  
</body>
</html>