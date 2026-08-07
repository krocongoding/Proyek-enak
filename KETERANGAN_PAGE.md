# 📄 Keterangan Setiap Halaman - Aplikasi CRM Twins Salon

---

## 1. Halaman Home (Halaman Utama) `/`

**Keterangan Halaman Home (Landing Page):**
1) Halaman home muncul pertama kali ketika pengguna membuka website Twins Salon.
2) Menampilkan **navbar** di bagian atas dengan logo, menu navigasi (Home, Services, Deals, Cart), tombol Login/Register.
3) Menampilkan **hero banner** dengan gambar latar salon, judul "Temukan kesempurnaan mu dengan pengalaman salon yang nyaman di Twins Salon", deskripsi singkat, dan dua tombol CTA: "Booking sekarang" dan "Cari pelayanan".
4) Menampilkan **Kategori Pelayanan** berupa 4 kategori: Rambut, Kuku, Kulit, dan Makeup dengan gambar masing-masing.
5) Menampilkan **Pelayanan Populer** (Popular Services) yang diambil dari data service dengan card yang menampilkan gambar, nama, deskripsi, harga, dan tombol "Add to Cart".
6) Menampilkan **Offers / Deals** yaitu daftar promo/diskon yang sedang aktif.
7) Menampilkan **Gallery** berisi 6 foto galeri salon.
8) Menampilkan **Limited Offer Banner** di bagian bawah (fixed) berupa promo diskon terbatas dengan tombol "Claim offer".
9) Menampilkan **Footer** berisi logo, alamat salon, email, nomor telepon, link ke layanan (Hair, Nails, Skin, Makeup), dan copyright.

---

## 2. Halaman Login `/login`

**Keterangan Form Login:**
1) Halaman login muncul ketika pengguna menekan tombol "Login" atau mengakses route `/login`.
2) Terdapat **logo aplikasi** di bagian atas form.
3) Admin/Customer mengisi **Email** pada kolom yang tersedia.
4) Admin/Customer mengisi **Password** pada kolom yang tersedia.
5) Terdapat checkbox **Remember me** agar session tetap tersimpan.
6) Terdapat link **"Forgot your password?"** untuk mereset password.
7) Admin/Customer menekan tombol **"Log in"** untuk mengirimkan data login.
8) Apabila **berhasil login**, pengguna akan diarahkan ke halaman **Dashboard** sesuai role-nya (Admin/Employee/Customer).
9) Apabila **gagal login** (email/password salah), akan muncul pesan error dan tetap di halaman login.
10) Terdapat link **"Create an Account"** untuk navigasi ke halaman registrasi.

---

## 3. Halaman Register `/register`

**Keterangan Form Register:**
1) Halaman register muncul ketika pengguna menekan tombol "Create an Account" di halaman login atau mengakses route `/register`.
2) Customer mengisi **Name** (nama lengkap).
3) Customer mengisi **Email** yang valid.
4) Customer mengisi **Password** (minimal 8 karakter).
5) Customer mengisi **Confirm Password** untuk konfirmasi password.
6) Jika fitur Terms & Privacy Policy diaktifkan, customer harus menyetujui syarat dan ketentuan.
7) Customer menekan tombol **"Register"** untuk mendaftar.
8) Apabila berhasil, customer akan login otomatis dan diarahkan ke dashboard.
9) Apabila gagal (email sudah terdaftar, password tidak cocok), akan muncul validation error.
10) Terdapat link **"Already registered?"** untuk kembali ke halaman login.

---

## 4. Halaman Forgot Password `/forgot-password`

**Keterangan Form Lupa Password:**
1) Halaman ini muncul ketika pengguna mengklik link "Forgot your password?" di halaman login.
2) Pengguna memasukkan **Email** yang terdaftar.
3) Sistem akan mengirimkan **email reset password link** ke email tersebut.
4) Apabila berhasil, muncul pesan sukses "We have emailed your password reset link."
5) Tombol **"Email Password Reset Link"** untuk mengirim permintaan.

---

## 5. Halaman Reset Password `/reset-password/{token}`

**Keterangan Form Reset Password:**
1) Halaman ini diakses melalui link yang dikirimkan ke email pengguna.
2) Token reset password sudah tersembunyi di dalam form (hidden input).
3) Pengguna mengisi **Email** yang terdaftar.
4) Pengguna mengisi **Password** baru.
5) Pengguna mengisi **Confirm Password** untuk konfirmasi.
6) Tombol **"Reset Password"** untuk menyimpan password baru.
7) Apabila berhasil, password akan diubah dan pengguna bisa login dengan password baru.

