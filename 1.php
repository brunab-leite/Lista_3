<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>1 - Contagem de 1 até 10 (while)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">Números até 10</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $cont = 1; // define contador como 1

                    while ($cont <= 10) {  // enquanto o cont não alcançar 10
                        echo "Número: {$cont} <br>"; 
                        $cont++;  // exiba cont + 1
                    }


                    ?>

        </div>

    </body>

</html>