<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>9 - Soma de números pares (while)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">Soma de números pares</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $cont = 1;
                $soma = 0;

                    while ($cont <= 10) { // enquanto o cont for menor ou igual a 10
                        if ($cont % 2 == 0) {
                            $soma = $soma + $cont;
                            //echo "{$cont}<br>"; // ta somando YIPPEEEE
                        }

                    $cont++;

                    }

                echo "A soma dos números PARES de 1 a 10 é: $soma"; // fora do while pra não repetir 5 vezes

            ?>

        </div>

    </body>

</html>