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
  background-image: url("img/cat3.png"); 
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
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
    padding: 20px;
}

.item {
    width: 300px;
}

.thumbnail {
    background: none;        
    border: none;            
    padding: 0;              
    box-shadow: none;        
    transition: transform 1.25s ease;
    cursor: pointer;
}

.thumbnail:hover {
    transform: translateY(-5px);
}


.thumbnail img {
    width: 100%;
    height: auto;
    object-fit: contain;     
    transition: transform .3s ease;
}

.thumbnail:hover img {
    transform: scale(1.08);
}





.img-container {
    width: 100%;
    height:400px;                
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    background: none;
}

.img-container img {
    max-width: 80%;
    max-height: 80%;
    object-fit: contain;        
    transition: transform .3s ease;
}

.img-container:hover img {
    transform: scale(1);
}






.caption h4 {
    font-size: 22px;
    font-weight: 700;
    color: #B42B6F;
    margin-top: 10px;
    margin-bottom: 5px;
    text-align: center;
    letter-spacing: 0.5px;
}

.caption p {
    font-size: 15px;
    color: #643009;
    opacity: 0.9;
    text-align: center;
    line-height: 1.4;
    margin-bottom: 12px;
}


.caption .lead {
    font-size: 20px;
    font-weight: bold;
    color: #C27D20;
    text-align: center;
    display: block;
    padding: 8px 0;
    background: rgba(180, 43, 111, 0.10);
    border-radius: 10px;
}




.img-container {
    width: 100%;
    height: 400px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    position: relative;
}

.img-container img {
    max-width: 80%;
    max-height: 80%;
    object-fit: contain;
    transition: transform .3s ease, filter .3s ease;
}

.img-container::after {
    content: "";
    position: absolute;
    width: 80%;
    height: 80%;
    background: radial-gradient(
        circle,
        rgba(255, 150, 200, 0.45),
        rgba(180, 43, 111, 0.00)
    );
    filter: blur(25px);
    opacity: 0;
    transition: opacity .4s ease;
    pointer-events: none;
}

.img-container:hover::after {
    opacity: 1;
}

.img-container:hover img {
    transform: scale(1.08);
}






/* === BOTÓN FLOTANTE === */
.ice-float-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    background: #ff72b4;
    color: white;
    font-size: 28px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    z-index: 9999;
    transition: transform .2s ease, box-shadow .2s ease;
}

.ice-float-btn:hover {
    transform: scale(1.15);
    box-shadow: 0 12px 28px rgba(0,0,0,0.35);
}

/* === CAPAS DEL EFECTO === */
.layer {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-repeat: no-repeat;
    background-size: cover;
    background-position: top center;
    z-index: 9000;
    transform: translateY(-100%);
    transition: transform 1.2s cubic-bezier(0.77, 0, 0.175, 1);
    pointer-events: none;
}

.layer.show {
    transform: translateY(0);
}

.layer.hide {
    opacity: 0;
    transition: opacity 1.3s ease-out;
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
   
     <?php
                 $query = $db->query("SELECT * FROM mis_productos ORDER BY id ASC");
                    if ($query->num_rows > 0) {
                        while ($row = $query->fetch_assoc()) {
                    ?>
                            <div class="item col-lg-4">
                                <div class="thumbnail">
                                    <div class="caption">
<a href="contacto.html?id=<?php echo $row['id']; ?>">
    <div class="img-container">
        <img src="<?php echo $row["imagen"]; ?>" alt="">
    </div>
</a>

                                        <h4 class="list-group-item-heading"><?php echo $row["name"]; ?></h4>
                                        <p class="list-group-item-text"><?php echo $row["description"]; ?></p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="lead"><?php echo '' . $row["price"] . ' Bs.'; ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <a class="btn btn-success" href="AccionCarta.php?action=addToCart&id=<?php echo $row["id"]; ?>"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p>Producto(s) no existe.....</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
  </main>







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

  <script src="java.js"></script>

  <script>
    const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.main-nav');

toggle.addEventListener('click', () => {
    nav.classList.toggle('open');
});

  </script>
  





<!-- BOTÓN FIJO DE HELADO -->
<button class="ice-float-btn" id="btn-helado">
    <i class="fas fa-ice-cream"></i>
</button>




<!-- CAPAS DEL EFECTO HELADO -->
<div class="layer" id="layer1" style="background-image: url('img/primer.png');"></div>
<div class="layer" id="layer2" style="background-image: url('img/medio.png');"></div>
<div class="layer" id="layer3" style="background-image: url('img/casi.png'); background-position: bottom center;"></div>
<div class="layer" id="layer4" style="background-image: url('img/ultima.png'); background-size: 100% 100%; background-position: center;"></div>









<script>
const btnIce = document.getElementById("btn-helado");

btnIce.addEventListener("click", () => {

    document.getElementById("layer1").classList.add("show");

    setTimeout(() => {
        document.getElementById("layer2").classList.add("show");
    }, 500);

    setTimeout(() => {
        document.getElementById("layer3").classList.add("show");
    }, 1000);

    setTimeout(() => {
        document.getElementById("layer4").classList.add("show");
    }, 1500);

    // Quitarlas después
    setTimeout(() => {
        document.querySelectorAll(".layer").forEach(l => l.classList.add("hide"));

        // limpiar clases después para poder usarlo de nuevo
        setTimeout(() => {
            document.querySelectorAll(".layer").forEach(l => {
                l.classList.remove("show", "hide");
            });
        }, 2000);

    }, 3000);
});
</script>







</body>
</html>

