<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo mensaje de contacto</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f8f9fa; border-radius: 8px; padding: 20px;">
        <h2 style="color: #4a5568; margin-bottom: 20px;">Nuevo mensaje de contacto</h2>
        
        <div style="background: white; padding: 15px; border-radius: 6px; margin-bottom: 15px;">
            <p style="margin: 0 0 10px;"><strong>Nombre:</strong> {{ $name }}</p>
            <p style="margin: 0;"><strong>Email:</strong> <a href="mailto:{{ $email }}">{{ $email }}</a></p>
        </div>
        
        <div style="background: white; padding: 15px; border-radius: 6px;">
            <p style="margin: 0 0 10px;"><strong>Mensaje:</strong></p>
            <p style="margin: 0; white-space: pre-wrap;">{{ $body }}</p>
        </div>
    </div>
    
    <p style="color: #718096; font-size: 12px; margin-top: 20px; text-align: center;">
        Enviado desde el formulario de contacto de Lambda Software
    </p>
</body>
</html>