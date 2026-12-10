-- =====================================================================
--  B.O.O.K. — Biblioteca Online de Obras y Kiosco Digital
--  Script para MySQL 8.0.16+ o MariaDB 10.4+ (probado en MySQL 8.4 y MariaDB 10.11)
--
--  Contenido:
--    0. Base de datos
--    1. Catálogos de valores (estados, tipos, roles, formatos...)
--    2. Catálogos de datos maestros (categorías, autores, libros, clientes, proveedores)
--    3. Seguridad (usuarios y tokens de acceso)
--    4. Módulos transaccionales (órdenes, facturas, reposiciones, licencias, seguimientos)
--    5. Procedimientos (numeración correlativa y facturación)
--    6. Triggers (reglas de negocio)
--    7. Vistas (datos derivados: disponibilidad, lista de espera, avance)
--    8. Datos semilla
--
--  Convenciones:
--    * Identificadores en camelCase.
--    * PK: <entidad>Id BIGINT UNSIGNED. FK: mismo nombre que la PK referenciada.
--    * Índices: idx<Tabla><Columna>, únicos: uq<Tabla><Columna>,
--      llaves foráneas: fk<TablaHija><TablaPadre>, checks: ck<Tabla><Regla>.
--    * Toda tabla tiene fechaCreacion y fechaActualizacion.
-- =====================================================================

-- DROP DATABASE IF EXISTS book_db;   -- descomentar solo para reinstalar desde cero
CREATE DATABASE IF NOT EXISTS book_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE book_db;

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- =====================================================================
-- 1. CATÁLOGOS DE VALORES
--    Estructura común: <entidad>Id, codigo, nombre, descripcion, activo.
--    Las reglas de negocio buscan los registros por "codigo", nunca por Id.
-- =====================================================================

