BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS tbl_kasmasuk (
	id_kasmasuk	INT(11) AUTO_INCREMENT PRIMARY KEY,
	jeniskas	VARCHAR(50),
	id_saldo	INT(11),
	kode	VARCHAR(50),
	tanggal	VARCHAR(50),
	keterangan	VARCHAR(50),
	tunai	VARCHAR(50),
	sangu	VARCHAR(50),
	statusx	INT(11),
	edit	VARCHAR(50),
	PRIMARY KEY(id_kasmasuk AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_kota (
	idkota	INT(11),
	namakota	VARCHAR(50),
	PRIMARY KEY(idkota AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_kotarute (
	idkota	INT(11),
	namakota	VARCHAR(50),
	PRIMARY KEY(idkota AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_mitra (
	idmitra	INT(11),
	mitra	VARCHAR(50),
	ket	INT(11),
	PRIMARY KEY(idmitra AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_nopol (
	idnopol	INT(11),
	nopolx	VARCHAR(50),
	PRIMARY KEY(idnopol AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_ongkos (
	id_ongkos	INT(11),
	id_mitra	INT(11),
	id_rute	INT(11),
	tonase	INT(11),
	nilai	VARCHAR(50),
	PRIMARY KEY(id_ongkos AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_pengeluaran (
	id_pengeluaran	INT(11),
	id_saldo	INT(11),
	kode	VARCHAR(50),
	id_perbaikan	INT(11),
	id_pengganti	INT(11),
	id_suratjalan	INT(11),
	tanggal	VARCHAR(50),
	nopol	VARCHAR(50),
	jumlah	INT(11),
	nama	VARCHAR(50),
	biayatunai	VARCHAR(50),
	biayasangu	VARCHAR(50),
	ket	INT(11),
	edit	VARCHAR(50),
	PRIMARY KEY(id_pengeluaran AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_perbaikan (
	id_perbaikan	INT(11),
	id_pengganti	INT(11),
	kode	VARCHAR(50),
	tanggal	VARCHAR(50),
	nopol	VARCHAR(50),
	nama	VARCHAR(50),
	nominal	VARCHAR(50),
	PRIMARY KEY(id_perbaikan AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_saldo (
	id_saldo	INT(11),
	tanggal	VARCHAR(50),
	kode	VARCHAR(50),
	pemasukantunai	VARCHAR(50),
	pemasukansangu	VARCHAR(50),
	pengeluarantunai	VARCHAR(50),
	pengeluaransangu	VARCHAR(50),
	saldo	VARCHAR(50),
	ket	INT(11),
	PRIMARY KEY(id_saldo AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_suratjalan (
	id_sj	INT(11),
	no_sj	VARCHAR(50),
	tanggal	VARCHAR(50),
	kode_order	VARCHAR(50),
	pengorder	VARCHAR(50),
	status_armada	VARCHAR(50),
	nopol	VARCHAR(50),
	supir	VARCHAR(50),
	kernet	VARCHAR(50),
	rutetujuan	VARCHAR(50),
	masa_berlaku	VARCHAR(50),
	uang_berangkat	VARCHAR(50),
	tgl_pulang	VARCHAR(50),
	jenismuatan	VARCHAR(50),
	isimuatan	VARCHAR(50),
	shipment	VARCHAR(50),
	berat	VARCHAR(50),
	tgl_kirim	VARCHAR(50),
	rutepulang	VARCHAR(50),
	uang_pulang	VARCHAR(50),
	ongkos	VARCHAR(50),
	edit	VARCHAR(50),
	PRIMARY KEY(id_sj AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_tagihan (
	idtagihan	INT(11),
	idsj	INT(11),
	kode	VARCHAR(50),
	PRIMARY KEY(idtagihan AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_tandaterima (
	id_tt	INT(11),
	id_sj	INT(11),
	kode	VARCHAR(50),
	PRIMARY KEY(id_tt AUTO_INCREMENT)
);
CREATE TABLE IF NOT EXISTS tbl_user (
	id_user	INT(11),
	nama	VARCHAR(50),
	user	VARCHAR(50),
	pass	VARCHAR(50),
	PRIMARY KEY(id_user AUTO_INCREMENT)
);
INSERT INTO tbl_kasmasuk VALUES (1,'tunai',1,'000001','2025-02-01','Saldo Awal Kas','1550','0',1,'13-02-2025');
INSERT INTO tbl_kasmasuk VALUES (2,'sangu',1,'000002','2025-02-01','Saldo Awal Sangu','0','580000',1,'13-02-2025');
INSERT INTO tbl_kasmasuk VALUES (3,'sangu',1,'000003','2025-02-13','Saldo Awal','0','7000000',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (4,'tunai',2,'000004','2025-02-02','Saldo Awal Kas','1550','0',1,'13-02-2025');
INSERT INTO tbl_kasmasuk VALUES (5,'sangu',2,'000005','2025-02-02','Saldo Awal Sangu','0','4275000',1,'13-02-2025');
INSERT INTO tbl_kasmasuk VALUES (6,'tunai',2,'000006','2025-02-02','Transfer dari MAS ke BCA utk Kas','1000000','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (7,'sangu',2,'000007','2025-02-02','Transfer dari MAS ke BCA utk Sangu','0','4000000',1,'13-02-2025');
INSERT INTO tbl_kasmasuk VALUES (8,'sangu',4,'000008','2025-02-03','Saldo Awal Sangu','0','4945000',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (9,'tunai',4,'000009','2025-02-03','Saldo Awal Kas','1550','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (10,'tunai',4,'000010','2025-02-03','Transfer MAS ke BCA utk Kas Tunai','2500000','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (11,'tunai',4,'000011','2025-02-03','Transfer MAS ke BCA utk Kas Tunai','1000000','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (12,'tunai',5,'000012','2025-02-04','Saldo Awal Kas Tunai','577550','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (13,'sangu',5,'000013','2025-02-04','Saldo Awal Sangu','0','395000',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (14,'tunai',5,'000014','2025-02-04','Transfer MAS ke BCA utk Kas Tunai','750000','0',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (15,'sangu',5,'000015','2025-02-04','Transfer MAS ke BCA utk Sangu','0','5750000',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (16,'sangu',5,'000016','2025-02-04','Transfer MAS ke BCA utk Sangu','0','4150000',1,NULL);
INSERT INTO tbl_kasmasuk VALUES (17,'sangu',6,'000017','2025-02-05','Saldo Awal Sangu','0','35000',0,NULL);
INSERT INTO tbl_kasmasuk VALUES (18,'tunai',6,'000018','2025-02-05','Saldo Awal Kas Tunai','869550','0',0,NULL);
INSERT INTO tbl_kasmasuk VALUES (19,'sangu',6,'000019','2025-02-05','Transfer MAS ke BCA utk Biaya Sangu','0','7000000',0,NULL);
INSERT INTO tbl_kasmasuk VALUES (20,'tunai',6,'000020','2025-02-05','Transfer MAS ke BCA utk Kas Tunai','500000','0',0,NULL);
INSERT INTO tbl_kasmasuk VALUES (21,'tunai',6,'000021','2025-02-05','Transfer MAS ke BCA utk Kas Tunai','1400000','0',0,NULL);
INSERT INTO tbl_kota VALUES (1,'Driyorejo');
INSERT INTO tbl_kota VALUES (2,'Wonocolo');
INSERT INTO tbl_kota VALUES (3,'Bangil');
INSERT INTO tbl_kotarute VALUES (1,'Pamekasan');
INSERT INTO tbl_kotarute VALUES (2,'Sumenep');
INSERT INTO tbl_mitra VALUES (1,'Mitra Alam Segar',1);
INSERT INTO tbl_mitra VALUES (2,'Wings Surya',0);
INSERT INTO tbl_nopol VALUES (1,'M 9490 UA');
INSERT INTO tbl_nopol VALUES (2,'K 8331 VK');
INSERT INTO tbl_nopol VALUES (3,'S 8697 V');
INSERT INTO tbl_nopol VALUES (4,'N 8919 EU');
INSERT INTO tbl_nopol VALUES (5,'L 9107 US');
INSERT INTO tbl_nopol VALUES (6,'M 8466 VD');
INSERT INTO tbl_nopol VALUES (7,'L 8026 UJ');
INSERT INTO tbl_nopol VALUES (8,'M 8591 UA');
INSERT INTO tbl_nopol VALUES (9,'W 8275 UB');
INSERT INTO tbl_nopol VALUES (10,'M 8804 UB');
INSERT INTO tbl_nopol VALUES (11,'W 8131 UB');
INSERT INTO tbl_nopol VALUES (12,'M 8089 UA');
INSERT INTO tbl_nopol VALUES (13,'L 9208 VY');
INSERT INTO tbl_nopol VALUES (14,'BA 8731 AC');
INSERT INTO tbl_nopol VALUES (15,'S 8130 UA');
INSERT INTO tbl_nopol VALUES (16,'M 8241 UA');
INSERT INTO tbl_nopol VALUES (17,'BE 8631 CG');
INSERT INTO tbl_nopol VALUES (18,'S 8796 WI');
INSERT INTO tbl_nopol VALUES (19,'S 8675 WJ');
INSERT INTO tbl_nopol VALUES (20,'M 8114 UB');
INSERT INTO tbl_nopol VALUES (21,'M 8319 UB');
INSERT INTO tbl_nopol VALUES (22,'M 8209 UV');
INSERT INTO tbl_nopol VALUES (23,'H 9859 NG');
INSERT INTO tbl_ongkos VALUES (1,1,1,1,'160');
INSERT INTO tbl_ongkos VALUES (2,1,2,1,'185');
INSERT INTO tbl_ongkos VALUES (3,2,2,0,'2600000');
INSERT INTO tbl_ongkos VALUES (4,2,1,0,'1900000');
INSERT INTO tbl_pengeluaran VALUES (1,1,'000001',0,0,1,'2025-02-01','','','Surat Jalan Nopol N 8919 EU','0','1610000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (2,1,'000001',0,0,2,'2025-02-01','','','Surat Jalan Nopol S 8796 WI','0','1695000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (3,2,'000002',0,0,3,'2025-02-02','','','Surat Jalan Nopol K 8331 VK','0','1960000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (4,2,'000003',0,0,4,'2025-02-02','','','Surat Jalan Nopol L 9107 US','0','1370000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (5,2,'000001',0,1,0,'2025-02-02','',0,'Prive P. Alex utk Idi','150000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (6,2,'000002',0,1,0,'2025-02-02','',0,'Air utk Anak BM Wings','70000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (7,2,'000003',0,1,0,'2025-02-02','M 8466 VD',2,'Oli Meditran','68000','0',1,'13-02-2025');
INSERT INTO tbl_pengeluaran VALUES (8,2,'000004',0,1,0,'2025-02-02','M 8591 UA',2,'Oli Meditran','68000','0',1,'13-02-2025');
INSERT INTO tbl_pengeluaran VALUES (9,2,'000005',0,1,0,'2025-02-02','M 9490 UA',1,'Oli Meditran','34000','0',1,'13-02-2025');
INSERT INTO tbl_pengeluaran VALUES (10,2,'000006',0,1,0,'2025-02-02','',0,'Wiper / Kaca Kipas (stock)','110000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (11,2,'000007',0,1,0,'2025-02-02','',0,'Bon Rizal','500000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (12,4,'000004',0,0,5,'2025-02-03','','','Surat Jalan Nopol M 8466 VD','0','1030000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (13,4,'000005',0,0,6,'2025-02-03','','','Surat Jalan Nopol M 9490 UA','0','1010000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (14,4,'000006',0,0,7,'2025-02-03','','','Surat Jalan Nopol S 8697 V','0','1500000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (15,4,'000007',0,0,8,'2025-02-03','','','Surat Jalan Nopol M 8591 UA','0','1010000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (16,4,'000008',0,1,0,'2025-02-03','L 9107 US',2,'2 Oli Meditran','68000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (17,4,'000009',0,1,0,'2025-02-03','M 9490 UA',2,'2 Oli Meditran','68000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (18,4,'000010',0,1,0,'2025-02-03','N 8919 EU',2,'2 Oli Meditran','40000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (19,4,'000011',0,1,0,'2025-02-03','',0,'Fotocopy','5000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (20,4,'000012',0,1,0,'2025-02-03','',0,'Tambahan BM Bongkar 3 Minuman 10 Orang','50000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (21,4,'000013',0,1,0,'2025-02-03','',0,'Tambahan BM Bongkar Ale 22Ton lebih (Wahyu, Slamet, Holi)','75000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (22,4,'000014',0,1,0,'2025-02-03','M 8591 UA',1,'1 Spion kanan','50000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (23,4,'000015',0,1,0,'2025-02-03','M 8591 UA',2,'2 Oli Meditran','68000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (24,4,'000016',0,1,0,'2025-02-03','',0,'Transfer dari BCA Dandik ke rek P. Alex','2500000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (25,5,'000008',0,0,9,'2025-02-04','','','Surat Jalan Nopol N 8919 EU','0','1610000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (26,5,'000009',0,0,10,'2025-02-04','','','Surat Jalan Nopol L 9107 US','0','1370000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (27,5,'000002',0,0,11,'2025-02-04','','','Surat Jalan Nopol M 8209 UV','0','1515000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (28,5,'000010',0,0,12,'2025-02-04','','','Surat Jalan Nopol M 8466 VD','0','1030000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (29,5,'000011',0,0,13,'2025-02-04','','','Surat Jalan Nopol S 8697 V','0','1850000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (30,5,'000012',0,0,14,'2025-02-04','','','Surat Jalan Nopol M 9490 UA','0','1370000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (31,5,'000003',0,0,15,'2025-02-04','','','Surat Jalan Nopol L 9208 VY','0','1515000',1,'0');
INSERT INTO tbl_pengeluaran VALUES (32,5,'000017',0,1,0,'2025-02-04','',0,'Bensin + Kontrol Ban Vega','46000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (33,5,'000018',0,1,0,'2025-02-04','M 8466 VD',1,'Oli Meditran','34000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (34,5,'000019',0,1,0,'2025-02-04','S 8697 V',1,'1 Oli Meditran','34000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (35,5,'000020',0,1,0,'2025-02-04','M 9490 UA',2,'2 Oli Meditran','68000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (36,5,'000021',0,1,0,'2025-02-04','L 9107 US',0,'Ongkos Perbaikan Filter Udara via Mat','150000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (37,5,'000022',0,1,0,'2025-02-04','S 8697 V',0,'Ongkos Perbaikan Dinamo Amper via Heri','100000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (38,5,'000023',0,1,0,'2025-02-04','L 9107 US',0,'Rokok utk Perbaikan','26000','0',1,'0');
INSERT INTO tbl_pengeluaran VALUES (39,6,'000013',0,0,16,'2025-02-05','','','Surat Jalan Nopol K 8331 VK','0','1810000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (40,6,'000014',0,0,17,'2025-02-05','','','Surat Jalan Nopol M 8466 VD','0','955000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (41,6,'000015',0,0,18,'2025-02-05','','','Surat Jalan Nopol N 8919 EU','0','1810000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (42,6,'000016',0,0,19,'2025-02-05','','','Surat Jalan Nopol M 8591 UA','0','1270000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (43,6,'000004',0,0,20,'2025-02-05','','','Surat Jalan Nopol M 8804 UB','0','1545000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (44,6,'000005',0,0,21,'2025-02-05','','','Surat Jalan Nopol S 8675 WJ','0','1695000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (45,6,'000006',0,0,22,'2025-02-05','','','Surat Jalan Nopol W 8275 UB','0','1850000',0,'0');
INSERT INTO tbl_pengeluaran VALUES (46,6,'000007',0,0,23,'2025-02-05','','','Surat Jalan Nopol M 8241 UA','0','1850000',0,'0');
INSERT INTO tbl_perbaikan VALUES (1,7,'000001','2025-02-02','M 8466 VD','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (2,8,'000002','2025-02-13','M 8591 UA','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (3,9,'000003','2025-02-13','M 9490 UA','1 Oli Meditran','34000');
INSERT INTO tbl_perbaikan VALUES (4,16,'000004','2025-02-03','L 9107 US','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (5,17,'000005','2025-02-03','M 9490 UA','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (6,18,'000006','2025-02-03','N 8919 EU','2 Oli Meditran','40000');
INSERT INTO tbl_perbaikan VALUES (7,22,'000007','2025-02-03','M 8591 UA','1 Spion kanan','50000');
INSERT INTO tbl_perbaikan VALUES (8,23,'000008','2025-02-03','M 8591 UA','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (9,33,'000009','2025-02-04','M 8466 VD','Oli Meditran','34000');
INSERT INTO tbl_perbaikan VALUES (10,34,'000010','2025-02-04','S 8697 V','1 Oli Meditran','34000');
INSERT INTO tbl_perbaikan VALUES (11,35,'000011','2025-02-04','M 9490 UA','2 Oli Meditran','68000');
INSERT INTO tbl_perbaikan VALUES (12,36,'000012','2025-02-04','L 9107 US','Ongkos Perbaikan Filter Udara via Mat','150000');
INSERT INTO tbl_perbaikan VALUES (13,37,'000013','2025-02-04','S 8697 V','Ongkos Perbaikan Dinamo Amper via Heri','100000');
INSERT INTO tbl_perbaikan VALUES (14,38,'000014','2025-02-04','L 9107 US','Rokok utk Perbaikan','26000');
INSERT INTO tbl_saldo VALUES (1,'2025-02-01','000001','1550','7580000','','3305000','4276550',1);
INSERT INTO tbl_saldo VALUES (2,'2025-02-02','000002','1001550','8275000','1000000','3330000','4946550',1);
INSERT INTO tbl_saldo VALUES (3,'2025-02-03','000003','','','','','0',1);
INSERT INTO tbl_saldo VALUES (4,'2025-02-03','000004','3501550','4945000','2924000','4550000','972550',1);
INSERT INTO tbl_saldo VALUES (5,'2025-02-04','000005','1327550','10295000','458000','10260000','904550',1);
INSERT INTO tbl_saldo VALUES (6,'2025-02-05','000006','2769550','7035000','','12785000','0',0);
INSERT INTO tbl_suratjalan VALUES (1,'000001','2025-02-13','1420576','Ibu Siao Ling','C','N 8919 EU','Slamet','','Bangil','2025-02-01','1460000','2025-02-01','Mitra Alam Segar','Minuman','2213178071','23840','2025-02-01','Pamekasan','150000','3814400','13-02-2025');
INSERT INTO tbl_suratjalan VALUES (2,'000001','2025-02-13','1420577','Ibu Siao Ling','G','S 8796 WI','Wahyu','','Bangil','2025-02-01','1545000','2025-02-01','Mitra Alam Segar','Minuman','2213178063','25530','2025-02-01','Pamekasan','150000','4084800','13-02-2025');
INSERT INTO tbl_suratjalan VALUES (3,'000002','2025-02-13','1421827','Ibu Siao Ling','C','K 8331 VK','Holli','Very','Bangil','2025-02-02','1810000','2025-02-02','Mitra Alam Segar','Minuman','2213178105','28270','2025-02-02','Pamekasan','150000','4523200','13-02-2025');
INSERT INTO tbl_suratjalan VALUES (4,'000003','2025-02-13','1422033','Ibu Lina','C','L 9107 US','Subai','','Driyorejo','2025-02-02','1270000','2025-02-02','Wings Surya','Minuman','-','0','2025-02-02','Sumenep','100000','2600000','13-02-2025');
INSERT INTO tbl_suratjalan VALUES (5,'000004','2025-02-15','1422023','Ibu Lina','C','M 8466 VD','Sinol','','Driyorejo','2025-02-03','955000','2025-02-03','Wings Surya','Sabun','-','0','2025-02-03','Pamekasan','75000','1900000','17-02-2025');
INSERT INTO tbl_suratjalan VALUES (6,'000005','2025-02-17','1422024','Ibu Lina','C','M 9490 UA','Idi','','Driyorejo','2025-02-03','935000','2025-02-03','Wings Surya','Sabun','-','0','2025-02-03','Pamekasan','75000','1900000','17-02-2025');
INSERT INTO tbl_suratjalan VALUES (7,'000006','2025-02-17','1421787','Ibu Siao Ling','C','S 8697 V','Andre','','Bangil','2025-02-03','1350000','2025-02-03','Mitra Alam Segar','Minuman','2213178186','20760','2025-02-03','Pamekasan','150000','3321600','17-02-2025');
INSERT INTO tbl_suratjalan VALUES (8,'000007','2025-02-17','1422662','Ibu Lina','C','M 8591 UA','Rizal','','Wonocolo','2025-02-03','935000','2025-02-03','Wings Surya','Sabun','2011166521','0','2025-02-03','Pamekasan','75000','1900000','17-02-2025');
INSERT INTO tbl_suratjalan VALUES (9,'000008','2025-02-20','1422802','Ibu Siao Ling','C','N 8919 EU','Slamet','','Bangil','2025-02-04','1460000','2025-02-04','Mitra Alam Segar','Minuman','-','0','2025-02-04','Pamekasan','150000','0','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (10,'000009','2025-02-20','1423183','Ibu Lina','C','L 9107 US','Subai','','Driyorejo','2025-02-04','1270000','2025-02-04','Wings Surya','Sabun','Batal','0','2025-02-04','Pamekasan','100000','0','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (11,'000002','2025-02-20','1423185','Ibu Lina','G','M 8209 UV','Fandi','','Driyorejo','2025-02-04','1440000','2025-02-05','Wings Surya','Sabun','2112327553','0','2025-02-04','Pamekasan','75000','1900000','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (12,'000010','2025-02-20','1423184','Ibu Lina','C','M 8466 VD','Sinol','','Driyorejo','2025-02-04','955000','2025-02-05','Wings Surya','Sabun','2112327564','0','2025-02-04','Pamekasan','75000','1900000','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (13,'000011','2025-02-20','1423611','Ibu Siao Ling','C','S 8697 V','Andre','','Bangil','2025-02-04','1650000','2025-02-05','Mitra Alam Segar','Minuman','-','0','2025-02-04','Sumenep','200000','0','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (14,'000012','2025-02-20','1424032','Ibu Lina','C','M 9490 UA','Fery','','Driyorejo','2025-02-04','1295000','2025-02-04','Wings Surya','Sabun','-','0','2025-02-04','Pamekasan','75000','1900000','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (15,'000003','2025-02-20','1423183','Ibu Lina','G','L 9208 VY','Suadi','','Driyorejo','2025-02-04','1440000','2025-02-04','Wings Surya','Sabun','2112327554','0','2025-02-04','Pamekasan','75000','1900000','20-02-2025');
INSERT INTO tbl_suratjalan VALUES (16,'000013','2025-02-20','1423608','Ibu Siao Ling','C','K 8331 VK','Holli','Very','Bangil','2025-02-05','1810000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO tbl_suratjalan VALUES (17,'000014','2025-02-20','1424025','Ibu Lina','C','M 8466 VD','Sinol','','Driyorejo','2025-02-05','955000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO tbl_suratjalan VALUES (18,'000015','2025-02-21','-','Ibu Siao Ling','C','N 8919 EU','Slamet','','Bangil','2025-02-05','1810000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO tbl_suratjalan VALUES (19,'000016','2025-02-21','-','Ibu Lina','C','M 8591 UA','Rizal','','Driyorejo','2025-02-05','1270000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO tbl_suratjalan VALUES (20,'000004','2025-02-21','-','Ibu Siao Ling','G','M 8804 UB','Gama','','Bangil','2025-02-05','1395000','2025-02-05','Mitra Alam Segar','Minuman','-','21810','2025-02-05','Pamekasan','150000','3489600','21-02-2025');
INSERT INTO tbl_suratjalan VALUES (21,'000005','2025-02-21','-','Ibu Siao Ling','G','S 8675 WJ','Sutikno','','Bangil','2025-02-05','1545000','2025-02-05','Mitra Alam Segar','Minuman','-','25840','2025-02-05','Pamekasan','150000','4134400','21-02-2025');
INSERT INTO tbl_suratjalan VALUES (22,'000006','2025-02-21','-','Ibu Lina','G','W 8275 UB','Sahrul','','Driyorejo','2025-02-05','1750000','2025-02-05','Wings Surya','Sabun','-','0','2025-02-05','Sumenep','100000','2600000','21-02-2025');
INSERT INTO tbl_suratjalan VALUES (23,'000007','2025-02-21','-','Ibu Lina','G','M 8241 UA','Nanang','','Driyorejo','2025-02-05','1750000','2025-02-05','Wings Surya','Sabun','-','0','2025-02-05','Sumenep','100000','2600000','21-02-2025');
INSERT INTO tbl_tandaterima VALUES (1,1,'000001');
INSERT INTO tbl_user VALUES (1,'Alex Setiawan','alex','alex008');
COMMIT;
