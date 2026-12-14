<html>
    <head>
        <meta charset="UTF-8">
        <title>Tabla de multiplicar</title> 
        <style>
            h1{
            	text-align:center;
                font:solid;
                color:green;
            }
            table{
            	border-collapse:collapse;
                border-color:black;
            }
            th{
            	border-style:solid;
               
            }
            tr{
            	
            }
        </style>
    </head>
    <body>
        <?php
            //1
       /* $frase = "  Programar en PHP es divertido y poderoso  ";
        echo strlen($frase)."<br>";
        echo str_word_count($frase)."<br>";
        echo strpos($frase, 'PHP')."<br>";
        echo strtoupper($frase)."<br>";
        echo strtolower($frase)."<br>";
        echo str_replace('divertido', 'fascinante',$frase)."<br>";
        echo strrev($frase)."<br>";
        echo trim($frase)."<br>";
        echo substr($frase,0,10)."<br>";*/
        /*$hora_actual= date("H:i");
        $a= strtotime("12:45");
        $b=srtotime("12:55");
        if($h<13){
            echo "<p>Buenos días</p>";
            if($hora_actual>=a && hora_actual<=$b){
                echo"Se aproxima el mediodía";
            } elseif($hora_actual>= strtotime("22:00")){
                echo"Buenas noches";
            }
          }*/
            $numero=8;
            $resultado=0;
            echo "<h1>Tabla de multiplicar del: $numero</h1>";
            echo "<table>";
            echo "<tr><th>Operación</th><th>Resultado</tr>";
            
            function multiplicacion ($numero) {
                for($i=0; $i<=10; $i++){
                    $resultado=$numero * $i;
                    echo "<tr><th>$numero * $i</th><th>$resultado</tr>";
                    if($i%2===0){
                    	echo "<tr style=background-color:blue><td>$numero * $i</td></tr>";									<td>$resultado</td></tr>";
                    }else {
                    	echo "<tr style=background-color:grey><td>$numero * $i</td></tr>";									<td>$resultado</td></tr>";
                    }
                }
            }
            multiplicacion($numero); 
        ?>
    </body>
</html>
