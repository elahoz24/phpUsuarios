<?php
// VISTA PARA LA LISTA DE LIBROS
// En esta vista se muestran todos los libros de la biblioteca junto con links para añadir, modificar y borrar libros. 
// Observa cómo se construyen esos links para que proporcionen al controlador (index.php) 
// toda la información que necesita para trabajar (como mínimo, la variable action).

// Recuperamos la lista de usuarios
$listaUsuarios = $data["listaUsuarios"];

// Si hay algún mensaje de feedback, lo mostramos
if (isset($data["info"])) {
  echo "<div style='color:blue'>".$data["info"]."</div>";
}

if (isset($data["error"])) {
  echo "<div style='color:red'>".$data["error"]."</div>";
}

echo "<form action='index.php'>
        <input type='hidden' name='action' value='buscarUsuarios'>
        <input type='text' name='textoBusqueda'>
        <input type='submit' value='Buscar'>
      </form><br>";

// Ahora, la tabla con los datos de los usuarios
if (count($listaUsuarios) == 0) {
  echo "No hay datos";
} else {
  echo "<table border ='1'>";
  foreach ($listaUsuarios as $fila) {
    echo "<tr>";
    echo "<td>" . $fila->nombre . "</td>";
    echo "<td>" . $fila->email . "</td>";
    echo "<td><a href='index.php?action=formularioModificarUsuario&idUsuario=" . $fila->id . "'>Modificar</a></td>";
    echo "<td><a href='index.php?action=borrarUsuario&idUsuario=" . $fila->id . "'>Borrar</a></td>";
    echo "</tr>";
  }
  echo "</table>";
}
echo "<p><a href='index.php?action=formularioInsertarUsuarios'>Nuevo</a></p>";
