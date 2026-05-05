-- CPSC 332-06 Project Part B - Clutch & Drive Company Used Car Management System


DROP DATABASE IF EXISTS CarBusiness;
CREATE DATABASE CarBusiness;


USE CarBusiness;


-- USER table (parent for admin, seller, buyer logins)
DROP TABLE IF EXISTS USER;
CREATE TABLE USER (
    user_id        int          not null,
    email          varchar(100) not null,
    password_hash  varchar(255) not null,
    first_name     varchar(50)  not null,
    last_name      varchar(50)  not null,
    phone_number   varchar(15)  not null,
    street_number  varchar(10)  not null,
    street_name    varchar(100) not null,
    apt_number     varchar(10),
    city           varchar(50)  not null,
    state          char(2)      not null,
    zip_code       char(5)      not null,
    created_at     timestamp default current_timestamp,
    CONSTRAINT pk_user       primary key (user_id),
    CONSTRAINT uk_user_email UNIQUE (email)
);

-- ADMIN subclass of USER
DROP TABLE IF EXISTS ADMIN;
CREATE TABLE ADMIN (
    user_id     int       not null,
    created_at  timestamp default current_timestamp,
    CONSTRAINT pk_admin      primary key (user_id),
    CONSTRAINT fk_admin_user foreign key (user_id) references USER(user_id)
);

-- STORE table (manager_id FK added at end of script)
DROP TABLE IF EXISTS STORE;
CREATE TABLE STORE (
    store_id       int          not null,
    store_name     varchar(100) not null,
    street_number  varchar(10)  not null,
    street_name    varchar(100) not null,
    city           varchar(50)  not null,
    state          char(2)      not null,
    zip_code       char(5)      not null,
    manager_id     int,
    created_at     timestamp default current_timestamp,
    CONSTRAINT pk_store primary key (store_id)
);

-- STAFF table
DROP TABLE IF EXISTS STAFF;
CREATE TABLE STAFF (
    staff_id      int          not null,
    first_name    varchar(50)  not null,
    last_name     varchar(50)  not null,
    email         varchar(100) not null,
    phone_number  varchar(15)  not null,
    store_id      int          not null,
    created_at    timestamp default current_timestamp,
    CONSTRAINT pk_staff       primary key (staff_id),
    CONSTRAINT fk_staff_store foreign key (store_id) references STORE(store_id)
);

-- MANAGER subclass of STAFF
DROP TABLE IF EXISTS MANAGER;
CREATE TABLE MANAGER (
    staff_id    int       not null,
    created_at  timestamp default current_timestamp,
    CONSTRAINT pk_manager       primary key (staff_id),
    CONSTRAINT fk_manager_staff foreign key (staff_id) references STAFF(staff_id)
);

-- VEHICLE table (cars in inventory)
DROP TABLE IF EXISTS VEHICLE;
CREATE TABLE VEHICLE (
    vehicle_id        int            not null,
    brand             varchar(50)    not null,
    model             varchar(50)    not null,
    vehicle_year      int            not null,
    mileage           int            not null,
    exterior_color    varchar(30)    not null,
    interior_color    varchar(30)    not null,
    seating_capacity  int            not null,
    price             decimal(10,2)  not null,
    body_style        enum('sedan','SUV','truck','van','coupe','hatchback') not null,
    fuel_type         enum('EV','PHEV','hybrid','gas','diesel','hydrogen') not null,
    drivetrain        enum('4WD','AWD','FWD','RWD') not null,
    transmission      enum('automatic','CVT','manual') not null,
    is_available      boolean default true,
    store_id          int            not null,
    created_at        timestamp default current_timestamp,
    CONSTRAINT pk_vehicle       primary key (vehicle_id),
    CONSTRAINT fk_vehicle_store foreign key (store_id) references STORE(store_id)
);

