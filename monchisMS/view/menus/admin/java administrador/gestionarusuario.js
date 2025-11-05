/*esta es una funció para cargar los usuarios desde localStorage (permite o nos ayuda a los datos persisten almacenados entre las diferentes sesiones de navegación) y mostrarlos en la tabla*/
function cargarUsuarios() {
    /*es este obtenemos los usuaros con el ayuda de localstorage*/
    let usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];
    /*esto mostrara en la tabla los usuarios incresasos*/
    let tbody = document.querySelector('#userTable tbody');
    /*limpia el contedio de la tabla*/
    tbody.innerHTML = '';
    /*esto  grea la fila para casa uno del usuario*/
    usuarios.forEach(function (usuario, index) {
        let fila = document.createElement('tr'); /*esto crea una fila*/
        /*esto es el contenido html de la fila cual incluye los botenes de editar o elimiar */
        fila.innerHTML = `
            <td>${usuario.id}</td>
            <td>${usuario.nombre}</td>
            <td>${usuario.usuario}</td>
            <td>${usuario.password}</td>
            <td>${usuario.correo}</td>
            <td>
                <button class="btn-editar" onclick="editarUsuario(${usuario.id})">Editar</button>
                <button class="btn-eliminar" onclick="eliminarUsuario(${usuario.id})">Eliminar</button>
            </td>
        `;
        /*nos ayuda a que agrege los usuarios a la tabla*/
        tbody.appendChild(fila);
    });
}

// Función para eliminar un usuario
function eliminarUsuario(id) {
    //Obtenemos los usuarios desde el localStorage.
    let usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];
    /*eliminamos el usuario con el id espesifico*/
    usuarios = usuarios.filter(function (usuario) {
        return usuario.id !== id;
    });
    localStorage.setItem('usuarios', JSON.stringify(usuarios));
    cargarUsuarios();
}

// Función para editar un usuario
function editarUsuario(id) {
    // Obtener usuarios desde localStorage
    let usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];

    // Buscar el usuario por su ID
    let usuario = usuarios.find(u => u.id === id);

    // Guardar el ID del usuario que se está editando en localStorage
    localStorage.setItem('usuarioEditar', JSON.stringify(usuario));

    // Redirigir a la página de crear usuario (que también sirve para editar)
    window.location.href = 'crearusuario.html'; 
}

// Cargar los usuarios al cargar la página
window.onload = cargarUsuarios;
 