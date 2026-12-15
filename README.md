# Sistema de Gestión de Socios Club Atlético Sarmiento.

Proyecto desarrollado con **CodeIgniter 4** como parte de la Práctica Profesionalizante de la Tecnicatura Superior en Análisis y Desarrollo de Software.  

Su objetivo es automatizar la administración de socios, zonas, recaudadores, cajas, pagos, usuarios y liquidaciones del Club Atlético Sarmiento con seguimiento de estado de cada pago.

---

## 📌 Contexto

Este sistema surge de la necesidad institucional de:

- 👥 Organizar la información de socios, pagos y sus zonas.
- 💼 Asignar recaudadores a cada zona.
- 📑 Generar liquidaciones periódicas con fecha de vencimiento.
- 💵 Registrar pagos y controlar estados (pendiente / realizado).
## 🚀 Funcionalidades principales

- 🔐 **Login de usuarios** para acceso seguro.  
- 👤 **Gestión de socios**: alta, baja y modificación.  
- 🌍 **Gestión de zonas y recaudadores**: asignación y control.  
- 📊 **Liquidaciones**: creación, listado y seguimiento.  
- 💳 **Pagos**: registro de montos y actualización de estados.  
- 📜 **Historial**: consulta de liquidaciones y pagos realizados.  
---
## ⚙️ Requisitos técnicos

- 🐘 PHP 8.2.12  
- 🖥️ XAMPP o servidor compatible  
- 🗄️ MySQL/MariaDB  
- 🛠️ Framework CodeIgniter 4  
---
## 📖 Instalación y uso

1. 📥 Clonar el repositorio desde GitHub.
2. ⚙️ Configurar el archivo App.php en app/Config con la URL en $baseURL y Database.php con los datos de la base de datos.  
3. ▶️ Acceder vía localhost/club/public.
4. 🔑 Iniciar sesión en el sistema y comenzar a operar.

Las hojas de estilo, iconos y scripts usados por las vistas se sirven desde archivos locales del proyecto; no se necesita internet para cargar la interfaz.

### Datos de demostración

Para reemplazar los datos de `club` por registros ficticios, desde la raíz del proyecto ejecuta en PowerShell:

```powershell
$env:DEMO_RESET_CONFIRMED = 'club'
try {
    & 'C:\xampp\php\php.exe' spark db:seed DemoSeeder
} finally {
    Remove-Item Env:DEMO_RESET_CONFIRMED -ErrorAction SilentlyContinue
}
```

El seeder conserva las tablas y migraciones, agrega socios, pagos, liquidaciones y gastos ficticios, e incluye un comprobante PDF de ejemplo. Rechaza la ejecución si la base conectada no se llama `club`. Este proceso elimina los datos actuales de la aplicación; crea una copia de seguridad antes de ejecutarlo. La contraseña aleatoria para `demo_admin`, `demo_tesoreria` y `demo_consulta` se imprime al finalizar.

---

## 👥 Equipo

Proyecto elaborado por:
Estudiantes de la Tecnicatura Superior en Análisis y Desarrollo de Software:

- 👥 Arreseygor Gonzalo
- 👥 Padularrosa Valentin
- 👥 Santino Alonso

Docentes a Cargo:
- 👨‍🏫 Castro, Delfor (Docente PP3).

Institución

- 🏫 Instituto Superior "Gaspar L. Benavento.
