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
  background-image: url("img/texturas helados.png"); 
  background-size: cover;       
  background-position: center;  
  background-repeat: no-repeat; 
  border-bottom: 0px solid #b42b70;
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

.menu-header .menu-banner {
  width: 30%;
  height: auto; 
  display: block;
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
    <div class="menu-item" data-category="helados" data-desc="Dulce, cremoso y lleno de sabor a arándano fresco.">
      <img src="img/helados/arandano.png" alt="Helado de arandano">
      <h3>Helado de Arándano</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Un clásico suave con aroma a vainilla natural.">
      <img src="img/helados/banana.png" alt="Helado de banana">
      <h3>Helado de Vainilla</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Mezcla perfecta entre café y chocolate.">
      <img src="img/helados/cafecholate.png" alt="Helado de cafecholate">
      <h3>Helado Café-Chocolate</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Sabor delicado con toque especial de canela.">
      <img src="img/helados/canela.png" alt="Helado canela">
      <h3>Helado de Canela</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/cherry.png" alt="Helado cherry">
      <h3>Helado de Cereza</h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/chicle.png" alt="Helado chicle ">
      <h3>Helado de chicle</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/chocolate.png" alt="Helado chocolate">
      <h3>Helado de chocolate</h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/frutilla.png" alt="Helado frutilla">
      <h3>Helado de frutilla</h3>
    </div>    

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/granisado.png" alt="Helado granisado">
      <h3>Helado granisado</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladochocolate.png" alt="Helado heladochocolate">
      <h3>Helado de chocolate</h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladodossabores.png" alt="Helado heladodossabores">
      <h3>Helado de dos sabores</h3>
    </div>  
    
    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladodulce.png" alt="Helado heladodulce">
      <h3>Helado dulce</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladofrutilla.png" alt="Helado heladofrutilla">
      <h3>Helado de frutilla </h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladooreo.png" alt="Helado heladooreo">
      <h3>Helado de oreo </h3>
    </div>    

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladotressabores.png" alt="Helado heladotressabores">
      <h3>Helado de tres sabores </h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladounsabor.png" alt="Helado heladounsabor">
      <h3>Helado de un sabor</h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/heladovainilla.png" alt="Helado heladovainilla">
      <h3>Helado de vainilla </h3>
    </div>    

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/limon.png" alt="Helado limon">
      <h3>Helado de limon</h3>
    </div>

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/mora.png" alt="Helado mora">
      <h3>Helado de mora </h3>
    </div>

   <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/naranja.png" alt="Helado naranja">
      <h3>Helado de naranja </h3>
    </div>    

    <div class="menu-item" data-category="helados" data-desc="Helado afrutado con cereza intensa.">
      <img src="img/helados/vainilla.png" alt="Helado vainilla">
      <h3>Helado de vainilla </h3>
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