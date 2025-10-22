# DIAGRAMAS DE BASE DE DATOS
## Gestor de Pólizas de Seguro

---

## 📊 DIAGRAMA ENTIDAD-RELACIÓN (ER)

```
                    ┌─────────────────┐
                    │    CLIENTES     │
                    ├─────────────────┤
                    │ id (PK)         │
                    │ nombre_razon_   │
                    │   social        │
                    │ dni_ruc (UK)    │
                    │ email           │
                    │ telefono        │
                    │ direccion       │
                    │ tipo            │
                    │ created_at      │
                    │ updated_at      │
                    └─────────────────┘
                           │
                           │ 1:N
                           │
                    ┌─────────────────┐
                    │    POLIZAS      │
                    ├─────────────────┤
                    │ id (PK)         │
                    │ cliente_id (FK)  │
                    │ aseguradora_id  │
                    │   (FK)          │
                    │ ramo_id (FK)    │
                    │ estado_pago_id  │
                    │   (FK)          │
                    │ numero_poliza   │
                    │   (UK)          │
                    │ fecha_inicio    │
                    │ fecha_vencimiento│
                    │ prima           │
                    │ observaciones   │
                    │ created_at      │
                    │ updated_at      │
                    └─────────────────┘
                           │
                           │ N:1
                           │
                    ┌─────────────────┐
                    │  ASEGURADORAS   │
                    ├─────────────────┤
                    │ id (PK)         │
                    │ nombre          │
                    │ codigo (UK)     │
                    │ descripcion     │
                    │ activa          │
                    │ created_at      │
                    │ updated_at      │
                    └─────────────────┘

                    ┌─────────────────┐
                    │     RAMOS       │
                    ├─────────────────┤
                    │ id (PK)         │
                    │ nombre          │
                    │ codigo (UK)     │
                    │ descripcion     │
                    │ activo          │
                    │ created_at      │
                    │ updated_at      │
                    └─────────────────┘

                    ┌─────────────────┐
                    │ ESTADOS_PAGO    │
                    ├─────────────────┤
                    │ id (PK)         │
                    │ nombre          │
                    │ codigo (UK)     │
                    │ color           │
                    │ activo          │
                    │ created_at      │
                    │ updated_at      │
                    └─────────────────┘
```

---

## 🔗 DIAGRAMA RELACIONAL

### Relaciones Principales

```
CLIENTES (1) ──────── (N) POLIZAS
    │                      │
    │                      │
    │                      │ (N:1)
    │                      │
    │                      ▼
    │              ┌─────────────┐
    │              │ ASEGURADORAS│
    │              └─────────────┘
    │                      │
    │                      │ (N:1)
    │                      │
    │                      ▼
    │              ┌─────────────┐
    │              │    RAMOS    │
    │              └─────────────┘
    │                      │
    │                      │ (N:1)
    │                      │
    │                      ▼
    │              ┌─────────────┐
    │              │ESTADOS_PAGO │
    │              └─────────────┘
```

---

## 📋 DESCRIPCIÓN DE TABLAS

### 1. CLIENTES
- **Propósito**: Almacenar información de clientes (personas y empresas)
- **Clave Primaria**: `id`
- **Clave Única**: `dni_ruc`
- **Campos Especiales**:
  - `tipo`: enum('persona', 'empresa')
  - `nombre_razon_social`: Nombre completo o razón social
  - `dni_ruc`: DNI para personas, RUC para empresas

### 2. POLIZAS
- **Propósito**: Registrar pólizas de seguros
- **Clave Primaria**: `id`
- **Clave Única**: `numero_poliza`
- **Claves Foráneas**:
  - `cliente_id` → CLIENTES.id
  - `aseguradora_id` → ASEGURADORAS.id
  - `ramo_id` → RAMOS.id
  - `estado_pago_id` → ESTADOS_PAGO.id

### 3. ASEGURADORAS
- **Propósito**: Catálogo de compañías aseguradoras
- **Clave Primaria**: `id`
- **Clave Única**: `codigo`
- **Campo de Control**: `activa` (boolean)

### 4. RAMOS
- **Propósito**: Tipos de seguros disponibles
- **Clave Primaria**: `id`
- **Clave Única**: `codigo`
- **Campo de Control**: `activo` (boolean)