-- ELECTRIC_VEHICLE subclass (range in miles for EVs)
DROP TABLE IF EXISTS ELECTRIC_VEHICLE;
CREATE TABLE ELECTRIC_VEHICLE (
    vehicle_id    int not null,
    vehicle_range int not null,
    created_at    timestamp default current_timestamp,
    CONSTRAINT pk_electric_vehicle      primary key (vehicle_id),
    CONSTRAINT fk_electric_vehicle_veh  foreign key (vehicle_id) references VEHICLE(vehicle_id)
);

-- FUEL_VEHICLE subclass (mpg for gas/hybrid/diesel)
DROP TABLE IF EXISTS FUEL_VEHICLE;
CREATE TABLE FUEL_VEHICLE (
    vehicle_id  int not null,
    mpg         int not null,
    created_at  timestamp default current_timestamp,
    CONSTRAINT pk_fuel_vehicle      primary key (vehicle_id),
    CONSTRAINT fk_fuel_vehicle_veh  foreign key (vehicle_id) references VEHICLE(vehicle_id)
);

-- VEHICLE_CONDITION
DROP TABLE IF EXISTS VEHICLE_CONDITION;
CREATE TABLE VEHICLE_CONDITION (
    vehicle_id      int not null,
    condition_type  enum('certified pre-owned','no accidents','clean title','one owner') not null,
    created_at      timestamp default current_timestamp,
    CONSTRAINT pk_vehicle_condition      primary key (vehicle_id, condition_type),
    CONSTRAINT fk_vehicle_condition_veh  foreign key (vehicle_id) references VEHICLE(vehicle_id)
);

-- VEHICLE_FEATURE
DROP TABLE IF EXISTS VEHICLE_FEATURE;
CREATE TABLE VEHICLE_FEATURE (
    vehicle_id    int not null,
    feature_name  enum('backup camera','navigation','moonroof','parking sensors','third row seating','tow hitch') not null,
    created_at    timestamp default current_timestamp,
    CONSTRAINT pk_vehicle_feature      primary key (vehicle_id, feature_name),
    CONSTRAINT fk_vehicle_feature_veh  foreign key (vehicle_id) references VEHICLE(vehicle_id)
);

-- SALE_TRANSACTION
DROP TABLE IF EXISTS SALE_TRANSACTION;
CREATE TABLE SALE_TRANSACTION (
    transaction_id  int           not null,
    vehicle_id      int           not null,
    buyer_id        int           not null,
    seller_id       int           not null,
    store_id        int           not null,
    sale_price      decimal(10,2) not null,
    purchase_date   date          not null,
    created_at      timestamp default current_timestamp,
    CONSTRAINT pk_sale_transaction primary key (transaction_id),
    CONSTRAINT fk_trans_vehicle    foreign key (vehicle_id) references VEHICLE(vehicle_id),
    CONSTRAINT fk_trans_buyer      foreign key (buyer_id)   references USER(user_id),
    CONSTRAINT fk_trans_seller     foreign key (seller_id)  references USER(user_id),
    CONSTRAINT fk_trans_store      foreign key (store_id)   references STORE(store_id)
);

-- REVIEW table
DROP TABLE IF EXISTS REVIEW;
CREATE TABLE REVIEW (
    review_id    int          not null,
    vehicle_id   int          not null,
    user_id      int          not null,
    rating       int          not null,
    review_text  varchar(500),
    created_at   timestamp default current_timestamp,
    CONSTRAINT pk_review         primary key (review_id),
    CONSTRAINT fk_review_vehicle foreign key (vehicle_id) references VEHICLE(vehicle_id),
    CONSTRAINT fk_review_user    foreign key (user_id)    references USER(user_id),
    CONSTRAINT chk_rating        CHECK (rating BETWEEN 1 AND 5)
);


