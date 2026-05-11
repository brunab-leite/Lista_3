<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>7 - Contagem de notas aprovadas (foreach)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">Cotagem de notas</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $array = [8, 5, 7, 4, 9]; // 3 aprovados
                $aprovados = 0;

                    foreach ($array as $nota) {

                        if ($nota >= 6) {
                            $aprovados++; // aumenta quantidade de aprovados em 1
                        }

                    }

                echo "Total de aprovados: $aprovados";

            ?>

        </div>

    </body>

</html>