---

## 6. Halaman Confirm Password `/confirm-password`

**Keterangan Halaman Konfirmasi Password:**
1) Halaman ini adalah area aman yang membutuhkan konfirmasi password sebelum mengakses fitur sensitif.
2) Pengguna memasukkan **Password** saat ini.
3) Tombol **"Confirm"** untuk memverifikasi.
4) Berguna untuk mengakses area profil yang sensitif.

---

## 7. Halaman Two-Factor Challenge `/two-factor-challenge`

**Keterangan Halaman Two-Factor Authentication:**
1) Halaman ini muncul jika pengguna mengaktifkan fitur Two-Factor Authentication (2FA) di profil.
2) Pengguna dapat memasukkan **authentication code** dari aplikasi authenticator (Google Authenticator, dll).
3) Alternatifnya, pengguna dapat memasukkan **recovery code** jika tidak memiliki akses ke aplikasi authenticator.
4) Terdapat tombol toggle antara "Use a recovery code" dan "Use an authentication code".
5) Tombol **"Log in"** untuk memverifikasi kode dan masuk ke sistem.

---

## 8. Halaman Verify Email `/email/verify`

**Keterangan Halaman Verifikasi Email:**
1) Halaman ini muncul setelah registrasi jika fitur verifikasi email diaktifkan.
2) Menampilkan pesan bahwa link verifikasi telah dikirim ke email pengguna.
3) Tombol **"Resend Verification Email"** untuk mengirim ulang link verifikasi.
4) Link **"Edit Profile"** untuk mengubah profil.
5) Tombol **"Log Out"** untuk keluar.

---

## 9. Halaman Services (Daftar Pelayanan) `/services`

**Keterangan Halaman Services:**
1) Halaman ini menampilkan semua **layanan/pelayanan** yang tersedia di Twins Salon.
2) Terdapat **search bar** untuk mencari layanan berdasarkan nama.
3) Terdapat **filter kategori** (Rambut, Kuku, Kulit, Makeup) di sidebar kiri untuk menyaring layanan berdasarkan kategori.
4) Terdapat **sorting dropdown** untuk mengurutkan layanan berdasarkan:
   - Most Popular (Terpopuler)
   - Best Rating (Rating Terbaik)
   - Newest (Terbaru)
   - Price: Low to High (Harga Terendah)
   - Price: High to Low (Harga Tertinggi)
5) Layanan ditampilkan dalam bentuk **card** yang berisi gambar, nama, deskripsi, harga, dan tombol **"Add to Cart"**.
6) Terdapat **pagination** untuk menavigasi halaman layanan.
7) Setiap card dapat diklik untuk melihat detail layanan.

---

## 10. Halaman View Service (Detail Pelayanan) `/services/{slug}`

**Keterangan Halaman Detail Service:**
1) Halaman ini menampilkan **detail lengkap** dari suatu layanan.
2) Menampilkan **gambar layanan** di sebelah kiri.
3) Menampilkan **nama layanan**, **kategori**, dan **harga**.
4) Menampilkan **deskripsi layanan**.
5) Menampilkan **Benefits** (manfaat) dari layanan jika ada.
6) Menampilkan **Cautions** (peringatan/pantangan) jika ada.
7) Menampilkan **Allergens** (alergen) jika ada.
8) Menampilkan **After Care Tips** (tips perawatan setelahnya) jika ada.
9) Terdapat **form booking appointment** (Add to Cart) yang terdiri dari:
   - **Select Seat** (pilih lokasi/cabang)
   - **Select a date** (pilih tanggal - maksimal H+30)
   - **Time Slots** (pilih slot waktu yang tersedia)
   - Tombol **"Add to cart"** untuk memasukkan ke keranjang.
10) Jika yang mengakses adalah **Admin/Employee**, akan muncul tombol **"Manage"** untuk mengedit layanan dari dashboard.
11) Jika yang mengakses adalah **Admin/Employee**, akan muncul **tabel Analytics Insights** yang berisi:
    - Jumlah views (minggu lalu, bulan lalu, total)
    - Jumlah appointments (minggu lalu, bulan lalu, total)
    - Revenue/pendapatan (minggu lalu, bulan lalu, total)
    - Persentase perubahan (naik/turun)
    - Most Popular Time Slots (slot waktu terpopuler)

---

## 11. Halaman Deals (Promo) `/deals`

**Keterangan Halaman Deals:**
1) Halaman ini menampilkan semua **penawaran/deals/promo** yang tersedia.
2) Setiap deal ditampilkan dalam bentuk **card** yang berisi:
   - Nama deal
   - Deskripsi deal
   - Tombol **"View Offer"**
