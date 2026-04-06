CREATE DATABASE IF NOT EXISTS feflas_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE feflas_final;

DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS news;
CREATE TABLE news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(190) NOT NULL UNIQUE,
  category VARCHAR(80) NOT NULL,
  excerpt TEXT,
  body LONGTEXT,
  image_path VARCHAR(255),
  featured TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS events;
CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  type VARCHAR(80) NOT NULL,
  location VARCHAR(180),
  start_date DATE NOT NULL,
  end_date DATE NULL,
  excerpt TEXT,
  description LONGTEXT,
  image_path VARCHAR(255),
  status VARCHAR(30) DEFAULT 'Próximo',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS board_members;
CREATE TABLE board_members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(130) NOT NULL,
  role VARCHAR(120) NOT NULL,
  faculty VARCHAR(120),
  phone VARCHAR(40),
  email VARCHAR(150),
  photo_path VARCHAR(255),
  national TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS branches;
CREATE TABLE branches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  city VARCHAR(120) NOT NULL,
  address VARCHAR(255),
  phone VARCHAR(50),
  email VARCHAR(120),
  members_count INT DEFAULT 0,
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS join_requests;
CREATE TABLE join_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  identity_doc VARCHAR(80),
  university VARCHAR(150),
  faculty VARCHAR(150),
  career VARCHAR(150),
  phone VARCHAR(50),
  email VARCHAR(150),
  gender VARCHAR(20),
  photo_path VARCHAR(255),
  status VARCHAR(30) DEFAULT 'Pendiente',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS members;
CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(160) NOT NULL,
  faculty VARCHAR(120),
  career VARCHAR(150),
  email VARCHAR(150),
  phone VARCHAR(50),
  photo_path VARCHAR(255),
  card_code VARCHAR(120),
  approved_at DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS complaints;
CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  faculty VARCHAR(120),
  complaint_type VARCHAR(120),
  description TEXT,
  evidence_path VARCHAR(255),
  status VARCHAR(30) DEFAULT 'Pendiente',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS donations;
CREATE TABLE donations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_name VARCHAR(140) NOT NULL,
  donation_type VARCHAR(80) NOT NULL,
  amount DECIMAL(12,2) DEFAULT 0,
  details TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS material_requests;
CREATE TABLE material_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  student_id VARCHAR(70),
  phone VARCHAR(40),
  email VARCHAR(150),
  pickup_date DATE,
  return_date DATE,
  requested_items VARCHAR(255),
  description TEXT,
  status VARCHAR(30) DEFAULT 'Pendiente',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS books;
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  author VARCHAR(140),
  price DECIMAL(10,2) DEFAULT 0,
  mode VARCHAR(50) DEFAULT 'Venta',
  description TEXT,
  image_path VARCHAR(255),
  download_url VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  due_date DATE,
  assigned_to VARCHAR(120),
  status VARCHAR(30) DEFAULT 'Pendiente',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS orientation_docs;
CREATE TABLE orientation_docs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  category VARCHAR(120) NOT NULL,
  description TEXT,
  file_path VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins(name,email,password,role) VALUES
('Administrador FEFLAS','admin@feflas.local','$2y$12$tZ/080oGQTlL9S5Ng7Wa8uifB06x0sESd/5NLJbpHOBCemzbPsCCO','superadmin');
-- password: Admin123*

INSERT INTO news(title,slug,category,excerpt,body,image_path,featured) VALUES
('Nueva biblioteca inaugurada','nueva-biblioteca-inaugurada','Académico','Se inaugura una moderna biblioteca para fortalecer el estudio universitario.','FEFLAS saluda la inauguración de una nueva biblioteca que fortalece el acceso a materiales y espacios de estudio para la comunidad universitaria.','assets/img/50dfe22a-edcc-48ef-996f-c02cd02166bb.png',1),
('Asamblea estudiantil por mejoras académicas','asamblea-estudiantil-por-mejoras-academicas','Movilización','Convocatoria abierta para debatir propuestas estudiantiles.','La asamblea estudiantil reunirá propuestas por una universidad más transparente, participativa y con mejores servicios.','assets/img/1.jpeg',1),
('FEFLAS impulsa jornada de orientación','feflas-impulsa-jornada-de-orientacion','Orientación','Se presentarán derechos, deberes y servicios de bienestar estudiantil.','Una jornada abierta a estudiantes de nuevo ingreso con pensum, requisitos, beneficios y apoyo institucional.','assets/img/1.jpeg',0);

