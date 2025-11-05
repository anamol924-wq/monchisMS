window.onload = function() {
    /*Verificar si hay un usuario para editar*/
    let usuarioEditar = JSON.parse(localStorage.getItem('usuarioEditar'));

    if (usuarioEditar) {
        // Rellenar el formulario con los datos del usuario a editar
        document.getElementById('nombre').value = usuarioEditar.nombre;
        document.getElementById('usuario').value = usuarioEditar.usuario;
        document.getElementById('password').value = usuarioEditar.password;

        // Cambiar el texto del botón a "Guardar Cambios"
        let submitButton = document.querySelector('button[type="submit"]');
        submitButton.textContent = 'Guardar Cambios';

        // Cambiar el evento submit para actualizar el usuario
        document.getElementById('createUserForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Evitar el envío del formulario

            // Actualizar los datos del usuario
            actualizarUsuario(usuarioEditar.id);
        });

        // Limpiar el dato de usuarioEditar de localStorage
        localStorage.removeItem('usuarioEditar');
    } else {
        // Si no hay usuario a editar, proceder con la creación normal
        document.getElementById('createUserForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Evitar el envío del formulario

            // Crear nuevo usuario
            crearUsuario();
        });
    }
};

// Función para crear un nuevo usuario
function crearUsuario() {
    let nombre = document.getElementById('nombre').value;
    let usuario = document.getElementById('usuario').value;
    let password = document.getElementById('password').value;
    let correo = document.getElementById('correo').value;
    let usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];

    let nuevoUsuario = {
        id: usuarios.length + 1, 
        nombre: nombre,
        usuario: usuario,
        password: password,
        correo: correo     
    };

    usuarios.push(nuevoUsuario);
    localStorage.setItem('usuarios', JSON.stringify(usuarios));
    window.location.href = 'gestionar usuario.html';
}

// Función para actualizar un usuario existente
function actualizarUsuario(id) {
    let nombre = document.getElementById('nombre').value;
    let usuario = document.getElementById('usuario').value;
    let password = document.getElementById('password').value;
    let correo = document.getElementById('correo').value;
    let usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];

    // Encontrar el índice del usuario que se está editando
    let usuarioIndex = usuarios.findIndex(u => u.id === id);

    // Actualizar los datos del usuario
    usuarios[usuarioIndex].nombre = nombre;
    usuarios[usuarioIndex].usuario = usuario;
    usuarios[usuarioIndex].password = password;
    usuarios[usuarioIndex].correo = correo; 

    // Guardar los usuarios actualizados en localStorage
    localStorage.setItem('usuarios', JSON.stringify(usuarios));

    // Redirigir de vuelta a la página de gestionar usuarios
    window.location.href = 'gestionar usuario.html';
}
