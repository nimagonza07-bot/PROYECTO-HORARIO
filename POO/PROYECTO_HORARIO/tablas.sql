-- 1. Creación de la base de datos
CREATE DATABASE IF NOT EXISTS gestion_horaria;
USE gestion_horaria;

-- 2. Tabla PROFESORES
CREATE TABLE IF NOT EXISTS Profesores (
    idProfesor INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabla ASIGNATURAS
CREATE TABLE IF NOT EXISTS Asignaturas (
    idAsignatura INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    siglas VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabla CURSO (Clases)
CREATE TABLE IF NOT EXISTS Curso (
    idClase INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabla HORARIO (Relación Ternaria con control de integridad)
CREATE TABLE IF NOT EXISTS Horario (
    clase INT NOT NULL,
    profesor INT NOT NULL,
    asignatura INT NOT NULL,
    dia VARCHAR(15) NOT NULL,
    hora INT NOT NULL,

    -- Clave primaria compuesta (1 clase solo tiene 1 asignatura en un día/hora concreto)
    PRIMARY KEY (clase, dia, hora),

    -- Restricción UNIQUE: Impide que un profesor tenga 2 clases simultáneas a la misma hora
    UNIQUE KEY uq_profesor_tramo (profesor, dia, hora),

    -- Claves foráneas (Relaciones)
    CONSTRAINT fk_horario_clase FOREIGN KEY (clase) 
        REFERENCES Curso(idClase) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_horario_profesor FOREIGN KEY (profesor) 
        REFERENCES Profesores(idProfesor) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_horario_asignatura FOREIGN KEY (asignatura) 
        REFERENCES Asignaturas(idAsignatura) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;