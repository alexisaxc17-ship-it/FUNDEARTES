<?php

session_start();

//buscar
$id = isset($_REQUEST["id"]) ? str_replace(" ", "+", $_REQUEST["id"]) : '';




require('./fpdf.php');

class PDF extends FPDF
{

   // Cabecera de página
   function Header()
   {





      require "../config/conexion.php";

      $id = $desencriptar(str_replace(" ", "+", $_REQUEST["id"]));

      $sql = "SELECT
      estudiante.*,CONCAT(estudiante.nombreEstudiante,' ',estudiante.apellidoEstudiante) as nombreCompleto
  FROM 
      estudiante where idEstudiante=?"; // SQL with parameters

      $stmt = $conexion->prepare($sql);
      $stmt->bind_param('s', $id);
      $stmt->execute();
      $result = $stmt->get_result();
      $fila = $result->fetch_object();





      $this->Image('funde.png', 10, 10, 45); //logo de la empresa,moverDerecha,moverAbajo,tamañoIMG
      $this->SetFont('Arial', 'B', 10); //tipo fuente, negrita(B-I-U-BIU), tamañoTexto
      $this->Ln(10); // Salto de línea
      $this->Cell(41); // Movernos a la derecha

      $this->SetTextColor(0, 0, 0); //color

      $this->Image(".." . $fila->foto, 160, 11, 40);

      //creamos una celda o fila
      $this->Cell(110, 15, utf8_decode('FICHA DE REGISTRO'), 0, 8, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
      $this->Ln(1); // Salto de línea
      $this->SetTextColor(0, 0, 0); //color
      //creamos una celda o fila


      /* UBICACION */
      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Nombre del estudiante:    " . $fila->nombreCompleto), 0, 0, 'L', 0);
      $this->Ln(5);
      /* UBICACION */
      $this->Cell(76);  // mover a la derecha
      $this->SetFont('Arial', 'I', 8);
      $this->Cell(100, 10, utf8_decode("(Segun partida de nacimineto)"), 0, 0, 'L', 0);
      $this->Ln(9);
      /* UBICACION */

      $diassemana = array("Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sábado");
      $meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
      $diassemana[date('w')] . " " . date('d') . " de " . $meses[date('n') - 1] . " del " . date('Y');
      setlocale(LC_ALL, "es_ES");
      $fechaEnteraM = strtotime($fila->fechaMatricula);
      $fechaEnteraN = strtotime($fila->fechaNacimiento);

      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);

      $this->Cell(96, 10, utf8_decode("Matriculado el :                                        " . $diassemana[date('w', $fechaEnteraM)] . " " . date('d', $fechaEnteraM) . " de " . $meses[date('n', $fechaEnteraM) - 1] . " del " . date('Y', $fechaEnteraM)), 0, 0, 'L', 0);
      $this->Ln(9);

      $nacimiento = new DateTime($fila->fechaNacimiento);
      $ahora = new DateTime(date("Y-m-d"));
      $diferencia = $ahora->diff($nacimiento);
      $diferencia->format("%y");

      /* UBICACION */
      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Fecha de nacimineto:    " . date('d', $fechaEnteraN) . "  de  " . $meses[date('n', $fechaEnteraN) - 1] . "  del  " . date('Y', $fechaEnteraN) . "       Edad:   " . $diferencia->format("%y") . "  años     telefono:"), 0, 0, 'L', 0);
      $this->Ln(0);
      $sqlT = "SELECT * FROM telefonos WHERE idEstudiantes =? ";
      $stmtT = $conexion->prepare($sqlT);
      $stmtT->bind_param('s', $id);
      $stmtT->execute();
      $resultT = $stmtT->get_result();

      while ($filaT = $resultT->fetch_assoc()) {
         $this->Cell(140);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode(" " . $filaT['numero']), 0, 0, 'L', 0);
      }
      /* UBICACION */

