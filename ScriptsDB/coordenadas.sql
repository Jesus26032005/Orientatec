INSERT INTO CAMINO (id_inicio, id_final, distancia, tiempo) VALUES
(1, 55, 153.71, '00:10:00'),  -- inicio-camino1
(55, 56, 120.0, '00:12:00'),  -- camino1-camino2
(56, 2, 150.0, '00:15:00'),  -- camino2-Subdirección Administrativa
(2, 3, 80.0, '00:08:00'),  -- Subdirección Administrativa-Dirección
(56, 57, 90.0, '00:09:00'),  -- camino2-camino3
(57, 4, 110.0, '00:11:00'),  -- camino3-Archivo
(4, 5, 95.0, '00:10:00'),  -- Archivo-Subdirección Académica
(56, 58, 105.0, '00:11:00'),  -- camino2-camino4
(58, 6, 120.0, '00:13:00'),  -- camino4-Departamento de Gestión Escolar
(58, 7, 130.0, '00:14:00'),  -- camino4-Subdirección de Servicios Educativos e Integración Social
(58, 59, 140.0, '00:15:00'),  -- camino4-camino5
(6, 8, 115.0, '00:12:00'),  -- Departamento de Gestión Escolar-Departamento de Recursos Financieros
(59, 60, 125.0, '00:13:00'),  -- camino5-camino6
(60, 9, 110.0, '00:12:00'),  -- camino6-Cajero
(60, 61, 95.0, '00:10:00'),  -- camino6-camino7
(61, 10, 100.0, '00:11:00'),  -- camino7-Departamento de Recursos Materiales y Servicios
(61, 62, 105.0, '00:12:00'),  -- camino7-camino8
(62, 11, 90.0, '00:09:00'),  -- camino8-Bienes en Custodia
(62, 12, 95.0, '00:10:00'),  -- camino8-Auditorio
(9, 63, 100.0, '00:11:00'),  -- Cajero-camino9
(63, 13, 115.0, '00:12:00'),  -- camino9-Almacén
(63, 14, 120.0, '00:13:00'),  -- camino9-Estacionamiento 2
(14, 64, 105.0, '00:11:00'),  -- Estacionamiento 2-camino11

(64, 15, 100.0, '00:10:00'),  -- camino11-Subestación eléctrica
(14, 65, 90.0, '00:09:00'),  -- Estacionamiento 2-camino12
(65, 16, 85.0, '00:09:00'),  -- camino12-Tablero eléctrico
(65, 17, 75.0, '00:08:00'),  -- camino12-Caseta de Vigilancia 2
(55, 66, 130.0, '00:14:00'),  -- camino1-camino13

(66, 67, 95.0, '00:10:00'),  -- camino13-camino14
(67, 68, 85.0, '00:09:00'),  -- camino14-camino15
(68, 69, 90.0, '00:09:00'),  -- camino15-camino16
(69, 18, 105.0, '00:11:00'),  -- camino16-Clínica de Acupuntura
(69, 70, 110.0, '00:12:00'),  -- camino16-camino17
(70, 19, 90.0, '00:09:00'),  -- camino17-Clínica de Homeopatía
(70, 20, 80.0, '00:08:00'),  -- camino17-Clínica Dental
(70, 71, 85.0, '00:09:00'),  -- camino17-camino18
(71, 21, 95.0, '00:10:00'),  -- camino18-Unidad Politécnica de Integración Social
(71, 22, 90.0, '00:09:00'),  -- camino18-Recepción Clínicas
(67, 23, 100.0, '00:10:00'),  -- camino14-Farmacia Homeopática

(23, 72, 110.0, '00:11:00'),  -- Farmacia Homeopática-camino19
(72, 24, 95.0, '00:10:00'),  -- camino19-Bodegas
(68, 25, 115.0, '00:12:00'),  -- camino15-Consultorio 1
(25, 26, 100.0, '00:10:00'),  -- Consultorio1-Consultorio 2
(26, 27, 95.0, '00:10:00'),  -- Consultorio2-Consultorio 3
(27, 28, 90.0, '00:09:00'),  -- Consultorio 3-Consultorio 4

(29, 30, 85.0, '00:09:00'),  -- Caseta de Vigilancia 1-Estacionamiento 1
(30, 73, 80.0, '00:08:00'),  -- Estacionamiento 1-camino20
(73, 74, 75.0, '00:08:00'),  -- camino20-camino21
(74, 75, 85.0, '00:09:00'),  -- camino21-camino22
(30, 75, 95.0, '00:10:00'),  -- Estacionamiento 1-camino22
(75, 76, 110.0, '00:11:00'),  -- camino22-camino23

