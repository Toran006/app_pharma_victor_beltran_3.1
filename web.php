<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/clientes/vip', function() {
    // Creamos la lista de clientes VIP
    $clientes = [
    (object) ['id' => 1, 'nombre' => 'Andres Beltran', 'telefono' => '+503 8755436', 'puntos_acumulados' => 15 ],
    
    (object) ['id' => 2, 'nombre' => 'Toran Guevara', 'telefono' => '+503 87203936', 'puntos_acumulados' => 5 ],
    
    (object) ['id' => 3, 'nombre' => 'Victoria Castilla', 'telefono' => '+503 8758436', 'puntos_acumulados' => 25 ],
    ]; 

    //Creamos la tabla con los registros de los clientes de  forma dinamica

    $html = '
    <table border= 1 cellspacing=0>
        <thead>
            <tr>
                <th>ID CLIENTE</th>
                <th>NOMBRE</th>
                <th>TELEFONO</th>
                <th>PUNTOS ACUMULADOS</th>
            </tr>
        </thead>
        <tbody>

    
    ';
    foreach ($clientes as $cliente) {
        $html .= " 
            <tr>
                <td> $cliente->id </td>
                <td> $cliente->nombre </td>
                <td> $cliente->telefono </td>
                <td> $cliente->puntos_acumulados </td>
            </tr>
         ";
    }
    $html .= '
        </tbody>
    </table>
    ';

    //Pintamos en la ventana del nevegador la tabla
    echo $html;
});


// Ejercicio 2: Panel de Proveedores
Route::get('/proveedores/internacionales', function() {

    $proveedores = [
     (object)['empresa' => 'Pharma Life', 'pais_origen' => 'Estados Unidos', 'medicamento_principal' => 'Paracetamol', 'tiempo_entrega_dias' => 10],

    (object)['empresa' => 'MediGlobal', 'pais_origen' => 'Alemania', 'medicamento_principal' => 'Ibuprofeno', 'tiempo_entrega_dias' => 15],

    (object)['empresa' => 'Medic Plus', 'pais_origen' => 'Alemania', 'medicamento_principal' => 'Ibuprofeno', 'tiempo_entrega_dias' => 18],

    ];

    $html = '
    <table border= 1 cellspacing=0>
        <thead>
            <tr>
                <th>EMPRESA</th>
                <th>PAIS DE ORIGEN</th>
                <th>MEDICAMENTO PRINCIPAL</th>
                <th>TIEMPO DE ENTREGA (DIAS)</th>
            </tr>
        </thead>
        <tbody>
    ';

    foreach ($proveedores as $proveedor) {

     $tiempo = $proveedor->tiempo_entrega_dias;

        if($tiempo > 15){
            $tiempo .= " días (Demora Crítica)";
        }else{
            $tiempo .= " días";
        }
    
        $html .= "
            <tr>
                <td> $proveedor->empresa </td>
                <td> $proveedor->pais_origen </td>
                <td> $proveedor->medicamento_principal </td>
                <td> $tiempo </td>
            </tr>
        ";
    }
    $html .= '
        </tbody>
    </table>
    ';  

     //Pintamos en la ventana del nevegador la tabla
    echo $html;
});


//Ejercicio 3: Inventario de Lotes
Route::get('/lotes/inventario', function() {
    $lotes = [
        (object)['codigo_lote' => 'L001', 'nombre_medicamento' => 'Paracetamol', 'cantidad_cajas' => 100, 'temperatura_requerida_celsius' => '20'],
        (object)['codigo_lote' => 'L002', 'nombre_medicamento' => 'Insulina', 'cantidad_cajas' => 50, 'temperatura_requerida_celsius' => '4'],
        (object)['codigo_lote' => 'L003', 'nombre_medicamento' => 'Vacuna Influenza', 'cantidad_cajas' => 75, 'temperatura_requerida_celsius' => '2'],
    ];

    $html = '
    <table border= 1 cellspacing=0>
        <thead>
            <tr>
                <th>LOTE</th>
                <th>MEDICAMENTO</th>
                <th>CANTIDAD</th>
                <th>TEMPERATURA REQUERIDA (°C)</th>
            </tr>
        </thead>
        <tbody>
    ';

    foreach ($lotes as $lote) {

    //Condicional para verificar si el lote requiere cadena de frío
        $nombre = $lote->nombre_medicamento;

        if($lote->temperatura_requerida_celsius <= 5){
            $nombre .= " [Requiere Cadena de Frío]";
        }

        $html .= "
            <tr>
                <td> $lote->codigo_lote </td>
                <td> $nombre </td>
                <td> $lote->cantidad_cajas </td>
                <td> $lote->temperatura_requerida_celsius </td>
            </tr>
        ";
    }
    $html .= '
        </tbody>
    </table>
    ';  

     //Pintamos en la ventana del nevegador la tabla
    echo $html;
});



require __DIR__.'/settings.php';
require __DIR__.'/categorias.php';
require __DIR__.'/medicamentos.php';

