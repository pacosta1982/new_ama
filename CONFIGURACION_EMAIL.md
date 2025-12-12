# Configuración de Correo Electrónico

## Estado Actual

El sistema de notificaciones por correo está **completamente funcional** pero configurado para **modo LOG** (desarrollo).

Los correos se están generando correctamente, pero solo se guardan en el archivo `storage/logs/laravel.log` en lugar de enviarse.

## Problema

En el archivo `.env` tienes:
```
MAIL_MAILER=log
```

Esto significa que los correos no se envían, solo se guardan en los logs.

## Soluciones

### Opción 1: Usar Mailtrap (Recomendado para Testing)

Mailtrap es un servicio gratuito que captura todos los correos para que puedas verlos sin enviarlos a direcciones reales.

1. Regístrate en [Mailtrap.io](https://mailtrap.io/)
2. Crea un inbox
3. Copia las credenciales SMTP
4. Actualiza tu archivo `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu_username_de_mailtrap
MAIL_PASSWORD=tu_password_de_mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@tuapp.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Opción 2: Usar Gmail (Para Producción)

1. Habilita la verificación en 2 pasos en tu cuenta de Gmail
2. Genera una "Contraseña de Aplicación" en tu cuenta de Google
3. Actualiza tu archivo `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tucorreo@gmail.com
MAIL_PASSWORD=tu_contraseña_de_aplicacion
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="tucorreo@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Opción 3: Usar otro proveedor SMTP

Puedes usar cualquier proveedor SMTP (SendGrid, Mailgun, Amazon SES, etc.)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.tuproveedor.com
MAIL_PORT=587
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_contraseña
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@tuapp.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Después de Configurar

1. Guarda los cambios en `.env`
2. Limpia el cache de configuración:
   ```bash
   php artisan config:clear
   ```
3. Reinicia el worker de colas:
   ```bash
   # Detener el worker actual
   # En Windows, cierra la ventana del CMD donde está corriendo

   # Iniciar nuevo worker
   php artisan queue:work
   ```

## Worker de Colas

Las notificaciones se procesan en **segundo plano** usando colas. Necesitas tener el worker corriendo:

```bash
php artisan queue:work
```

**IMPORTANTE**: Deja esta ventana abierta mientras trabajas. Los correos se procesarán automáticamente.

Para producción, deberías configurar un supervisor o servicio de Windows para que el worker siempre esté corriendo.

## Verificar que Funciona

1. Asigna una entidad constructora a un beneficiario
2. Verifica que la entidad tenga un email configurado
3. El correo debería llegar en unos segundos (si el worker está corriendo)

## Troubleshooting

### El correo no llega

1. Verifica que el worker esté corriendo: `php artisan queue:work`
2. Revisa la tabla `jobs` en la base de datos para ver si hay trabajos pendientes
3. Revisa el log: `storage/logs/laravel.log` para ver errores

### Error de autenticación SMTP

- Verifica las credenciales en `.env`
- Si usas Gmail, asegúrate de usar una "Contraseña de Aplicación"
- Ejecuta `php artisan config:clear`

### El worker se detiene

- Usa un supervisor de procesos
- O ejecuta el worker en una ventana separada que dejes abierta
