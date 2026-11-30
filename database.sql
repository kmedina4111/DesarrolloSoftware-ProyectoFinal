-- Sendero Digital: tablas de usuarios, estudiantes, cursos, matrículas, pagos y certificados (MySQL 5.7+ / MariaDB)
-- Las FK usan RESTRICT: no se puede borrar un estudiante o curso que ya tiene matrículas, pagos o certificados
-- (para eso existen los estados "inactivo" / "anulado").

CREATE DATABASE IF NOT EXISTS sendero_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sendero_digital;

-- Cuentas que entran al panel (login de index.php). La contraseña se guarda solo como hash de password_hash() de PHP.
-- reset_token_hash / reset_expira: enlace de "Recuperar contraseña" (se guarda el SHA-256 del token, válido 30 minutos).
CREATE TABLE usuarios (
    id                INT UNSIGNED AUTO_INCREMENT,
    nombre            VARCHAR(120) NOT NULL,
    correo            VARCHAR(120) NOT NULL,
    password_hash     VARCHAR(255) NOT NULL,
    rol               ENUM('administrador') NOT NULL DEFAULT 'administrador',
    activo            BOOLEAN      NOT NULL DEFAULT TRUE,
    reset_token_hash  CHAR(64)     NULL,
    reset_expira      DATETIME     NULL,
    creado            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_usuarios PRIMARY KEY (id),
    CONSTRAINT uq_usuarios_correo UNIQUE (correo),
    CONSTRAINT uq_usuarios_reset_token UNIQUE (reset_token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE estudiantes (
    id        INT UNSIGNED AUTO_INCREMENT,
    dni       CHAR(8)      NOT NULL,
    nombre    VARCHAR(120) NOT NULL,
    correo    VARCHAR(120) NOT NULL,
    celular   CHAR(9)      NOT NULL,
    estado    ENUM('matriculado', 'pendiente', 'inactivo') NOT NULL DEFAULT 'pendiente',
    registro  DATE         NOT NULL,
    CONSTRAINT pk_estudiantes PRIMARY KEY (id),
    CONSTRAINT uq_estudiantes_dni UNIQUE (dni),
    CONSTRAINT uq_estudiantes_correo UNIQUE (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cursos (
    id           INT UNSIGNED AUTO_INCREMENT,
    nombre       VARCHAR(120)  NOT NULL,
    descripcion  VARCHAR(255)  NULL,
    modalidad    ENUM('presencial', 'virtual', 'hibrido') NOT NULL,
    semanas      TINYINT UNSIGNED NOT NULL,
    costo        DECIMAL(10,2) NOT NULL,
    cupo         SMALLINT UNSIGNED NOT NULL,
    activo       BOOLEAN       NOT NULL DEFAULT TRUE,
    CONSTRAINT pk_cursos PRIMARY KEY (id),
    CONSTRAINT uq_cursos_nombre UNIQUE (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Un estudiante inscrito en un curso. Da los "inscritos / cupo" de cursos y el requisito "curso aprobado" de certificados.
CREATE TABLE matriculas (
    id             INT UNSIGNED AUTO_INCREMENT,
    estudiante_id  INT UNSIGNED NOT NULL,
    curso_id       INT UNSIGNED NOT NULL,
    fecha          DATE         NOT NULL,
    aprobado       BOOLEAN      NOT NULL DEFAULT FALSE,
    CONSTRAINT pk_matriculas PRIMARY KEY (id),
    CONSTRAINT uq_matriculas_estudiante_curso UNIQUE (estudiante_id, curso_id),
    CONSTRAINT fk_matriculas_estudiante FOREIGN KEY (estudiante_id) REFERENCES estudiantes (id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_matriculas_curso      FOREIGN KEY (curso_id)      REFERENCES cursos (id)      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pagos (
    id             INT UNSIGNED AUTO_INCREMENT,
    ref            VARCHAR(20)   NOT NULL,
    estudiante_id  INT UNSIGNED  NOT NULL,
    curso_id       INT UNSIGNED  NOT NULL,
    monto          DECIMAL(10,2) NOT NULL,
    metodo         ENUM('transferencia', 'yape', 'plin', 'tarjeta', 'efectivo') NOT NULL,
    fecha          DATE          NOT NULL,
    comprobante    VARCHAR(255)  NULL,
    estado         ENUM('pendiente', 'validado', 'anulado') NOT NULL DEFAULT 'pendiente',
    CONSTRAINT pk_pagos PRIMARY KEY (id),
    CONSTRAINT uq_pagos_ref UNIQUE (ref),
    CONSTRAINT fk_pagos_estudiante FOREIGN KEY (estudiante_id) REFERENCES estudiantes (id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pagos_curso      FOREIGN KEY (curso_id)      REFERENCES cursos (id)      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE certificados (
    id             INT UNSIGNED AUTO_INCREMENT,
    codigo         VARCHAR(20)  NOT NULL,
    estudiante_id  INT UNSIGNED NOT NULL,
    curso_id       INT UNSIGNED NOT NULL,
    fecha          DATE         NOT NULL,
    estado         ENUM('vigente', 'regenerado', 'anulado') NOT NULL DEFAULT 'vigente',
    pdf            VARCHAR(255) NULL,
    CONSTRAINT pk_certificados PRIMARY KEY (id),
    CONSTRAINT uq_certificados_codigo UNIQUE (codigo),
    CONSTRAINT fk_certificados_estudiante FOREIGN KEY (estudiante_id) REFERENCES estudiantes (id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_certificados_curso      FOREIGN KEY (curso_id)      REFERENCES cursos (id)      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