### 5. ESTADOS_PAGO
- **Propósito**: Estados de pago de las pólizas
- **Clave Primaria**: `id`
- **Clave Única**: `codigo`
- **Campo Especial**: `color` (hex para UI)

---

## 🔍 CARDINALIDADES

| Relación | Cardinalidad | Descripción |
|----------|--------------|-------------|
| CLIENTES → POLIZAS | 1:N | Un cliente puede tener muchas pólizas |
| POLIZAS → CLIENTES | N:1 | Una póliza pertenece a un cliente |
| POLIZAS → ASEGURADORAS | N:1 | Una póliza pertenece a una aseguradora |
| POLIZAS → RAMOS | N:1 | Una póliza pertenece a un ramo |
| POLIZAS → ESTADOS_PAGO | N:1 | Una póliza tiene un estado de pago |

---

## 📊 EJEMPLOS DE DATOS

### CLIENTES
```
id | nombre_razon_social    | dni_ruc    | tipo   | email
1  | Juan Carlos Pérez     | 12345678   | persona| juan@email.com
2  | Constructora San Martín| 20123456789| empresa| contacto@sanmartin.com
```

### POLIZAS
```
id | cliente_id | aseguradora_id | ramo_id | numero_poliza | prima
1  | 1          | 1              | 1       | POL-2024-001  | 1200.00
2  | 2          | 2              | 2       | POL-2024-002  | 5000.00
```

### ASEGURADORAS
```
id | nombre           | codigo  | activa
1  | Rimac Seguros    | RIMAC   | 1
2  | Pacífico Seguros | PACIFICO| 1
```

### RAMOS
```
id | nombre        | codigo        | activo
1  | Vehículo      | VEHICULO      | 1
2  | Gasto Médico  | GASTO_MEDICO  | 1
```

### ESTADOS_PAGO
```
id | nombre    | codigo    | color    | activo
1  | Pagado    | pagado    | #28a745  | 1
2  | Pendiente | pendiente | #ffc107  | 1
```

---

## 🎯 CONSIDERACIONES DE DISEÑO

### Normalización
- **1NF**: Todos los campos contienen valores atómicos
- **2NF**: No hay dependencias parciales
- **3NF**: No hay dependencias transitivas

### Índices
- **Primarios**: Todos los campos `id`
- **Únicos**: `dni_ruc`, `numero_poliza`, `codigo` (aseguradoras/ramos/estados)
- **Foráneos**: `cliente_id`, `aseguradora_id`, `ramo_id`, `estado_pago_id`

### Integridad Referencial
- **CASCADE**: Eliminar cliente elimina sus pólizas
- **RESTRICT**: No eliminar aseguradora/ramo/estado si tiene pólizas

### Optimizaciones
- **Soft Deletes**: Campos `activo` para catálogos
- **Timestamps**: `created_at`, `updated_at` para auditoría
- **Decimales**: Campo `prima` con precisión (10,2)

---

## 🔧 QUERIES ÚTILES

### Consultas Frecuentes

```sql
-- Clientes con más pólizas
SELECT c.nombre_razon_social, COUNT(p.id) as total_polizas
FROM clientes c
LEFT JOIN polizas p ON c.id = p.cliente_id
GROUP BY c.id, c.nombre_razon_social
ORDER BY total_polizas DESC;

-- Pólizas próximas a vencer
SELECT p.numero_poliza, c.nombre_razon_social, p.fecha_vencimiento
FROM polizas p
JOIN clientes c ON p.cliente_id = c.id
WHERE p.fecha_vencimiento BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 30 DAY);

-- Estadísticas por aseguradora
SELECT a.nombre, COUNT(p.id) as total_polizas, SUM(p.prima) as total_primas
FROM aseguradoras a
LEFT JOIN polizas p ON a.id = p.aseguradora_id
GROUP BY a.id, a.nombre;
```

---

## 📈 MÉTRICAS DE LA BASE DE DATOS

- **Tablas**: 5 tablas principales
- **Relaciones**: 4 relaciones foreign key
- **Campos Únicos**: 4 campos con restricción UNIQUE
- **Índices**: 9 índices (5 PK + 4 UK)
- **Campos de Auditoría**: 10 campos timestamp
- **Campos de Control**: 3 campos boolean para soft deletes

---

**Diseño optimizado para escalabilidad y mantenimiento** 🚀