-- Insert all records
INSERT INTO USER VALUES (1,  'admin1@clutchanddrive.com',  '$2y$10$sU0MFPf8LUUB0Uh38yUATusBPksAhaPKzRbapMjTC7Ut.05aaL5Gm', 'Twilight',   'Sparkle',   '7145551001', '100', 'Main St',     NULL, 'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (2,  'admin2@clutchanddrive.com',  '$2y$10$wmVelN7KxUw3/WACagIj2uFMqBcurjqeqh/XEFMXxus7v5iYZT80S', 'Jamie',  'Lee-Curtis',     '7145551002', '200', 'Oak Ave',     NULL, 'Los Angeles', 'CA', '90001', DEFAULT);
INSERT INTO USER VALUES (3,  'pgriffin@gmail.com', '$2y$10$RFzB4pEaLeEeXBSOG3FM7eYYkkZE.U1U2LfUydXFroiXZooCU1oCq',  'Peter',   'Thiel',   '7145552001', '301', 'Pine Rd',     '4B', 'Anaheim',     'CA', '92802', DEFAULT);
INSERT INTO USER VALUES (4,  'chuu@gmail.com', '$2y$10$1/F7DVgGQNIH/KYCAKZ4VesAQh2IintCLhjSWRLvLM21/7jVKwB4O',  'Chuu',   'Loona',    '7145552002', '305', 'Pine Rd',     NULL, 'Anaheim',     'CA', '92802', DEFAULT);
INSERT INTO USER VALUES (5,  'msherm@gmail.com', '$2y$10$HX737.dyY2jpRy4corm58.XlMdTs6Dgpp04wWVxRYUjtiggCsyJTW',  'Mike', 'Sherm',  '7145552003', '410', 'Cedar Ln',    NULL, 'Los Angeles', 'CA', '90002', DEFAULT);
INSERT INTO USER VALUES (6,  'hkitty@gmail.com',    '$2y$10$lhhf7lRdazIGQPaxeMFsdu62LLJw5D0FJvQ60/KTEzxsr4rp.00se',   'Hello',   'Kitty',  '7145553001', '500', 'Maple St',    '12', 'Fullerton',   'CA', '92831', DEFAULT);
INSERT INTO USER VALUES (7,  'ckeef@gmail.com',    '$2y$10$Mz15vRYxfCoFmzZfA5i.9ujw2ewoY6jqYwuoQWU7r2lpwQyYZneCK',   'Chief',   'Keef',  '7145553002', '510', 'Maple St',    NULL, 'Fullerton',   'CA', '92831', DEFAULT);
INSERT INTO USER VALUES (8,  'mlee@gmail.com',    '$2y$10$7vnjCUszOtXReHbMSN4I1u2uskIvABS3lNp9IAvxVBmbsQNgdQObu',   'Mark',   'Lee',  '7145553003', '620', 'Birch Dr',    NULL, 'Long Beach',  'CA', '90802', DEFAULT);
INSERT INTO USER VALUES (9,  'gsatoru@gmail.com',    '$2y$10$APCTdS4oERvrOUPaiOcXFO.b/8ZyGWxKrxGwqb9UXWtn0/22Js0qm',    'Gojo',    'Satoru',   '7145553004', '700', 'Spruce Ave',  '7',  'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (10, 'sishihara@gmail.com',    '$2y$10$e7agy42PYuRZRNcsCj1sUexyk3OgtWJQijB6t/5sZZqJWCWPxax5i',   'Satomi',   'Ishihara',     '7145553005', '810', 'Walnut St',   NULL, 'Irvine',      'CA', '92602', DEFAULT);
INSERT INTO USER VALUES (11, 'bduncan@gmail.com',    '$2y$10$Rolf3R.v6SqYYYBCd/v4PuXNh0KfoGScBmx6wgKmqWCXBThdd7jE.',    'Bob',    'Duncan',   '7145553006', '11',  'Elm St',      NULL, 'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (12, 'suchiha@gmail.com',    '$2y$10$stUpYrO74YKZqCfeqSP0SO9b7PfafSggkjrBO.VAoRSipK5Z/GqY6',    'Sasuke',    'Uchiha',  '7145553007', '22',  'Elm St',      NULL, 'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (13, 'jmama@gmail.com',    '$2y$10$YvoUBycQDzxnGW1wlP38ZugsM1oKJO7gjhlGv6zxpDQM6sp1ejDSe',    'Joe',    'Mama',  '7145553008', '33',  'Elm St',      NULL, 'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (14, 'mhawk@gmail.com',    '$2y$10$LmAYxyagOtsmEhc/I5J3quu0CO9fuxiGCA23Os4PstlJC.yuVYFi6',    'Mike',    'Hawk',   '7145553009', '44',  'Elm St',      NULL, 'Anaheim',     'CA', '92801', DEFAULT);
INSERT INTO USER VALUES (15, 'cmastree0@gmail.com',   '$2y$10$OMYhal0ACJi4HEoflEuyFeQq/HKdslJxNlkEEU6Yhrp2xT1d.4Pn6',    'Chris',    'Mastree',    '7145553010', '55',  'Elm St',      NULL, 'Anaheim',     'CA', '92801', DEFAULT);

INSERT INTO ADMIN  VALUES (1, DEFAULT);
INSERT INTO ADMIN  VALUES (2, DEFAULT);

INSERT INTO STORE VALUES (1, 'Clutch & Drive Anaheim',     '1500', 'Auto Plaza Dr', 'Anaheim',     'CA', '92801', NULL, DEFAULT);
INSERT INTO STORE VALUES (2, 'Clutch & Drive Anaheim Los Angeles', '4200', 'Sunset Blvd',   'Los Angeles', 'CA', '90028', NULL, DEFAULT);
INSERT INTO STORE VALUES (3, 'Clutch & Drive Anaheim Long Beach',  '900',  'Pine Ave',      'Long Beach',  'CA', '90802', NULL, DEFAULT);

INSERT INTO STAFF VALUES (101, 'Izuku',   'Midoriya',   'izuku.midoriya@clutchanddrive.com',   '7145554001', 1, DEFAULT);
INSERT INTO STAFF VALUES (102, 'Bakugou',    'Katsuki',  'bakugou.katsuki@clutchanddrive.com',   '7145554002', 1, DEFAULT);
INSERT INTO STAFF VALUES (103, 'Illya', 'Rosanov',     'illya.rosanov@clutchanddrive.com',   '7145554003', 2, DEFAULT);
INSERT INTO STAFF VALUES (104, 'Shane',    'Hollander',  'shane.hollander@clutchanddrive.com',   '7145554004', 2, DEFAULT);
INSERT INTO STAFF VALUES (105, 'James',  'Charles',     'james.charles@clutchanddrive.com',    '7145554005', 3, DEFAULT);
INSERT INTO STAFF VALUES (106, 'Dax',     'Joker',   'dax.joker@clutchanddrive.com',     '7145554006', 3, DEFAULT);

INSERT INTO MANAGER VALUES (101, DEFAULT);
INSERT INTO MANAGER VALUES (103, DEFAULT);
INSERT INTO MANAGER VALUES (105, DEFAULT);

UPDATE STORE SET manager_id = 101 WHERE store_id = 1;
UPDATE STORE SET manager_id = 103 WHERE store_id = 2;
UPDATE STORE SET manager_id = 105 WHERE store_id = 3;

-- Vehicles for Store 1 (32 will be sold this month, 4 stay available)
INSERT INTO VEHICLE VALUES (1001, 'Toyota',     'Camry',      2021, 28000, 'White',  'Black', 5, 21500.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1002, 'Honda',      'Accord',     2020, 35000, 'Black',  'Beige', 5, 19800.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1003, 'Nissan',     'Altima',     2022, 19000, 'Silver', 'Black', 5, 22300.00, 'sedan',     'gas',    'FWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1004, 'Hyundai',    'Sonata',     2021, 24000, 'Blue',   'Gray',  5, 20100.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1005, 'Kia',        'K5',         2022, 17000, 'Red',    'Black', 5, 21900.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1006, 'Mazda',      'Mazda3',     2021, 26000, 'White',  'Black', 5, 19500.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1007, 'Subaru',     'Legacy',     2020, 38000, 'Gray',   'Black', 5, 18900.00, 'sedan',     'gas',    'AWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1008, 'Volkswagen', 'Jetta',      2022, 15000, 'Black',  'Black', 5, 20800.00, 'sedan',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1009, 'Toyota',     'RAV4',       2021, 31000, 'White',  'Black', 5, 27500.00, 'SUV',       'hybrid', 'AWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1010, 'Honda',      'CR-V',       2020, 41000, 'Silver', 'Beige', 5, 24800.00, 'SUV',       'gas',    'AWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1011, 'Nissan',     'Rogue',      2022, 18000, 'Blue',   'Black', 5, 26900.00, 'SUV',       'gas',    'AWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1012, 'Mazda',      'CX-5',       2021, 27000, 'Red',    'Black', 5, 25800.00, 'SUV',       'gas',    'AWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1013, 'Subaru',     'Forester',   2020, 36000, 'Green',  'Gray',  5, 23900.00, 'SUV',       'gas',    'AWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1014, 'Ford',       'Escape',     2021, 29000, 'White',  'Black', 5, 24500.00, 'SUV',       'hybrid', 'AWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1015, 'Chevrolet',  'Equinox',    2022, 16000, 'Black',  'Black', 5, 26700.00, 'SUV',       'gas',    'AWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1016, 'Hyundai',    'Tucson',     2021, 25000, 'Silver', 'Beige', 5, 25400.00, 'SUV',       'gas',    'AWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1017, 'Ford',       'F-150',      2020, 45000, 'Black',  'Black', 5, 32500.00, 'truck',     'gas',    '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1018, 'Chevrolet',  'Silverado',  2021, 33000, 'White',  'Gray',  5, 34800.00, 'truck',     'gas',    '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1019, 'Toyota',     'Tacoma',     2020, 42000, 'Gray',   'Black', 5, 29900.00, 'truck',     'gas',    '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1020, 'Ram',        '1500',       2022, 21000, 'Red',    'Black', 5, 36500.00, 'truck',     'gas',    '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1021, 'GMC',        'Sierra',     2021, 28000, 'Blue',   'Black', 5, 35200.00, 'truck',     'diesel', '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1022, 'Nissan',     'Frontier',   2020, 39000, 'Silver', 'Gray',  5, 27800.00, 'truck',     'gas',    '4WD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1023, 'Honda',      'Civic',      2022, 14000, 'White',  'Black', 4, 23500.00, 'coupe',     'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1024, 'Toyota',     'GR86',       2021, 22000, 'Red',    'Black', 4, 28900.00, 'coupe',     'gas',    'RWD', 'manual',    false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1025, 'BMW',        '230i',       2020, 31000, 'Black',  'Black', 4, 32500.00, 'coupe',     'gas',    'RWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1026, 'Ford',       'Mustang',    2022, 18000, 'Blue',   'Black', 4, 33900.00, 'coupe',     'gas',    'RWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1027, 'Volkswagen', 'Golf',       2021, 24000, 'Gray',   'Black', 5, 21800.00, 'hatchback', 'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1028, 'Toyota',     'Corolla HB', 2020, 33000, 'White',  'Black', 5, 19500.00, 'hatchback', 'gas',    'FWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1029, 'Mazda',      'Mazda3 HB',  2022, 17000, 'Red',    'Black', 5, 22900.00, 'hatchback', 'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1030, 'Hyundai',    'Elantra GT', 2021, 26000, 'Silver', 'Gray',  5, 20200.00, 'hatchback', 'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1031, 'Honda',      'Odyssey',    2020, 44000, 'White',  'Beige', 7, 28500.00, 'van',       'gas',    'FWD', 'automatic', false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1032, 'Toyota',     'Sienna',     2021, 32000, 'Silver', 'Black', 8, 31800.00, 'van',       'hybrid', 'FWD', 'CVT',       false, 1, DEFAULT);
INSERT INTO VEHICLE VALUES (1033, 'Tesla',      'Model 3',    2022, 12000, 'White',  'Black', 5, 38500.00, 'sedan',     'EV',     'RWD', 'automatic', true,  1, DEFAULT);
INSERT INTO VEHICLE VALUES (1034, 'Toyota',     'Highlander', 2021, 23000, 'Black',  'Beige', 7, 33900.00, 'SUV',       'hybrid', 'AWD', 'CVT',       true,  1, DEFAULT);
INSERT INTO VEHICLE VALUES (1035, 'Ford',       'Ranger',     2022, 15000, 'Blue',   'Black', 5, 28500.00, 'truck',     'gas',    '4WD', 'automatic', true,  1, DEFAULT);
INSERT INTO VEHICLE VALUES (1036, 'Honda',      'Fit',        2020, 37000, 'Yellow', 'Black', 5, 16800.00, 'hatchback', 'gas',    'FWD', 'CVT',       true,  1, DEFAULT);

-- Vehicles for Store 2
INSERT INTO VEHICLE VALUES (2001, 'Toyota',  'Camry',   2021, 29000, 'Silver', 'Black', 5, 21800.00, 'sedan', 'gas', 'FWD', 'automatic', false, 2, DEFAULT);
INSERT INTO VEHICLE VALUES (2002, 'Honda',   'CR-V',    2022, 16000, 'White',  'Black', 5, 27500.00, 'SUV',   'gas', 'AWD', 'CVT',       false, 2, DEFAULT);
INSERT INTO VEHICLE VALUES (2003, 'Tesla',   'Model Y', 2022, 11000, 'Black',  'Black', 5, 45900.00, 'SUV',   'EV',  'AWD', 'automatic', true,  2, DEFAULT);
INSERT INTO VEHICLE VALUES (2004, 'Hyundai', 'Elantra', 2021, 25000, 'Blue',   'Gray',  5, 19800.00, 'sedan', 'gas', 'FWD', 'automatic', true,  2, DEFAULT);
INSERT INTO VEHICLE VALUES (2005, 'Mazda',   'MX-5',    2020, 28000, 'Red',    'Black', 2, 26900.00, 'coupe', 'gas', 'RWD', 'manual',    true,  2, DEFAULT);

-- Vehicles for Store 3
INSERT INTO VEHICLE VALUES (3001, 'Nissan', 'Sentra',  2020, 36000, 'White',  'Black', 5, 17500.00, 'sedan', 'gas', 'FWD', 'CVT',       false, 3, DEFAULT);
INSERT INTO VEHICLE VALUES (3002, 'Subaru', 'Outback', 2022, 14000, 'Green',  'Beige', 5, 28900.00, 'SUV',   'gas', 'AWD', 'CVT',       true,  3, DEFAULT);
INSERT INTO VEHICLE VALUES (3003, 'Toyota', 'Tundra',  2021, 22000, 'Black',  'Black', 5, 38500.00, 'truck', 'gas', '4WD', 'automatic', true,  3, DEFAULT);
INSERT INTO VEHICLE VALUES (3004, 'Honda',  'Pilot',   2020, 41000, 'Silver', 'Beige', 8, 29800.00, 'SUV',   'gas', 'AWD', 'automatic', true,  3, DEFAULT);

-- Electric vehicles get a range value
INSERT INTO ELECTRIC_VEHICLE VALUES (1033, 272, DEFAULT);
INSERT INTO ELECTRIC_VEHICLE VALUES (2003, 330, DEFAULT);

-- Fuel vehicles (gas/hybrid/diesel) get an mpg value
INSERT INTO FUEL_VEHICLE VALUES (1001, 32, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1002, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1003, 31, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1004, 32, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1005, 30, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1006, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1007, 29, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1008, 34, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1009, 40, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1010, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1011, 30, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1012, 26, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1013, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1014, 41, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1015, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1016, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1017, 20, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1018, 19, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1019, 21, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1020, 19, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1021, 24, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1022, 22, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1023, 32, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1024, 24, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1025, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1026, 22, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1027, 31, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1028, 32, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1029, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1030, 31, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1031, 22, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1032, 36, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1034, 36, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1035, 22, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (1036, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (2001, 32, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (2002, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (2004, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (2005, 26, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (3001, 33, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (3002, 28, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (3003, 18, DEFAULT);
INSERT INTO FUEL_VEHICLE VALUES (3004, 22, DEFAULT);

-- Vehicle conditions
INSERT INTO VEHICLE_CONDITION VALUES (1001, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1001, 'clean title',          DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1002, 'one owner',            DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1002, 'clean title',          DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1009, 'certified pre-owned',  DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1009, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1009, 'clean title',          DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1017, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1017, 'one owner',            DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1023, 'certified pre-owned',  DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1033, 'certified pre-owned',  DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1033, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1033, 'clean title',          DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1034, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (1034, 'clean title',          DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (2003, 'certified pre-owned',  DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (2003, 'one owner',            DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (3002, 'no accidents',         DEFAULT);
INSERT INTO VEHICLE_CONDITION VALUES (3002, 'clean title',          DEFAULT);

-- Vehicle features
INSERT INTO VEHICLE_FEATURE VALUES (1001, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1001, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1009, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1009, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1009, 'moonroof',           DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1017, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1017, 'tow hitch',          DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1017, 'parking sensors',    DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1031, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1031, 'third row seating',  DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1031, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1033, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1033, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1033, 'parking sensors',    DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1034, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1034, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1034, 'moonroof',           DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (1034, 'third row seating',  DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (2003, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (2003, 'navigation',         DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (2003, 'parking sensors',    DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (3002, 'backup camera',      DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (3002, 'moonroof',           DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (3003, 'tow hitch',          DEFAULT);
INSERT INTO VEHICLE_FEATURE VALUES (3003, 'backup camera',      DEFAULT);

-- Sale transactions (store 1 with 32 sales)
INSERT INTO SALE_TRANSACTION VALUES (5001, 1001,  6, 3, 1, 21000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5002, 1002,  7, 3, 1, 19500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5003, 1003,  8, 4, 1, 22000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5004, 1004,  9, 4, 1, 19800.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5005, 1005, 10, 3, 1, 21500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5006, 1006, 11, 4, 1, 19200.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5007, 1007, 12, 3, 1, 18500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5008, 1008, 13, 4, 1, 20500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5009, 1009, 14, 3, 1, 27000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5010, 1010, 15, 4, 1, 24500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5011, 1011,  6, 3, 1, 26500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5012, 1012,  7, 4, 1, 25500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5013, 1013,  8, 3, 1, 23500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5014, 1014,  9, 4, 1, 24200.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5015, 1015, 10, 3, 1, 26500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5016, 1016, 11, 4, 1, 25000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5017, 1017, 12, 3, 1, 32000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5018, 1018, 13, 4, 1, 34500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5019, 1019, 14, 3, 1, 29500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5020, 1020, 15, 4, 1, 36000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5021, 1021,  6, 3, 1, 35000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5022, 1022,  7, 4, 1, 27500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5023, 1023,  8, 3, 1, 23200.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5024, 1024,  9, 4, 1, 28500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5025, 1025, 10, 3, 1, 32000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5026, 1026, 11, 4, 1, 33500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5027, 1027, 12, 3, 1, 21500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5028, 1028, 13, 4, 1, 19200.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5029, 1029, 14, 3, 1, 22500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5030, 1030, 15, 4, 1, 19900.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5031, 1031,  6, 3, 1, 28000.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5032, 1032,  7, 4, 1, 31500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5033, 2001,  8, 5, 2, 21500.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5034, 2002,  9, 5, 2, 27200.00, CURDATE(), DEFAULT);
INSERT INTO SALE_TRANSACTION VALUES (5035, 3001, 10, 5, 3, 17200.00, DATE_SUB(CURDATE(), INTERVAL 35 DAY), DEFAULT);

-- Reviews
INSERT INTO REVIEW VALUES (9001, 1001,  6, 5, 'My car runs so smooth, I absolutely love it. Truly the best.',           DEFAULT);
INSERT INTO REVIEW VALUES (9002, 1009,  9, 4, 'Great hybrid SUV, gas mileage as advertised. No complaints. I am ecstatic',  DEFAULT);
INSERT INTO REVIEW VALUES (9003, 1017, 12, 5, 'Tow hitch came quite in handy, 5 stars.',       DEFAULT);
INSERT INTO REVIEW VALUES (9004, 1033,  8, 5, 'Verily, I embarked upon a noble quest to Clutch & Drive of Anaheim, and there did I find my trusty steed: a Tesla Model 3,
white as the snows of the northern realm. This electric stallion required only the lightning-stones
of the charging port to gallop two hundred and seventy and two miles. I shall recommend this fine 
establishment unto all the lords and ladies of my acquaintance.', DEFAULT);
INSERT INTO REVIEW VALUES (9005, 2003,  9, 4, 'Great place to go to buy or sell yer cars, hefty establishment they have!',         DEFAULT);



-- View 1: store name, address, manager, number of cars sold in the current month
CREATE VIEW Cars_Sold_Current_Month
AS SELECT s.store_name,
          CONCAT(s.street_number, ' ', s.street_name, ', ', s.city, ', ', s.state, ' ', s.zip_code) AS store_address,
          CONCAT(m.first_name, ' ', m.last_name) AS manager_name,
          v.body_style,
          COUNT(t.transaction_id) AS cars_sold
FROM STORE s
JOIN STAFF m            ON s.manager_id = m.staff_id
JOIN SALE_TRANSACTION t ON s.store_id   = t.store_id
JOIN VEHICLE v          ON t.vehicle_id = v.vehicle_id
WHERE MONTH(t.purchase_date) = MONTH(CURRENT_DATE())
  AND YEAR(t.purchase_date)  = YEAR(CURRENT_DATE())
GROUP BY s.store_id, s.store_name, store_address, manager_name, v.body_style;

-- View 2: store name, address, manager, number of vehicles currently available
CREATE VIEW Cars_Available_By_Body_Style
AS SELECT s.store_name,
          CONCAT(s.street_number, ' ', s.street_name, ', ', s.city, ', ', s.state, ' ', s.zip_code) AS store_address,
          CONCAT(m.first_name, ' ', m.last_name) AS manager_name,
          v.body_style,
          COUNT(v.vehicle_id) AS available_count
FROM STORE s
JOIN STAFF m   ON s.manager_id = m.staff_id
JOIN VEHICLE v ON s.store_id   = v.store_id
WHERE v.is_available = true
GROUP BY s.store_id, s.store_name, store_address, manager_name, v.body_style;

-- View 3: stores (name, address, manager) that sold more than 30 cars in a single month
CREATE VIEW Top_Selling_Stores
AS SELECT s.store_name,
          CONCAT(s.street_number, ' ', s.street_name, ', ', s.city, ', ', s.state, ' ', s.zip_code) AS store_address,
          CONCAT(m.first_name, ' ', m.last_name) AS manager_name,
          YEAR(t.purchase_date)  AS sale_year,
          MONTH(t.purchase_date) AS sale_month,
          COUNT(t.transaction_id) AS cars_sold
FROM STORE s
JOIN STAFF m            ON s.manager_id = m.staff_id
JOIN SALE_TRANSACTION t ON s.store_id   = t.store_id
GROUP BY s.store_id, s.store_name, store_address, manager_name, sale_year, sale_month
HAVING COUNT(t.transaction_id) > 30;


-- Add the manager_id foreign key after all data has been loaded in
ALTER TABLE STORE
ADD CONSTRAINT fk_store_manager foreign key (manager_id) references STAFF(staff_id);