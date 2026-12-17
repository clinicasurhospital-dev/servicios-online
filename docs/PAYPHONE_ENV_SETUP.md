# Configuración de Payphone (Cajita de Pagos v2.0) en `.env`

Guía rápida para configurar las credenciales de **Payphone Developers** en el archivo `.env` del servidor (SurHospital IIS y/o BanaHosting).

---

## 1. Variables a agregar o actualizar en `.env`

Agrega este bloque al final de tu archivo `.env` en el servidor:

```env
# PASARELA DE PAGOS PAYPHONE (CAJITA DE PAGOS V2.0)
PAYPHONE_ENABLED=true
PAYPHONE_TOKEN=PEGA_AQUI_TU_TOKEN_DE_PAYPHONE_DEVELOPERS
PAYPHONE_STORE_ID=PEGA_AQUI_TU_STORE_ID
PAYPHONE_CURRENCY=USD
PAYPHONE_TAX_RATE=0
```

> **Nota:** `PAYPHONE_CONFIRM_URL` ya apunta por defecto a `https://paymentbox.payphonetodoesposible.com/api/confirm` en `config/services.php`, por lo que no es necesario agregarlo salvo que Payphone indique un endpoint distinto.

---

## 2. Descripción de cada variable

| Variable | Obligatoria | Valor recomendado | Descripción |
| :--- | :---: | :--- | :--- |
| `PAYPHONE_ENABLED` | Sí | `true` | Habilita o deshabilita el uso de la Cajita de Pagos Payphone. |
| `PAYPHONE_TOKEN` | Sí | *(Bearer Token)* | Token de autenticación de tu aplicación **WEB** en Payphone Developers. Se usa tanto en el widget como en el `POST` de confirmación (`/api/confirm`). |
| `PAYPHONE_STORE_ID` | Recomendada | *(ID de sucursal)* | Identificador de la tienda/sucursal (`storeId`) asignado a tu comercio en Payphone Developers. |
| `PAYPHONE_CURRENCY` | No | `USD` | Moneda ISO 4217 enviada a Payphone (`USD` por defecto). |
| `PAYPHONE_TAX_RATE` | No | `0` | Porcentaje de IVA aplicado al cobro. En servicios médicos en Ecuador normalmente es `0`. Si aplica IVA (ej. `15`), coloca `15` y el sistema calculará automáticamente `amountWithTax` y `tax` en centavos. |

---

## 3. Configuración requerida en Payphone Developers

Ingresa a **https://appdeveloper.payphonetodoesposible.com** con tu cuenta de desarrollador y entra a tu aplicación de tipo **WEB** (o crea una nueva de tipo **WEB**):

### Para Producción — SurHospital (`surhospital.net`)
- **Dominio Web:** `https://surhospital.net` *(exacto como accede el usuario, con HTTPS)*
- **URL de Respuesta:**
  ```text
  https://surhospital.net/pagos/payphone/callback
  ```

### Para Pruebas / Staging — BanaHosting (`surhospital.educandotea.com`)
- **Dominio Web:** `https://surhospital.educandotea.com`
- **URL de Respuesta:**
  ```text
  https://surhospital.educandotea.com/pagos/payphone/callback
  ```

> **Importante:** Payphone valida el dominio mediante la cabecera `Origin` / `Referer`. Si abres el sitio desde otro dominio o subdominio distinto al registrado en **Dominio Web**, la Cajita de Pagos mostrará **"Acceso denegado o dominio no permitido"**.

---

## 4. Dónde editar `.env` y limpiar caché en cada servidor

### A) Servidor Windows IIS (SurHospital)
1. Edita el archivo `.env` en:
   ```text
   C:\inetpub\wwwroot\.env
   ```
2. Abre PowerShell como Administrador y limpia la caché de configuración de Laravel:
   ```powershell
   cd C:\inetpub\wwwroot
   & "C:\php\php.exe" artisan config:clear
   & "C:\php\php.exe" artisan view:clear
   ```

### B) Servidor BanaHosting (cPanel)
1. Edita el archivo `.env` en:
   ```text
   /home/ldkzojku/surhospital.educandotea.com/.env
   ```
2. Desde la Terminal de cPanel ejecuta:
   ```bash
   cd ~/surhospital.educandotea.com
   ea-php82 artisan config:clear
   ea-php82 artisan view:clear
   ```

---

## 5. Verificación rápida de funcionamiento

1. Entra a `/agendar`, selecciona especialidad, médico, horario y completa los datos del paciente.
2. En el **Paso 4 (Pago)**, selecciona **Payphone en Línea** y haz clic en **Continuar al Pago con Payphone**.
3. Se abrirá `/pagos/payphone/checkout/{id}` mostrando la **Cajita de Pagos Payphone** (tarjetas Visa/Mastercard/Diners/Discover o App Payphone).
4. Al completar el pago, Payphone redirigirá a `/pagos/payphone/callback`, el backend confirmará la transacción vía `https://paymentbox.payphonetodoesposible.com/api/confirm` (dentro de los 5 minutos requeridos) y la cita pasará automáticamente a estado **Confirmada (`CONFIRMED`)**.
