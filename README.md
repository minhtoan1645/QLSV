# HeThongQLSV

HeThongQLSV la mot ung dung quan ly sinh vien don gian gom frontend HTML/CSS/JavaScript thuan va backend PHP thuan cung MySQL.

## Tong quan nhanh

- Frontend: file tinh trong `public/`
- Backend API: `api/`
- CSDL: `database/schema.sql`
- Postman collection: `postman/`
- Docker: `Dockerfile`

Project khong dung Node.js, khong dung Java, khong dung Composer, khong dung framework PHP.

## Cau truc thu muc

```text
.
|-- api/
|   |-- config/
|   |   `-- database.php          # doc cau hinh DB tu bien moi truong/.env
|   |-- controllers/              # xu ly API theo role
|   |-- core/                     # router, DB, response, env, storage
|   `-- index.php                 # entrypoint API
|-- database/
|   `-- schema.sql                # tao DB, bang va seed data
|-- postman/
|   |-- QuanLySinhVien.postman_collection.json
|   `-- QuanLySinhVien.local.postman_environment.json
|-- public/
|   |-- css/
|   |-- images/
|   |-- js/
|   |-- pages/
|   `-- uploads/                  # file upload local
|-- scripts/
|   `-- setup-local-db.php        # import schema bang PHP, khong can mysql CLI
|-- .env                          # cau hinh local mac dinh
|-- .env.example                  # mau cau hinh
|-- Dockerfile
`-- index.php                     # redirect ve trang login
```

## Cong nghe dang dung

- PHP 8.x
- MySQL / MariaDB
- HTML/CSS/JavaScript thuan
- `fetch()` cho frontend API calls
- Session-based authentication
- Upload file local, co ho tro GCS neu bat env phu hop

## Dependency thuc te

Project khong co `package.json`, `composer.json`, `pom.xml`, `build.gradle`.

Ban chi can:

- PHP co cac extension: `PDO`, `pdo_mysql`, `session`, `curl`, `fileinfo`, `mbstring`, `zip`
- MySQL hoac MariaDB dang chay

Khong can:

- Node.js
- JDK
- Composer

Docker la tuy chon.

## Bien moi truong ho tro

Project da ho tro doc `.env` va `.env.local`.

### Bat buoc cho local

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=quan_ly_sinh_vien
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
STORAGE_DRIVER=local
```

### Tuy chon

```env
# Neu muon dung DSN tu viet
DB_DSN=

# Neu deploy Cloud SQL socket
DB_SOCKET=

# Neu session mac dinh cua PHP khong ghi duoc
SESSION_SAVE_PATH=

# Them CORS origin local neu can
ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5500

# Neu dung Google Cloud Storage
STORAGE_DRIVER=gcs
GCS_BUCKET=
```

## Tai khoan seed mac dinh

- Admin: `admin / 123456`
- Giang vien: `gv_anh / 123456`
- Giang vien: `gv_binh / 123456`
- Sinh vien: `sv01 / 123456`
- Sinh vien: `sv02 / 123456`
- Sinh vien: `sv03 / 123456`

## Cach chay local duoc khuyen nghi

### 1. Kiem tra PHP

```powershell
php -v
php -m
```

Can co `pdo_mysql`.

### 2. Kiem tra MySQL dang chay

```powershell
Get-Service mysql
```

Neu service chua chay:

```powershell
Start-Service mysql
```

### 3. Tao hoac cap nhat file `.env`

Neu chua co:

```powershell
Copy-Item .env.example .env
```

Mac dinh project dang de local:

- host `127.0.0.1`
- port `3306`
- user `root`
- password rong

Neu may ban khac, sua file `.env`.

### 4. Import database

Cach de nhat, khong can `mysql` CLI:

```powershell
php scripts\setup-local-db.php
```

Script se:

- drop database cu neu co
- tao database `quan_ly_sinh_vien`
- tao bang
- seed du lieu mau

### 5. Chay web local

```powershell
php -S 127.0.0.1:8000 -t .
```

Mo trinh duyet:

- Trang chinh: `http://127.0.0.1:8000/`
- API health: `http://127.0.0.1:8000/api/health`

### 6. Dang nhap

Dung tai khoan seed o tren.

