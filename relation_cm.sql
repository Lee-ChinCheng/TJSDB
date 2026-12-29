---- final project schema
-- pid,pname,country,position,throws
--sid,sname,phone,institute
--cid,pid,sid,surgery_date,age,team,level,arm

create table players(
	pid int primary key,
	pname varchar(25),
	country varchar(20),
	position varchar(5),
	throws varchar(5)
	);

create table surgeons(
	sid int primary key,
	sname varchar(25),
	phone varchar(15),
	institute varchar(50)
	);

create table cases(
	cid varchar(12) primary key,
	pid int,
	sid int,
	surgery_date date,
	age int,
	team varchar(5),
	level varchar(5),
	arm varchar(5),
	PRP varchar(2),
	stem_cell varchar(2),
	foreign key(pid) references players,
	foreign key(sid) references surgeons,

	CONSTRAINT idx_cid_btreeidx
        INDEX (cid)
	);

create table rehab2(
	cid varchar(12),
	rid int,
	return_date date,
	recovery_months int,
	primary key(cid,rid),
	foreign key(cid) references cases
	);

COPY players FROM 'C:\Program Files\PostgreSQL\players.csv' DELIMITER ',' CSV HEADER ;
select * from players;

COPY surgeons FROM 'C:\Program Files\PostgreSQL\surgeons.csv' DELIMITER ',' CSV HEADER ;
select * from surgeons;


COPY cases FROM 'C:\Program Files\PostgreSQL\cases.csv' DELIMITER ',' CSV HEADER ;
select * from cases order by cid ASC;


COPY rehab2 FROM 'C:\Program Files\PostgreSQL\rehab2.csv' DELIMITER ',' CSV HEADER ;
select * from rehab2 order by return_date ASC;



create table injury(
	pid int,
	iid int,
	team varchar(5),
	injury_date date,
	injured_list varchar(10),
	reason varchar(50),
	primary key(pid,iid),
	foreign key(pid) references players
	);

COPY injury FROM 'C:\Program Files\PostgreSQL\injury.csv' DELIMITER ',' CSV HEADER ;
select * from injury order by pid ASC;

select pl.pname, inj.team, inj.injury_date, inj.injured_list, inj.reason
from injury inj
JOIN players pl ON pl.pid=inj.pid
order by inj.injury_date DESC;
