        <script>
        // Botón de ojito para mostrar u ocultar la contraseña
        document.querySelectorAll('.toggle-pass').forEach(function (boton) {
            boton.addEventListener('click', function () {
                const campo = boton.parentElement.querySelector('input');
                const oculto = campo.type === 'password';
                campo.type = oculto ? 'text' : 'password';
                boton.querySelector('i').className = oculto ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
        </script>
    </div>
</body>
</html>