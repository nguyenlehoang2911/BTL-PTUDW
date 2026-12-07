CREATE DATABASE IF NOT EXISTS btl_web_truyen;
CREATE TABLE IF NOT EXISTS loai_truyen(
    id_loai_truyen int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    ten_loai_truyen varchar(15)
);
CREATE TABLE IF NOT EXISTS nguoi_dung (
	id_nguoi_dung int PRIMARY KEY AUTO_INCREMENT NOT null,
    ten_dang_nhap varchar(50),
    mat_khau varchar(100),
    email varchar(100),
    so_dien_thoai varchar(10),
    ngay_sinh date,
    vai_tro_id int
);
CREATE TABLE IF NOT EXISTS the_loai(
	id_the_loai int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    ten_the_loai varchar(100)
);
CREATE TABLE IF NOT EXISTS truyen(
	id_truyen int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    ten_truyen varchar(255),
    loai_truyen_id int,
    ma_truyen varchar(100),
    ngay_xuat_ban date,
    noi_dung text,
    poster text,
    the_loai_id int,
    tac_gia varchar(100),
    do_tuoi int,
    duong_dan text
);
CREATE TABLE IF NOT EXISTS vai_tro(
	id_vai_tro int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    ten_vai_tro varchar(100)
);

INSERT INTO `the_loai` (`id_the_loai`, `ten_the_loai`) VALUES
(1, 'Action'),
(2, 'Adventure'),
(3, 'Anime'),
(4, 'Chuyển Sinh'),
(5, 'Cổ Đại'),
(6, 'Comedy'),
(7, 'Comic'),
(8, 'Demons'),
(9, 'Detective'),
(10, 'Doujinshi'),
(11, 'Drama'),
(12, 'Fantasy'),
(13, 'Gender Bender'),
(14, 'Harem'),
(15, 'Historical'),
(16, 'Horror'),
(17, 'Huyền Huyễn'),
(18, 'Isekai'),
(19, 'Josei'),
(20, 'Mafia'),
(21, 'Magic'),
(22, 'Martial Arts'),
(23, 'Military'),
(24, 'Mystery'),
(25, 'Ngôn Tình'),
(26, 'One shot'),
(27, 'Psychological'),
(28, 'Romance'),
(29, 'School Life'),
(30, 'Sci-fi'),
(31, 'Seinen'),
(32, 'Shoujo'),
(33, 'Shoujo Ai'),
(34, 'Shounen'),
(35, 'Shounen Ai'),
(36, 'Slice of life'),
(37, 'Sports'),
(38, 'Supernatural'),
(39, 'Tragedy'),
(40, 'Trọng Sinh'),
(41, 'Truyện Màu'),
(42, 'Webtoon'),
(43, 'Xuyên Không');


INSERT INTO `vai_tro` (`id_vai_tro`, `ten_vai_tro`) VALUES
(1, 'Admin'),
(2, 'Người dùng');

INSERT INTO `loai_truyen` (`id_loai_truyen`, `ten_loai_truyen`) VALUES
(1, 'Manga'),
(2, 'Manhua'),
(3, 'Manhwa'),
(4, 'Comic');