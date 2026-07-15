<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

//ruta de vista01
Route::get('/vista01', function(){
    return view('vista01',[
        'nombre' => 'Victor'
    ]);
});

// ruta de vista02
Route::get('/vista02/{nombre}/{edad}', 
    function ($nombre, $edad){

    return view ('ejercicios.vista02', compact('nombre','edad'));

});

//ruta de ejercicio propuesto
Route::get('/clientes/registro', function() {
    return view('ejercicios.registro');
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


// Ejercicio 4: Historial general de facturas

Route::get('/facturas/clientes/historial', function() {
    $facturas = [
        (object)['numero_factura' => 'F001', 'nombre_cliente' => 'Andres Beltran', 'fecha_emision' => '2023-01-15', 'total_factura' => 150.00, 'estado'=>'Pagada'],
        (object)['numero_factura' => 'F002', 'nombre_cliente' => 'Toran Guevara', 'fecha_emision' => '2023-02-20', 'total_factura' => 200.00, 'estado'=>'Pendiente'],
        (object)['numero_factura' => 'F003', 'nombre_cliente' => 'Victoria Castilla', 'fecha_emision' => '2023-03-10', 'total_factura' => 300.00, 'estado'=>'Pendiente'],
    ];

    $html = '
    <table border= 1 cellspacing=0>
        <thead>
            <tr>
                <th>NUMERO DE FACTURA</th>
                <th>NOMBRE DEL CLIENTE</th>
                <th>FECHA DE EMISION</th>
                <th>TOTAL DE LA FACTURA ($)</th>
                <th>ESTADO</th>
            </tr>
        </thead>
        <tbody>
    ';

    foreach ($facturas as $factura) {
        $estado = $factura-> estado;
        if($estado == "Pendiente"){
            $estado = "PENDIENTE DE COBRO";
        }
        $html .= "
            
            
            <tr>
                <td> $factura->numero_factura </td>
                <td> $factura->nombre_cliente </td>
                <td> $factura->fecha_emision </td>
                <td> $factura->total_factura </td>
                <td> $estado </td>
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


//Ejercicio 5: Detalle de una Factura específica

Route::get('/facturas/clientes/detalle/{numero}', function($numero){

    $facturas = [

        (object)[
            'numero_factura'=>'F001',
            'nombre_cliente'=>'Andres Beltran',
            'fecha_emision'=>'2023-01-15',
            'total_factura'=>150,
            'estado'=>'Pagada'
        ],

        (object)[
            'numero_factura'=>'F002',
            'nombre_cliente'=>'Toran Guevara',
            'fecha_emision'=>'2023-02-20',
            'total_factura'=>200,
            'estado'=>'Pendiente'
        ],

        (object)[
            'numero_factura'=>'F003',
            'nombre_cliente'=>'Victoria Castilla',
            'fecha_emision'=>'2023-03-10',
            'total_factura'=>300,
            'estado'=>'Pagada'
        ]

    ];

    $encontrada = null;

    foreach($facturas as $factura){

        if($factura->numero_factura == $numero){

            $encontrada = $factura;
            break;

        }

    }
    
    if($encontrada){
        $html = "
        <h2>Ficha de Factura</h2>
        <div style='border:1px solid black; width:400px; padding:15px;'>
            <p><strong>Número:</strong> $encontrada->numero_factura</p>
            <p><strong>Cliente:</strong> $encontrada->nombre_cliente</p>
            <p><strong>Fecha:</strong> $encontrada->fecha_emision</p>
            <p><strong>Total:</strong> $$encontrada->total_factura</p>
            <p><strong>Estado:</strong> $encontrada->estado</p>
        </div>
        ";

    }else{
        $html = "<h1>Factura No Encontrada</h1>";
    }
    echo $html;

}
);

//Ejercicio 6:Libro de factura proveedores

Route::get('/facturas/proveedores/resumen', function() {

    $proveedores = [

        (object)['proveedor'=>'Laboratorio Bayer', 'nrc'=>'12345-6', 'monto_sin_iva'=>500],
        (object)['proveedor'=>'Laboratorio MK', 'nrc'=>'65432-1', 'monto_sin_iva'=>750],
        (object)['proveedor'=>'Laboratorio Roche', 'nrc'=>'98765-4', 'monto_sin_iva'=>1000]

    ];

    $totalSinIva = 0;
    $totalIva = 0;
    $totalGeneral = 0;

    $html = '
    <h2>Resumen de Facturas de Proveedores</h2>

    <table border="1" cellspacing="0" cellpadding="8">
        <thead>
            <tr>
                <th>Proveedor</th>
                <th>NRC</th>
                <th>Monto sin IVA</th>
                <th>IVA (13%)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>

    ';

    foreach($proveedores as $proveedor){
        $iva = $proveedor->monto_sin_iva * 0.13;
        $total = $proveedor->monto_sin_iva + $iva;
        $totalSinIva += $proveedor->monto_sin_iva;
        $totalIva += $iva;
        $totalGeneral += $total;
        $html .= "

            <tr>
                <td>$proveedor->proveedor</td>
                <td>$proveedor->nrc</td>
                <td>$".number_format($proveedor->monto_sin_iva,2)."</td>
                <td>$".number_format($iva,2)."</td>
                <td>$".number_format($total,2)."</td>
            </tr>
        ";
    }

    $html .= "

        </tbody>
        <tfoot>
            <tr>
                <th colspan='2'>TOTALES</th>
                <th>$".number_format($totalSinIva,2)."</th>
                <th>$".number_format($totalIva,2)."</th>
                <th>$".number_format($totalGeneral,2)."</th>
            </tr>
        </tfoot>
    </table>
    ";

    //
    echo $html;

});




require __DIR__.'/settings.php';
require __DIR__.'/categorias.php';
require __DIR__.'/medicamentos.php';

