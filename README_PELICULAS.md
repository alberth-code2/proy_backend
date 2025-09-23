# 🎬 Sistema de Cine - Módulo Películas y Cartelera

**Desarrollado por:** GUARACHI ARGUATA ALBERTH  
**Materia:** TAW-251  
**Módulo:** Gestión de Películas y Cartelera

## 📋 Requerimientos Implementados

### ✅ Funcionalidades Completadas (GPC01-GPC07)

- **GPC01**: Visualización de cartelera de películas activas
- **GPC02**: Búsqueda de películas por título, género y director  
- **GPC03**: Filtrado por formato (2D, 3D, IMAX, 4DX)
- **GPC04**: Ordenamiento por popularidad y fecha de estreno
- **GPC05**: Visualización de próximos estrenos
- **GPC06**: Visualización de detalles completos de películas
- **GPC07**: Gestión de horarios y funciones de cartelera

## 🏗️ Arquitectura

### Patrón MVC de 3 Capas:
```
📁 capaDatos/          # Capa de Acceso a Datos (DAO)
📁 capaNegocio/        # Capa de Lógica de Negocio (Controllers)  
📁 capaPresentacion/   # Capa de Presentación (Views)
📁 config/             # Configuración de Base de Datos
```

## 📊 Base de Datos

### Tablas Principales:
- **peliculas**: Información de películas
- **salas**: Gestión de salas de cine
- **funciones**: Horarios y programación

### Características:
- Vistas optimizadas para consultas frecuentes
- Índices para mejor rendimiento
- Triggers para validación de datos
- Procedimientos almacenados

## 🚀 Instalación

### 1. Base de Datos:
```sql
-- Ejecutar en phpMyAdmin o MySQL
source database_setup.sql
```

### 2. Configuración:
- XAMPP con PHP 8.0+
- MySQL/MariaDB
- Puerto 8080 (configurable)

### 3. Estructura de Archivos:
```
proy_backend/
├── database_setup.sql
├── index.php
├── README.md
├── config/
│   └── db.php
├── capaDatos/
│   ├── conexion.php
│   └── peliculas/
├── capaNegocio/
│   └── peliculas/
└── capaPresentacion/
    └── peliculas/
```

## 👥 Equipo de Desarrollo

- **GUARACHI ARGUATA ALBERTH**: Módulo Películas y Cartelera
- **[Nombre del compañero]**: [Su módulo]
- **[Nombre del compañero]**: [Su módulo]

## 📝 Estado del Proyecto

- ✅ **Análisis y Diseño**: Completado
- ✅ **Base de Datos**: Implementada y probada
- ✅ **Backend (Lógica)**: Funcional
- ✅ **Frontend (Interfaz)**: En desarrollo
- 🔄 **Testing**: En proceso
- ⏳ **Integración**: Pendiente

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 8.0
- **Base de Datos**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap
- **Servidor**: Apache (XAMPP)
- **Control de Versiones**: Git & GitHub

---

*Sistema desarrollado para la materia TAW-251 - Tecnologías de Aplicaciones Web*