document.addEventListener('DOMContentLoaded', () => {
    // Selecciona el campo de la contraseña y el icono del ojo por sus IDs
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('toggle-password');
    const eyeIcon = document.getElementById('eye-icon');

    // Añade un "event listener" al botón o icono del ojo
    togglePassword.addEventListener('click', function() {
        // Verifica el tipo actual del campo de la contraseña
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        
        // Cambia el tipo del campo
        passwordInput.setAttribute('type', type);
        
        // Cambia el icono del ojo para reflejar el estado actual
        if (type === 'password') {
            // La contraseña está oculta, muestra el ojo "cerrado"
            eyeIcon.setAttribute('name', 'eye-outline');
        } else {
            // La contraseña está visible, muestra el ojo "abierto"
            eyeIcon.setAttribute('name', 'eye-off-outline');
        }
    });
});