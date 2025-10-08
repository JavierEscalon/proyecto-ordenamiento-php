<?php

// Se establece la cabecera 'Content-Type' para asegurar que la salida en el navegador se interprete como texto plano, facilitando la legibilidad.
header('Content-Type: text/plain');

echo "=================================================\n";
echo "  GUÍA DE IMPLEMENTACIÓN DE ALGORITMOS DE ORDENAMIENTO\n";
echo "=================================================\n\n";


// SECCIÓN 1: CARGA DE DEPENDENCIAS
// Se cargan los archivos que contienen las implementaciones de los algoritmos, se utiliza 'require_once' para prevenir errores por redeclaración de funciones

require_once 'algoritmos/bubbleSort.php';
require_once 'algoritmos/mergeSort.php';
require_once 'algoritmos/insertionSort.php';


// SECCIÓN 2: DEFINICIÓN DE LOS CONJUNTOS DE DATOS
// Se declaran y se inicializan los arreglos que servirán como datos de entrada para cada una de las funciones de ordenamiento a evaluar

// Arreglo de enteros para Bubble Sort, incluye negativos y duplicados
$numeros = [64, 34, 25, 12, 22, 11, 90, -5, 34, 0];

// Arreglo de cadenas de texto para Merge Sort
$palabras = ["Manzana", "Banana", "Kiwi", "Fresa", "Uva", "Naranja"];

// Arreglo de cadenas de texto para Insertion Sort
$nombres = ["Carlos", "Ana", "Beatriz", "David", "Elena", "Fernando"];


// SECCIÓN 3: EJECUCIÓN DE ALGORITMOS Y PRESENTACIÓN DE RESULTADOS
// Bloque principal donde se invocaran las funciones de ordenamiento, para cada algoritmo, se mostrara el estado del arreglo antes y despues de ser procesado para verificar la correcta implementacion


echo "********** EJERCICIO 1: BUBBLE SORT (DESCENDENTE) **********\n";
// Se muestra el arreglo original para comparacion
// implode() es una funcion de PHP que une los elementos de un arreglo en una cadena
echo "Arreglo Original:  [" . implode(", ", $numeros) . "]\n";

// Se llama a la funcion de ordenamiento y se guarda el resultado
$numerosOrdenados = bubbleSortDescendente($numeros);

// Se muestra el arreglo despues de aplicar el algoritmo
echo "Arreglo Ordenado:  [" . implode(", ", $numerosOrdenados) . "]\n";
echo "\n\n";


echo "********** EJERCICIO 2: MERGE SORT (ALFABÉTICO) **********\n";
// se muestra el arreglo original de palabras
echo "Arreglo Original:  [" . implode(", ", $palabras) . "]\n";

// se llama a la funcion de ordenamiento Merge Sort
$palabrasOrdenadas = mergeSort($palabras);

// se muestra el resultado ordenado alfabeticamente
echo "Arreglo Ordenado:  [" . implode(", ", $palabrasOrdenadas) . "]\n";
echo "\n\n";


echo "********** EJERCICIO 3: INSERTION SORT (ALFABÉTICO) **********\n";
// se muestra el arreglo original de nombres
echo "Arreglo Original:  [" . implode(", ", $nombres) . "]\n";

// se llama a la funcion de ordenamiento Insertion Sort
$nombresOrdenados = insertionSort($nombres);

// se muestra el resultado ordenado alfabeticamente
echo "Arreglo Ordenado:  [" . implode(", ", $nombresOrdenados) . "]\n";
echo "\n\n";

?>