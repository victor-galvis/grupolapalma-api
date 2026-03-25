# CLAUDE.md — grupolapalma-api (Backend)

## 📌 Contexto del Proyecto

Sistema de gestión de pagos inmobiliarios para **Grupo La Palma**, constructora ubicada en Envigado, Antioquia, Colombia. Este repositorio contiene el **backend API REST** construido con Laravel 11.

El frontend está en el repositorio `grupolapalma-front` y se despliega en `https://clientes.grupolapalma.com.co`.

---

## 🏗️ Stack Tecnológico

- **Framework**: Laravel 11
- **PHP**: 8.2+
- **Base de datos**: MySQL (incluido en cPanel/WHM)
- **Autenticación**: Laravel Sanctum (tokens)
- **Roles y permisos**: Spatie Laravel Permission
- **Pagos**: Wompi (pasarela colombiana)
- **Servidor**: VPS HostGator Snappy 2000 (2GB RAM, cPanel/WHM)
- **Dominio API**: https://api.grupolapalma.com.co

---

## 📁 Estructura de Carpetas

```
grupolapalma-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php
│   │   │   ├── Admin/
│   │   │   │   ├── UsuarioController.php
│   │   │   │   ├── LoteController.php
│   │   │   │   ├── ContratoController.php
│   │   │   │   ├── PagoController.php
│   │   │   │   ├── AbonoController.php
│   │   │   │   ├── DescuentoController.php
│   │   │   │   └── ReporteController.php
│   │   │   ├── Cliente/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── CuotaController.php
│   │   │   │   └── PagoClienteController.php
│   │   │   └── Wompi/
│   │   │       └── WompiController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Lote.php
│   │   ├── Contrato.php
│   │   ├── PlanPago.php
│   │   ├── Pago.php
│   │   ├── Abono.php
│   │   ├── Descuento.php
│   │   ├── WompiTransaccion.php
│   │   └── Notificacion.php
│   └── Services/
│       ├── ContratoService.php
│       └── WompiService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
└── .env
```

---

## 🗄️ Modelos y Base de Datos

### User
```
id, name, email, password, phone, cedula
active (boolean, default true)
Roles via Spatie: admin | cliente
timestamps
```

### Lote
```
id, codigo (ej: V3), nombre, descripcion
proyecto (ej: Villas de Loma Hermosa)
etapa, area_m2 (decimal 10,2)
area_construida (decimal 10,2, nullable)
area_libre (decimal 10,2, nullable)
frente_ml (decimal 8,2, nullable)
fondo_ml (decimal 8,2, nullable)
unidad_medida (default: 'm2')
ubicacion, valor_total
fecha_estimada_entrega (date)
estado: disponible | vendido | reservado
timestamps
```

### Contrato
```
id, user_id (cliente), lote_id
fecha_firma, fecha_inicio_pagos

// Valor base
valor_lote

// 30% - Financiación cuotas
porcentaje_financiacion (default 30)
valor_financiacion_30        → valor_lote * 30%
anticipo_separacion          → default 0
descuento_feria              → default 0
otros_descuentos             → default 0
valor_a_financiar            → valor_financiacion_30 - descuentos
                               (base para calcular cuotas)

// 70% restante - se paga al escriturar
valor_restante_70            → valor_lote * 70%
descuento_restante_70        → default 0
valor_restante_70_neto       → valor_restante_70 - descuento_restante_70

// Plan de cuotas
numero_cuotas
valor_cuota_mensual          → valor_a_financiar / numero_cuotas

estado: activo | finalizado | cancelado
observaciones, timestamps
```

### PlanPago
```
id, contrato_id
numero_cuota, fecha_vencimiento
valor_cuota, valor_pagado (default 0)
saldo → valor_cuota - valor_pagado - abonos
estado: pendiente | pagado | vencido | parcial
fecha_pago, metodo_pago, referencia_pago
timestamps
```

### Pago
```
id, contrato_id, plan_pago_id
registrado_por (user_id)
fecha_pago, valor
metodo: efectivo | transferencia | tarjeta | pse | wompi
referencia, comprobante_url, notas
tipo: cuota | abono | cuota_inicial | anticipo
timestamps
```

### Abono
```
id, contrato_id, plan_pago_id (nullable)
fecha, valor, descripcion
aplicado_a: proxima_cuota | saldo_general
timestamps
```

### Descuento
```
id, contrato_id, plan_pago_id (nullable)
tipo: separacion | feria | comercial | otro
valor, motivo
aplicado_por (user_id), timestamps
```

### WompiTransaccion
```
id, contrato_id, plan_pago_id
referencia_wompi
estado: pending | approved | declined
valor, moneda, metodo_pago_wompi
payload_webhook (json), timestamps
```

### Notificacion
```
id, user_id, titulo, mensaje
tipo: pago_exitoso | cuota_proxima | cuota_vencida
leida (boolean, default false), timestamps
```

---

## 📡 Endpoints API

### Formato de respuesta estándar (TODOS los endpoints)
```json
{
  "success": true,
  "data": {},
  "message": "string",
  "errors": null
}
```

### AUTH (público)
```
POST  /api/auth/login     → {email, password} → token + user + role
POST  /api/auth/logout    → revoca token
GET   /api/auth/me        → usuario autenticado
```