CREATE TABLE rolesUsuario (
    rolUsuarioId        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (rolUsuarioId),
    CONSTRAINT uqRolesUsuarioCodigo UNIQUE (codigo),
    CONSTRAINT ckRolesUsuarioActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Estado genérico activo/inactivo de categorías, clientes y proveedores
CREATE TABLE estadosRegistro (
    estadoRegistroId    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoRegistroId),
    CONSTRAINT uqEstadosRegistroCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosRegistroActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Formato del libro: indica qué modalidades de venta admite
CREATE TABLE formatosLibro (
    formatoLibroId      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    permiteFisico       TINYINT(1)   NOT NULL DEFAULT 0,
    permiteDigital      TINYINT(1)   NOT NULL DEFAULT 0,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (formatoLibroId),
    CONSTRAINT uqFormatosLibroCodigo UNIQUE (codigo),
    CONSTRAINT ckFormatosLibroActivo CHECK (activo IN (0, 1)),
    CONSTRAINT ckFormatosLibroModalidad CHECK (permiteFisico IN (0, 1) AND permiteDigital IN (0, 1)
                                              AND permiteFisico + permiteDigital >= 1)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Modalidad de una línea de venta (física o digital)
CREATE TABLE modalidadesLibro (
    modalidadLibroId    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (modalidadLibroId),
    CONSTRAINT uqModalidadesLibroCodigo UNIQUE (codigo),
    CONSTRAINT ckModalidadesLibroActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE estadosOrden (
    estadoOrdenId       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoOrdenId),
    CONSTRAINT uqEstadosOrdenCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosOrdenActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE estadosFactura (
    estadoFacturaId     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoFacturaId),
    CONSTRAINT uqEstadosFacturaCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosFacturaActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE metodosPago (
    metodoPagoId        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (metodoPagoId),
    CONSTRAINT uqMetodosPagoCodigo UNIQUE (codigo),
    CONSTRAINT ckMetodosPagoActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE estadosReposicion (
    estadoReposicionId  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoReposicionId),
    CONSTRAINT uqEstadosReposicionCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosReposicionActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE estadosLicencia (
    estadoLicenciaId    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoLicenciaId),
    CONSTRAINT uqEstadosLicenciaCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosLicenciaActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE tiposSeguimiento (
    tipoSeguimientoId   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (tipoSeguimientoId),
    CONSTRAINT uqTiposSeguimientoCodigo UNIQUE (codigo),
    CONSTRAINT ckTiposSeguimientoActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE estadosNotificacion (
    estadoNotificacionId BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (estadoNotificacionId),
    CONSTRAINT uqEstadosNotificacionCodigo UNIQUE (codigo),
    CONSTRAINT ckEstadosNotificacionActivo CHECK (activo IN (0, 1))
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Numeración correlativa de documentos (órdenes, facturas, entradas...)
CREATE TABLE secuenciasDocumento (
    secuenciaDocumentoId BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(30)  NOT NULL,
    nombre              VARCHAR(60)  NOT NULL,
    descripcion         VARCHAR(255) NULL,
    prefijo             VARCHAR(20)  NOT NULL,
    longitudNumero      TINYINT UNSIGNED NOT NULL DEFAULT 8,
    siguienteNumero     BIGINT UNSIGNED  NOT NULL DEFAULT 1,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (secuenciaDocumentoId),
    CONSTRAINT uqSecuenciasDocumentoCodigo UNIQUE (codigo),
    CONSTRAINT ckSecuenciasDocumentoActivo CHECK (activo IN (0, 1)),
    CONSTRAINT ckSecuenciasDocumentoNumero CHECK (siguienteNumero >= 1 AND longitudNumero BETWEEN 4 AND 12)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 2. CATÁLOGOS DE DATOS MAESTROS
--    (se crean antes que "usuarios" porque un usuario puede ser cliente)
-- =====================================================================

CREATE TABLE categorias (
    categoriaId         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(20)  NOT NULL,
    nombre              VARCHAR(100) NOT NULL,
    descripcion         VARCHAR(500) NULL,
    seccionTienda       VARCHAR(60)  NULL COMMENT 'Sección o pasillo en la tienda física',
    estadoRegistroId    BIGINT UNSIGNED NOT NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (categoriaId),
    CONSTRAINT uqCategoriasCodigo UNIQUE (codigo),
    CONSTRAINT uqCategoriasNombre UNIQUE (nombre),
    INDEX idxCategoriasEstadoRegistroId (estadoRegistroId),
    FULLTEXT INDEX ftCategoriasNombreDescripcion (nombre, descripcion),
    CONSTRAINT fkCategoriasEstadosRegistro FOREIGN KEY (estadoRegistroId)
        REFERENCES estadosRegistro (estadoRegistroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Autores en tabla propia: un libro puede tener varios autores (1FN)
CREATE TABLE autores (
    autorId             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombreCompleto      VARCHAR(150) NOT NULL,
    nacionalidad        VARCHAR(60)  NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (autorId),
    CONSTRAINT uqAutoresNombreCompleto UNIQUE (nombreCompleto)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE libros (
    libroId             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    isbn                VARCHAR(13)  NOT NULL COMMENT 'ISBN-10 o ISBN-13 sin guiones',
    titulo              VARCHAR(200) NOT NULL,
    categoriaId         BIGINT UNSIGNED NOT NULL,
    formatoLibroId      BIGINT UNSIGNED NOT NULL,
    precioVenta         DECIMAL(10,2) NOT NULL,
    existenciasFisicas  INT UNSIGNED  NOT NULL DEFAULT 0,
    rutaArchivoDigital  VARCHAR(255) NULL COMMENT 'Ruta en almacenamiento privado (no pública)',
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (libroId),
    CONSTRAINT uqLibrosIsbn UNIQUE (isbn),
    INDEX idxLibrosTitulo (titulo),
    INDEX idxLibrosCategoriaId (categoriaId),
    INDEX idxLibrosFormatoLibroId (formatoLibroId),
    INDEX idxLibrosExistenciasFisicas (existenciasFisicas),
    FULLTEXT INDEX ftLibrosTitulo (titulo),
    CONSTRAINT ckLibrosIsbn CHECK (isbn REGEXP '^([0-9]{9}[0-9X]|[0-9]{13})$'),
    CONSTRAINT ckLibrosPrecioVenta CHECK (precioVenta >= 0),
    CONSTRAINT fkLibrosCategorias FOREIGN KEY (categoriaId)
        REFERENCES categorias (categoriaId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkLibrosFormatosLibro FOREIGN KEY (formatoLibroId)
        REFERENCES formatosLibro (formatoLibroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Relación N:M libros-autores
CREATE TABLE librosAutores (
    libroId             BIGINT UNSIGNED NOT NULL,
    autorId             BIGINT UNSIGNED NOT NULL,
    ordenAutoria        TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1 = autor principal',
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (libroId, autorId),
    INDEX idxLibrosAutoresAutorId (autorId),
    CONSTRAINT ckLibrosAutoresOrdenAutoria CHECK (ordenAutoria >= 1),
    CONSTRAINT fkLibrosAutoresLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fkLibrosAutoresAutores FOREIGN KEY (autorId)
        REFERENCES autores (autorId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE clientes (
    clienteId           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(20)  NOT NULL,
    nombreCompleto      VARCHAR(150) NOT NULL,
    rtnIdentidad        VARCHAR(20)  NULL COMMENT 'RTN (14 dígitos) o DNI (13 dígitos)',
    correo              VARCHAR(150) NOT NULL,
    telefono            VARCHAR(20)  NULL,
    direccionEnvio      VARCHAR(255) NULL,
    estadoRegistroId    BIGINT UNSIGNED NOT NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (clienteId),
    CONSTRAINT uqClientesCodigo UNIQUE (codigo),
    CONSTRAINT uqClientesCorreo UNIQUE (correo),
    CONSTRAINT uqClientesRtnIdentidad UNIQUE (rtnIdentidad),
    INDEX idxClientesNombreCompleto (nombreCompleto),
    INDEX idxClientesEstadoRegistroId (estadoRegistroId),
    CONSTRAINT ckClientesCorreo CHECK (correo LIKE '%_@_%._%'),
    CONSTRAINT ckClientesRtnIdentidad CHECK (rtnIdentidad IS NULL OR rtnIdentidad REGEXP '^[0-9]{13,14}$'),
    CONSTRAINT fkClientesEstadosRegistro FOREIGN KEY (estadoRegistroId)
        REFERENCES estadosRegistro (estadoRegistroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE proveedores (
    proveedorId         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo              VARCHAR(20)  NOT NULL,
    razonSocial         VARCHAR(150) NOT NULL,
    rtn                 VARCHAR(14)  NOT NULL,
    nombreContacto      VARCHAR(150) NULL,
    telefono            VARCHAR(20)  NULL,
    correo              VARCHAR(150) NULL,
    estadoRegistroId    BIGINT UNSIGNED NOT NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (proveedorId),
    CONSTRAINT uqProveedoresCodigo UNIQUE (codigo),
    CONSTRAINT uqProveedoresRtn UNIQUE (rtn),
    INDEX idxProveedoresRazonSocial (razonSocial),
    INDEX idxProveedoresEstadoRegistroId (estadoRegistroId),
    CONSTRAINT ckProveedoresRtn CHECK (rtn REGEXP '^[0-9]{14}$'),
    CONSTRAINT ckProveedoresCorreo CHECK (correo IS NULL OR correo LIKE '%_@_%._%'),
    CONSTRAINT fkProveedoresEstadosRegistro FOREIGN KEY (estadoRegistroId)
        REFERENCES estadosRegistro (estadoRegistroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 3. SEGURIDAD
-- =====================================================================

CREATE TABLE usuarios (
    usuarioId           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    rolUsuarioId        BIGINT UNSIGNED NOT NULL,
    clienteId           BIGINT UNSIGNED NULL COMMENT 'Solo para usuarios con rol CLIENTE',
    nombre              VARCHAR(150) NOT NULL,
    correo              VARCHAR(150) NOT NULL,
    contrasena          VARCHAR(255) NOT NULL COMMENT 'Hash bcrypt/argon2, nunca texto plano',
    tokenRecordar       VARCHAR(100) NULL,
    activo              TINYINT(1)   NOT NULL DEFAULT 1,
    fechaUltimoAcceso   DATETIME(6)  NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (usuarioId),
    CONSTRAINT uqUsuariosCorreo UNIQUE (correo),
    CONSTRAINT uqUsuariosClienteId UNIQUE (clienteId),
    INDEX idxUsuariosRolUsuarioId (rolUsuarioId),
    CONSTRAINT ckUsuariosActivo CHECK (activo IN (0, 1)),
    CONSTRAINT ckUsuariosCorreo CHECK (correo LIKE '%_@_%._%'),
    CONSTRAINT fkUsuariosRolesUsuario FOREIGN KEY (rolUsuarioId)
        REFERENCES rolesUsuario (rolUsuarioId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkUsuariosClientes FOREIGN KEY (clienteId)
        REFERENCES clientes (clienteId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Fichas de acceso para la API (se guarda solo el hash SHA-256 del token)
CREATE TABLE tokensAcceso (
    tokenAccesoId       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuarioId           BIGINT UNSIGNED NOT NULL,
    nombre              VARCHAR(100) NOT NULL COMMENT 'Ej.: "postman", "app-web"',
    tokenHash           CHAR(64)     NOT NULL,
    fechaUltimoUso      DATETIME(6)  NULL,
    fechaExpiracion     DATETIME(6)  NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (tokenAccesoId),
    CONSTRAINT uqTokensAccesoTokenHash UNIQUE (tokenHash),
    INDEX idxTokensAccesoUsuarioId (usuarioId),
    INDEX idxTokensAccesoFechaExpiracion (fechaExpiracion),
    CONSTRAINT fkTokensAccesoUsuarios FOREIGN KEY (usuarioId)
        REFERENCES usuarios (usuarioId) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 4. MÓDULOS TRANSACCIONALES
-- =====================================================================

-- 4.1 Órdenes de venta ------------------------------------------------
CREATE TABLE ordenesVenta (
    ordenVentaId        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    numeroOrden         VARCHAR(20)  NOT NULL COMMENT 'Se genera automáticamente si llega vacío',
    clienteId           BIGINT UNSIGNED NOT NULL,
    usuarioId           BIGINT UNSIGNED NULL COMMENT 'Usuario que registró la orden',
    fechaOrden          DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    direccionEnvio      VARCHAR(255) NULL COMMENT 'Dirección usada en ESTA orden (histórica)',
    montoTotal          DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Mantenido por triggers del detalle',
    estadoOrdenId       BIGINT UNSIGNED NOT NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (ordenVentaId),
    CONSTRAINT uqOrdenesVentaNumeroOrden UNIQUE (numeroOrden),
    INDEX idxOrdenesVentaClienteId (clienteId),
    INDEX idxOrdenesVentaUsuarioId (usuarioId),
    INDEX idxOrdenesVentaFechaOrden (fechaOrden),
    INDEX idxOrdenesVentaEstadoFecha (estadoOrdenId, fechaOrden),
    CONSTRAINT ckOrdenesVentaMontoTotal CHECK (montoTotal >= 0),
    CONSTRAINT fkOrdenesVentaClientes FOREIGN KEY (clienteId)
        REFERENCES clientes (clienteId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkOrdenesVentaUsuarios FOREIGN KEY (usuarioId)
        REFERENCES usuarios (usuarioId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkOrdenesVentaEstadosOrden FOREIGN KEY (estadoOrdenId)
        REFERENCES estadosOrden (estadoOrdenId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalleOrdenesVenta (
    detalleOrdenVentaId BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    ordenVentaId        BIGINT UNSIGNED NOT NULL,
    libroId             BIGINT UNSIGNED NOT NULL,
    modalidadLibroId    BIGINT UNSIGNED NOT NULL,
    cantidad            INT UNSIGNED  NOT NULL,
    precioUnitario      DECIMAL(10,2) NOT NULL COMMENT 'Precio pactado (histórico); si llega NULL se toma libros.precioVenta',
    subtotalLinea       DECIMAL(10,2) GENERATED ALWAYS AS (cantidad * precioUnitario) STORED,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (detalleOrdenVentaId),
    CONSTRAINT uqDetalleOrdenesVentaLinea UNIQUE (ordenVentaId, libroId, modalidadLibroId),
    INDEX idxDetalleOrdenesVentaLibroId (libroId),
    INDEX idxDetalleOrdenesVentaModalidadLibroId (modalidadLibroId),
    CONSTRAINT ckDetalleOrdenesVentaCantidad CHECK (cantidad > 0),
    CONSTRAINT ckDetalleOrdenesVentaPrecio CHECK (precioUnitario >= 0),
    CONSTRAINT fkDetalleOrdenesVentaOrdenesVenta FOREIGN KEY (ordenVentaId)
        REFERENCES ordenesVenta (ordenVentaId) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fkDetalleOrdenesVentaLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkDetalleOrdenesVentaModalidadesLibro FOREIGN KEY (modalidadLibroId)
        REFERENCES modalidadesLibro (modalidadLibroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- 4.2 Facturación -----------------------------------------------------
-- nombreCliente y rtnIdentidadCliente son una copia fiscal: la factura debe
-- seguir mostrando los datos con que se emitió aunque el cliente cambie.
CREATE TABLE facturas (
    facturaId           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    numeroFactura       VARCHAR(25)  NOT NULL COMMENT 'Formato 000-001-01-00000001',
    ordenVentaId        BIGINT UNSIGNED NOT NULL,
    nombreCliente       VARCHAR(150) NOT NULL,
    rtnIdentidadCliente VARCHAR(20)  NULL,
    fechaEmision        DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    subtotal            DECIMAL(10,2) NOT NULL,
    descuento           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tasaImpuesto        DECIMAL(5,2)  NOT NULL DEFAULT 15.00 COMMENT 'ISV vigente al emitir (%)',
    impuesto            DECIMAL(10,2) GENERATED ALWAYS AS (ROUND((subtotal - descuento) * tasaImpuesto / 100, 2)) STORED,
    total               DECIMAL(10,2) GENERATED ALWAYS AS (subtotal - descuento + ROUND((subtotal - descuento) * tasaImpuesto / 100, 2)) STORED,
    metodoPagoId        BIGINT UNSIGNED NOT NULL,
    estadoFacturaId     BIGINT UNSIGNED NOT NULL,
    fechaPago           DATETIME(6)  NULL,
    fechaAnulacion      DATETIME(6)  NULL,
    motivoAnulacion     VARCHAR(255) NULL,
    usuarioId           BIGINT UNSIGNED NULL COMMENT 'Usuario que emitió la factura',
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (facturaId),
    CONSTRAINT uqFacturasNumeroFactura UNIQUE (numeroFactura),
    INDEX idxFacturasOrdenVentaId (ordenVentaId),
    INDEX idxFacturasNombreCliente (nombreCliente),
    INDEX idxFacturasRtnIdentidadCliente (rtnIdentidadCliente),
    INDEX idxFacturasFechaEmision (fechaEmision),
    INDEX idxFacturasEstadoFecha (estadoFacturaId, fechaEmision),
    INDEX idxFacturasMetodoPagoId (metodoPagoId),
    INDEX idxFacturasUsuarioId (usuarioId),
    CONSTRAINT ckFacturasMontos CHECK (subtotal >= 0 AND descuento >= 0 AND descuento <= subtotal),
    CONSTRAINT ckFacturasTasaImpuesto CHECK (tasaImpuesto BETWEEN 0 AND 100),
    CONSTRAINT fkFacturasOrdenesVenta FOREIGN KEY (ordenVentaId)
        REFERENCES ordenesVenta (ordenVentaId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkFacturasMetodosPago FOREIGN KEY (metodoPagoId)
        REFERENCES metodosPago (metodoPagoId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkFacturasEstadosFactura FOREIGN KEY (estadoFacturaId)
        REFERENCES estadosFactura (estadoFacturaId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkFacturasUsuarios FOREIGN KEY (usuarioId)
        REFERENCES usuarios (usuarioId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- isbn y tituloLibro son copia fiscal del producto facturado
CREATE TABLE detalleFacturas (
    detalleFacturaId    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    facturaId           BIGINT UNSIGNED NOT NULL,
    libroId             BIGINT UNSIGNED NOT NULL,
    modalidadLibroId    BIGINT UNSIGNED NOT NULL,
    isbn                VARCHAR(13)  NOT NULL,
    tituloLibro         VARCHAR(200) NOT NULL,
    cantidad            INT UNSIGNED  NOT NULL,
    precioUnitario      DECIMAL(10,2) NOT NULL,
    subtotalLinea       DECIMAL(10,2) GENERATED ALWAYS AS (cantidad * precioUnitario) STORED,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (detalleFacturaId),
    CONSTRAINT uqDetalleFacturasLinea UNIQUE (facturaId, libroId, modalidadLibroId),
    INDEX idxDetalleFacturasLibroId (libroId),
    INDEX idxDetalleFacturasModalidadLibroId (modalidadLibroId),
    CONSTRAINT ckDetalleFacturasCantidad CHECK (cantidad > 0),
    CONSTRAINT ckDetalleFacturasPrecio CHECK (precioUnitario >= 0),
    CONSTRAINT fkDetalleFacturasFacturas FOREIGN KEY (facturaId)
        REFERENCES facturas (facturaId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkDetalleFacturasLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkDetalleFacturasModalidadesLibro FOREIGN KEY (modalidadLibroId)
        REFERENCES modalidadesLibro (modalidadLibroId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- 4.3 Reposición de inventario ---------------------------------------
CREATE TABLE reposicionesInventario (
    reposicionInventarioId   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    numeroEntrada            VARCHAR(20)  NOT NULL,
    proveedorId              BIGINT UNSIGNED NOT NULL,
    libroId                  BIGINT UNSIGNED NOT NULL,
    cantidadRecibida         INT UNSIGNED  NOT NULL,
    costoUnitario            DECIMAL(10,2) NOT NULL,
    costoTotal               DECIMAL(10,2) GENERATED ALWAYS AS (cantidadRecibida * costoUnitario) STORED,
    numeroDocumentoProveedor VARCHAR(40)  NOT NULL COMMENT 'Factura o remisión del proveedor',
    fechaRecepcion           DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    estadoReposicionId       BIGINT UNSIGNED NOT NULL,
    fechaConfirmacion        DATETIME(6)  NULL,
    usuarioId                BIGINT UNSIGNED NULL,
    fechaCreacion            DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (reposicionInventarioId),
    CONSTRAINT uqReposicionesInventarioNumeroEntrada UNIQUE (numeroEntrada),
    CONSTRAINT uqReposicionesInventarioDocumentoLibro UNIQUE (proveedorId, numeroDocumentoProveedor, libroId),
    INDEX idxReposicionesInventarioLibroId (libroId),
    INDEX idxReposicionesInventarioFechaRecepcion (fechaRecepcion),
    INDEX idxReposicionesInventarioEstadoFecha (estadoReposicionId, fechaRecepcion),
    INDEX idxReposicionesInventarioUsuarioId (usuarioId),
    CONSTRAINT ckReposicionesInventarioCantidad CHECK (cantidadRecibida > 0),
    CONSTRAINT ckReposicionesInventarioCosto CHECK (costoUnitario >= 0),
    CONSTRAINT fkReposicionesInventarioProveedores FOREIGN KEY (proveedorId)
        REFERENCES proveedores (proveedorId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkReposicionesInventarioLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkReposicionesInventarioEstadosReposicion FOREIGN KEY (estadoReposicionId)
        REFERENCES estadosReposicion (estadoReposicionId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkReposicionesInventarioUsuarios FOREIGN KEY (usuarioId)
        REFERENCES usuarios (usuarioId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- 4.4 Biblioteca digital y accesos de lectura ------------------------
CREATE TABLE licenciasLectura (
    licenciaLecturaId   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigoLicencia      VARCHAR(30)  NOT NULL,
    clienteId           BIGINT UNSIGNED NOT NULL,
    libroId             BIGINT UNSIGNED NOT NULL,
    facturaId           BIGINT UNSIGNED NOT NULL COMMENT 'Factura pagada que originó la licencia',
    fechaActivacion     DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaUltimoAcceso   DATETIME(6)  NULL,
    paginaActual        INT UNSIGNED  NOT NULL DEFAULT 0,
    porcentajeAvance    DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
    estadoLicenciaId    BIGINT UNSIGNED NOT NULL,
    fechaRevocacion     DATETIME(6)  NULL,
    fechaCreacion       DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion  DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (licenciaLecturaId),
    CONSTRAINT uqLicenciasLecturaCodigoLicencia UNIQUE (codigoLicencia),
    CONSTRAINT uqLicenciasLecturaClienteLibro UNIQUE (clienteId, libroId),
    INDEX idxLicenciasLecturaLibroId (libroId),
    INDEX idxLicenciasLecturaFacturaId (facturaId),
    INDEX idxLicenciasLecturaEstadoLicenciaId (estadoLicenciaId),
    INDEX idxLicenciasLecturaPorcentajeAvance (porcentajeAvance),
    CONSTRAINT ckLicenciasLecturaPorcentajeAvance CHECK (porcentajeAvance BETWEEN 0 AND 100),
    CONSTRAINT fkLicenciasLecturaClientes FOREIGN KEY (clienteId)
        REFERENCES clientes (clienteId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkLicenciasLecturaLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkLicenciasLecturaFacturas FOREIGN KEY (facturaId)
        REFERENCES facturas (facturaId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkLicenciasLecturaEstadosLicencia FOREIGN KEY (estadoLicenciaId)
        REFERENCES estadosLicencia (estadoLicenciaId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- 4.5 Favoritos y lista de espera ------------------------------------
CREATE TABLE seguimientosLibro (
    seguimientoLibroId   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigoSolicitud      VARCHAR(20)  NOT NULL,
    clienteId            BIGINT UNSIGNED NOT NULL,
    libroId              BIGINT UNSIGNED NOT NULL,
    tipoSeguimientoId    BIGINT UNSIGNED NOT NULL,
    estadoNotificacionId BIGINT UNSIGNED NOT NULL,
    fechaRegistro        DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaEnvioCorreo     DATETIME(6)  NULL,
    fechaCreacion        DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    fechaActualizacion   DATETIME(6)  NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    PRIMARY KEY (seguimientoLibroId),
    CONSTRAINT uqSeguimientosLibroCodigoSolicitud UNIQUE (codigoSolicitud),
    CONSTRAINT uqSeguimientosLibroClienteLibroTipo UNIQUE (clienteId, libroId, tipoSeguimientoId),
    INDEX idxSeguimientosLibroPorNotificar (libroId, tipoSeguimientoId, estadoNotificacionId),
    INDEX idxSeguimientosLibroTipoSeguimientoId (tipoSeguimientoId),
    INDEX idxSeguimientosLibroEstadoNotificacionId (estadoNotificacionId),
    INDEX idxSeguimientosLibroFechaRegistro (fechaRegistro),
    CONSTRAINT fkSeguimientosLibroClientes FOREIGN KEY (clienteId)
        REFERENCES clientes (clienteId) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fkSeguimientosLibroLibros FOREIGN KEY (libroId)
        REFERENCES libros (libroId) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fkSeguimientosLibroTiposSeguimiento FOREIGN KEY (tipoSeguimientoId)
        REFERENCES tiposSeguimiento (tipoSeguimientoId) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fkSeguimientosLibroEstadosNotificacion FOREIGN KEY (estadoNotificacionId)
        REFERENCES estadosNotificacion (estadoNotificacionId) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 5. PROCEDIMIENTOS
-- =====================================================================
DELIMITER $$

-- Devuelve el siguiente número de una secuencia y la incrementa.
-- SELECT ... FOR UPDATE bloquea la fila: dos transacciones simultáneas
-- nunca obtienen el mismo número (correlativo sin huecos por concurrencia).
CREATE PROCEDURE spSiguienteNumero(IN pCodigo VARCHAR(30), OUT pNumero VARCHAR(30))
BEGIN
    DECLARE vPrefijo  VARCHAR(20);
    DECLARE vLongitud TINYINT UNSIGNED;
    DECLARE vSiguiente BIGINT UNSIGNED;

    SELECT prefijo, longitudNumero, siguienteNumero
      INTO vPrefijo, vLongitud, vSiguiente
      FROM secuenciasDocumento
     WHERE codigo = pCodigo AND activo = 1
       FOR UPDATE;

    IF vSiguiente IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Secuencia de documento inexistente o inactiva';
    END IF;

    UPDATE secuenciasDocumento
       SET siguienteNumero = siguienteNumero + 1
     WHERE codigo = pCodigo;

    SET pNumero = CONCAT(vPrefijo, LPAD(vSiguiente, vLongitud, '0'));
END$$

-- Emite la factura de una orden CONFIRMADA copiando su detalle.
-- NOTA TRANSACCIONAL: el procedimiento no abre su propia transacción para no
-- confirmar implícitamente una transacción externa. Llamarlo así:
--     START TRANSACTION;
--     CALL spFacturarOrden(1, 1, 0.00, 1, @facturaId);
--     COMMIT;          -- o ROLLBACK si hubo error
-- En Laravel: DB::transaction(fn () => DB::select('CALL spFacturarOrden(?,?,?,?,@f)', [...]));
CREATE PROCEDURE spFacturarOrden(
    IN  pOrdenVentaId BIGINT UNSIGNED,
    IN  pMetodoPagoId BIGINT UNSIGNED,
    IN  pDescuento    DECIMAL(10,2),
    IN  pUsuarioId    BIGINT UNSIGNED,
    OUT pFacturaId    BIGINT UNSIGNED
)
BEGIN
    DECLARE vSubtotal DECIMAL(10,2);
    DECLARE vNombre   VARCHAR(150);
    DECLARE vRtn      VARCHAR(20);

    -- Bloquea la orden para que nadie la modifique mientras se factura
    SELECT c.nombreCompleto, c.rtnIdentidad
      INTO vNombre, vRtn
      FROM ordenesVenta o
      JOIN clientes c ON c.clienteId = o.clienteId
     WHERE o.ordenVentaId = pOrdenVentaId
       FOR UPDATE;

    IF vNombre IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La orden no existe';
    END IF;

    SELECT COALESCE(SUM(subtotalLinea), 0) INTO vSubtotal
      FROM detalleOrdenesVenta
     WHERE ordenVentaId = pOrdenVentaId;

    -- El trigger valida el estado de la orden y asigna el número correlativo
    INSERT INTO facturas (numeroFactura, ordenVentaId, nombreCliente, rtnIdentidadCliente,
                          subtotal, descuento, metodoPagoId, estadoFacturaId, usuarioId)
    VALUES ('', pOrdenVentaId, vNombre, vRtn,
            vSubtotal, COALESCE(pDescuento, 0), pMetodoPagoId,
            (SELECT estadoFacturaId FROM estadosFactura WHERE codigo = 'EMITIDA'), pUsuarioId);

    SET pFacturaId = LAST_INSERT_ID();

    -- Copia histórica del detalle (precio, ISBN y título al momento de facturar)
    INSERT INTO detalleFacturas (facturaId, libroId, modalidadLibroId, isbn, tituloLibro, cantidad, precioUnitario)
    SELECT pFacturaId, d.libroId, d.modalidadLibroId, l.isbn, l.titulo, d.cantidad, d.precioUnitario
      FROM detalleOrdenesVenta d
      JOIN libros l ON l.libroId = d.libroId
     WHERE d.ordenVentaId = pOrdenVentaId;
END$$

-- =====================================================================
-- 6. TRIGGERS (reglas de negocio)
--    Cada sentencia DML y sus triggers son atómicos en InnoDB: si un
--    trigger lanza SIGNAL se deshace la sentencia completa.
-- =====================================================================

-- ---------- Clientes: código automático ----------
CREATE TRIGGER trgClientesAntesInsertar
BEFORE INSERT ON clientes FOR EACH ROW
BEGIN
    DECLARE vNumero VARCHAR(30);
    IF NEW.codigo IS NULL OR NEW.codigo = '' THEN
        CALL spSiguienteNumero('CLI', vNumero);
        SET NEW.codigo = vNumero;
    END IF;
END$$

-- ---------- Órdenes de venta ----------
CREATE TRIGGER trgOrdenesVentaAntesInsertar
BEFORE INSERT ON ordenesVenta FOR EACH ROW
BEGIN
    DECLARE vNumero VARCHAR(30);
    IF NEW.numeroOrden IS NULL OR NEW.numeroOrden = '' THEN
        CALL spSiguienteNumero('ORD', vNumero);
        SET NEW.numeroOrden = vNumero;
    END IF;
    IF NEW.estadoOrdenId <> (SELECT estadoOrdenId FROM estadosOrden WHERE codigo = 'PENDIENTE') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una orden nueva debe registrarse en estado PENDIENTE';
    END IF;
    SET NEW.montoTotal = 0;
END$$

-- Transiciones permitidas y movimientos de existencias
--   PENDIENTE  -> CONFIRMADA | CANCELADA
--   CONFIRMADA -> FACTURADA  | CANCELADA
--   FACTURADA  -> ENVIADA | ENTREGADA | CANCELADA
--   ENVIADA    -> ENTREGADA  | CANCELADA
CREATE TRIGGER trgOrdenesVentaAntesActualizar
BEFORE UPDATE ON ordenesVenta FOR EACH ROW
BEGIN
    DECLARE vAnterior VARCHAR(30);
    DECLARE vNuevo    VARCHAR(30);
    DECLARE vFisica   BIGINT UNSIGNED;

    SELECT codigo INTO vAnterior FROM estadosOrden WHERE estadoOrdenId = OLD.estadoOrdenId;
    SELECT codigo INTO vNuevo    FROM estadosOrden WHERE estadoOrdenId = NEW.estadoOrdenId;
    SELECT modalidadLibroId INTO vFisica FROM modalidadesLibro WHERE codigo = 'FISICA';

    IF vAnterior <> 'PENDIENTE' AND (NEW.clienteId <> OLD.clienteId OR NEW.numeroOrden <> OLD.numeroOrden) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se puede cambiar cliente o número de una orden PENDIENTE';
    END IF;

    IF vAnterior <> vNuevo THEN
        IF NOT ((vAnterior = 'PENDIENTE'  AND vNuevo IN ('CONFIRMADA', 'CANCELADA'))
             OR (vAnterior = 'CONFIRMADA' AND vNuevo IN ('FACTURADA', 'CANCELADA'))
             OR (vAnterior = 'FACTURADA'  AND vNuevo IN ('ENVIADA', 'ENTREGADA', 'CANCELADA'))
             OR (vAnterior = 'ENVIADA'    AND vNuevo IN ('ENTREGADA', 'CANCELADA'))) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transición de estado de orden no permitida';
        END IF;

        -- Confirmar: valida y descuenta existencias de las líneas físicas
        IF vNuevo = 'CONFIRMADA' THEN
            IF NOT EXISTS (SELECT 1 FROM detalleOrdenesVenta WHERE ordenVentaId = NEW.ordenVentaId) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede confirmar una orden sin detalle';
            END IF;
            IF EXISTS (SELECT 1
                         FROM detalleOrdenesVenta d
                         JOIN libros l ON l.libroId = d.libroId
                        WHERE d.ordenVentaId = NEW.ordenVentaId
                          AND d.modalidadLibroId = vFisica
                          AND d.cantidad > l.existenciasFisicas) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Existencias insuficientes para confirmar la orden';
            END IF;
            UPDATE libros l
              JOIN detalleOrdenesVenta d ON d.libroId = l.libroId
               SET l.existenciasFisicas = l.existenciasFisicas - d.cantidad
             WHERE d.ordenVentaId = NEW.ordenVentaId
               AND d.modalidadLibroId = vFisica;
        END IF;

        -- Una orden facturada no se cancela directamente: se anula su factura
        IF vNuevo = 'CANCELADA' AND vAnterior IN ('FACTURADA', 'ENVIADA') AND EXISTS (
               SELECT 1 FROM facturas f JOIN estadosFactura ef ON ef.estadoFacturaId = f.estadoFacturaId
                WHERE f.ordenVentaId = NEW.ordenVentaId AND ef.codigo <> 'ANULADA') THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Anule primero la factura de la orden';
        END IF;

        -- Cancelar una orden que ya había descontado existencias: devolverlas
        IF vNuevo = 'CANCELADA' AND vAnterior IN ('CONFIRMADA', 'FACTURADA', 'ENVIADA') THEN
            UPDATE libros l
              JOIN detalleOrdenesVenta d ON d.libroId = l.libroId
               SET l.existenciasFisicas = l.existenciasFisicas + d.cantidad
             WHERE d.ordenVentaId = NEW.ordenVentaId
               AND d.modalidadLibroId = vFisica;
        END IF;

    END IF;
END$$

CREATE TRIGGER trgOrdenesVentaAntesEliminar
BEFORE DELETE ON ordenesVenta FOR EACH ROW
BEGIN
    IF OLD.estadoOrdenId <> (SELECT estadoOrdenId FROM estadosOrden WHERE codigo = 'PENDIENTE') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se pueden eliminar órdenes PENDIENTES; cancele las demás';
    END IF;
END$$

-- ---------- Detalle de órdenes ----------
CREATE TRIGGER trgDetalleOrdenesVentaAntesInsertar
BEFORE INSERT ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    DECLARE vEstado    VARCHAR(30);
    DECLARE vModalidad VARCHAR(30);
    DECLARE vFisico    TINYINT;
    DECLARE vDigital   TINYINT;
    DECLARE vPrecio    DECIMAL(10,2);

    SELECT eo.codigo INTO vEstado
      FROM ordenesVenta o JOIN estadosOrden eo ON eo.estadoOrdenId = o.estadoOrdenId
     WHERE o.ordenVentaId = NEW.ordenVentaId;
    IF vEstado <> 'PENDIENTE' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se modifica el detalle de órdenes PENDIENTES';
    END IF;

    SELECT codigo INTO vModalidad FROM modalidadesLibro WHERE modalidadLibroId = NEW.modalidadLibroId;
    SELECT f.permiteFisico, f.permiteDigital, l.precioVenta
      INTO vFisico, vDigital, vPrecio
      FROM libros l JOIN formatosLibro f ON f.formatoLibroId = l.formatoLibroId
     WHERE l.libroId = NEW.libroId;

    IF (vModalidad = 'FISICA' AND vFisico = 0) OR (vModalidad = 'DIGITAL' AND vDigital = 0) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El formato del libro no admite esa modalidad';
    END IF;
    IF vModalidad = 'DIGITAL' AND NEW.cantidad <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Un libro digital se vende con cantidad 1';
    END IF;
    IF NEW.precioUnitario IS NULL THEN
        SET NEW.precioUnitario = vPrecio;
    END IF;
END$$

CREATE TRIGGER trgDetalleOrdenesVentaAntesActualizar
BEFORE UPDATE ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    DECLARE vEstado    VARCHAR(30);
    DECLARE vModalidad VARCHAR(30);
    DECLARE vFisico    TINYINT;
    DECLARE vDigital   TINYINT;

    SELECT eo.codigo INTO vEstado
      FROM ordenesVenta o JOIN estadosOrden eo ON eo.estadoOrdenId = o.estadoOrdenId
     WHERE o.ordenVentaId = OLD.ordenVentaId;
    IF vEstado <> 'PENDIENTE' OR NEW.ordenVentaId <> OLD.ordenVentaId THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se modifica el detalle de órdenes PENDIENTES';
    END IF;

    SELECT codigo INTO vModalidad FROM modalidadesLibro WHERE modalidadLibroId = NEW.modalidadLibroId;
    SELECT f.permiteFisico, f.permiteDigital INTO vFisico, vDigital
      FROM libros l JOIN formatosLibro f ON f.formatoLibroId = l.formatoLibroId
     WHERE l.libroId = NEW.libroId;
    IF (vModalidad = 'FISICA' AND vFisico = 0) OR (vModalidad = 'DIGITAL' AND vDigital = 0) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El formato del libro no admite esa modalidad';
    END IF;
    IF vModalidad = 'DIGITAL' AND NEW.cantidad <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Un libro digital se vende con cantidad 1';
    END IF;
END$$

-- Nota: la eliminación en cascada (al borrar la orden) no dispara triggers en
-- MySQL; por eso el control de estado está también en trgOrdenesVentaAntesEliminar.
CREATE TRIGGER trgDetalleOrdenesVentaAntesEliminar
BEFORE DELETE ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    IF (SELECT eo.codigo FROM ordenesVenta o JOIN estadosOrden eo ON eo.estadoOrdenId = o.estadoOrdenId
         WHERE o.ordenVentaId = OLD.ordenVentaId) <> 'PENDIENTE' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se modifica el detalle de órdenes PENDIENTES';
    END IF;
END$$

-- Mantiene ordenesVenta.montoTotal = suma de subtotales del detalle
CREATE TRIGGER trgDetalleOrdenesVentaDespuesInsertar
AFTER INSERT ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    UPDATE ordenesVenta
       SET montoTotal = (SELECT COALESCE(SUM(subtotalLinea), 0) FROM detalleOrdenesVenta WHERE ordenVentaId = NEW.ordenVentaId)
     WHERE ordenVentaId = NEW.ordenVentaId;
END$$

CREATE TRIGGER trgDetalleOrdenesVentaDespuesActualizar
AFTER UPDATE ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    UPDATE ordenesVenta
       SET montoTotal = (SELECT COALESCE(SUM(subtotalLinea), 0) FROM detalleOrdenesVenta WHERE ordenVentaId = NEW.ordenVentaId)
     WHERE ordenVentaId = NEW.ordenVentaId;
END$$

CREATE TRIGGER trgDetalleOrdenesVentaDespuesEliminar
AFTER DELETE ON detalleOrdenesVenta FOR EACH ROW
BEGIN
    UPDATE ordenesVenta
       SET montoTotal = (SELECT COALESCE(SUM(subtotalLinea), 0) FROM detalleOrdenesVenta WHERE ordenVentaId = OLD.ordenVentaId)
     WHERE ordenVentaId = OLD.ordenVentaId;
END$$

-- ---------- Facturas ----------
CREATE TRIGGER trgFacturasAntesInsertar
BEFORE INSERT ON facturas FOR EACH ROW
BEGIN
    DECLARE vNumero VARCHAR(30);

    IF (SELECT eo.codigo FROM ordenesVenta o JOIN estadosOrden eo ON eo.estadoOrdenId = o.estadoOrdenId
         WHERE o.ordenVentaId = NEW.ordenVentaId) <> 'CONFIRMADA' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se facturan órdenes CONFIRMADAS';
    END IF;
    IF EXISTS (SELECT 1 FROM facturas f JOIN estadosFactura ef ON ef.estadoFacturaId = f.estadoFacturaId
                WHERE f.ordenVentaId = NEW.ordenVentaId AND ef.codigo <> 'ANULADA') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La orden ya tiene una factura vigente';
    END IF;
    IF NEW.estadoFacturaId <> (SELECT estadoFacturaId FROM estadosFactura WHERE codigo = 'EMITIDA') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una factura nueva debe registrarse en estado EMITIDA';
    END IF;
    IF NEW.numeroFactura IS NULL OR NEW.numeroFactura = '' THEN
        CALL spSiguienteNumero('FAC', vNumero);
        SET NEW.numeroFactura = vNumero;
    END IF;
END$$

CREATE TRIGGER trgFacturasDespuesInsertar
AFTER INSERT ON facturas FOR EACH ROW
BEGIN
    UPDATE ordenesVenta
       SET estadoOrdenId = (SELECT estadoOrdenId FROM estadosOrden WHERE codigo = 'FACTURADA')
     WHERE ordenVentaId = NEW.ordenVentaId;
END$$

-- Una factura es inmutable en sus montos; solo cambia de estado:
--   EMITIDA -> PAGADA | ANULADA,  PAGADA -> ANULADA
CREATE TRIGGER trgFacturasAntesActualizar
BEFORE UPDATE ON facturas FOR EACH ROW
BEGIN
    DECLARE vAnterior VARCHAR(30);
    DECLARE vNuevo    VARCHAR(30);

    IF NEW.numeroFactura <> OLD.numeroFactura OR NEW.ordenVentaId <> OLD.ordenVentaId
       OR NEW.subtotal <> OLD.subtotal OR NEW.descuento <> OLD.descuento
       OR NEW.tasaImpuesto <> OLD.tasaImpuesto OR NEW.fechaEmision <> OLD.fechaEmision
       OR NEW.nombreCliente <> OLD.nombreCliente
       OR NOT (NEW.rtnIdentidadCliente <=> OLD.rtnIdentidadCliente) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Los datos fiscales de una factura emitida no se pueden modificar';
    END IF;

    SELECT codigo INTO vAnterior FROM estadosFactura WHERE estadoFacturaId = OLD.estadoFacturaId;
    SELECT codigo INTO vNuevo    FROM estadosFactura WHERE estadoFacturaId = NEW.estadoFacturaId;

    IF vAnterior <> vNuevo THEN
        IF NOT ((vAnterior = 'EMITIDA' AND vNuevo IN ('PAGADA', 'ANULADA'))
             OR (vAnterior = 'PAGADA'  AND vNuevo = 'ANULADA')) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transición de estado de factura no permitida';
        END IF;
        IF vNuevo = 'PAGADA' THEN
            SET NEW.fechaPago = COALESCE(NEW.fechaPago, CURRENT_TIMESTAMP(6));
        END IF;
        IF vNuevo = 'ANULADA' THEN
            IF NEW.motivoAnulacion IS NULL OR TRIM(NEW.motivoAnulacion) = '' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Debe indicar el motivo de anulación';
            END IF;
            SET NEW.fechaAnulacion = CURRENT_TIMESTAMP(6);
        END IF;
    ELSEIF vAnterior = 'ANULADA' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una factura anulada no se puede modificar';
    END IF;
END$$

CREATE TRIGGER trgFacturasDespuesActualizar
AFTER UPDATE ON facturas FOR EACH ROW
BEGIN
    DECLARE vAnterior VARCHAR(30);
    DECLARE vNuevo    VARCHAR(30);
    DECLARE vClienteId BIGINT UNSIGNED;

    SELECT codigo INTO vAnterior FROM estadosFactura WHERE estadoFacturaId = OLD.estadoFacturaId;
    SELECT codigo INTO vNuevo    FROM estadosFactura WHERE estadoFacturaId = NEW.estadoFacturaId;
    SELECT clienteId INTO vClienteId FROM ordenesVenta WHERE ordenVentaId = NEW.ordenVentaId;

    -- Pagada: genera (o reactiva) licencias de lectura de los libros digitales
    -- y marca como COMPRADO lo que el cliente tenía en favoritos o en espera.
    IF vNuevo = 'PAGADA' AND vAnterior <> 'PAGADA' THEN
        INSERT INTO licenciasLectura (codigoLicencia, clienteId, libroId, facturaId, estadoLicenciaId)
        SELECT CONCAT('LIC-', LPAD(NEW.facturaId, 8, '0'), '-', LPAD(d.libroId, 6, '0')),
               vClienteId, d.libroId, NEW.facturaId,
               (SELECT estadoLicenciaId FROM estadosLicencia WHERE codigo = 'ACTIVA')
          FROM detalleFacturas d
          JOIN modalidadesLibro m ON m.modalidadLibroId = d.modalidadLibroId
         WHERE d.facturaId = NEW.facturaId AND m.codigo = 'DIGITAL'
        ON DUPLICATE KEY UPDATE
               facturaId        = NEW.facturaId,
               estadoLicenciaId = (SELECT estadoLicenciaId FROM estadosLicencia WHERE codigo = 'ACTIVA'),
               fechaActivacion  = CURRENT_TIMESTAMP(6),
               fechaRevocacion  = NULL;

        UPDATE seguimientosLibro s
          JOIN detalleFacturas d ON d.libroId = s.libroId AND d.facturaId = NEW.facturaId
           SET s.estadoNotificacionId = (SELECT estadoNotificacionId FROM estadosNotificacion WHERE codigo = 'COMPRADO')
         WHERE s.clienteId = vClienteId;
    END IF;

    -- Anulada: revoca licencias y cancela la orden (devuelve existencias)
    IF vNuevo = 'ANULADA' AND vAnterior <> 'ANULADA' THEN
        UPDATE licenciasLectura
           SET estadoLicenciaId = (SELECT estadoLicenciaId FROM estadosLicencia WHERE codigo = 'REVOCADA'),
               fechaRevocacion  = CURRENT_TIMESTAMP(6)
         WHERE facturaId = NEW.facturaId;

        UPDATE ordenesVenta
           SET estadoOrdenId = (SELECT estadoOrdenId FROM estadosOrden WHERE codigo = 'CANCELADA')
         WHERE ordenVentaId = NEW.ordenVentaId;
    END IF;
END$$

CREATE TRIGGER trgFacturasAntesEliminar
BEFORE DELETE ON facturas FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Las facturas no se eliminan; se anulan';
END$$

-- ---------- Detalle de facturas (inmutable) ----------
CREATE TRIGGER trgDetalleFacturasAntesInsertar
BEFORE INSERT ON detalleFacturas FOR EACH ROW
BEGIN
    IF (SELECT ef.codigo FROM facturas f JOIN estadosFactura ef ON ef.estadoFacturaId = f.estadoFacturaId
         WHERE f.facturaId = NEW.facturaId) <> 'EMITIDA' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se agrega detalle a facturas EMITIDAS';
    END IF;
END$$

CREATE TRIGGER trgDetalleFacturasAntesActualizar
BEFORE UPDATE ON detalleFacturas FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El detalle de una factura no se puede modificar';
END$$

CREATE TRIGGER trgDetalleFacturasAntesEliminar
BEFORE DELETE ON detalleFacturas FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El detalle de una factura no se puede eliminar';
END$$

-- ---------- Reposición de inventario ----------
CREATE TRIGGER trgReposicionesInventarioAntesInsertar
BEFORE INSERT ON reposicionesInventario FOR EACH ROW
BEGIN
    DECLARE vNumero VARCHAR(30);

    IF (SELECT f.permiteFisico FROM libros l JOIN formatosLibro f ON f.formatoLibroId = l.formatoLibroId
         WHERE l.libroId = NEW.libroId) = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se reponen libros con formato físico o híbrido';
    END IF;
    IF NEW.estadoReposicionId <> (SELECT estadoReposicionId FROM estadosReposicion WHERE codigo = 'BORRADOR') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una entrada nueva debe registrarse en estado BORRADOR';
    END IF;
    IF NEW.numeroEntrada IS NULL OR NEW.numeroEntrada = '' THEN
        CALL spSiguienteNumero('REP', vNumero);
        SET NEW.numeroEntrada = vNumero;
    END IF;
END$$

-- BORRADOR -> CONFIRMADA (suma existencias) | ANULADA
-- CONFIRMADA -> ANULADA (resta existencias si aún hay suficientes)
-- Al confirmar, la aplicación consulta vistaListaEsperaPorNotificar y envía
-- los correos (el envío de correo no se hace desde MySQL).
CREATE TRIGGER trgReposicionesInventarioAntesActualizar
BEFORE UPDATE ON reposicionesInventario FOR EACH ROW
BEGIN
    DECLARE vAnterior VARCHAR(30);
    DECLARE vNuevo    VARCHAR(30);

    SELECT codigo INTO vAnterior FROM estadosReposicion WHERE estadoReposicionId = OLD.estadoReposicionId;
    SELECT codigo INTO vNuevo    FROM estadosReposicion WHERE estadoReposicionId = NEW.estadoReposicionId;

    IF vAnterior <> 'BORRADOR' AND (NEW.libroId <> OLD.libroId OR NEW.cantidadRecibida <> OLD.cantidadRecibida
       OR NEW.costoUnitario <> OLD.costoUnitario OR NEW.proveedorId <> OLD.proveedorId
       OR NEW.numeroEntrada <> OLD.numeroEntrada) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se editan entradas en BORRADOR';
    END IF;

    IF vAnterior <> vNuevo THEN
        IF NOT ((vAnterior = 'BORRADOR'   AND vNuevo IN ('CONFIRMADA', 'ANULADA'))
             OR (vAnterior = 'CONFIRMADA' AND vNuevo = 'ANULADA')) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transición de estado de reposición no permitida';
        END IF;

        IF vNuevo = 'CONFIRMADA' THEN
            UPDATE libros SET existenciasFisicas = existenciasFisicas + NEW.cantidadRecibida
             WHERE libroId = NEW.libroId;
            SET NEW.fechaConfirmacion = CURRENT_TIMESTAMP(6);
        END IF;

        IF vAnterior = 'CONFIRMADA' AND vNuevo = 'ANULADA' THEN
            IF (SELECT existenciasFisicas FROM libros WHERE libroId = NEW.libroId) < NEW.cantidadRecibida THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No hay existencias suficientes para anular la entrada';
            END IF;
            UPDATE libros SET existenciasFisicas = existenciasFisicas - NEW.cantidadRecibida
             WHERE libroId = NEW.libroId;
        END IF;
    END IF;
END$$

CREATE TRIGGER trgReposicionesInventarioAntesEliminar
BEFORE DELETE ON reposicionesInventario FOR EACH ROW
BEGIN
    IF OLD.estadoReposicionId <> (SELECT estadoReposicionId FROM estadosReposicion WHERE codigo = 'BORRADOR') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se eliminan entradas en BORRADOR; anule las demás';
    END IF;
END$$

-- ---------- Licencias de lectura ----------
-- El cliente de la licencia debe ser el de la factura y el libro debe estar en ella
CREATE TRIGGER trgLicenciasLecturaAntesInsertar
BEFORE INSERT ON licenciasLectura FOR EACH ROW
BEGIN
    IF NOT EXISTS (SELECT 1
                     FROM facturas f
                     JOIN ordenesVenta o ON o.ordenVentaId = f.ordenVentaId
                     JOIN detalleFacturas d ON d.facturaId = f.facturaId
                     JOIN modalidadesLibro m ON m.modalidadLibroId = d.modalidadLibroId
                    WHERE f.facturaId = NEW.facturaId
                      AND o.clienteId = NEW.clienteId
                      AND d.libroId = NEW.libroId
                      AND m.codigo = 'DIGITAL') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La licencia no corresponde a una compra digital de ese cliente';
    END IF;
END$$

CREATE TRIGGER trgLicenciasLecturaAntesActualizar
BEFORE UPDATE ON licenciasLectura FOR EACH ROW
BEGIN
    IF NEW.clienteId <> OLD.clienteId OR NEW.libroId <> OLD.libroId OR NEW.codigoLicencia <> OLD.codigoLicencia THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede cambiar el titular, libro o código de una licencia';
    END IF;
    IF NEW.estadoLicenciaId = (SELECT estadoLicenciaId FROM estadosLicencia WHERE codigo = 'REVOCADA')
       AND (NEW.paginaActual <> OLD.paginaActual OR NEW.porcentajeAvance <> OLD.porcentajeAvance)
       AND NEW.estadoLicenciaId = OLD.estadoLicenciaId THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La licencia está revocada';
    END IF;
END$$

-- ---------- Favoritos y lista de espera ----------
CREATE TRIGGER trgSeguimientosLibroAntesInsertar
BEFORE INSERT ON seguimientosLibro FOR EACH ROW
BEGIN
    DECLARE vNumero VARCHAR(30);

    IF NEW.tipoSeguimientoId = (SELECT tipoSeguimientoId FROM tiposSeguimiento WHERE codigo = 'EN_ESPERA')
       AND (SELECT f.permiteFisico FROM libros l JOIN formatosLibro f ON f.formatoLibroId = l.formatoLibroId
             WHERE l.libroId = NEW.libroId) = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo los libros físicos o híbridos admiten lista de espera';
    END IF;
    IF NEW.codigoSolicitud IS NULL OR NEW.codigoSolicitud = '' THEN
        CALL spSiguienteNumero('SOL', vNumero);
        SET NEW.codigoSolicitud = vNumero;
    END IF;
    IF NEW.estadoNotificacionId = (SELECT estadoNotificacionId FROM estadosNotificacion WHERE codigo = 'NOTIFICADO') THEN
        SET NEW.fechaEnvioCorreo = COALESCE(NEW.fechaEnvioCorreo, CURRENT_TIMESTAMP(6));
    END IF;
END$$

CREATE TRIGGER trgSeguimientosLibroAntesActualizar
BEFORE UPDATE ON seguimientosLibro FOR EACH ROW
BEGIN
    IF NEW.estadoNotificacionId = (SELECT estadoNotificacionId FROM estadosNotificacion WHERE codigo = 'NOTIFICADO')
       AND OLD.estadoNotificacionId <> NEW.estadoNotificacionId THEN
        SET NEW.fechaEnvioCorreo = COALESCE(NEW.fechaEnvioCorreo, CURRENT_TIMESTAMP(6));
    END IF;
END$$

DELIMITER ;

-- =====================================================================
-- 7. VISTAS (datos derivados que NO se almacenan, para respetar 3FN)
-- =====================================================================

-- Disponibilidad del libro: se calcula a partir de formato y existencias
CREATE VIEW vistaLibrosDisponibilidad AS
SELECT l.libroId,
       l.isbn,
       l.titulo,
       (SELECT GROUP_CONCAT(a.nombreCompleto ORDER BY la.ordenAutoria SEPARATOR ', ')
          FROM librosAutores la JOIN autores a ON a.autorId = la.autorId
         WHERE la.libroId = l.libroId)                       AS autores,
       c.nombre                                               AS categoria,
       f.codigo                                               AS formato,
       l.precioVenta,
       l.existenciasFisicas,
       CASE WHEN f.permiteFisico = 1 AND l.existenciasFisicas = 0 THEN 'AGOTADO'
            ELSE 'DISPONIBLE' END                             AS disponibilidad
  FROM libros l
  JOIN categorias c    ON c.categoriaId = l.categoriaId
  JOIN formatosLibro f ON f.formatoLibroId = l.formatoLibroId;

-- Solicitudes en espera cuyo libro ya tiene existencias: la aplicación envía
-- el correo y luego cambia estadoNotificacionId a NOTIFICADO.
CREATE VIEW vistaListaEsperaPorNotificar AS
SELECT s.seguimientoLibroId,
       s.codigoSolicitud,
       c.clienteId,
       c.nombreCompleto,
       c.correo,
       l.libroId,
       l.titulo,
       l.existenciasFisicas,
       s.fechaRegistro
  FROM seguimientosLibro s
  JOIN tiposSeguimiento t    ON t.tipoSeguimientoId = s.tipoSeguimientoId AND t.codigo = 'EN_ESPERA'
  JOIN estadosNotificacion e ON e.estadoNotificacionId = s.estadoNotificacionId AND e.codigo = 'PENDIENTE'
  JOIN clientes c            ON c.clienteId = s.clienteId
  JOIN libros l              ON l.libroId = s.libroId
 WHERE l.existenciasFisicas > 0;

-- Avance de lectura clasificado (filtro "sin iniciar / en progreso / terminado")
CREATE VIEW vistaLicenciasAvance AS
SELECT li.licenciaLecturaId,
       li.codigoLicencia,
       li.clienteId,
       c.nombreCompleto,
       li.libroId,
       l.titulo,
       li.paginaActual,
       li.porcentajeAvance,
       CASE WHEN li.porcentajeAvance = 0   THEN 'SIN_INICIAR'
            WHEN li.porcentajeAvance >= 100 THEN 'TERMINADO'
            ELSE 'EN_PROGRESO' END AS etapaLectura,
       el.codigo AS estadoLicencia
  FROM licenciasLectura li
  JOIN clientes c         ON c.clienteId = li.clienteId
  JOIN libros l           ON l.libroId = li.libroId
  JOIN estadosLicencia el ON el.estadoLicenciaId = li.estadoLicenciaId;

-- =====================================================================
-- 8. DATOS SEMILLA
-- =====================================================================

INSERT INTO rolesUsuario (codigo, nombre, descripcion) VALUES
    ('ADMINISTRADOR', 'Administrador', 'Gestiona catálogos, inventario, órdenes y facturas'),
    ('CLIENTE',       'Cliente',       'Compra libros, lee sus libros digitales y gestiona favoritos');

INSERT INTO estadosRegistro (codigo, nombre, descripcion) VALUES
    ('ACTIVO',   'Activo',   'Registro habilitado para operar'),
    ('INACTIVO', 'Inactivo', 'Registro deshabilitado; se conserva por historial');

INSERT INTO formatosLibro (codigo, nombre, descripcion, permiteFisico, permiteDigital) VALUES
    ('FISICO',  'Físico',  'Solo ejemplar impreso',              1, 0),
    ('DIGITAL', 'Digital', 'Solo archivo PDF o libro electrónico', 0, 1),
    ('HIBRIDO', 'Híbrido', 'Disponible impreso y digital',       1, 1);

INSERT INTO modalidadesLibro (codigo, nombre, descripcion) VALUES
    ('FISICA',  'Compra física',  'Ejemplar impreso; descuenta existencias'),
    ('DIGITAL', 'Compra digital', 'Habilita una licencia de lectura en línea');

INSERT INTO estadosOrden (codigo, nombre, descripcion) VALUES
    ('PENDIENTE',  'Pendiente',  'Orden en preparación; su detalle se puede editar'),
    ('CONFIRMADA', 'Confirmada', 'Existencias reservadas; lista para facturar'),
    ('FACTURADA',  'Facturada',  'Tiene una factura vigente'),
    ('ENVIADA',    'Enviada',    'Ejemplares físicos despachados'),
    ('ENTREGADA',  'Entregada',  'Orden completada'),
    ('CANCELADA',  'Cancelada',  'Orden anulada; existencias devueltas');

INSERT INTO estadosFactura (codigo, nombre, descripcion) VALUES
    ('EMITIDA', 'Emitida', 'Factura generada, pendiente de pago'),
    ('PAGADA',  'Pagada',  'Pago registrado (simulado)'),
    ('ANULADA', 'Anulada', 'Factura sin efecto; requiere motivo');

INSERT INTO metodosPago (codigo, nombre, descripcion) VALUES
    ('EFECTIVO',      'Efectivo',      'Pago en caja'),
    ('TARJETA',       'Tarjeta',       'Pago con tarjeta (simulado)'),
    ('TRANSFERENCIA', 'Transferencia', 'Transferencia bancaria (simulada)');

INSERT INTO estadosReposicion (codigo, nombre, descripcion) VALUES
    ('BORRADOR',   'Borrador',   'Entrada en captura; no afecta existencias'),
    ('CONFIRMADA', 'Confirmada', 'Existencias sumadas al inventario'),
    ('ANULADA',    'Anulada',    'Entrada sin efecto');

INSERT INTO estadosLicencia (codigo, nombre, descripcion) VALUES
    ('ACTIVA',   'Activa',   'El cliente puede abrir el lector virtual'),
    ('REVOCADA', 'Revocada', 'Acceso retirado (p. ej., factura anulada)');

INSERT INTO tiposSeguimiento (codigo, nombre, descripcion) VALUES
    ('FAVORITO',  'Favorito',                  'Libro guardado por interés'),
    ('EN_ESPERA', 'En espera de existencias',  'Avisar por correo cuando haya existencias');

INSERT INTO estadosNotificacion (codigo, nombre, descripcion) VALUES
    ('PENDIENTE',  'Pendiente',  'Aún no se ha enviado correo'),
    ('NOTIFICADO', 'Notificado', 'Correo de disponibilidad enviado'),
    ('COMPRADO',   'Comprado',   'El cliente ya compró el libro');

INSERT INTO secuenciasDocumento (codigo, nombre, prefijo, longitudNumero) VALUES
    ('CLI', 'Clientes',              'CLI-',        6),
    ('ORD', 'Órdenes de venta',      'ORD-',        8),
    ('FAC', 'Facturas',              '000-001-01-', 8),
    ('REP', 'Entradas de inventario','REP-',        8),
    ('SOL', 'Solicitudes de seguimiento', 'SOL-',   8);

INSERT INTO categorias (codigo, nombre, descripcion, seccionTienda, estadoRegistroId) VALUES
    ('CAT-001', 'Novela',               'Narrativa de ficción',              'Pasillo A', 1),
    ('CAT-002', 'Tecnología',           'Programación, redes y sistemas',    'Pasillo B', 1),
    ('CAT-003', 'Historia',             'Historia universal y de Honduras',  'Pasillo C', 1),
    ('CAT-004', 'Infantil y juvenil',   'Lecturas para niños y jóvenes',     'Pasillo D', 1);

INSERT INTO autores (nombreCompleto, nacionalidad) VALUES
    ('Ramón Amaya Amador', 'Hondureña'),
    ('Lucía Mejía Paz',    'Hondureña'),
    ('Carlos Turcios',     'Hondureña'),
    ('Ana Lagos',          'Salvadoreña');

INSERT INTO libros (isbn, titulo, categoriaId, formatoLibroId, precioVenta, existenciasFisicas, rutaArchivoDigital) VALUES
    ('9789992603013', 'Prisión verde',                     1, 1, 350.00, 5, NULL),
    ('9789992600017', 'Laravel paso a paso',               2, 3, 780.00, 0, 'libros/laravel-paso-a-paso.pdf'),
    ('9789992600024', 'Bases de datos con MySQL',          2, 2, 520.00, 0, 'libros/bases-datos-mysql.pdf'),
    ('9789992600031', 'Breve historia de Honduras',        3, 3, 410.00, 8, 'libros/historia-honduras.pdf');

INSERT INTO librosAutores (libroId, autorId, ordenAutoria) VALUES
    (1, 1, 1),
    (2, 2, 1), (2, 3, 2),
    (3, 3, 1),
    (4, 4, 1);

INSERT INTO proveedores (codigo, razonSocial, rtn, nombreContacto, telefono, correo, estadoRegistroId) VALUES
    ('PRV-001', 'Distribuidora Editorial Centroamericana S. de R.L.', '08019001234567', 'María Zelaya',  '2234-5678', 'ventas@ejemplo-dec.hn', 1),
    ('PRV-002', 'Librería Mayorista del Sur S. A.',                    '06019009876543', 'José Andino',   '2780-1122', 'pedidos@ejemplo-lms.hn', 1);

-- Usuario administrador inicial. Contraseña: Admin123*  (cámbiela al primer inicio)
INSERT INTO usuarios (rolUsuarioId, clienteId, nombre, correo, contrasena) VALUES
    ((SELECT rolUsuarioId FROM rolesUsuario WHERE codigo = 'ADMINISTRADOR'), NULL,
     'Administrador B.O.O.K.', 'admin@book.test',
     '$2y$12$2/.XVeupUZR1Z4soyluM6.qhlRYR85XHW5k2vwyAejWU55IlaJAzK');

-- Fin del script
