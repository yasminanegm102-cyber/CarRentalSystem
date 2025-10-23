CREATE SCHEMA car_rental_system;
CREATE TABLE Car (plate_id VARCHAR(255) not null,
                  model VARCHAR(255) not null,
                  year INT not null,
                  car_status ENUM('active','out of service','rented') DEFAULT 'active',
                  color ENUM('black','white','grey','silver','red','blue','gold') not null,
                 office_id INT not null,
                 rate_per_day FLOAT not null, 
                 PRIMARY KEY(plate_id),
                  FOREIGN KEY (office_id) REFERENCES Office(office_id));
                  
CREATE TABLE Customer (customer_id INT AUTO_INCREMENT,
    					name VARCHAR(255) not null,
                       email VARCHAR(255) not null,
                       address VARCHAR(255) not null,
                       phone_num INT not null,
                       password VARCHAR(255) not null,
                      PRIMARY KEY(customer_id));
                      
CREATE TABLE Reservation (res_id INT AUTO_INCREMENT,
                          plate_id VARCHAR(255) not null,
                          customer_id INT not null,
                          res_date DATE DEFAULT CURRENT_DATE,
                          pickup_date DATE not null,
                          return_date DATE not null,
                          payment FLOAT,
                          office_id INT not null,
                          PRIMARY KEY (res_id),
                          FOREIGN KEY (plate_id) REFERENCES Car(plate_id),
                          FOREIGN KEY (customer_id) REFERENCES Customer(customer_id),
                          FOREIGN KEY (office_id) REFERENCES Office(office_id));
                          
CREATE TABLE Office (office_id INT AUTO_INCREMENT,
                     city VARCHAR(255) not null,
                     contact_num INT not null,
                    PRIMARY KEY (office_id));