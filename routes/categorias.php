<?php

use Illuminate\Support\Facades\Route;

Route::get('/categorias', function () {

    $categorias = json_decode(json_encode([
        ["codigo"=>"A02","categoria"=>"Medicamentos para el tratamiento de Trastornos causados por Ácidos"],
        ["codigo"=>"A03","categoria"=>"Medicamentos contra Trastornos Funcionales Gastrointestinales"],
        ["codigo"=>"A04","categoria"=>"Medicamentos Antieméticos y Antinauseosos"],
        ["codigo"=>"A06","categoria"=>"Medicamentos para el Estreñimiento"],
        ["codigo"=>"A07","categoria"=>"Medicamentos Antidiarreicos, Antiinflamatorios y Antiinfecciosos Intestinales"],
        ["codigo"=>"A10","categoria"=>"Medicamentos usados en Diabetes"],
        ["codigo"=>"A11","categoria"=>"Vitaminas"],
        ["codigo"=>"A12","categoria"=>"Suplementos Minerales"]
    ]));

    $html = "
    <h2>Listado de Categorías</h2>

    <table border='1' cellpadding='8' cellspacing='0'>
        <tr style='background:#cccccc'>
            <th>Código</th>
            <th>Categoría</th>
        </tr>";

    foreach($categorias as $categoria){

        $html .= "
        <tr>
            <td>$categoria->codigo</td>
            <td>$categoria->categoria</td>
        </tr>";

    }

    $html .= "</table>";

    return $html;

});