CREATE DATABASE IF NOT EXISTS rag_universidad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rag_universidad;
CREATE TABLE IF NOT EXISTS documentos (id INT AUTO_INCREMENT PRIMARY KEY, articulo INT NOT NULL UNIQUE, pagina INT NOT NULL, titulo VARCHAR(255), contenido TEXT NOT NULL, FULLTEXT KEY ft_busqueda(titulo,contenido)) ENGINE=InnoDB;
INSERT INTO documentos (articulo,pagina,titulo,contenido) VALUES
(1,4,'Objetivo acceso usuarios','El laboratorio es de uso exclusivo de estudiantes y docentes de la Escuela Profesional de Enfermería para actividades académicas e investigación formativa.'),
(2,4,'Finalidad','Garantizar el uso adecuado del laboratorio, desarrollar competencias profesionales, apoyar la investigación formativa y el uso de herramientas informáticas y paquetes estadísticos.'),
(3,4,'Base legal','Constitución Política del Perú, Ley Universitaria 30220, Estatuto Universitario UNA Puno 2023, Directiva Académica vigente, Manual de Perfiles de Puestos, manual de bioseguridad, NTP 350.043-1 y currículos vigentes.'),
(4,5,'Alcance','Lineamientos básicos para usuarios del laboratorio con el propósito de garantizar procesos seguros y riesgo mínimo para personas y medio ambiente.'),
(5,5,'Facultad','La Facultad de Enfermería integra la escuela profesional y programa de estudios de Enfermería.'),
(6,5,'Laboratorio','Centro especializado orientado a la formación académica y profesional, investigación y proyección social.'),
(7,5,'Horario atención apertura cierre','El horario de atención es en un turno de lunes a viernes: de 7:40 a.m. a 2:20 p.m.'),
(8,5,'Definiciones','Laboratorio: lugar dotado de medios y equipos para actividades académicas e investigación. Coordinador: responsable de gestión. Docente: encargado de prácticas. Responsable del laboratorio: administra, resguarda y mantiene equipos y bienes. En página PDF 6 se definen bioseguridad, desinfección, limpieza y EPP.'),
(10,6,'Coordinador','Docente ordinario a tiempo completo encargado de la gestión administrativa del laboratorio y del personal encargado.'),
(11,6,'Responsable soporte inventario mantenimiento','Brindar soporte técnico, verificar equipos, informar deterioros, pérdidas y desperfectos, verificar protocolos visibles, garantizar orden y limpieza, actualizar inventario y verificar botiquines y extintores. Continúa en página PDF 7: velar por cumplimiento de normas y mantener registros de uso e incidencias.'),
(12,7,'Docente solicitud reserva anticipación','Solicitar al responsable el uso del laboratorio con anticipación de 48 horas; no se admite ningún pedido fuera de este plazo. Devolver materiales, equipos y simuladores en buen estado, llenar formato de asistencia, supervisar uso de equipos y reportar incidentes de inmediato.'),
(13,7,'Estudiantes alimentos bebidas comida daños','Ingresar ordenadamente según horario y respetar señales y protocolos. No ingresar alimentos y bebidas que pongan en riesgo el funcionamiento de los equipos. Los equipos y accesorios deteriorados por negligencia o uso inadecuado deben ser reparados y repuestos por otro de las mismas características según registro de incidencias.'),
(14,8,'Casos no previstos','Los casos no previstos serán resueltos en primera instancia por el coordinador del Centro de Tecnologías y Gabinetes y en segunda instancia por el Consejo de Facultad.')
ON DUPLICATE KEY UPDATE pagina=VALUES(pagina), titulo=VALUES(titulo), contenido=VALUES(contenido);
