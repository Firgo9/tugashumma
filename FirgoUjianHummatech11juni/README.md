Project Management System
Deskripsi Proyek:
Project Management System adalah aplikasi berbasis web yang dirancang untuk membantu pengguna dalam mengelola proyek dan tugas secara terstruktur. Sistem ini memungkinkan pengguna membuat proyek, menambahkan tugas, memantau progres pekerjaan, serta mengelola anggota yang bertanggung jawab terhadap setiap tugas.

Aplikasi dibangun menggunakan framework Laravel dengan konsep relasi database yang menghubungkan data proyek, tugas, pengguna, penugasan tugas, dan komentar.

Tujuan utama aplikasi ini adalah mempermudah proses perencanaan, pembagian tugas, serta monitoring progres pekerjaan dalam sebuah proyek.

Tujuan Sistem:
Mengelola data proyek secara terpusat.

Membantu pembagian tugas kepada anggota tim.

Memantau status penyelesaian tugas.

Menyimpan riwayat penugasan dan aktivitas proyek.

Memfasilitasi kolaborasi antar pengguna melalui komentar.

 Role Pengguna
1 User
Pengguna dapat:

Registrasi akun.

Login ke sistem.

Melihat daftar proyek.

Melihat daftar tugas.

Mengklaim atau menyelesaikan tugas.

Memberikan komentar pada tugas.

Fitur Utama
1 Manajemen Proyek
Fitur untuk mengelola data proyek.

Fungsi:
Membuat proyek baru.

Menampilkan daftar proyek.

Menyimpan deskripsi proyek.

Menentukan status proyek.

Data yang disimpan:
Nama proyek

Deskripsi proyek

Tanggal mulai

Tanggal selesai

Status proyek

2.Manajemen Tugas (Task Management)
Fitur untuk mengelola tugas yang terdapat pada setiap proyek.

Fungsi:
Menambahkan tugas baru.

Menghubungkan tugas ke proyek tertentu.

Menentukan deadline tugas.

Menentukan status tugas.

Data yang disimpan:
Nama tugas

Deskripsi tugas

Deadline

Status tugas

Proyek terkait

3.Claim / Penyelesaian Tugas
Pengguna dapat menandai tugas sebagai selesai.

Fungsi:
Mengubah status tugas menjadi Completed.

Mencatat siapa yang menyelesaikan tugas.

Menyimpan riwayat penyelesaian tugas.

4.Assignment Tugas
Fitur pencatatan pengguna yang mengerjakan tugas.

Fungsi:
Menyimpan data user yang mengambil tugas.

Menampilkan riwayat assignment.

Monitoring pekerjaan anggota tim.

5.Sistem Komentar
Fitur komunikasi antar anggota tim.

Fungsi:
Memberikan komentar pada tugas.

Menyimpan histori diskusi.

Mempermudah koordinasi pekerjaan.

6.Autentikasi User
Sistem keamanan untuk mengelola akses pengguna.

Fitur:
Register

Login

Logout

Enkripsi password menggunakan hashing Laravel

7.Monitoring Data
Sistem dapat menampilkan beberapa tabel data seperti:

Data User

Data Project

Data Task

Data Assignment

Data Comment

 Struktur Database:
Users
Menyimpan data pengguna.

Field	Keterangan
id	ID User
name	Nama
email	Email
password	Password
Projects
Menyimpan data proyek.

Field	Keterangan
id	ID Project
name	Nama Project
description	Deskripsi
start_date	Tanggal Mulai
end_date	Tanggal Selesai
status	Status
Tasks
Menyimpan tugas dalam proyek.

Field	Keterangan
id	ID Task
project_id	Relasi ke Project
name	Nama Tugas
description	Deskripsi
due_date	Deadline
status	Status
Task Assignments
Menyimpan data penugasan.

Field	Keterangan
task_id	Tugas
user_id	User
assigned_at	Waktu Penugasan
Comments
Menyimpan komentar pada tugas.

Field	Keterangan
task_id	Tugas
user_id	User
comment	Isi Komentar
Teknologi yang Digunakan:
Laravel 12

PHP 8+

MySQL

Blade Template

Bootstrap / CSS

Eloquent ORM

Authentication Laravel

Kelebihan Sistem:
Antarmuka sederhana dan mudah digunakan.

Mendukung manajemen proyek dan tugas.

Terdapat fitur monitoring progres pekerjaan.

Mendukung kolaborasi melalui komentar.

Struktur database sudah terhubung menggunakan relasi Eloquent Laravel.

Kesimpulan:
Project Management System merupakan aplikasi berbasis Laravel yang digunakan untuk mengelola proyek dan tugas secara efektif. Sistem ini menyediakan fitur pengelolaan proyek, manajemen tugas, penugasan anggota, monitoring progres, autentikasi pengguna, serta komunikasi melalui komentar sehingga dapat meningkatkan produktivitas dan koordinasi dalam tim kerja.