### ADMIN (middleware: auth:sanctum + role:admin)
```
// Usuarios
GET    /api/admin/usuarios
POST   /api/admin/usuarios
GET    /api/admin/usuarios/{id}
PUT    /api/admin/usuarios/{id}
DELETE /api/admin/usuarios/{id}

// Lotes
GET    /api/admin/lotes
POST   /api/admin/lotes
GET    /api/admin/lotes/{id}
PUT    /api/admin/lotes/{id}
DELETE /api/admin/lotes/{id}

// Contratos
GET    /api/admin/contratos
POST   /api/admin/contratos   ← genera plan automático
GET    /api/admin/contratos/{id}
PUT    /api/admin/contratos/{id}

// Plan de pagos
GET    /api/admin/contratos/{id}/plan-pagos
POST   /api/admin/contratos/{id}/generar-plan

// Pagos
GET    /api/admin/pagos
POST   /api/admin/pagos       ← registro manual
GET    /api/admin/pagos/{id}

// Abonos
GET    /api/admin/abonos
POST   /api/admin/abonos
PUT    /api/admin/abonos/{id}

// Descuentos
GET    /api/admin/descuentos
POST   /api/admin/descuentos
DELETE /api/admin/descuentos/{id}

// Reportes
GET    /api/admin/reportes/cartera
GET    /api/admin/reportes/pagos-mes
GET    /api/admin/reportes/cuotas-vencidas
GET    /api/admin/dashboard
```

### CLIENTE (middleware: auth:sanctum + role:cliente)
```
GET    /api/cliente/dashboard
GET    /api/cliente/contrato
GET    /api/cliente/cuotas
GET    /api/cliente/pagos
POST   /api/cliente/pagar
GET    /api/cliente/notificaciones
PUT    /api/cliente/notificaciones/{id}/leer
```

### WOMPI (público con verificación HMAC)
```
POST   /api/wompi/crear-orden
POST   /api/wompi/webhook
```

---

## 🔐 Variables de Entorno (.env)

```env
APP_NAME="Grupo La Palma"
APP_ENV=production
APP_URL=https://api.grupolapalma.com.co

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grupolapalma_db
DB_USERNAME=
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=clientes.grupolapalma.com.co
FRONTEND_URL=https://clientes.grupolapalma.com.co

WOMPI_PUBLIC_KEY=
WOMPI_PRIVATE_KEY=
WOMPI_EVENTS_SECRET=
WOMPI_BASE_URL=https://production.wompi.co/v1

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=pagos@grupolapalma.com.co
MAIL_FROM_NAME="Grupo La Palma"
```

---

## 🌱 Seeders

### Admin
```
name:     Administrador La Palma
email:    admin@grupolapalma.com.co
password: Admin2024*
role:     admin
```

### Cliente de prueba (caso real)
```
name:     Tony Quevedo
email:    tquevedo@kokopelipr.com
phone:    +1 787-717-0380
password: Cliente2024*
role:     cliente
```

### Lote de prueba
```
codigo:                  V3
nombre:                  Villa 3
proyecto:                Villas de Loma Hermosa
etapa:                   2
valor_total:             434400000
fecha_estimada_entrega:  2028-10-15
estado:                  vendido
```

### Contrato de prueba (Tony Quevedo — Villa 3)
```
valor_lote:              434,400,000
valor_financiacion_30:   130,320,000
anticipo_separacion:       5,000,000
descuento_feria:           5,000,000
valor_a_financiar:        125,320,000
valor_restante_70:        304,080,000
descuento_restante_70:      5,000,000
valor_restante_70_neto:   299,080,000
numero_cuotas:            36
valor_cuota_mensual:       3,481,111
estado:                   activo

Plan de pagos:
  Cuota 1  → estado: pagado
  Cuota 2  → estado: pagado
  Cuotas 3-36 → estado: pendiente
```

---

## ⚙️ Lógica de Negocio

### Al crear un contrato:
1. Calcular automáticamente todos los valores derivados
2. Generar todos los registros de PlanPago con fechas mensuales
3. El valor_cuota_mensual = valor_a_financiar / numero_cuotas

### Al registrar un pago:
1. Actualizar valor_pagado y saldo del PlanPago
2. Si saldo == 0 → estado = "pagado"
3. Si saldo > 0 → estado = "parcial"
4. Crear registro en tabla Pago

### Al aplicar un abono:
- proxima_cuota: reducir saldo de la próxima cuota pendiente
- saldo_general: distribuir entre cuotas pendientes restantes

### Comando scheduleable:
- Marcar como "vencido" las cuotas donde fecha_vencimiento < hoy y estado = pendiente

### Webhook Wompi:
1. Verificar firma HMAC con WOMPI_EVENTS_SECRET
2. Actualizar WompiTransaccion
3. Si estado = "APPROVED": actualizar PlanPago + crear Pago
4. Crear Notificacion para el cliente

---

## 🚀 Comandos Útiles

```bash
# Instalar dependencias
composer install

# Configurar base de datos
php artisan migrate:fresh --seed

# Iniciar servidor local
php artisan serve

# Marcar cuotas vencidas (scheduleable)
php artisan cuotas:marcar-vencidas

# Limpiar caché
php artisan cache:clear
php artisan config:clear
```

---

## 📋 Convenciones de Código

- Todos los controladores devuelven el formato estándar `{success, data, message, errors}`
- Usar Form Requests para validación
- Usar Services para lógica de negocio compleja (ContratoService, WompiService)
- Los valores monetarios se almacenan en pesos colombianos (enteros, sin decimales)
- Fechas en formato Y-m-d
- Idioma del código: inglés para variables/métodos, español para mensajes al usuario