## Cac lenh kiem tra nhanh

### Health check

```powershell
Invoke-WebRequest -UseBasicParsing http://127.0.0.1:8000/api/health
```

### Test login admin

```powershell
Invoke-WebRequest `
  -UseBasicParsing `
  -Method POST `
  -Uri http://127.0.0.1:8000/api/auth/login `
  -ContentType "application/json" `
  -Body '{"ten_dang_nhap":"admin","mat_khau":"123456"}'
```

## Postman

Da cap nhat env local thanh:

```text
http://127.0.0.1:8000/api
```

Su dung:

- `postman/QuanLySinhVien.postman_collection.json`
- `postman/QuanLySinhVien.local.postman_environment.json`

## Docker

Project co `Dockerfile` cho PHP 8.2 Apache va mo cong `8080`.

Neu may co Docker:

```powershell
docker build -t qlsv-local .
docker run --rm -p 8080:8080 qlsv-local
```

Luu y: Dockerfile chi lo web server/PHP. Ban van can cau hinh MySQL phu hop qua `.env` hoac env runtime.

## Van de da phat hien va da sua

### 1. `api/config/database.php`

Truoc day file nay hardcode Cloud SQL:

- DSN `mysql:unix_socket=/cloudsql/...`
- user `qlsv-db`
- password cloud

He qua:

- local bi `Access denied`
- project khong the chay duoc tren MySQL local binh thuong

Da sua:

- uu tien doc `DB_DSN` / `DB_SOCKET`
- neu khong co thi fallback local `127.0.0.1:3306`
- doc `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_CHARSET` tu `.env`

### 2. `api/index.php`

Truoc day `session_start()` phu thuoc vao `session.save_path` cua PHP. Tren may local nay no tro den `C:\xampp\tmp` va bi `Permission denied`.

Da sua:

- neu path session hien tai khong ghi duoc, app tu chuyen sang `storage/sessions` trong project
- bo sung them mot so local CORS origins thong dung

### 3. `postman/QuanLySinhVien.local.postman_environment.json`

Truoc day file local lai tro toi URL production.

Da sua thanh:

- `http://127.0.0.1:8000/api`

## Ghi chu quan trong

- File `api/controllers/StudentApiController.php` co doc bang `thoi_khoa_bieu`, nhung `database/schema.sql` hien khong tao bang nay.
- Do do API chi tiet lop van chay binh thuong vi code da `try/catch`, nhung phan thoi khoa bieu se tra mang rong.
- Day khong phai blocker cho local run.

## Ket qua kiem tra tren may hien tai

Da xac nhan:

- `php -v`: co PHP 8.0.30
- `php -m`: co `PDO` va `pdo_mysql`
- service `mysql`: dang running
- `node`: khong co trong `PATH`, nhung khong can cho project nay
- `java`: co JDK 21, nhung khong duoc su dung
- `docker`: khong co trong `PATH`, chi anh huong neu muon chay bang Docker

Da smoke test thanh cong:

- `GET /api/health`
- `POST /api/auth/login`
- `GET /api/auth/me`
- `GET /api/admin/stats`
- `GET /api/teacher/classes`
- `GET /api/teacher/classes/1/students`
- `GET /api/student/my-classes`
- `GET /api/student/classes/1`

## Neu van khong chay

### Loi ket noi DB

Kiem tra `.env`:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USER=root
DB_PASS=
DB_NAME=quan_ly_sinh_vien
```

Sau do chay lai:

```powershell
php scripts\setup-local-db.php
```

### Loi session

Neu PHP van bao loi session path, them vao `.env`:

```env
SESSION_SAVE_PATH=E:/BaiTap/qlsv-sessions
```

Va tao thu muc do neu can.

### Loi upload file

Kiem tra cac thu muc:

- `public/uploads/bai_nop`
- `public/uploads/bai_tap`
- `public/uploads/tai_lieu`

Can dam bao PHP co quyen ghi.

## Lenh chay nhanh dung ngay

```powershell
php scripts\setup-local-db.php
php -S 127.0.0.1:8000 -t .
```

Sau do mo `http://127.0.0.1:8000/`.


## Test Git Branch 

abcdef
ghjkl;
qưer
tyui