# 📋 Sistema de Acceso a Documentos Normativos - DocStandard

## ✨ Descripción General
Aplicación web **Laravel 12 + Livewire 4** para gestión integral de acceso a documentos normativos (ISO, estándares internacionales). Incluye autenticación obligatoria, pagos mediante QR, control de accesos por rol y auditoría completa.

---

## 🏗️ Arquitectura & Tecnologías

| Componente | Tecnología |
|-----------|-----------|
| Backend | Laravel 12 |
| Frontend | Livewire 4, Blade, Tailwind CSS |
| Base de Datos | SQLite (dev) / MySQL (prod) |
| Autenticación | Laravel Breeze |
| QR Code | Endroid QR Code 6.0 |
| PHP | 8.2+ |

---

## 📦 Instalación Rápida

### 1. Requisitos
```bash
- PHP 8.2+
- Composer
- Git
```

### 2. Clonar y Configurar
```bash
cd "c:\Users\Aldo\Desktop\proyecto enero"
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Base de Datos
```bash
php artisan migrate
php artisan db:seed
```

### 4. Iniciar Servidor
```bash
php artisan serve
# Acceso: http://localhost:8000
```

---

## 👥 Usuarios de Prueba

### 🔐 Admin
```
Email: admin@example.com
Contraseña: password
Rol: admin
```

### 👤 Usuario Regular
```
Email: john@example.com
Contraseña: password
Rol: user
```

---

## 📚 Documentos Disponibles (Seeder)

| Documento | Precio | Categoría |
|-----------|--------|----------|
| ISO 27001:2022 - Seguridad Información | $89.99 | Seguridad |
| ISO 9001:2015 - Gestión Calidad | $79.99 | Calidad |
| ISO 14001:2015 - Gestión Ambiental | $84.99 | Ambiente |
| ISO 45001:2018 - Seguridad Ocupacional | $94.99 | Ocupacional |
| ISO 50001:2018 - Gestión Energía | $89.99 | Energía |

---

## 🔀 Flujos de Usuario

### 1️⃣ **Landing Page** (`/`)
```
GET / → Vista Pública
├── Header con login/registro
├── Hero section con beneficios
├── Catálogo preview (3 docs)
└── Footer
```

### 2️⃣ **Registro** (`/register`)
```
Campos:
✓ Nombre completo
✓ Email
✓ Contraseña
✓ Confirmar contraseña
```

### 3️⃣ **Dashboard** (`/dashboard`)
```
Estadísticas:
📊 Documentos comprados
⏳ Compras pendientes
💰 Gasto total
📥 Total descargas
```

### 4️⃣ **Catálogo** (`/documents`)
```
Funcionalidades:
✓ Listado completo
✓ Filtro por categoría
✓ Búsqueda
✓ Botón "Comprar acceso"
✓ Indicador estado: 🔒 Restringido / ✅ Acceso
```

### 5️⃣ **Compra** (`/documents/{id}/purchase`)
```
Flujo:
1. Seleccionar documento
2. Sistema genera QR único
3. Usuario sube comprobante de pago
4. Estado: ⏳ Pendiente verificación
5. Admin verifica → ✅ Acceso habilitado
```

### 6️⃣ **Acceso a Documento** (`/documents/{id}`)
```
Requerimientos:
✓ Autenticado
✓ Compra completada
✓ Usuario activo

Características:
📄 Visualizador PDF embebido
📥 Descarga (opcional)
🔒 Vista solo lectura
```

### 7️⃣ **Panel Admin** (`/admin/dashboard`)
```
Secciones:
┌─ Dashboard
│  ├─ Usuarios activos
│  ├─ Documentos vendidos
│  ├─ Pagos pendientes
│  └─ Ingresos totales
├─ Verificación de Pagos
│  ├─ Lista pagos pendientes
│  ├─ Vista comprobantes
│  ├─ Botón verificar ✅
│  └─ Botón rechazar ❌
├─ Gestión Usuarios
│  ├─ Listado usuarios
│  ├─ Desactivar usuario
│  └─ Reactivar usuario
└─ Auditoría
   └─ Log de accesos/descargas