INSERT INTO events(title,type,location,start_date,end_date,excerpt,description,image_path,status) VALUES
('Asamblea General FEFLAS','Asamblea','Recinto Santiago','2026-04-25',NULL,'Reunión general para todos los miembros.','Asamblea para presentar planes, comisiones y agenda de trabajo del semestre.','assets/img/1.jpeg','Próximo'),
('Jornada de Salud','Campaña','Recinto Santiago','2026-05-10',NULL,'Atención preventiva y orientación médica.','Actividad de apoyo estudiantil con consultas y charlas de prevención.','assets/img/1.jpeg','Próximo'),
('Taller de Liderazgo','Académico','Edificio II','2026-05-18',NULL,'Taller intensivo para líderes estudiantiles.','Formación en comunicación, organización y trabajo en equipo.','assets/img/1.jpeg','Próximo');

INSERT INTO board_members(name,role,faculty,phone,email,photo_path,national) VALUES
('Johanna Martínez','Presidenta Nacional','Derecho','829-299-3076','presidencia@feflas.org','assets/img/Favio Suero.jpeg',1),
('Juan Pérez','Vicepresidente','Ciencias Económicas','829-555-1001','vicepresidencia@feflas.org','assets/img/Favio Suero.jpeg',1),
('Ana Castro','Secretaria General','Ingeniería','829-555-1002','secretaria@feflas.org','assets/img/Favio Suero.jpeg',1),
('Luis Martínez','Tesorero','Medicina','829-555-1003','tesoreria@feflas.org','assets/img/Favio Suero.jpeg',1);

INSERT INTO branches(city,address,phone,email,members_count,notes) VALUES
('Santiago','UASD Recinto Santiago','829-299-3076','santiago@feflas.org',124,'Sede central operativa'),
('Santo Domingo','UASD Sede Central','809-555-3456','sd@feflas.org',214,'Directiva nacional'),
('San Francisco de Macorís','Recinto UASD SFM','809-555-6876','sfm@feflas.org',102,'Estructura regional'),
('Puerto Plata','Centro UASD Puerto Plata','809-555-4321','puertoplata@feflas.org',63,'Comité provincial'),
('La Vega','Centro UASD La Vega','809-555-6789','lavega@feflas.org',98,'Equipo organizativo');

INSERT INTO books(title,author,price,mode,description,image_path,download_url) VALUES
('Análisis Matemático','Varios',20,'Venta','Libro de apoyo para ciencias e ingeniería.','assets/img/1.jpeg',NULL),
('Estadística Básica','Varios',0,'Gratis','Material descargable de apoyo.','assets/img/1.jpeg','#'),
('Física General','Varios',0,'Intercambio','Libro disponible para intercambio estudiantil.','assets/img/1.jpeg',NULL);

INSERT INTO tasks(title,due_date,assigned_to,status) VALUES
('Preparar reunión de directiva','2026-04-02','Secretaría','Pendiente'),
('Actualizar cartelera de noticias','2026-04-05','Comunicación','En proceso'),
('Inventario de materiales didácticos','2026-04-08','Logística','Pendiente');

INSERT INTO orientation_docs(title,category,description,file_path) VALUES
('Requisitos para inscribirse','Admisión','Guía general para ingreso a la UASD','docs/requisitos-admision.txt'),
('Documentos a depositar','Admisión','Lista de documentos requeridos','docs/documentos-deposito.txt'),
('Pensum Facultad de Ciencias','Pensum','Pensum académico actualizado','docs/pensum-ciencias.txt');

INSERT INTO donations(donor_name,donation_type,amount,details) VALUES
('Aporte institucional','Transferencia',950000.00,'Total histórico cargado para visualización');
