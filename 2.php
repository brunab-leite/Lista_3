<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>2 - Contagem regressiva (for)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">Contagem regressiva</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $cont = 10; // define contador como 10

                    for ($cont = 10; $cont >= 1; $cont--) { // cont começa em 10, não pode ficar menor q 1 e valor diminui 1 por vez
                        echo "Número: {$cont} <br>";
                    }


                    ?>

        </div>

    </body>

</html>