3) Hanya deal dengan status **visible** (`is_hidden = false`) yang ditampilkan.
4) Jika tidak ada deal, akan muncul pesan "No Deals Found".

---

## 12. Halaman Cart (Keranjang) `/dashboard/cart`

**Keterangan Halaman Cart:**
1) Halaman ini hanya bisa diakses oleh customer yang sudah login.
2) Menampilkan daftar **layanan yang sudah ditambahkan** ke keranjang dalam bentuk tabel.
3) Tabel menampilkan: **Service** (gambar + nama), **Price** (harga), **Date** (tanggal booking), **Time Slot** (slot waktu), **Seat** (lokasi).
4) Terdapat tombol **"Remove"** untuk menghapus item dari keranjang.
5) Jika ada **time slot yang tidak tersedia**, akan muncul alert merah dengan daftar slot yang bermasalah.
6) Di sisi kanan terdapat **ringkasan pesanan** (Summary) berisi subtotal dan total harga.
7) Tombol **"Checkout"** untuk melanjutkan ke proses checkout.
8) **Modal konfirmasi checkout** akan muncul dengan tombol "Confirm" dan "Cancel".
9) Setelah checkout, muncul **modal pembayaran** dengan dua metode:
   - **QR Code**: Menampilkan QR code untuk scan, upload bukti pembayaran (opsional), tombol "Submit via QR".
   - **Transfer**: Informasi rekening bank (BCA), input nomor referensi transfer, upload bukti (opsional), tombol "Submit via Transfer".

---

## 13. Halaman Dashboard (Customer) `/dashboard`

**Keterangan Dashboard Customer:**
1) Halaman ini adalah halaman utama dashboard untuk role **Customer**.
2) Menampilkan **sidebar** dengan menu navigasi.
3) Menampilkan **Manage Appointments** (livewire) yang berisi daftar appointment customer.
4) Customer dapat melihat appointment **Upcoming**, **Confirmed**, **Previous**, dan **Cancelled** melalui filter dropdown.
5) Customer dapat **membatalkan appointment** yang masih upcoming.

---

## 14. Halaman Dashboard (Admin/Employee) `/dashboard`

**Keterangan Dashboard Admin/Employee:**
1) Halaman ini adalah halaman utama dashboard untuk role **Admin** dan **Employee**.
2) Menampilkan **sidebar** dengan menu navigasi lengkap.
3) Menampilkan **statistics cards** berisi:
   - **Booking Revenue This Month** (pendapatan booking bulan ini)
   - **Monthly Revenue Change** (persentase perubahan pendapatan bulanan)
   - **Total Customers** (jumlah total pelanggan)
   - **Total Employees** (jumlah total karyawan)
   - **Total Services** (jumlah total layanan)
   - **Active Services** (jumlah layanan aktif)
   - **Upcoming Deals** (jumlah deal yang akan datang)
   - **Ongoing Deals** (jumlah deal yang sedang berlangsung)
   - **Upcoming Appointments** (jumlah appointment mendatang)
4) Menampilkan **jadwal hari ini dan besok** per lokasi/cabang menggunakan komponen `x-day-schedule`.
5) Menampilkan **Manage Appointments** untuk melihat daftar appointment.

---

## 15. Halaman Manage Users (Kelola Pengguna) `/dashboard/manage/users` (Admin Only)

**Keterangan Halaman Manage Users:**
1) Halaman ini hanya bisa diakses oleh **Admin**.
2) Menampilkan tabel daftar **seluruh pengguna** (Admin, Employee, Customer).
3) Setiap baris menampilkan: **ID**, **User** (foto, nama, email, no telepon), **Status** (Active/Suspended), **Role** (Admin/Employee/Customer), **Actions**.
4) Terdapat **search bar** untuk mencari pengguna.
5) Admin dapat **Suspend** (nonaktifkan) atau **Activate** (aktifkan) akun pengguna.
6) Admin dapat **melihat detail customer** dengan mengklik tombol "View".
7) Admin dapat **membuat user baru** melalui halaman `/dashboard/manage/users/create` dengan form:
   - Name, Email, Password, Confirm Password, Role (Employee/Customer).

---

## 16. Halaman Show User (Detail Pengguna) `/dashboard/manage/users/{id}` (Admin Only)

**Keterangan Halaman Detail User:**
1) Halaman ini menampilkan **detail lengkap** dari seorang customer.
2) Informasi yang ditampilkan: foto profil, nama, role, nomor telepon, email.
3) Menampilkan **status akun** (Active/Inactive) dan **tanggal bergabung**.
4) Menampilkan **riwayat appointment**:
   - Last Appointment (layanan terakhir)
   - Last Appointment Date
   - Last Purchase, Last Purchase Date, Last Purchase Amount (dapat di-expand)
   - Total Purchases
   - Last Cancellation