(76, 52, 120.0, '00:12:00'),  -- camino23- Bodega de Jardinería
(76, 77, 100.0, '00:10:00'),  -- camino23-camino24

(77, 78, 95.0, '00:10:00'),  -- camino24-25

(78, 79, 100.0, '00:11:00'),  -- camino25-camino26
(79, 80, 90.0, '00:09:00'),  -- camino26-camino27
(80, 81, 85.0, '00:09:00'),  -- camino27-camino28

(81, 53, 95.0, '00:10:00'),  -- camino28-Cancha de Basquetbol
(53, 82, 100.0, '00:11:00'),  -- Cancha de Basquetbol-camino29
(82, 32, 105.0, '00:12:00'),  -- camino29-Aulas provisionales 2
(82, 83, 115.0, '00:13:00'),  -- camino29-camino30
(83, 33, 100.0, '00:11:00'),  -- camino30-Área de Mantenimiento
(83, 34, 90.0, '00:09:00'),  -- camino30-Jardín Botánico

(77, 31, 110.0, '00:11:00'),  -- camino24-Aulas Provisionales 1
(31, 84, 120.0, '00:12:00'),  -- Aulas Provisionales-camino31
(66, 85, 130.0, '00:14:00'),  -- camino13-camino32
(85, 86, 115.0, '00:13:00'),  -- camino32-camino33
(86, 87, 100.0, '00:11:00'),  -- camino33-camino34

(87, 35, 110.0, '00:12:00'),  -- camino34-Gimnasio de Pesas

(87, 88, 95.0, '00:10:00'),  -- camino34-camino35
(88, 36, 85.0, '00:09:00'),  -- camino35-Biblioteca

(88, 37, 100.0, '00:11:00'),  -- camino35-Palapas 1
(37, 89, 105.0, '00:12:00'),  -- Palapas1-Camino 36
(37, 38, 95.0, '00:10:00'),  -- Palapas 1-Área de servicios (Bombas)

(89, 90, 110.0, '00:11:00'),  -- camino36-camino37
(90, 84, 120.0, '00:12:00'),  -- camino37-camino31

(84, 91, 100.0, '00:11:00'),  -- camino31-camino38
(91, 39, 85.0, '00:09:00'),  -- camino38-Cancha de Fútbol

(39, 92, 90.0, '00:10:00'),  -- Cancha de Fútbol-camino39
(92, 93, 95.0, '00:10:00'),  -- camino39-camino40
(93, 94, 100.0, '00:11:00'),  -- camino40-camino41
(94, 54, 110.0, '00:12:00'),  -- camino41-Palapas 2

(94, 40, 95.0, '00:10:00'),  -- camino41-cafetería
(40, 95, 100.0, '00:11:00'),  -- cafetería-camino42
(95, 96, 110.0, '00:12:00'),  -- camino42-camino43
(96, 97, 115.0, '00:13:00'),  -- camino43-camino44

(97, 41, 120.0, '00:14:00'),  -- camino44-Bioterio

(96, 98, 125.0, '00:15:00'),  -- camino43-camino45

(98, 42, 130.0, '00:16:00'),  -- camino45-Laboratorio de homeopatía
(98, 43, 140.0, '00:17:00'),  -- camino45-Laboratorio de habilidades clínicas
(43, 44, 110.0, '00:12:00'),  -- Laboratorio de habilidades clínicas-Laboratorio de biomedicina
(44, 45, 120.0, '00:13:00'),  -- Laboratorio de biomedicina-Laboratorio de farmacología
(45, 46, 130.0, '00:14:00'),  -- Laboratorio de farmacología-Laboratorio de inmunología
(46, 47, 110.0, '00:12:00'),  -- Laboratorio de inmunología-Salón de simulación anatómica
(47, 48, 120.0, '00:13:00'),  -- Salón de simulación anatómica-Salón de simulación de quirófano
(48, 49, 130.0, '00:14:00'),  -- Salón de simulación de quirófano-Necrocomio
(47, 93, 95.0, '00:10:00'),  -- Salón de simulación anatómica-camino40
(66, 99, 100.0, '00:11:00'),  -- camino13-camino46
(99, 50, 110.0, '00:12:00'),  -- camino46-Enfermería
(99, 51, 90.0, '00:10:00'),   -- camino46-Gimnasio Principal;
(66, 74, 71, '00:15:00');