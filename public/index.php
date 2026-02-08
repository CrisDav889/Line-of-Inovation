
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/styles.css">
    <style>
        a{
            color: #ffffff;
            text-decoration: none;
        }
    </style>

</head>
<body>
    <?php include("../include/header.php"); ?>

    <main>
        <div class="hero">
            <h1>Bienvenidos a line of innovation</h1>
            <p>Noticias de innovación en el mundo de la tecnología</p>
        </div>

        <div class="grid">
            <div class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3syIsCRr6hcJ1EarlfTAKJGxPs31Ae3mA-Q&s" >
                <div class="card-content">
                    <h2>El precio de la memoria ram se desborda</h2>
                    <p>Debido a las exigencias de la industria de la Inteligencia artificial el precio de la memoria ram ha aumentado significativamente.</p>
                    <button class="btn"><a href="https://vandal.elespanol.com/noticia/1350787060/crisis-de-hardware-el-precio-de-la-ram-se-duplica-este-trimestre-y-los-ssd-suben-por-la-alta-demanda-de-la-ia/">Leer más</a></button>
                </div>
            </div>

            <div class="card">
                <img src="assets/opencode.png" >
                <div class="card-content">
                    <h2>Lanzamiento de Opencode</h2>
                    <p>Opencode se lanza como una herramienta gratuita para desarrolladores de software.</p>
                    <button class="btn"><a style = "color: #ffffff; text-decoration: none;" href="https://opencode.ai/">Leer más</a></button>
                </div>
            </div>

            <div class="card">
                <img src="https://helios-i.mashable.com/imagery/articles/03T3x3EuaABS7AQe22KkLoY/hero-image.fill.size_1248x702.v1770308465.jpg" >
                <div class="card-content">
                    <h2>El precio de la Steam Machine es incierto</h2>
                    <p>Debido al aumento de los costos de producción y la demanda del mercado, el precio de las Steam Machines se ha vuelto impredecible.</p>
                    <button class="btn"><a style="color: #ffffff; text-decoration: none;" href="https://vandal.elespanol.com/noticia/1350787141/steam-machine-y-frame-aun-no-tienen-precio-y-fecha-por-la-crisis-de-la-ram-queriamos-compartirlos-en-estas-fechas/">Leer más</a></button>
                </div>
            </div>

            <div class="card">
                <img src="https://andro4all.com/hero/2026/02/samsung-galaxy-s26-ultra-violeta.jpg?width=768&aspect_ratio=16:9&format=nowebp" >
                <div class="card-content">
                    <h2>Innovación en el futuro Galaxy S26 ultra</h2>
                    <p>Se rumorea que el nuevo Samsung Galaxy S26 Ultra tendrá un filtro de privacidad agregado en su pantalla por defecto.</p>
                    <button class="btn"><a href="https://www.xataka.com.mx/celulares-y-smartphones/galaxy-s26-ultra-su-pantalla-tendra-espectacular-caracteristica-que-muchos-van-a-querer-copiar">Leer más</a></button>
                </div>
            </div>

            
          
        </div>
    </main>

    <?php include("../include/footer.php"); ?>
</body>
</html>