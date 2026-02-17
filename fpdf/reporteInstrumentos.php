<?php

require('./fpdf.php');

class PDF extends FPDF
{

   // Cabecera de página
   function Header()
   {
      //include '../../recursos/Recurso_conexion_bd.php';//llamamos a la conexion BD

      //$consulta_info = $conexion->query(" select *from hotel ");//traemos datos de la empresa desde BD
      //$dato_info = $consulta_info->fetch_object();
      $this->Image('logo1.jpeg', 170, 5, 22); //logo de la empresa,moverDerecha,moverAbajo,tamañoIMG

      $this->Image('funde.png', 11, 12, 40); //logo de la empresa,moverDerecha,moverAbajo,tamañoIMG

      


      
      $this->SetFont('Arial', 'B', 19); //tipo fuente, negrita(B-I-U-BIU), tamañoTexto
      $this->Cell(45); // Movernos a la derecha
      $this->SetTextColor(0, 0, 0); //color

      //creamos una celda o fila
      $this->Cell(110, 15, utf8_decode(' INSTRUMENTOS ACTIVOS'), 1, 1, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
    
  
    
      $this->Ln(3); // Salto de línea




      /* TELEFONO */
      $this->Cell(10);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(59, 10, utf8_decode("Teléfono : 2362-7226"), 0, 0, '', 0);
      $this->Ln(5);

      /* COREEO */
      $this->Cell(10);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(85, 10, utf8_decode("Correo : fundeartessanesteban@hotmail.com "), 0, 0, '', 0);
      $this->Ln(5);
      date_default_timezone_set('America/El_Salvador');

      $fechaHora = date("d/m/Y");
      /* TELEFONO */
      $this->Cell(10);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(85, 10, utf8_decode("Fecha: $fechaHora"), 0, 0, '', 0);
      $this->Ln(10);
      /* TITULO DE LA TABLA */
      //color



      /* CAMPOS DE LA TABLA */
      //color
      $this->SetFillColor(197, 242, 236);
      $this->SetTextColor(0, 0, 0);
      $this->SetDrawColor(163, 163, 163);

      // Configura la fuente
      $this->SetFont('Arial', 'B', 11);

      // Establece la posición en el lado izquierdo de la página
      $this->SetX(25); // Puedes ajustar este valor según tus necesidades

      // Agrega las celdas alineadas a la izquierda
      $this->Cell(30, 10, utf8_decode('CODIGO'), 1, 0, 'C', 1);
      $this->Cell(50, 10, utf8_decode('NOMBRE'), 1, 0, 'C', 1);
      $this->Cell(50, 10, utf8_decode('CATEGORIA'), 1, 0, 'C', 1);
      $this->Cell(30, 10, utf8_decode('MARCA'), 1, 1, 'C', 1);

   }

   // Pie de página
   function Footer()
   {
      $this->SetY(-15); // Posición: a 1,5 cm del final
      $this->SetFont('Arial', 'I', 8); //tipo fuente, negrita(B-I-U-BIU), tamañoTexto
      $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C'); //pie de pagina(numero de pagina)

      $this->SetY(-15); // Posición: a 1,5 cm del final
      $this->SetFont('Arial', 'I', 8); //tipo fuente, cursiva, tamañoTexto
      $hoy = date('d/m/Y');
      $this->Cell(355, 10, utf8_decode($hoy), 0, 0, 'C'); // pie de pagina(fecha de pagina)
   }
}

//include '../../recursos/Recurso_conexion_bd.php';
//require '../../funciones/CortarCadena.php';
/* CONSULTA INFORMACION DEL HOSPEDAJE */
//$consulta_info = $conexion->query(" select *from hotel ");
//$dato_info = $consulta_info->fetch_object();

$pdf = new PDF();
$pdf->AddPage(); /* aqui entran dos para parametros (horientazion,tamaño)V->portrait H->landscape tamaño (A3.A4.A5.letter.legal) */
$pdf->AliasNbPages(); //muestra la pagina / y total de paginas

$i = 0;
$pdf->SetX(45)
;
$pdf->SetFont('Arial', '', 12);
$pdf->SetDrawColor(163, 163, 163); //colorBorde

require "../config/conexion.php";
$sql = "SELECT
instrumento.nombreInstruemento as nombreInstrumeto, 
categoria.nombreCategoria as nombreCategoria, 
marca.nombreMarca as nombreMarca, 
instrumento.estado as estado, 
instrumento.idInstrumento as idInstrumento,
fotoIsntrumento
FROM
categoria
INNER JOIN
instrumento
ON 
    categoria.idCategoria = instrumento.idCategoria
INNER JOIN
marca
ON 
    instrumento.idMarca = marca.idMarca and instrumento.estado='ACTIVO'";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
while ($fila = $result->fetch_assoc()) {      

   $pdf->SetX(25);
   $pdf->Cell(30, 10, $fila['idInstrumento'], 1, 0, 'C', 0);
   $pdf->Cell(50, 10, $fila['nombreInstrumeto'], 1, 0, 'C', 0);
   $pdf->Cell(50, 10, $fila['nombreCategoria'], 1, 0, 'C', 0);
   $pdf->Cell(30, 10, $fila['nombreMarca'], 1, 1, 'C', 0);



   }



$pdf->Output('Marcas.pdf', 'I'); //nombreDescarga, Visor(I->visualizar - D->descargar)