      $this->Ln(9);
      $this->Cell(42);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(110, 15, utf8_decode('DOCUMENTOS QUE PRESENTA'), 0, 8, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
     

      if ( $diferencia->format("%y")>17) {
         $this->Ln(-3); // Salto de línea
         $this->SetTextColor(0, 0, 0); //color
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Correo Electronico:  " . $fila->correoEstudiante . "                  Documento Unico de identidad  " . $fila->dui), 0, 0, 'L', 0);
       
         if (!empty($fila->folio) || !empty($fila->libro) || !empty($fila->tomo)) {
            $this->Ln(9);
            $this->Cell(6);  // mover a la derecha
            $this->SetFont('Arial', 'I', 10);
            $this->Cell(96, 10, utf8_decode("Partida de Nacimiento: N° de Folio:    " . $fila->folio . "    Libro:    " . $fila->libro . "    Tomo:    " . $fila->tomo . "    Certificado:    " . $fila->certificado), 0, 0, 'L', 0);
         }
      }else{

         $this->Ln(2);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Partida de Nacimiento: N° de Folio:    " . $fila->folio . "    Libro:    " . $fila->libro . "    Tomo:    " . $fila->tomo . "    Certificado:    " . $fila->certificado), 0, 0, 'L', 0);
   

      }

     
      $this->Ln(9);
      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Institución donde estudia o trabaja:    " . $fila->lugarTrabajo), 0, 0, 'L', 0);

      if ($fila->hermanos == "TRUE") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Tiene hermanos(as)  en la escuela     si:       x       no: _______"), 0, 0, 'L', 0);
      } else {
         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Tiene hermanos(as)  en la escuela     si:  _______   no:       x       "), 0, 0, 'L', 0);
      }
      $this->Ln(9);
      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Nombre del Padre:     " . $fila->nombrePadre), 0, 0, 'L', 0);
      $this->Ln(9);
      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Nombre de la Madre:     "  . $fila->nombreMadre), 0, 0, 'L', 0);

