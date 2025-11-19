<?php
    session_start();
    include_once("models/usuario.php");  // Modelo
    include_once("models/user.php");
    include_once("view.php");   // Plantilla de vista

    // Miramos el valor de la variable "action", si existe. Si no, le asignamos una acción por defecto
    if (isset($_REQUEST["action"])) {
        $action = $_REQUEST["action"];
    } else {
        $action = "mostrarListaUsuarios";  // Acción por defecto
    }

    // Creamos un objeto de tipo Usuario y llamamos al metodo $action()
    $user = new Usuarios();
    $user->$action();

    class Usuarios {
        private $db;     // Conexión con la base de datos
        private $usuario,$user; // Modelos

        public function __construct() {
            $this->usuario = new Usuario();
            $this->user = new User();
        }
        // --------------------------------- FORMULARIO DE LOGIN -----------------------------------------
        public function mostrarFormLogin() {
            View::render("users/login");
        }

        // --------------------------------- PROCESAR FORMULARIO LOGIN -----------------------------------
        public function procesarFormLogin() {
            $username = $this->filtrarEntrada($_REQUEST["username"]);
            $pass = $this->filtrarEntrada($_REQUEST["pass"]);
            $resultado = $this->user->checkLogin($username, $pass);
            if ($resultado != null) {
                // El usuario y la contraseña existen. Guardamos su id y username como variables de sesión.
                $_SESSION['idUser'] = $resultado->id;
                $_SESSION['username'] = $resultado->nombre;
                $data["listaUsuarios"] = $this->usuario->getAll();
                $data["info"] = "Bienvenido, $username";
                View::render("usuario/all", $data);
            } else {
                $data["mensaje"] = "Error, usuario o contraseña incorrectos";
                View::render("users/login", $data);
            }

        }

        // --------------------------------- CERRAR SESIÓN ---------------------------------------------
        public function logout() {
            session_destroy();
            header("Location: index.php?controller=User&action=mostrarFormLogin");  // Recargamos el controlador, que nos dirigirá al formulario de login
        }
        // ---------------------------------- FILTRO PARA LAS ENTRADAS ------------------------------
        // Este método limpia las entradas que provienen de un formulario y hace una limpieza básica.
        function filtrarEntrada($entrada) {
            if (is_string($entrada)) {
                // Elimina espacios en blanco al inicio y al final
                $entrada = trim($entrada);
                // Elimina barras invertidas (para evitar escapes no deseados)
                $entrada = stripslashes($entrada);
                // Convierte caracteres especiales en entidades HTML para evitar ataques por XSS
                $entrada = htmlspecialchars($entrada, ENT_QUOTES, 'UTF-8');

                // Se puede mejorar el método haciendo comprobaciones más exhaustivas
            }
            return $entrada;
        }


        // --------------------------------- MOSTRAR LISTA DE USUARIOS ----------------------------------------
        public function mostrarListaUsuarios() {
            $data["listaUsuarios"] = $this->usuario->getAll();
            View::render("usuario/all", $data);
        }

        // --------------------------------- FORMULARIO ALTA DE LIBROS ----------------------------------------

        public function formularioInsertarUsuarios() {
            if (isset($_SESSION["idUser"])) {
                $data["listaUsuarios"] = $this->usuario->getAll();
                View::render("usuario/form", $data);
            }
            else {
                // Usuario no logueado: error de permisos
                $data["mensaje"] = "No tienes permisos para hacer eso";
                View::render("users/login", $data);
            }
        }

        // --------------------------------- INSERTAR USUARIOS ----------------------------------------

        public function insertarUsuario() {
            if (isset($_SESSION["idUser"])) {
                // Primero, recuperamos todos los datos del formulario
                $nombre = $_REQUEST["nombre"];
                $email = $_REQUEST["email"];
                $password = $_REQUEST["password"];

                // Le pedimos al modelo que guarde el usuario en la BD
                $result = $this->usuario->insert($nombre, $email, $password);
                if ($result == 1) {
                    $data["info"] = "Usuario insertado con éxito";
                } else {
                    // Si la inserción del usuario ha fallado, mostramos mensaje de error
                    $data["error"] = "Error al insertar el usuario";
                }
                $data["listaUsuarios"] = $this->usuario->getAll();
                View::render("usuario/all", $data);
            }
            else {
                // Usuario no logueado: Error de permisos
                $data["mensaje"] = "No tienes permisos para hacer eso";
                View::render("users/login", $data);
            }

        }

        // --------------------------------- BORRAR USUARIOS ----------------------------------------

        public function borrarUsuario() {
            if (isset($_SESSION["idUser"])) {
                // Recuperamos el id del usuario que hay que borrar
                $idUsuario = $_REQUEST["idUsuario"];
                // Pedimos al modelo que intente borrar el usuario
                $result = $this->usuario->delete($idUsuario);
                // Comprobamos si el borrado ha tenido éxito
                if ($result == 0) {
                    $data["error"] = "rowcount = $result -- Ha ocurrido un error al borrar el usuario. Por favor, inténtelo de nuevo";
                } else {
                    $data["info"] = "Usuario borrado con éxito";
                }
                $data["listaUsuarios"] = $this->usuario->getAll();
                View::render("usuario/all", $data);
            }
            else {
                // Usuario no logueado: Error de permisos
                $data["mensaje"] = "No tienes permisos para hacer eso";
                View::render("users/login", $data);
            }

        }

        // --------------------------------- FORMULARIO MODIFICAR USUARIOS ----------------------------------------

        public function formularioModificarUsuario() {
            if (isset($_SESSION["idUser"])) {
                // Recuperamos los datos del usuario a modificar
                $data["usuario"] = $this->usuario->get($_REQUEST["idUsuario"]);
                View::render("usuario/form", $data);
            }
            else {
                // Usuario no logueado: error de permisos
                $data["mensaje"] = "No tienes permisos para hacer eso";
                View::render("users/login", $data);
            }
        }

        // --------------------------------- MODIFICAR USUARIOS ----------------------------------------

        public function modificarUsuario() {
            if (isset($_SESSION["idUser"])) {
                // Primero, recuperamos todos los datos del formulario
                $idUsuario = $_REQUEST["idUsuario"];
                $nombre = $_REQUEST["nombre"];
                $email = $_REQUEST["email"];
                $password = $_REQUEST["password"];

                $data["info"] = "";
                $data["error"] = "";

                // Pedimos al modelo que haga el update de la tabla de usuarios
                $result = $this->usuario->update($idUsuario, $nombre, $email, $password);
                if ($result == 1) {
                    $data["info"] = $data["info"] . "Usuario actualizado con éxito. ";
                } else {
                    // Si la modificación del usuario ha fallado, puede ser
                    $data["error"] = $data["info"] . "No se han hecho cambios en los datos del usuario. ";
                }

                $data["listaUsuarios"] = $this->usuario->getAll();
                View::render("usuario/all", $data);
            }
            else {
                // Usuario no logueado: error de permisos
                $data["mensaje"] = "No tienes permisos para hacer eso";
                View::render("users/login", $data);
            }
        }

        // --------------------------------- BUSCAR USUARIOS ----------------------------------------

        public function buscarUsuarios() {
            // Recuperamos el texto de búsqueda de la variable de formulario
            $textoBusqueda = $_REQUEST["textoBusqueda"];
            // Buscamos los libros que coinciden con la búsqueda
            $data["listaUsuarios"] = $this->usuario->search($textoBusqueda);
            $data["info"] = "Resultados de la búsqueda: <i>$textoBusqueda</i>";
            // Mostramos el resultado en la misma vista que la lista completa de libros
            View::render("usuario/all", $data);
        }

    } // class