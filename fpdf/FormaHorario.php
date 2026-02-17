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
      $this->Image('logo1.jpeg', 230, 5, 22); //logo de la empresa,moverDerecha,moverAbajo,tamañoIMG

      $this->Image('funde.png', 11, 12, 40); //logo de la empresa,moverDerecha,moverAbajo,tamañoIMG

      


      
      $this->SetFont('Arial', 'B', 19); //tipo fuente, negrita(B-I-U-BIU), tamañoTexto
      $this->Cell(80); // Movernos a la derecha
      $this->SetTextColor(0, 0, 0); //color

      //creamos una celda o fila
      $this->Cell(110, 15, utf8_decode('REPORTE DE HORARIOS'), 1, 1, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
    
  
    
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
      $this->SetX(12); // Puedes ajustar este valor según tus necesidades

      // Agrega las celdas alineadas a la izquierda
      $this->Cell(24, 10, utf8_decode('DIA'), 1, 0, 'C', 1);
      $this->Cell(26, 10, utf8_decode('HORA INICIO'), 1, 0, 'C', 1);
      $this->Cell(20, 10, utf8_decode('HORA FIN'), 1, 0, 'C', 1);
      $this->Cell(49, 10, utf8_decode('ASIGNATURA'), 1, 0, 'C', 1);
      $this->Cell(46, 10, utf8_decode('AULA'), 1, 0, 'C', 1);
      $this->Cell(90, 10, utf8_decode('MAESTRO'), 1, 1, 'C', 1);
      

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
      $this->Cell(500, 10, utf8_decode($hoy), 0, 0, 'C'); // pie de pagina(fecha de pagina)
   }
}

//include '../../recursos/Recurso_conexion_bd.php';
//require '../../funciones/CortarCadena.php';
/* CONSULTA INFORMACION DEL HOSPEDAJE */
//$consulta_info = $conexion->query(" select *from hotel ");
//$dato_info = $consulta_info->fetch_object();

$pdf = new PDF();
$pdf->AddPage('H','letter'); /* aqui entran dos para parametros (horientazion,tamaño)V->portrait H->landscape tamaño (A3.A4.A5.letter.legal) */
$pdf->AliasNbPages(); //muestra la pagina / y total de paginas

$i = 0;
$pdf->SetX(45)
;
$pdf->SetFont('Arial', '', 9);
$pdf->SetDrawColor(163, 163, 163); //colorBorde

require "../config/conexion.php";
$sql = "SELECT h.idHorario, h.dia, h.horaInicio, h.horaFin, a.nombreAsignatura, h.estado, au.nombreAula, e.nombresEmpleado, h.bitacora
FROM horarios h
JOIN asignatura a ON h.idAsisgnatura = a.idAsignatura
JOIN aula au ON h.idAula = au.idAula
JOIN empleado e ON h.idEmpleado = e.idEmpleado";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
while ($fila = $result->fetch_assoc()) {      

   $pdf->SetX(12);
   $pdf->Cell(24, 10, $fila['dia'], 1, 0, 'C', 0);
   $pdf->Cell(26, 10, $fila['horaInicio'], 1, 0, 'C', 0);
   $pdf->Cell(20, 10, $fila['horaFin'], 1, 0, 'C', 0);
   $pdf->Cell(49, 10, $fila['nombreAsignatura'], 1, 0, 'C', 0);
   $pdf->Cell(46, 10, $fila['nombreAula'], 1, 0, 'C', 0);
   $pdf->Cell(90, 10, $fila['nombresEmpleado'], 1, 1, 'C', 0);
  





   }



$pdf->Output('Horarios.pdf', 'I'); //nombreDescarga, Visor(I->visualizar - D->descargar)