      if ($fila->convivenciaFamiliar == "Ambos Padres") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Convivencia familiar: Ambos padres:   x   solo padre: ___ solo madre: ___ familiares: ____ otros: ___ "), 0, 0, 'L', 0);
      }
      if ($fila->convivenciaFamiliar == "Solo Padre") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Convivencia familiar: Ambos padres:  ___  solo padre:  x  madre: ___ familiares: ____ otros: _____ "), 0, 0, 'L', 0);
      }
      if ($fila->convivenciaFamiliar == "Solo Madre") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Convivencia familiar: Ambos padres: ___ solo padre: ___solo madre: x familiares: ____otros: ________ "), 0, 0, 'L', 0);
      }
      if ($fila->convivenciaFamiliar == "Familiares") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Convivencia familiar: Ambos padres: ___ solo padre: ___solo madre: ___familiares: x otros: ________ "), 0, 0, 'L', 0);
      }
      if ($fila->convivenciaFamiliar == "Otros") {

         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Convivencia familiar: Ambos padres: ___ solo padre: ___ solo madre: ___ familiares: ___ otros: x "), 0, 0, 'L', 0);
      }


      $this->Ln(9);
      $this->Cell(40);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(110, 15, utf8_decode('OTROS DATOS'), 0, 8, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
      $this->Ln(-3); // Salto de línea
      $this->SetTextColor(0, 0, 0); //color

      if (empty($fila->detallesEnfermedad)) {
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Padece de enfermedad alguna:   No posee ninguna enfermedad ni alergia a algun medicamento"), 0, 0, 'L', 0);
      } else {

         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Padece de enfermedad alguna:  " . $fila->detallesEnfermedad), 0, 0, 'L', 0);
      }

      if (date('Y', $fechaEnteraN) < 18) {
         $this->Ln(9);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Responsable del alumno/a:      " . $fila->nombreResponsable . "       Telefono de Contacto :     " . $fila->telefonoResponsable), 0, 0, 'L', 0);
      }



      $this->Ln(9);

      $this->Cell(40);  // mover a la derecha
      $this->SetFont('Arial', 'B', 10);
      $this->Cell(110, 15, utf8_decode('COMPROMISO DEL PADRE DE FAMILIA O ENCARGADO'), 0, 8, 'C', 0); // AnchoCelda,AltoCelda,titulo,borde(1-0),saltoLinea(1-0),posicion(L-C-R),ColorFondo(1-0)
      $this->Ln(1); // Salto de línea
      $this->SetTextColor(0, 0, 0); //color

      $this->Cell(6);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("Yo el abajo firmante me comprometo a:"), 0, 0, 'L', 0);
      $this->Ln(5);
      $this->Cell(8);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("1.	Asistir a reuniones de padres y madres."), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(8);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("2.	Colaborar con los maestros, en las actividades que se realicen en la escuela."), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(8);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("3.	A que mi hijo(a) cumpla con el reglamento interno de la escuela."), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(8);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("4.	Presentarme a la institución por lo menos 1 vez al mes a preguntar por la conducta y "), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(12);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("rendimiento de mi representado"), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(8);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("5. Aceptar cualquier sanción o disposición que la escuela  considere conveniente al faltar a las "), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(12);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("normas antes escritas y las demás prescritas en el reglamento interno y manual de "), 0, 0, 'L', 0);
      $this->Ln(4);
      $this->Cell(12);  // mover a la derecha
      $this->SetFont('Arial', 'I', 10);
      $this->Cell(96, 10, utf8_decode("convivencia "), 0, 0, 'L', 0);
   
      if ( $diferencia->format("%y")< 18) {
         $this->Ln(15);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("F.______________________________                                  F.______________________________"), 0, 0, 'L', 0);
         $this->Ln(4);

         $this->Cell(12);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("Padre de familia o encargado                                           Secretaria encargada del registro"), 0, 0, 'L', 0);
         $this->Ln(11);


         $this->Ln(-4);
         $this->Cell(8);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode($fila->nombreResponsable), 0, 0, 'L', 0);
      } else {
         $this->Ln(15);
         $this->Cell(6);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("F.______________________________                                  F.______________________________"), 0, 0, 'L', 0);
         $this->Ln(4);

         $this->Cell(12);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode("               Estudiante                                                                 Secretaria encargada del registro"), 0, 0, 'L', 0);
         $this->Ln(11);


         $this->Ln(-4);
         $this->Cell(8);  // mover a la derecha
         $this->SetFont('Arial', 'I', 10);
         $this->Cell(96, 10, utf8_decode($fila->nombreCompleto), 0, 0, 'L', 0);
      }
   }

   // Pie de página
   function Footer()
   {

      $this->SetY(-15); // Posición: a 1,5 cm del final
      $this->SetFont('Arial', 'I', 8); //tipo fuente, cursiva, tamañoTexto
      $hoy = date('d/m/Y');
      $this->Cell(355, 10, utf8_decode($hoy), 0, 0, 'C'); // pie de pagina(fecha de pagina)
   }
}

$pdf = new PDF();
$pdf->AddPage(); /* aqui entran dos para parametros (horientazion,tamaño)V->portrait H->landscape tamaño (A3.A4.A5.letter.legal) */
$pdf->AliasNbPages(); //muestra la pagina / y total de paginas

$i = 0;
$pdf->SetFont('Arial', '', 12);
$pdf->SetDrawColor(163, 163, 163); //colorBorde

/*$consulta_reporte_alquiler = $conexion->query("  ");*/

/*while ($datos_reporte = $consulta_reporte_alquiler->fetch_object()) {      
   }*/
$i = $i + 1;
/* TABLA */


$pdf->Output('MatriculaEstudiante.pdf', 'I');//nombreDescarga, Visor(I->visualizar - D->descargar)
