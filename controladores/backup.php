<?php function realizarBackup()
{
    $servername = "localhost";
    $username = "sistema1_fundeartes_BD";
    $password = "sistema1_fundeartes_BD";
    $database = "sistema1_fundeartesDB";


    // Nombre del archivo de backup
    $backupFileName = '../backup/backup_' . date('Ymd_His') . '.sql';

    // Comando para realizar el backup
    $command = "mysqldump -u $username -p$password -h $servername $database > $backupFileName";
    exec($command);

    // Establecer el encabezado para indicar que la respuesta es JSON
    // header('Content-Type: application/json');

    // Imprimir la respuesta JSON
    echo json_encode(array('success' => true, 'message' => "Backup realizado correctamente: $backupFileName"));
    exit;
}

// Función para obtener la lista de backups disponibles
function obtenerBackups()
{
    $backupFiles = glob('../backup/backup_*.sql');
    return $backupFiles;
}

// Manejar solicitudes POST para realizar el backup y obtener la lista
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['backup'])) {
        $backupFileName = realizarBackup();
        echo json_encode(array('success' => true, 'message' => "Backup realizado correctamente: $backupFileName"));
        exit;
    } elseif (isset($_POST['listar'])) {
        $backupFiles = obtenerBackups();
        echo json_encode(array('success' => true, 'backups' => $backupFiles));
        exit;
    }
} ?>