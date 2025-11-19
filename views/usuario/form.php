<?php
extract($data);   // Extrae el contenido de $data y lo convierte en variables individuales

// Vamos a usar la misma vista para insertar y modificar. Para saber si hacemos una cosa u otra,
// usaremos la variable usuario: si existe, es porque estamos modificando un usuario. Si no, estamos insertando uno nuevo.
if (isset($usuario)) {   
    echo "<h1>Modificación de usuarios</h1>";
} else {
    echo "<h1>Inserción de usuarios</h1>";
}

// Sacamos los datos del usuario (si existe) a variables individuales para mostrarlo en los inputs del formulario.
// (Si no hay usuario, dejamos los campos en blanco y el formulario servirá para inserción).
$id = $usuario->id ?? ""; 
$nombre = $usuario->nombre ?? "";
$email = $usuario->email ?? "";
$password = $usuario->password ?? "";

// Creamos el formulario con los campos del usuario
echo "<table><form action = 'index.php' method = 'get'>
        <input type='hidden' name='idUsuario' value='".$id."'>
        <tr><td width='20%'>Nombre:</td><td><input type='text' name='nombre' value='".$nombre."'></td></tr>
        <tr><td>Email:</td><td><input type='text' name='email' value='".$email."'></td></tr>
        <tr><td>Password:</td><td><input type='text' name='password' value='".$password."'></td></tr></table>";

// Finalizamos el formulario
if (isset($usuario)) {
    echo "  <input type='hidden' name='action' value='modificarUsuario'>";
} else {
    echo "  <input type='hidden' name='action' value='insertarUsuario'>";
}
echo "	<input type='submit'></form>";
echo "<p><a href='index.php'>Volver</a></p>";
