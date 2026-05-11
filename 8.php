<!DOCTYPE html>
<html lang="pt-bt">
    
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>8 - Tabuada de um número (for)</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>
        <h1 class="text-center mt-5">TABUADA</h1>

        <hr>

        <div class="container text-center my-5">

            <?php

                $num = 2;
                $cont = 1;
                
                    for ($cont = 1; $cont <= 10; $cont++) {

                        $multiplica = ($num*$cont);
                        echo "{$num} x {$cont} = {$multiplica}<br>";

                    }

            ?>

        </div>

    </body>

</html>