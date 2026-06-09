<?php 
get_header();
?>

    <div class="container-fluid" style="padding-top:10vh;" >
        <div class="row">
            <div class="content col-8" style="background: yellow; min-height:10vh"">

                <h5 class=" text-center mt-2 mb-4">Contenido Principal</h5>

                <div class="cartas row">

                    <?php
                    for ($i = 0; $i <= 5; $i++) {
                    ?>

                        <div class="col-4 mb-4">

                            <div class="card h-100">

                                <img src="img/foto.png"
                                    class="imagen"
                                    alt="">

                                <div class="card-body">

                                    <h5 class="card-title text-center">
                                        Carta 
                                    </h5>

                                    <p class="card-text">
                                        Some quick example text to build on the card.
                                    </p>

                                    <a href="#" class="btn btn-primary">
                                        Más información
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php
                    }
                    ?>
                </div>

            </div>

            <div class="sidebar col-4 container" style="background: red; min-height:80vh">

                <h5 class="text-center mt-2">Sidebar</h5>

                <div class="rectangulo col-12 mt-4" style="background: blue; height:30vh">
                    <p>sdfghjk</p>
                </div>

                <div class="rectangulo col-12 mt-4" style="background: white; height:30vh">
                    <p>sdfghjk</p>
                </div>


            </div>

        </div>
    </div>
</body>

<?php 
get_footer();
?>