```

---

## 📊 Modelos de Datos

### **Users**
```php
id, name, email, password, role (user|admin), is_active, timestamps
```

### **Documents**
```php
id, code, name, description, category, price, version, 
file_path, download_count, timestamps
```

### **Purchases**
```php
id, user_id, document_id, amount, 
status (pending|completed|rejected), 
purchased_at, expires_at, timestamps
Unique: [user_id, document_id]
```

### **Payments**
```php
id, purchase_id, qr_code, receipt_path,
status (pending|verified|rejected),
verification_notes, verified_by, verified_at, timestamps
```

### **AccessLogs**
```php
id, user_id, document_id, action, ip_address, user_agent, timestamps
```

---

## ✅ Reglas de Negocio Implementadas

| Regla | Estado | Descripción |
|-------|--------|-------------|
| No autenticado | ❌ | No puede comprar ni ver documentos |
| Documento no comprado | 🔒 | Acceso bloqueado |
| Pago pendiente | ⏳ | Acceso habilitado solo tras verificación admin |
| Usuario inactivo | 🛑 | Acceso revocado automáticamente |
| Auditoría | 📋 | Trazabilidad completa de accesos |

---

## 🔐 Seguridad

```
✅ Autenticación obligatoria (Laravel Breeze)
✅ Control de acceso por rol (Admin/Usuario)
✅ Middleware IsAdmin
✅ Políticas de autorización (PurchasePolicy)
✅ Validación de datos
✅ CSRF Protection
✅ IP logging
```

---

## 📁 Estructura de Archivos

```
proyecto enero/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Document.php
│   │   ├── Purchase.php
│   │   ├── Payment.php
│   │   └── AccessLog.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DocumentController.php
│   │   │   ├── PurchaseController.php
│   │   │   ├── AuthController.php
│   │   │   └── Admin/AdminController.php
│   │   ├── Middleware/IsAdmin.php
│   │   └── Policies/PurchasePolicy.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_documents_table.php
│   │   ├── create_purchases_table.php
│   │   ├── create_payments_table.php
│   │   ├── create_access_logs_table.php
│   │   └── add_role_to_users_table.php
│   └── seeders/
│       ├── UserSeeder.php
│       ├── DocumentSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── welcome.blade.php
│       ├── dashboard.blade.php
│       ├── documents/
│       ├── purchases/
│       ├── admin/
│       └── layouts/app.blade.php
└── routes/
    └── web.php
```

---

## 🛣️ Rutas Definidas

### Públicas
| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/` | - | Landing page |

### Autenticadas (Usuario)
| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/dashboard` | - | Panel usuario |
| GET | `/documents` | DocumentController | Catálogo |
| GET | `/documents/{id}` | DocumentController | Ver documento |
| POST | `/documents/{id}/purchase` | PurchaseController | Iniciar compra |
| POST | `/documents/{id}/download` | DocumentController | Descargar |
| GET | `/purchases/{id}` | PurchaseController | Ver compra |
| POST | `/purchases/{id}/upload-receipt` | PurchaseController | Enviar QR |

### Admin
| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/admin/dashboard` | AdminController | Dashboard |
| GET | `/admin/payments` | AdminController | Pagos pendientes |
| POST | `/admin/payments/{id}/verify` | AdminController | Verificar pago |
| POST | `/admin/payments/{id}/reject` | AdminController | Rechazar pago |
| GET | `/admin/users` | AdminController | Usuarios |
| POST | `/admin/users/{id}/deactivate` | AdminController | Desactivar |
| POST | `/admin/users/{id}/reactivate` | AdminController | Reactivar |
| GET | `/admin/access-logs` | AdminController | Auditoría |

---

## 🛠️ Comandos Útiles

```bash
# Migraciones
php artisan migrate              # Ejecutar migraciones
php artisan migrate:rollback     # Deshacer última migración
php artisan migrate:fresh        # Resetear BD

# Seeders
php artisan db:seed                    # Ejecutar todos
php artisan db:seed --class=UserSeeder # Específico

# Tinker (REPL)
php artisan tinker

# Cache
php artisan cache:clear
php artisan config:cache

# Logs
php artisan tail                 # Ver logs en tiempo real
```

---

## 🚀 Próximas Mejoras

```
[ ] Integración Mercado Pago/Stripe real
[ ] QR dinámicos únicos por pago
[ ] Visualizador PDF real embebido
[ ] Notificaciones email automáticas
[ ] Dashboard Livewire interactivo
[ ] Paquetes de compra múltiple
[ ] Sistema de suscripción
[ ] Reportes analytics avanzados
[ ] API REST pública
[ ] Sistema de cupones
[ ] Versionado de documentos
[ ] Búsqueda full-text
```

---

## 📝 Testing

```bash
php artisan test
php artisan test --filter=TestName
```

---

## 📞 Soporte
**Email**: contacto@docstandard.com

---

## 📄 Licencia
© 2026 DocStandard - Todos los derechos reservados

---

**Última actualización**: 24 de Enero de 2026