5) Terdapat tombol **"Show Full Information"** untuk menampilkan info tambahan.
6) Menampilkan daftar **appointment customer** dengan livewire.

---

## 17. Halaman Manage Locations (Kelola Lokasi/Seat) `/dashboard/manage/locations` (Admin Only)

**Keterangan Halaman Manage Locations:**
1) Halaman ini hanya bisa diakses oleh **Admin**.
2) Menampilkan tabel daftar **lokasi/cabang/seat** yang tersedia.
3) Setiap baris menampilkan: **ID**, **Name** (nama lokasi), **Address** (alamat), **Is Operating** (status operasional), **Actions**.
4) Terdapat **search bar** untuk mencari lokasi.
5) Admin dapat **Create** lokasi baru melalui modal dengan form:
   - Name, Address, Is Operating (checkbox).
6) Admin dapat **Edit** lokasi yang sudah ada.
7) Admin dapat **Delete** lokasi dengan konfirmasi.

---

## 18. Halaman Manage Appointments (Kelola Appointment) `/dashboard/manage/appointments`

**Keterangan Halaman Manage Appointments:**
1) Halaman ini bisa diakses oleh **Admin** dan **Employee**.
2) Menampilkan tabel daftar **semua appointment** dari semua customer.
3) Setiap baris menampilkan: **Code** (kode unik appointment), **Service** (nama layanan), **Date**, **Time Slot**, **Seat**, **Customer** (nama, no telepon, email), **Actions**.
4) Terdapat **search bar** untuk mencari appointment.
5) Terdapat **filter dropdown** untuk memfilter appointment berdasarkan:
   - **Upcoming** (akan datang)
   - **Previous** (sebelumnya/selesai)
   - **Cancelled** (dibatalkan)
   - **Confirmed** (dikonfirmasi)
6) **Admin** dapat melakukan **Bulk Confirmation** (konfirmasi multiple appointments sekaligus) dengan mencentang checkbox.
7) **Admin** dapat mengkonfirmasi appointment satu per satu dengan tombol **"Confirm"** (mengubah status).
8) **Admin/Employee** dapat **membatalkan appointment** dengan tombol **"Cancel"**.
9) Konfirmasi dan pembatalan menggunakan modal dialog.
10) Jika melakukan **Bulk Confirmation**, customer akan menerima satu email berisi semua detail appointment yang dikonfirmasi.

---

## 19. Halaman Manage Services (Kelola Layanan) `/dashboard/manage/services`

**Keterangan Halaman Manage Services:**
1) Halaman ini bisa diakses oleh **Admin** dan **Employee**.
2) Menampilkan tabel daftar **semua layanan**.
3) Setiap baris menampilkan: **ID**, **Service** (nama), **Photo** (gambar), **Description**, **Price**, **Category**, **Visibility** (Visible/Hidden), **Actions**.
4) Terdapat **search bar** untuk mencari layanan.
5) Admin/Employee dapat **Create** layanan baru melalui modal dengan form lengkap:
   - Name, Description, Price, Category, Allergens, Cautions, Benefits, Aftercare Tips, Notes, Is Hidden (checkbox), Image (upload file).
6) Admin/Employee dapat **Edit** layanan yang sudah ada.
7) Admin/Employee dapat **Delete** layanan dengan konfirmasi.
8) Terdapat tombol **"View"** untuk melihat halaman detail layanan.
9) Layanan bisa diatur **visibilitasnya** (Hidden/Visible) dari customer.

---

## 20. Halaman Manage Deals (Kelola Promo) `/dashboard/manage/deals`

**Keterangan Halaman Manage Deals:**
1) Halaman ini bisa diakses oleh **Admin** dan **Employee**.
2) Menampilkan tabel daftar **semua deals/promo**.
3) Setiap baris menampilkan: **ID**, **Name**, **Description**, **Discount** (persentase diskon), **Date Start** (tanggal mulai), **Date End** (tanggal berakhir), **Is Hidden**, **Actions**.
4) Terdapat **search bar** untuk mencari deals.
5) Admin/Employee dapat **Create** deal baru melalui modal dengan form:
   - Name, Description, Date Start, Date End, Discount Percentage, Is Hidden (checkbox).
6) Admin/Employee dapat **Edit** deal yang sudah ada.
7) Admin/Employee dapat **Delete** deal dengan konfirmasi.

