<?php

/**
 * Implementación del algoritmo de ordenamiento Bubble Sort.
 * @param array $arr El arreglo de números a ordenar.
 * @return array El arreglo ordenado en forma descendente.
 */

function bubbleSortDescendente(array $arr): array
{
    // Se obtiene el número total de elementos en el arreglo.
    $n = count($arr);

    // El bucle externo controla el numero de pasadas a traves del arreglo
    // Se necesitan n-1 pasadas para asegurar que todos los elementos encuentren su posición correcta
    for ($i = 0; $i < $n - 1; $i++) {
        
        // El bucle interno realiza las comparaciones y los intercambios
        // En cada pasada i, el i elemento mas grande a su posicion final, por lo que el bucle interno puede ser mas corto en cada iteracion
        for ($j = 0; $j < $n - $i - 1; $j++) {
            
            // Condicion para ordenamiento desendente
            // Si el elemento actual es MENOR que el siguiente, deben intercambiar posiciones
            if ($arr[$j] < $arr[$j + 1]) {
                
                // Proceso de intercambio
                // Se utiliza una variable temporal para no perder el valor
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }

    // Se retorna el arreglo ya ordenado.
    return $arr;

}
?>