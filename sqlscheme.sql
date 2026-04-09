drop table prerequisite;
drop table enrollment;
drop table section;
drop table usersession;
drop table GraduateStudent;
drop table UndergraduateStudent;
drop table course;
drop table studentdata;
drop table users;


CREATE TABLE users(
    username VARCHAR2(50) UNIQUE NOT NULL,
    password VARCHAR2(255) NOT NULL,
    first_name VARCHAR2(50),
    last_name VARCHAR2(50),
    age NUMBER,
    address VARCHAR2(255),
    role VARCHAR2(10) NOT NULL,
    start_date date,
    is_active NUMBER(1,0)
);

CREATE TABLE studentdata(
    id VARCHAR2(8) PRIMARY KEY,
    student_name VARCHAR2(50) UNIQUE NOT NULL,
    student_type VARCHAR2(15),
    admission_date date,
    status VARCHAR2(10),
    FOREIGN KEY (student_name) REFERENCES users(username)
);

CREATE TABLE GraduateStudent (
    studentID VARCHAR2(8) PRIMARY KEY,
    concentration VARCHAR(50),
    FOREIGN KEY (studentID) REFERENCES studentdata(id)
);

CREATE TABLE UndergraduateStudent (
    studentID VARCHAR2(8) PRIMARY KEY,
    standing VARCHAR(50),
    FOREIGN KEY (studentID) REFERENCES studentdata(id)
);

CREATE TABLE usersession (
    session_id VARCHAR2(32) PRIMARY KEY,
    username VARCHAR2(50) UNIQUE NOT NULL,
    session_date DATE,
    FOREIGN KEY (username) REFERENCES users(username)
);

create table course(
    course_id VARCHAR2(10) PRIMARY KEY,
    course_title VARCHAR2(30),
    credits NUMBER
);

create table prerequisite(
    prerequisite_id VARCHAR2(10) PRIMARY KEY,
    course_id VARCHAR2(10),
    prereq_course_name VARCHAR2(30),
    FOREIGN KEY(course_id) REFERENCES course(course_id)
);

create table section(
    section_id NUMBER PRIMARY KEY,
    date_time VARCHAR2(15),
    semester VARCHAR2(20),
    enrollment_date DATE,
    seats NUMBER,
    course_id VARCHAR2(10), 
    FOREIGN KEY (course_id) REFERENCES course(course_id)
);

create table enrollment (
  student_id VARCHAR2(8) REFERENCES studentdata(id),
  section_id NUMBER REFERENCES section(section_id),
  course_id VARCHAR2(10) REFERENCES course(course_id),
  grade VARCHAR2(2),
  PRIMARY KEY (student_id, section_id)
);

insert into users values('lkaturu', 'vamsi@123', 'Leela Krishna Vamsi', 'Katuru', 23, null,'admin', null, 1);
insert into users values('msumanth', 'sumanth@123', 'Sumanth Akhil', 'Medida', 23, null, 'user', null, 1);
insert into users values('kgirish', 'girish@123', 'Girish', 'Kancharla',23, null, 'user_admin', null, 1);

insert into users values('caleb', 'caleb@123', 'Ighaede Caleb', 'Irenose',23, '1900 Kicking Bird rd', 'user', null, 1);
insert into studentdata values('IG123458', 'caleb', 'GRADUATE', to_date('2023-08-21', 'YYYY-MM-DD') ,'No');


insert into studentdata values('SU123456', 'msumanth', 'GRADUATE', null ,'No');
insert into studentdata values('GI123457', 'kgirish', 'GRADUATE', null ,'No');

insert into course values('CMSC 5043', 'Applications Database Systems', 3);
insert into course values('CMSC 5283', 'Software Engineering I', 3);
insert into course values('CMSC 5373', 'Cloud Web Apps Development', 3);
insert into course values('CMSC 5213', 'Front End Web Programming', 3);
insert into course values('CMSC 5303', 'Mobile Apps Programming', 3);
insert into course values('CMSC 5423', 'Software Engineering II', 3);
insert into course values('CMSC 5053', 'Operating Systems', 3);
insert into course values('CMSC 5023', 'Programming Languages', 3);

insert into prerequisite values('CMSC 5213', 'CMSC 5373', 'Front End Web Programming');
insert into prerequisite values('CMSC 5283', 'CMSC 5423', 'Software Engineering II');

insert into section values(101,'MWF 1-2 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 29,'CMSC 5043');
insert into section values(102,'TT 1-2 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 30, 'CMSC 5283');
insert into section values(103,'MW 3-4 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 29, 'CMSC 5373');
insert into section values(104,'MWF 9-10 a.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 29, 'CMSC 5213');
insert into section values(105,'MF 11-12 a.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 30, 'CMSC 5303');
insert into section values(106,'WF 5-6 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 30, 'CMSC 5423');
insert into section values(107,'W 2-3 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 30, 'CMSC 5053');
insert into section values(108,'MW 7-8 p.m', 'Fall 2024', TO_DATE('2024-09-30', 'YYYY-MM-DD'), 30, 'CMSC 5023');

insert into enrollment values('SU123456', 101, 'CMSC 5043', 'B');
insert into enrollment values('SU123456', 104, 'CMSC 5213', 'B');
insert into enrollment values('SU123456', 106, 'CMSC 5373', 'B');


commit;