---

## 21. Halaman Manage Categories (Kelola Kategori) `/dashboard/manage/categories`

**Keterangan Halaman Manage Categories:**
1) Halaman ini bisa diakses oleh **Admin** dan **Employee**.
2) Menampilkan tabel daftar **semua kategori** layanan.
3) Setiap baris menampilkan: **ID**, **Name**, **Actions**.
4) Terdapat **search bar** untuk mencari kategori.
5) Admin/Employee dapat **Create** kategori baru melalui modal dengan form Name.
6) Admin/Employee dapat **Edit** kategori yang sudah ada.
7) Admin/Employee dapat **Delete** kategori dengan konfirmasi.

---

## 22. Halaman Manage Payments (Kelola Pembayaran) `/dashboard/manage/payments` (Admin Only)

**Keterangan Halaman Manage Payments:**
1) Halaman ini hanya bisa diakses oleh **Admin**.
2) Menampilkan tabel daftar **semua pembayaran** yang masuk.
3) Setiap baris menampilkan: **ID**, **Customer** (nama + email), **Method** (QR/Transfer), **Reference Code**, **Amount**, **Status** (Paid/Pending/Rejected), **Proof** (bukti pembayaran), **Date**.
4) Terdapat **search bar** untuk mencari berdasarkan nama customer, email, atau reference code.
5) Terdapat **filter Method**: All Methods, QR, Transfer.
6) Terdapat **filter Status**: All Status, Paid, Pending, Rejected.
7) Bukti pembayaran berupa **gambar** akan ditampilkan sebagai thumbnail yang bisa diklik untuk melihat full-size.
8) Bukti pembayaran berupa **PDF** akan ditampilkan sebagai link untuk diunduh/dilihat.

---

## 23. Halaman Profile `/profile`

**Keterangan Halaman Profile:**
1) Halaman ini bisa diakses oleh **semua role yang sudah login**.
2) Menampilkan beberapa section:
   - **Update Profile Information**: Mengubah nama, email, dan foto profil.
   - **Update Password**: Mengubah password lama ke password baru.
   - **Two Factor Authentication**: Mengaktifkan/menonaktifkan 2FA.
   - **Logout Other Browser Sessions**: Keluar dari session perangkat lain.
   - **Delete Account**: Menghapus akun (jika fitur diaktifkan).

---

## 24. Halaman Create Services `/dashboard/manage/services/create`

**Keterangan Halaman Create Service:**
1) Halaman ini bisa diakses oleh **Admin** dan **Employee**.
2) Menampilkan komponen Livewire `create-service` untuk membuat layanan baru.
3) Form yang tersedia: Name, Description, Price, Category, Duration, Allergens, Cautions, Benefits, Aftercare Tips, Notes, Is Hidden, Image.

---

## 25. Halaman Create User `/dashboard/manage/users/create` (Admin Only)

**Keterangan Halaman Create User:**
1) Halaman ini hanya bisa diakses oleh **Admin**.
2) Form untuk membuat user baru secara manual.
3) Input: Name, Email, Password, Confirm Password, Role (Employee/Customer).
4) Tombol **"Create User"** untuk menyimpan.

---

## Ringkasan Hak Akses Berdasarkan Role

| Halaman | Admin | Employee | Customer | Guest |
|---------|-------|----------|----------|-------|
| Home `/` | ✅ | ✅ | ✅ | ✅ |
| Services `/services` | ✅ | ✅ | ✅ | ✅ |
| View Service `/services/{slug}` | ✅ | ✅ | ✅ | ✅ |
| Deals `/deals` | ✅ | ✅ | ✅ | ✅ |
| Login/Register/Forgot Password | ✅ | ✅ | ✅ | ✅ |
| Dashboard `/dashboard` (Admin/Employee) | ✅ | ✅ | ❌ | ❌ |
| Dashboard `/dashboard` (Customer) | ❌ | ❌ | ✅ | ❌ |
| Cart `/dashboard/cart` | ❌ | ❌ | ✅ | ❌ |
| Manage Users | ✅ | ❌ | ❌ | ❌ |
| Manage Locations | ✅ | ❌ | ❌ | ❌ |
| Manage Payments | ✅ | ❌ | ❌ | ❌ |
| Manage Appointments | ✅ | ✅ | ❌ | ❌ |
| Manage Services | ✅ | ✅ | ❌ | ❌ |
| Manage Deals | ✅ | ✅ | ❌ | ❌ |
| Manage Categories | ✅ | ✅ | ❌ | ❌ |
| Profile | ✅ | ✅ | ✅ | ❌ |

