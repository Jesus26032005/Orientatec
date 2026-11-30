CREATE TABLE USUARIO (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_real VARCHAR(45),
    nombre_usuario VARCHAR(15),
    correo_electronico VARCHAR(30),
    contraseña VARCHAR(255),
    fecha_de_nacimiento DATE,
    telefono NUMERIC,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE TOKEN_USUARIO (
    id_token INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    nombre_usuario VARCHAR(15),
    token VARCHAR(45),
    expiracion DATETIME,
    usado BOOLEAN,
    FOREIGN KEY (id_usuario) REFERENCES USUARIO(id_usuario)
);

CREATE TABLE PUNTO_DE_INTERES (
    id_punto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(45),
    descripcion VARCHAR(150) NULL,
    categoria ENUM('infr y serv', 'acdm y adm', 'lab', 'dep y alim', 'camino'),
    piso INT,
    imagen_url VARCHAR(250) NULL,
    coordenada_x FLOAT,
    coordenada_y FLOAT,
    calificacion INT NULL
);

CREATE TABLE VALORACION_PUNTO (
    id_valoracion INT AUTO_INCREMENT PRIMARY KEY,
    id_punto INT,
    id_usuario INT,
    calificacion INT,
    fecha_valoracion DATETIME,
    FOREIGN KEY (id_punto) REFERENCES PUNTO_DE_INTERES(id_punto),
    FOREIGN KEY (id_usuario) REFERENCES USUARIO(id_usuario)
);

CREATE TABLE CAMINO (
    id_camino INT AUTO_INCREMENT PRIMARY KEY,
    id_inicio INT,
    id_final INT,
    distancia FLOAT,
    tiempo TIME,
    FOREIGN KEY (id_inicio) REFERENCES PUNTO_DE_INTERES(id_punto),
    FOREIGN KEY (id_final) REFERENCES PUNTO_DE_INTERES(id_punto)
);

CREATE TABLE CONSULTA_DE_SOPORTE (
    id_consulta INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    correo VARCHAR(100),
    mensaje TEXT,
    fecha_envio DATETIME,
    estado ENUM('checado', 'no checado')
);


ALTER TABLE USUARIO
ADD COLUMN rol ENUM('normal', 'admin') DEFAULT 'normal';
