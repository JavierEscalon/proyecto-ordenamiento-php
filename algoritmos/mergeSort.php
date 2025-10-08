<?php

/**
 * Implementación del algoritmo de ordenamiento Merge Sort.
 * Ordena un arreglo de forma ascendente (alfabética para strings).
 * @param array $arr El arreglo de palabras a ordenar.
 * @return array El arreglo ordenado.
 */

function mergeSort(array $arr): array
{
    // Caso base de la recursion: si el arreglo tiene 0 o 1 elemento, ya esta ordenado, por lo que se retorna tal cual
    $count = count($arr);
    if ($count <= 1) {
        return $arr;
    }

    // dividir, se calcula el punto medio del arreglo
    $mid = (int)($count / 2);
    
    // Se divide el arreglo en dos mitades izquierda y derecha
    // array_slice() extrae una porcion del arreglo
    $left = array_slice($arr, 0, $mid);
    $right = array_slice($arr, $mid);

    // Se llama recursivamente a mergeSort para cada mitad, esto continua hasta que se alcanza el caso base
    $leftSorted = mergeSort($left);
    $rightSorted = mergeSort($right);

    // vencer, Se fusionan las dos mitades ya ordenadas y se retorna el resultado
    return merge($leftSorted, $rightSorted);
}

/**
 * Funcion auxiliar que fusiona dos arreglos ordenados en uno solo
 * @param array $left Arreglo de la mitad izquierda ordenado
 * @param array $right Arreglo de la mitad derecha ordenado
 * @return array Arreglo fusionado y completamente ordenado
 */

function merge(array $left, array $right): array
{
    // arreglo para almacenar el resultado de la fusion
    $result = [];
    
    // mientras ambas mitades tengan elementos por procesar
    while (count($left) > 0 && count($right) > 0) {
        // se compara el primer elemento de cada mitad
        if ($left[0] < $right[0]) {
            // si el de la izquierda es menor, se añade al resultado
            // y se elimina del arreglo izquierdo
            $result[] = array_shift($left);
        } else {
            // de lo contrario, se añade el de la derecha al resultado
            // y se elimina del arreglo derecho
            $result[] = array_shift($right);
        }
    }

    // Al final una de las dos mitades puede tener elementos restantes, se añaden todos los elementos restantes de ambas mitades, una de ellas estara vacia al final del resultado.
    return array_merge($result, $left, $right);
}
?>