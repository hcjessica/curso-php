<?php

echo "holi"." a<br>";
print "solo esta cadena<br>";
echo "<br>";echo "<br>";

const PI = 3.14159;
define("gravedad", 10);

echo "Valor PI: ", PI;
echo "<br>";
echo "Valor GRAVEDAD: ", gravedad;
echo "<br>";
echo "<br>";

//Getting type of data
$numero = 20.4;
echo gettype($numero),"<br>";

$cadena = "texto";
echo gettype($cadena),"<br>";

$entero = 6;
echo gettype($entero),"<br>";

$boolean = true;
echo gettype($boolean),"<br>";
echo "<br>";

//Changing type of data
echo "el numero ".$numero. " es ".gettype($numero).", ahora convertido es: ". intval($numero).", es decir un ".gettype(intval($numero))."<br>";
echo "el numero ".$entero. " es ".gettype($entero).", ahora convertido es: ". floatval($entero).", es decir un ".gettype(floatval($entero))."<br>";
echo "<br>";

//Print values
$nombre = "Felipe";
echo "Hola soy {$nombre} de la Guardia";
echo "<br>";
echo "soy $nombre";
echo "<br>";
echo "<br>";

//Escape character - Inverted diagonal
echo "\"Mario\", ya te dije!";
echo "<br>";
echo 'I don\'t know';
echo "<br>";
echo "Con comillas dobles imprimo una variable; $nombre";
echo "<br>";
echo "<br>";

//heredoc
echo <<<FraseLarga
Hola $nombre
'Solo lee...',
"no usé el slash invertido"
FraseLarga;

echo "<br>";

//nowdoc
echo <<<'FraseLarga'
Actuo como comillas simples,
'Solo lee...',
"no usé el slash invertido"
FraseLarga;
echo "<br>";
echo "<br>";

//finding words and extracting
$frase = "No tengo 1 sino 7 vidas donde aprendi a renacer, yeah, 7 vidas iii";
echo "frase: $frase";
echo "<br>";
$posicionEncontrada = strpos($frase,"vidas");
echo "posicion: $posicionEncontrada";
echo "<br>";
$extrae = substr($frase, $posicionEncontrada);
echo "texto extraido 1: $extrae";
echo "<br>";
$posicionEncontrada = strpos($frase,"vidas", 19);
echo "nueva posicion: $posicionEncontrada";
echo "<br>";
$extrae = substr($frase, $posicionEncontrada);
echo "texto extraido 2: $extrae";
echo "<br>";
$extrae = substr($frase, $posicionEncontrada, 5);
echo "texto extraido 3: $extrae";
echo "<br>";
$extrae = substr($frase, $posicionEncontrada, -2);
echo "texto extraido 4: $extrae";
echo "<br>";
echo "<br>";

//replacing and formatting
$RFC = "91 57 1A EC E7";
$buscar = " ";
$reemplaza = ":";

$resultado = str_replace($buscar, $reemplaza, $RFC);
echo $resultado;
echo "<br>";
echo "<br>";

$anio = 1995;
$mes = "07";
$dia = "31";
$formato = "%s/%s/%s";
echo sprintf($formato, $dia, $mes, $anio);
echo "<br>";
echo "<br>";

//operators
$valor = 2;
var_dump($valor == 5);
echo "<br>";
var_dump($valor === "3");
echo "<br>";
var_dump($valor != 5);
echo "<br>";
var_dump($valor <> 5);
echo "<br>";
var_dump($valor !== "5");
echo "<br>";
var_dump($valor > 15);
echo "<br>";
var_dump($valor >= 15);
echo "<br>";
var_dump($valor < 15);
echo "<br>";
var_dump($valor <= 15);
echo "<br>";
var_dump($valor <=> 8);
echo "<br>";
echo "<br>";

echo +($valor);
echo "<br>";
echo -($valor);
echo "<br>";
echo $valor + 3;
echo "<br>";
echo $valor - 3;
echo "<br>";
echo $valor / 3;
echo "<br>";
echo $valor * 3;
echo "<br>";
echo $valor % 3;
echo "<br>";
echo $valor ** 3;
echo "<br>";
echo "<br>";

$a = 5;
$b = & $a;
$a = 1;
echo "el valor de b: es $b";
echo "<br>";
$saludo = "Hola ";
$saludo .= $nombre;
echo $saludo;
echo "<br>";
echo "<br>";

$edad = 19;
$mayor = $edad >= 18;

$rpsta = "SI";
$regalo = $rpsta == "SI";

var_dump($mayor and $regalo);
echo "<br>";
var_dump($mayor && $regalo);
echo "<br>";
var_dump($mayor or $regalo);
echo "<br>";
var_dump($mayor || $regalo);
echo "<br>";
var_dump($mayor xor $regalo);
echo "<br>";
var_dump(!$mayor);
echo "<br>";
echo "<br>";

echo  $valor += 2;
echo "<br>";
echo ++$valor;
echo "<br>";
echo $valor++;
echo "<br>";
echo --$valor;
echo "<br>";
echo $valor--;
echo "<br>";
echo $valor;
echo "<br>";
echo "<br>";

//ternary operator
echo $valor > 3 ? "aprobó" : "jaló";
echo "<br>";
//Elvis operator
$valor = null;
echo $valor ?: "not value";
echo "<br>";
//fusion null operator
echo $promedio ?? 'var not found';
echo "<br>";
echo "<br>";

//precedency of operators
var_dump( $edad >= 18 and "Hola" == "Hla");
echo "<br>";
var_dump( $edad >= 18 && "Hola" == "Hla");
echo "<br>";

//structures of control
$numero  = 3;
if($edad > 2){ echo "mayor";}else if($edad == 0){ echo "igual a cero";}else{ echo "otro numero";}
echo "<br>";
switch($numero){
    case 1:
        break;
    case 2:
        break;
    default:
        break;
}
echo "<br>";
echo match($numero){
    1=> "soy 1",
    2=> "soy 2",
    3=> "soy 3",
    4=> "soy 4"
};
echo "<br>";
while($numero < 10)
{
    echo "el valor es: $numero";
    echo "<br>";
    $numero++;
}
echo "<br>";
do{
    echo "el valor es: $numero";
    echo "<br>";
    $numero++;
}while($numero < 15);
echo "<br>";
for($i = 0; $i < 5; $i++)
{
    echo "Recorriendo numeros; $i";
    echo "<br>";
}
echo "<br>";
$arreglo = ["elena", "renato"];
foreach($arreglo as $empleado)
{
    echo "Recorriendo empleados; $empleado";
    echo "<br>";
}
echo "<br>";
echo "<br>";

//arrays
echo "el empleado se llama: $arreglo[1]";
echo "<br>";
foreach($arreglo as $index => $empleado)
{
    echo "El empleado: $empleado tiene la posicion: $index";
    echo "<br>";
}
$arregloAsociativo = ["codigo" => "E001", "nombres" => "Teresa"];
echo "<br>";
foreach($arregloAsociativo as $index => $valor)
{
    echo "$index: $valor";
    echo "<br>";
}
echo "<br>";
echo "<br>";