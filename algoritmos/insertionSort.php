<?php

/**
 * Implementacion del algoritmo de ordenamiento Insertion Sort
 * Ordena un arreglo de forma ascendente, alfabetica para strings
 * @param array $arr El arreglo de nombres a ordenar
 * @return array El arreglo ordenado
 */

function insertionSort(array $arr): array
{
    // se obtiene el numero total de elementos
    $n = count($arr);

    // se itera sobre el arreglo desde el segundo elemento, indice 1 se asume que el primer elemento indice 0 ya es una sublista ordenada
    for ($i = 1; $i < $n; $i++) {
        
        // se selecciona el elemento actual que se va a insertar en la sublista ordenada, este es nuestro elemento clave
        $key = $arr[$i];
        
        // se inicializa un puntero en la posicion anterior a la clave
        $j = $i - 1;
        
        // Bucle de desplazamiento, mientras el puntero  sea valido, mayor o igual a 0 y el elemento en la sublista ordenada sea mayor que nuestra clave
        while ($j >= 0 && $arr[$j] > $key) {
            // se desplaza el elemento de la sublista un lugar a la derecha
            $arr[$j + 1] = $arr[$j];
            // se mueve el puntero hacia la izquierda para seguir comparando
            $j = $j - 1;
        }
        
        // al salir del bucle, la posición j+1 es el lugar correcto para insertar la clave
        $arr[$j + 1] = $key;
    }

    // se retorna el arreglo completamente ordenado
    return $arr;
}
?>