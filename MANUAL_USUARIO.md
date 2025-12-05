# Manual de Usuario - FishPanel

## Sistema de Gestión de Piscicultura

### Versión 1.0
### Fecha: Diciembre 2025

---

## Índice

1. [Introducción](#introducción)
2. [Inicio de Sesión](#inicio-de-sesión)
3. [Dashboard Principal](#dashboard-principal)
4. [Gestión de Estanques](#gestión-de-estanques)
5. [Gestión de Especies](#gestión-de-especies)
6. [Gestión de Lotes](#gestión-de-lotes)
7. [Registro de Alimentación](#registro-de-alimentación)
8. [Reportes](#reportes)
9. [Gestión de Usuarios (Administrador)](#gestión-de-usuarios-administrador)
10. [Cierre de Sesión](#cierre-de-sesión)
11. [Solución de Problemas](#solución-de-problemas)

---

## Introducción

FishPanel es una aplicación web completa para la gestión integral de operaciones de piscicultura. Permite monitorear y controlar todos los aspectos de la producción acuícola, desde la gestión de estanques hasta el seguimiento de especies y lotes de peces.

### Características Principales

- **Gestión de Estanques**: Control completo de los estanques de cultivo
- **Especies**: Administración de especies de peces
- **Lotes**: Seguimiento de lotes de producción
- **Alimentación**: Registro de alimentación diaria
- **Reportes**: Generación de reportes en PDF y Excel
- **Métricas**: Cálculo automático de FCR, mortalidad y otras métricas
- **Usuarios**: Sistema de roles (Administrador/Usuario)

### Requisitos del Sistema

- Navegador web moderno (Chrome, Firefox, Safari, Edge)
- Conexión a internet
- Credenciales de acceso proporcionadas por el administrador

---

## Inicio de Sesión

1. Abra su navegador web
2. Navegue a la URL del sistema FishPanel
3. Ingrese su correo electrónico y contraseña
4. Haga clic en "Iniciar Sesión"

![Login Screen](images/login.png)

**Nota**: Si olvida su contraseña, contacte al administrador del sistema.

---

## Dashboard Principal

Después del inicio de sesión, accederá al dashboard principal que muestra:

### Estadísticas Generales
- Número total de estanques
- Número de especies registradas
- Cantidad de lotes activos
- Número de sensores conectados

### Métricas Avanzadas
- Alimentación semanal promedio
- Porcentaje de mortalidad
- Factor de Conversión Alimentaria (FCR)
- Total de alimentación acumulada

### Accesos Rápidos
- Crear nuevo estanque
- Agregar nueva especie
- Registrar nuevo lote
- Registrar alimentación

### Gestión del Sistema
Botones directos para acceder a:
- Estanques
- Especies
- Lotes
- Alimentación
- Usuarios (solo administradores)

---

## Gestión de Estanques

### Ver Estanques
1. Desde el dashboard, haga clic en "Estanques"
2. Verá la lista completa de estanques con:
   - ID
   - Nombre
   - Ubicación
   - Capacidad
   - Estado

### Crear Estanque
1. Haga clic en "Agregar Estanque" o "Nuevo Estanque"
2. Complete el formulario:
   - **Nombre**: Nombre identificativo
   - **Ubicación**: Ubicación física
   - **Capacidad**: Capacidad en metros cúbicos
   - **Descripción**: Información adicional
   - **Foto**: Imagen del estanque (opcional)
3. Haga clic en "Crear Estanque"

### Editar Estanque
1. En la lista de estanques, haga clic en "Editar"
2. Modifique los campos necesarios
3. Haga clic en "Actualizar Estanque"

### Eliminar Estanque
1. En la lista de estanques, haga clic en "Eliminar"
2. Confirme la eliminación

---

## Gestión de Especies

### Ver Especies
1. Desde el dashboard, haga clic en "Especies"
2. Verá la lista de especies con:
   - Nombre científico
   - Nombre común
   - Tipo de agua
   - Temperatura óptima

### Crear Especie
1. Haga clic en "Nueva Especie"
2. Complete el formulario:
   - **Nombre Científico**: Nombre científico completo
   - **Nombre Común**: Nombre común
   - **Tipo de Agua**: Dulce/Salada
   - **Temperatura Óptima**: Rango de temperatura
   - **pH Óptimo**: Rango de pH
   - **Descripción**: Información adicional
3. Haga clic en "Crear Especie"

### Editar/Eliminar Especie
Procedimiento similar al de estanques.

---

## Gestión de Lotes

### Ver Lotes
1. Desde el dashboard, haga clic en "Lotes"
2. Verá los lotes con:
   - ID del lote
   - Especie
   - Estanque asignado
   - Fecha de siembra
   - Cantidad inicial
   - Estado

### Crear Lote
1. Haga clic en "Nuevo Lote"
2. Complete:
   - **Especie**: Seleccionar especie
   - **Estanque**: Seleccionar estanque
   - **Fecha de Siembra**: Fecha de inicio
   - **Cantidad Inicial**: Número de peces
   - **Peso Promedio Inicial**: Peso inicial
   - **Notas**: Información adicional
3. Haga clic en "Crear Lote"

### Editar/Eliminar Lote
Procedimiento similar a otros módulos.

---

## Registro de Alimentación

### Ver Registros de Alimentación
1. Desde el dashboard, haga clic en "Alimentación"
2. Verá los registros con:
   - Fecha
   - Lote
   - Tipo de alimento
   - Cantidad
   - Usuario que registró

### Registrar Alimentación
1. Haga clic en "Registrar Alimentación"
2. Complete:
   - **Lote**: Seleccionar lote
   - **Fecha**: Fecha del registro
   - **Tipo de Alimento**: Tipo de alimento usado
   - **Cantidad**: Cantidad en kg
   - **Observaciones**: Notas adicionales
3. Haga clic en "Registrar Alimentación"

---

## Reportes

### Generar Reportes
1. Desde el menú lateral, acceda a "Reportes"
2. Seleccione el tipo de reporte:
   - **Estanques**: Lista completa de estanques
   - **Especies**: Lista de especies
   - **Lotes**: Información de lotes
   - **Sensores**: Datos de sensores

### Formatos Disponibles
- **PDF**: Para impresión y archivo
- **Excel**: Para análisis en hoja de cálculo

### Generar Reporte
1. Seleccione el tipo de reporte
2. Elija el formato (PDF/Excel)
3. Haga clic en "Generar"
4. El archivo se descargará automáticamente

---

## Gestión de Usuarios (Administrador)

**Nota**: Esta sección solo está disponible para usuarios con rol de Administrador.

### Ver Usuarios
1. Desde el dashboard, haga clic en "Gestionar Usuarios"
2. Verá la lista de usuarios con:
   - ID
   - Nombre
   - Email
   - Rol
   - Fecha de creación

### Crear Usuario
1. Haga clic en "Agregar Usuario"
2. Complete:
   - **Nombre**: Nombre completo
   - **Email**: Correo electrónico
   - **Contraseña**: Contraseña segura
   - **Confirmar Contraseña**: Repetir contraseña
   - **Rol**: Administrador o Usuario
3. Haga clic en "Crear Usuario"

### Editar Usuario
1. En la lista, haga clic en "Editar"
2. Modifique nombre, email o rol
3. Haga clic en "Actualizar Usuario"

### Eliminar Usuario
1. Haga clic en "Eliminar"
2. Confirme la eliminación
3. **Nota**: No puede eliminar su propia cuenta

---

## Cierre de Sesión

1. En la esquina superior derecha, haga clic en su nombre de usuario
2. Seleccione "Cerrar Sesión"
3. Confirme el cierre de sesión

---

## Solución de Problemas

### Problemas Comunes

#### No puedo iniciar sesión
- Verifique que su email y contraseña sean correctos
- Asegúrese de que la tecla Caps Lock esté desactivada
- Contacte al administrador si el problema persiste

#### Error al guardar datos
- Verifique que todos los campos requeridos estén completados
- Asegúrese de que los datos sean del formato correcto
- Recargue la página e intente nuevamente

#### Reportes no se generan
- Verifique su conexión a internet
- Intente generar el reporte nuevamente
- Contacte al administrador si el problema continúa

#### Páginas no cargan
- Recargue la página (F5)
- Borre la caché del navegador
- Intente con un navegador diferente

### Contacto de Soporte

Para problemas técnicos o preguntas adicionales, contacte al:
- **Administrador del Sistema**
- **Equipo de Soporte Técnico**

---

## Glosario

- **Estanque**: Área de cultivo donde se crían los peces
- **Especie**: Tipo de pez cultivado
- **Lote**: Grupo específico de peces en un período de tiempo
- **FCR (Factor de Conversión Alimentaria)**: Relación entre alimento consumido y peso ganado
- **Mortalidad**: Porcentaje de peces que mueren en un lote
- **Siembra**: Proceso de colocar los peces en el estanque

---

*Este manual está sujeto a actualizaciones. Consulte la versión más reciente en el sistema.*