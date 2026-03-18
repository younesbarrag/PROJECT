create DATABASE if not EXISTS project_db;

use project_db;

create table users (
id int primary key auto_increment,
username varchar(50) ,
password varchar(255) not null,
email varchar(100) not null
);

insert into users (username, password, email)
values ('younes','barragbarrag2003','younesbarrag003@gmail.com');

SELECT* FROM users;