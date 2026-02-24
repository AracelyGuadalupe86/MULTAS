<?php
// Verificar que base_url está correcto
echo "Test de URLs - " . date('Y-m-d H:i:s') . "<br>";
echo "BASE PATH: " . realpath('.') . "<br>";
echo "DOCUMENTROOT: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "REQUEST URI: " . $_SERVER['REQUEST_URI'] . "<br>";

// Verificar que las carpetas existan
$folders = array(
    'startbootstrap' => 'startbootstrap/',
    'startbootstrap (raiz)' => realpath('startbootstrap'),
    'application' => 'application/',
    'application/startbootstrap (vieja)' => realpath('application/startbootstrap.OLD')
);

echo "<br>Carpetas:<br>";
foreach($folders as $name => $path) {
    $exists = file_exists($path) ? 'SI' : 'NO';
    echo "$name: $exists<br>";
}

// Verificar archivos JS críticos
echo "<br>Archivos criticos:<br>";
$files = array(
    'startbootstrap/js/ajax/reportes.js',
    'startbootstrap/js/ajax/alumnos.js',
    'startbootstrap/css/sb-admin-2.min.css'
);

foreach($files as $file) {
    $exists = file_exists($file) ? 'SI' : 'NO';
    echo "$file: $exists<br>";
}
?>
