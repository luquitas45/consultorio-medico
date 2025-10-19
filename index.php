<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Consultorio Médico</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 20px;
    }
    h1 {
      color: #2E86C1;
    }
    p {
      font-size: 16px;
    }
  </style>
</head>
<body>
  <h1>Consultorio Médico</h1>
  <p>Bienvenido al sistema de turnos de la clinica aoisdfowie. Haz clic en el chat abajo a la derecha para hablar con el asistente.</p>

  <script>
    var botmanWidget = {
        chatServer: 'botman_router.php',
        introMessage: "¡Hola! Escribi 'turno' para sacar un turno.",
        title: "Asistente Medico",
        mainColor: "#2E86C1",
        bubbleBackground: "#2E86C1",
        desktopHeight: 400,
        desktopWidth: 350,
        placeholderText: "Escribi tu mensaje..."
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/js/widget.js"></script>
</body>
</html>