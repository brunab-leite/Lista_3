<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>10 - Soma dos elementos do array (foreach)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">Soma de elementos</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $num = [10, 20, 30, 40]; 
                $soma = 0;

                    foreach ($num as $valor) {
                        
                            $soma = $soma + $valor;

                    }

                echo "A soma dos números é: $soma";

            ?>

        </div>

    </body>

</html>