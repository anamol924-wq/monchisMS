CREATE DATABASE monchisMS;
USE monchisMS;
-- Crear la tabla rol
CREATE TABLE rol (
    cod_rol INT PRIMARY KEY AUTO_INCREMENT,
    nom_rol VARCHAR(30) NOT NULL
);

CREATE TABLE estado (
    cod_est INT PRIMARY KEY AUTO_INCREMENT,
    nom_est VARCHAR(30),
    des_est VARCHAR(40)
);

-- Crear la tabla usuario
CREATE TABLE usuario (
    Cod_usu INT PRIMARY KEY AUTO_INCREMENT,
    Nom_usu VARCHAR(30) NOT NULL,
    con_usu VARCHAR(30) NOT NULL,
    Ape_usu VARCHAR(30) NOT NULL,
    Tel_usu CHAR(10) NOT NULL UNIQUE,
    Cor_usu VARCHAR(150) NOT NULL UNIQUE,
    Dir_usu VARCHAR(50),
    cod_rol INT, 
    cod_est int,-- Agregar la columna cod_rol
    FOREIGN KEY (cod_rol) REFERENCES rol(cod_rol),
    FOREIGN KEY (cod_est) REFERENCES estado(cod_est)
);
-- Crear la tabla servicio
CREATE TABLE servicio (
    cod_ser INT PRIMARY KEY AUTO_INCREMENT,
    nom_ser VARCHAR(30) NOT NULL,
    des_ser TEXT,
    pre_ser DECIMAL(10, 2) NOT NULL,
    dur_ser TIME
);

-- Crear la tabla producto
CREATE TABLE producto (
    cod_pro INT PRIMARY KEY AUTO_INCREMENT,
    nom_pro VARCHAR(30) NOT NULL,
    des_pro TEXT,
    pre_pro DECIMAL(10, 2) NOT NULL,
    sto_pro CHAR NOT NULL
);
-- Crear la tabla pedido
CREATE TABLE pedido (
    cod_ped INT PRIMARY KEY AUTO_INCREMENT,
    cod_cli INT,
    des_ped TEXT,
    fec_ped DATE NOT NULL,
    tot_ped DECIMAL(10, 2) NOT NULL,
    Cod_usu int,
    FOREIGN KEY (Cod_usu) REFERENCES usuario(Cod_usu)
);

-- Crear la tabla cita
CREATE TABLE cita (
    cod_cita INT PRIMARY KEY AUTO_INCREMENT,
    cod_cli INT,
    fec_cita DATE NOT NULL,
    hor_cita TIME NOT NULL,
    cod_ser INT,
    cod_pro INT,
    Cod_usu int,
    FOREIGN KEY (Cod_usu) REFERENCES usuario(Cod_usu),
    FOREIGN KEY (cod_ser) REFERENCES servicio(cod_ser),
    FOREIGN KEY (cod_pro) REFERENCES producto(cod_pro)
);

-- Crear la tabla metodo_de_pago
CREATE TABLE metodo_de_pago (
    cod_pag INT PRIMARY KEY AUTO_INCREMENT,
    met_pag VARCHAR(50) NOT NULL,
    mon_pag DECIMAL(10, 2),
    fec_pag DATE NOT NULL,
    hor_pag TIME NOT NULL
);

-- Crear la tabla calendario
CREATE TABLE calendario (
    cod_agen INT PRIMARY KEY AUTO_INCREMENT,
    cita VARCHAR(100) NOT NULL,
    fecha DATETIME NOT NULL,
    servicio VARCHAR(100),
    color VARCHAR(20),
    Cod_usu INT,
    FOREIGN KEY (Cod_usu) REFERENCES usuario (Cod_usu)
);
INSERT INTO estado (nom_est, des_est) VALUES
('Activo', 'Cuenta de usuario activa'),
('Inactivo', 'Cuenta de usuario inactiva');

insert into rol(cod_rol,nom_rol) values (1,"administrador");
insert into rol(cod_rol,nom_rol) values (2,"gestor de citas");
insert into rol(cod_rol,nom_rol) values (3,"estilista");
insert into rol(cod_rol,nom_rol) values (4,"cocinera");
insert into rol(cod_rol,nom_rol) values (5,"cliente");

insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (1, "sofia",12345678,"molina",3024089473,"ana.mol924@arp.edu.co","calle 39d 2n30sur",1,1 );
insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (2, "danna",12345679,"muñoz",3195847722,"danna45@gmail.com","calle 41 bis b sur 9A 52 este",3,1);
insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (3, "kevin",12345671,"aitama",3227803455,"kevin80@gmail.com","calle 39d 2n30sur",2,1 );
insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (4, "arturo",12345678,"morales",3008967546,"sofiajn78@gmail.com","calle 39d 2n30sur",5,1);
insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (5, "Daniel",12345612,"ramirez",3204436049,"daniel.ramirez@gmail.com","calle 39d 2n30sur",5,1 );
insert into usuario (Cod_usu,Nom_usu,con_usu,Ape_usu,Tel_usu,Cor_usu,Dir_usu,cod_rol,cod_est) values (6, "ingrid",12345645,"morales",3006721183,"idmorasz@gmail.com","calle 39d 2n30sur",4,1 );
describe usuario;
select * from usuario;
update usuario set con_usu = 12345678; 
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values (1,"Uñas en acrílico", "Aplicación de uñas acrílicas con diseño personalizado", 90000, "01:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(2,"Uñas en polygel", "Extensión de uñas con polygel", 70000, "01:45:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(3,"técnica dipping", "Aplicación de esmalte semipermanente con dipping", 50000, "01:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(4,"Semipermanente sencillo", "Esmaltado semipermanente en color sólido", 40000, "00:45:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(5,"Semipermanente con decoración", "Esmaltado semipermanente con decoración", 50000, "01:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(6,"Semipermanente con base Ruber", "Nuevo servicio con base Ruber para mayor duración", 55000, "01:15:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(7,"Manicure tradicional", "Cuidado básico de uñas con esmalte tradicional", 30000, "00:45:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(8,"Pedicura tradicional", "Cuidado de pies con esmalte tradicional", 40000, "01:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(9,"Pedicura con semipermanente", "Pedicura con esmalte semipermanente", 50000, "01:15:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(10,"Keratina", "Tratamiento de alisado y nutrición capilar", 150000, "02:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(11,"Tinturas", "Coloración del cabello con tintes profesionales", 90000, "02:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(12,"Cortes de cabello", "Corte de cabello según estilo deseado", 35000, "00:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(13,"Cepillado", "Cepillado y secado para dar forma al cabello", 25000, "00:45:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(14,"Depilación con cera", "Depilación con cera en diferentes zonas del cuerpo", 30000, "00:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(15,"Repolarización", "Tratamiento intensivo de reparación capilar", 80000, "01:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(16,"Peinado para eventos elegants", "Peinados elaborados para eventos especiales", 70000, "01:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(17,"Trenzas de preferencia", "Trenzado según el diseño elegido", 50000, "01:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(18,"Lifting de pestañas", "Curvado y levantamiento natural de pestañas", 60000, "01:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(19,"Pestañas pelo a pelo", "Extensión de pestañas pelo a pelo", 90000, "02:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(20,"Maquillaje para eventos", "Maquillaje profesional para eventos", 100000, "01:30:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(21,"Maquillaje para Halloween", "Maquillaje artístico y temático para Halloween", 120000, "02:00:00");
insert into servicio (cod_ser,nom_ser, des_ser, pre_ser, dur_ser) values(22,"Maquillaje con temática", "Maquillaje personalizado según temática solicitada", 110000,"01:45:00");

alter table producto modify column sto_pro char (3);
-- Comida
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(1,"Waffles con frutas", "Deliciosos waffles con una selección de frutas frescas", 12000,7);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(2,"Sándwich casual", "Sándwich clásico con jamón, queso y vegetales", 10000,25);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(3,"Sándwich BBQ", "Sándwich con pollo en salsa BBQ y queso derretido", 13000,15);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(4,"Merengón fruit", "Postre de merengue con frutas frescas y crema", 14000, 10);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(5,"Sándwich de atún", "Sándwich de atún con mayonesa y vegetales frescos", 11000, 20);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(6,"Fresas con crema", "Fresas frescas bañadas en crema dulce", 9000, 30);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(7,"Fresas con chocolate", "Fresas cubiertas con chocolate derretido", 10000, 25);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(8,"Papitas criollas", "Papas criollas fritas con aderezo especial", 8000, 35);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(9,"Papitas francesas", "Papas fritas clásicas con salsa a elección", 7000, 40);

-- Bebidas calientes
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(10,"Tinto", "Café negro tradicional", 2000, 50);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(11,"Milo", "Bebida caliente de chocolate y malta", 5000, 30);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(12,"Té chai", "Infusión especiada con leche y canela", 6000, 20);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(13,"Aromática", "Infusión de frutas naturales y hierbas", 4000, 25);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(14,"Café con leche", "Café con leche cremoso y endulzado al gusto", 5000, 30);

-- Bebidas frías
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(15,"Postobón", "Bebida gaseosa Postobón en diferentes sabores", 4000, 50);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(16,"Coca-Cola", "Refresco Coca-Cola tradicional", 4500, 50);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(17,"Cerveza", "Cerveza fría en presentación de lata o botella", 8000, 40);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(18,"Jugos naturales", "Jugo de frutas naturales preparado al instante", 7000, 35);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(19,"Agua con gas", "Agua mineral con gas", 3000, 30);
insert into producto (cod_pro,nom_pro, des_pro, pre_pro, sto_pro) values(20,"Agua", "Botella de agua natural",25000,40);

insert into  pedido (cod_ped,cod_cli, des_ped, fec_ped, tot_ped) values(1,1, "Pedido de waffles con frutas y café con leche", "2025-03-10", 17000.00);
insert into  pedido (cod_ped,cod_cli, des_ped, fec_ped, tot_ped) values(2,2, "Sándwich BBQ con jugo natural", "2025-03-11", 20000.00);
insert into  pedido (cod_ped,cod_cli, des_ped, fec_ped, tot_ped) values(3,3, "Merengón fruit y té chai", "2025-03-12", 20000.00);
insert into  pedido (cod_ped,cod_cli, des_ped, fec_ped, tot_ped) values(4,4, "Papas criollas y una Coca-Cola", "2025-03-13", 12500.00);

insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(1,1, "2025-03-11", "10:00:00", 1, NULL);  -- Cliente 1 - Uñas en acrílico
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(2,2, "2025-03-12", "14:30:00", 5, NULL); -- Cliente 2 - Keratina
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(3,3, "2025-03-13", "09:00:00", 10, NULL); -- Cliente 3 - Peinado para evento elegante
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(4,4, "2025-03-14", "16:00:00", 14, NULL); -- Cliente 4 - Maquillaje para evento
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(7,1, "2025-03-17", "13:00:00", 7, NULL); -- Cliente 1 - Pedicura con semipermanente
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(8,2, "2025-03-18", "09:30:00", 12, NULL); -- Cliente 2 - Depilación con cera
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(9,3, "2025-03-19", "17:45:00", 15, NULL); -- Cliente 3 - Maquillaje con temática
insert into cita (cod_cita,cod_cli, fec_cita, hor_cita, cod_ser, cod_pro) values(10,4, "2025-03-20", "11:15:00", NULL, 8);  -- Cliente 4 - Pedido de papitas criollas

insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values (1,"Efectivo", 17000.00, "2025-03-10", "10:30:00");
insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values(2,"Tarjeta de crédito", 20000.00, "2025-03-11", "14:45:00");
insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values(3,"Nequi", 20000.00, "2025-03-12", "09:15:00");
insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values(4,"Daviplata", 12500.00, "2025-03-13", "16:10:00");
insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values(5,"Tarjeta débito", 15000.00, "2025-03-15", "15:30:00");
insert into  metodo_de_pago (cod_pag,Met_pag, Mon_pag, Fec_pag, Hor_pag) values(6,"pse", 14000.00, "2025-03-19", "13:55:00");

-- buscar bases de datos existentes 
SHOW DATABASES; 
-- buscar tablas existentes 	
SHOW TABLES;
-- describir la tabla
DESCRIBE tipo_usuario;
-- eliminar base de datos 
drop database monchisMS;
-- eliminar tabla 
drop table ejemplo;
-- altera la tabla del producto 
ALTER TABLE producto ADD fcp_pro DATETIME; ALTER TABLE producto ADD des_pro VARCHAR(250); 
select * from usuario;
select cod_car, nom_car,ape from cargo;
update cargo set nom_car = "ingeniero" where cod_car = 5;
delete from usuario where cod_usu=2;


-- 1. Consultar todos los clientes que vivan en una calle específica
SELECT * FROM cliente
WHERE dir_cli LIKE '%Calle 39d%';

-- 2. Obtener los productos que cuestan más de $10,000
SELECT * FROM producto
WHERE pre_pro > 10000;

-- 3. Buscar servicios que tengan una duración mayor a 1 hora
SELECT * FROM servicio
WHERE dur_ser > '01:00:00';

-- 4. Ver citas agendadas para una fecha específica
SELECT * FROM usuario
WHERE fec_cita = '2025-03-14';

-- 5. Consultar empleados que tengan el cargo de ‘Estilista’
SELECT e.nom_emp, e.ape_emp
FROM empleado e
JOIN tipo_empleado te ON e.car_emp = te.cod_tie
WHERE te.nom_tie = 'Estilista';

-- 6. Buscar clientes que tengan correo electrónico registrado
SELECT * FROM cliente
WHERE cor_cli IS NOT NULL;

-- 7. Buscar usuarios con el rol de “administrador”
SELECT u.nom_usu, u.ape_usu
FROM usuario u
JOIN tipo_usuario tu ON u.tip_usu = tu.cod_tipu
WHERE tu.nom_tipu = 'administrador';

-- 8. Pedidos con valor total mayor o igual a $20,000
SELECT * FROM pedido
WHERE tot_ped >= 20000;

-- 9. Métodos de pago realizados con Nequi
SELECT * FROM metodo_de_pago
WHERE met_pag = 'Nequi';

-- 10. Consultar servicios que incluyen la palabra “maquillaje”
SELECT * FROM servicio
WHERE nom_ser LIKE '%Maquillaje%';

-- Insertar algunos eventos
INSERT INTO calendario (cita, fecha, servicio, color, cod_cli)
VALUES ('Reunión de Proyecto', '2025-11-05 09:00:00', 'Reunión de Planificación', '#FF5733', 1);  -- Cliente con id 1

INSERT INTO calendario (cita, fecha, servicio, color, cod_cli)
VALUES ('Conferencia Anual', '2025-12-01 10:00:00', 'Charla sobre Innovación', '#3399FF', 2);  -- Cliente con id 2
-- Modificar un evento
UPDATE usuario
SET cod_rol = 1 where cod_usu = 1
WHERE cod_agen= 1;
-- Eliminar un evento por ID
DELETE FROM calendario WHERE cod_agen = 1;
-- Eliminar todos los eventos
DELETE FROM calendario;
-- Consultar todos los eventos, incluyendo el nombre del cliente
SELECT cod_agen, cli.cita, cli.fecha, cli.servicio, cli.color, cli.nombre AS cliente
FROM calendario c
JOIN cliente cl ON c.cod_cli = cl.cod_cli;
-- Consultar eventos en un rango de fechas específico
SELECT c.cod_agend, c.cita, c.fecha, c.servicio, c.color, cl.nombre AS cliente
FROM calendario c
JOIN cliente cl ON c.idcliente = cl.cod_cli
WHERE c.fecha >= '2025-11-05 00:00:00' AND c.fecha <= '2025-11-07 23:59:59';

show tables

-- tabla rol
DELIMITER $$ 
CREATE PROCEDURE insertar_rol(IN p_nom_rol VARCHAR(30)) BEGIN 
 INSERT INTO rol(nom_rol) VALUES(p_nom_rol); 
END $$ 
CREATE PROCEDURE consultar_roles() 
BEGIN 
 SELECT * FROM rol; 
END $$ 
CREATE PROCEDURE consultar_rol_por_id(IN p_cod_rol INT) 
BEGIN 
 SELECT * FROM rol WHERE cod_rol = p_cod_rol; 
END $$ 
CREATE PROCEDURE actualizar_rol(IN p_cod_rol INT, IN p_nom_rol VARCHAR(30)) BEGIN
 UPDATE rol SET nom_rol = p_nom_rol WHERE cod_rol = p_cod_rol; END $$ 
CREATE PROCEDURE eliminar_rol(IN p_cod_rol INT) 
BEGIN 
 DELETE FROM rol WHERE cod_rol = p_cod_rol; 
END $$ 
DELIMITER ;

-- tabla estado
DELIMITER $$ 
CREATE PROCEDURE insertar_estado(IN p_nom_est VARCHAR(30), IN p_des_est  VARCHAR(40)) 
BEGIN 
 INSERT INTO estado(nom_est, des_est) VALUES(p_nom_est, p_des_est); END $$ 
CREATE PROCEDURE consultar_estados() 
BEGIN 
 SELECT * FROM estado; 
END $$ 
CREATE PROCEDURE consultar_estado_por_id(IN p_cod_est INT) BEGIN
 SELECT * FROM estado WHERE cod_est = p_cod_est; 
END $$ 
CREATE PROCEDURE actualizar_estado(IN p_cod_est INT, IN p_nom_est VARCHAR(30), IN  p_des_est VARCHAR(40)) 
BEGIN 
 UPDATE estado SET nom_est = p_nom_est, des_est = p_des_est WHERE cod_est =  p_cod_est; 
END $$ 
CREATE PROCEDURE eliminar_estado(IN p_cod_est INT) 
BEGIN 
 DELETE FROM estado WHERE cod_est = p_cod_est; 
END $$ 
DELIMITER ; 

-- tabla usuario
DELIMITER $$ 
CREATE PROCEDURE insertar_usuario( 
 IN p_Nom_usu VARCHAR(30), IN p_con_usu VARCHAR(30), 
 IN p_Ape_usu VARCHAR(30), IN p_Tel_usu CHAR(10), 
 IN p_Cor_usu VARCHAR(150), IN p_Dir_usu VARCHAR(50), 
 IN p_cod_rol INT, IN p_cod_est INT) 
BEGIN
 INSERT INTO usuario(Nom_usu, con_usu, Ape_usu, Tel_usu, Cor_usu, Dir_usu, cod_rol,  cod_est) 
 VALUES(p_Nom_usu, p_con_usu, p_Ape_usu, p_Tel_usu, p_Cor_usu, p_Dir_usu, p_cod_rol,  p_cod_est); 
END $$ 
CREATE PROCEDURE consultar_usuarios() 
BEGIN 
 SELECT * FROM usuario; 
END $$ 
CREATE PROCEDURE consultar_usuario_por_id(IN p_Cod_usu INT) 
BEGIN 
 SELECT * FROM usuario WHERE Cod_usu = p_Cod_usu; 
END $$ 
CREATE PROCEDURE actualizar_usuario( 
 IN p_Cod_usu INT, IN p_Nom_usu VARCHAR(30), IN p_con_usu VARCHAR(30),  IN p_Ape_usu VARCHAR(30), IN p_Tel_usu CHAR(10), 
 IN p_Cor_usu VARCHAR(150), IN p_Dir_usu VARCHAR(50), 
 IN p_cod_rol INT, IN p_cod_est INT) 
BEGIN 
 UPDATE usuario SET Nom_usu = p_Nom_usu, con_usu = p_con_usu, Ape_usu = p_Ape_usu,  Tel_usu = p_Tel_usu, Cor_usu = p_Cor_usu, Dir_usu = p_Dir_usu, 
 cod_rol = p_cod_rol, cod_est = p_cod_est WHERE Cod_usu = p_Cod_usu; END $$
CREATE PROCEDURE eliminar_usuario(IN p_Cod_usu INT) BEGIN 
 DELETE FROM usuario WHERE Cod_usu = p_Cod_usu; END $$ 
DELIMITER ; 

-- tabla servicio
DELIMITER $$ 
CREATE PROCEDURE insertar_servicio( 
 IN p_nom_ser VARCHAR(30), IN p_des_ser TEXT,  IN p_pre_ser DECIMAL(10,2), IN p_dur_ser TIME) BEGIN 
 INSERT INTO servicio(nom_ser, des_ser, pre_ser, dur_ser)  VALUES(p_nom_ser, p_des_ser, p_pre_ser, p_dur_ser); END $$ 
CREATE PROCEDURE consultar_servicios() 
BEGIN 
 SELECT * FROM servicio; 
END $$ 
CREATE PROCEDURE consultar_servicio_por_id(IN p_cod_ser INT) BEGIN 
 SELECT * FROM servicio WHERE cod_ser = p_cod_ser;
END $$ 
CREATE PROCEDURE actualizar_servicio( 
 IN p_cod_ser INT, IN p_nom_ser VARCHAR(30), IN p_des_ser TEXT,  IN p_pre_ser DECIMAL(10,2), IN p_dur_ser TIME) 
BEGIN 
 UPDATE servicio SET nom_ser = p_nom_ser, des_ser = p_des_ser,  pre_ser = p_pre_ser, dur_ser = p_dur_ser WHERE cod_ser = p_cod_ser; END $$ 
CREATE PROCEDURE eliminar_servicio(IN p_cod_ser INT) BEGIN 
 DELETE FROM servicio WHERE cod_ser = p_cod_ser; END $$ 
DELIMITER ; 

-- tabla producto
DELIMITER $$ 
CREATE PROCEDURE insertar_producto( 
 IN p_nom_pro VARCHAR(30), 
 IN p_des_pro TEXT,
 IN p_pre_pro DECIMAL(10,2), 
 IN p_sto_pro CHAR(3) 
) 
BEGIN 
 INSERT INTO producto(nom_pro, des_pro, pre_pro, sto_pro)  VALUES(p_nom_pro, p_des_pro, p_pre_pro, p_sto_pro); END $$ 
CREATE PROCEDURE consultar_productos() 
BEGIN 
 SELECT * FROM producto; 
END $$ 
CREATE PROCEDURE consultar_producto_por_id(IN p_cod_pro INT) BEGIN 
 SELECT * FROM producto WHERE cod_pro = p_cod_pro; END $$ 
CREATE PROCEDURE actualizar_producto( 
 IN p_cod_pro INT, 
 IN p_nom_pro VARCHAR(30), 
 IN p_des_pro TEXT, 
 IN p_pre_pro DECIMAL(10,2), 
 IN p_sto_pro CHAR(3) 
) 
BEGIN
 UPDATE producto 
 SET nom_pro = p_nom_pro, 
 des_pro = p_des_pro, 
 pre_pro = p_pre_pro, 
 sto_pro = p_sto_pro 
 WHERE cod_pro = p_cod_pro; 
END $$ 
CREATE PROCEDURE eliminar_producto(IN p_cod_pro INT) BEGIN 
 DELETE FROM producto WHERE cod_pro = p_cod_pro; END $$ 
DELIMITER ;
 
-- tabla pedido

DELIMITER $$ 
CREATE PROCEDURE insertar_pedido( 
 IN p_cod_cli INT, 
 IN p_des_ped TEXT, 
 IN p_fec_ped DATE, 
 IN p_tot_ped DECIMAL(10,2) 
) 
BEGIN 
 INSERT INTO pedido(cod_cli, des_ped, fec_ped, tot_ped)  VALUES(p_cod_cli, p_des_ped, p_fec_ped, p_tot_ped); END $$
CREATE PROCEDURE consultar_pedidos() 
BEGIN 
 SELECT * FROM pedido; 
END $$ 
CREATE PROCEDURE consultar_pedido_por_id(IN p_cod_ped INT) BEGIN 
 SELECT * FROM pedido WHERE cod_ped = p_cod_ped; END $$ 
CREATE PROCEDURE actualizar_pedido( 
 IN p_cod_ped INT, 
 IN p_cod_cli INT, 
 IN p_des_ped TEXT, 
 IN p_fec_ped DATE, 
 IN p_tot_ped DECIMAL(10,2) 
) 
BEGIN 
 UPDATE pedido 
 SET cod_cli = p_cod_cli, 
 des_ped = p_des_ped, 
 fec_ped = p_fec_ped, 
 tot_ped = p_tot_ped 
 WHERE cod_ped = p_cod_ped; 
END $$
CREATE PROCEDURE eliminar_pedido(IN p_cod_ped INT) BEGIN 
 DELETE FROM pedido WHERE cod_ped = p_cod_ped; 
END $$ 
DELIMITER ; 

-- tabla cita
DELIMITER $$ 
CREATE PROCEDURE insertar_cita( 
 IN p_cod_cli INT, 
 IN p_fec_cita DATE, 
 IN p_hor_cita TIME, 
 IN p_cod_ser INT, 
 IN p_cod_pro INT, 
 IN p_cod_usu INT 
) 
BEGIN 
 INSERT INTO cita(cod_cli, fec_cita, hor_cita, cod_ser, cod_pro, Cod_usu)  VALUES(p_cod_cli, p_fec_cita, p_hor_cita, p_cod_ser, p_cod_pro, p_cod_usu); END $$ 
CREATE PROCEDURE consultar_citas() 
BEGIN 
 SELECT * FROM cita; 
END $$
CREATE PROCEDURE consultar_cita_por_id(IN p_cod_cita INT) BEGIN 
 SELECT * FROM cita WHERE cod_cita = p_cod_cita; END $$ 
CREATE PROCEDURE actualizar_cita( 
 IN p_cod_cita INT, 
 IN p_cod_cli INT, 
 IN p_fec_cita DATE, 
 IN p_hor_cita TIME, 
 IN p_cod_ser INT, 
 IN p_cod_pro INT, 
 IN p_cod_usu INT 
) 
BEGIN 
 UPDATE cita 
 SET cod_cli = p_cod_cli, 
 fec_cita = p_fec_cita, 
 hor_cita = p_hor_cita, 
 cod_ser = p_cod_ser, 
 cod_pro = p_cod_pro, 
 Cod_usu = p_cod_usu 
 WHERE cod_cita = p_cod_cita; 
END $$
CREATE PROCEDURE eliminar_cita(IN p_cod_cita INT) BEGIN 
 DELETE FROM cita WHERE cod_cita = p_cod_cita; 
END $$ 
DELIMITER ; 

-- tabla metodo de pago 
DELIMITER $$ 
CREATE PROCEDURE insertar_metodo_pago( 
 IN p_met_pag VARCHAR(50), 
 IN p_mon_pag DECIMAL(10,2), 
 IN p_fec_pag DATE, 
 IN p_hor_pag TIME 
) 
BEGIN 
 INSERT INTO metodo_de_pago(met_pag, mon_pag, fec_pag, hor_pag)  VALUES(p_met_pag, p_mon_pag, p_fec_pag, p_hor_pag); END $$ 
CREATE PROCEDURE consultar_metodos_pago() 
BEGIN 
 SELECT * FROM metodo_de_pago; 
END $$ 
CREATE PROCEDURE consultar_metodo_pago_por_id(IN p_cod_pag INT) BEGIN
 SELECT * FROM metodo_de_pago WHERE cod_pag = p_cod_pag; END $$ 
CREATE PROCEDURE actualizar_metodo_pago( 
 IN p_cod_pag INT, 
 IN p_met_pag VARCHAR(50), 
 IN p_mon_pag DECIMAL(10,2), 
 IN p_fec_pag DATE, 
 IN p_hor_pag TIME 
) 
BEGIN 
 UPDATE metodo_de_pago 
 SET met_pag = p_met_pag, 
 mon_pag = p_mon_pag, 
 fec_pag = p_fec_pag, 
 hor_pag = p_hor_pag 
 WHERE cod_pag = p_cod_pag; 
END $$ 
CREATE PROCEDURE eliminar_metodo_pago(IN p_cod_pag INT) BEGIN 
 DELETE FROM metodo_de_pago WHERE cod_pag = p_cod_pag; END $$ 
DELIMITER ;

