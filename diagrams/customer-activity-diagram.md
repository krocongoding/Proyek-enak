# Activity Diagram Pelanggan — CRM "Twins Salon"

```mermaid
flowchart TD
    %% ========== INITIAL NODE ==========
    Start([Start]) --> Homepage[Pelanggan membuka halaman Home (/)]

    Homepage --> HomeDisplay[Sistem menampilkan:<br/>- Hero banner & CTA<br/>- 4 Kategori Pelayanan<br/>- 3 Layanan Populer<br/>- Deals aktif (max 3)<br/>- Galeri foto]

    HomeDisplay --> AuthCheck{Pelanggan sudah punya akun?}

    %% ========== REGISTER / LOGIN ==========
    AuthCheck -->|Ya| Login[Sistem menampilkan form login<br/>email & password]
    AuthCheck -->|Tidak| Register[Sistem menampilkan form registrasi<br/>name, email, password]
    Register --> CreateUser[Sistem buat user baru (role Customer)]
    CreateUser --> VerifyEmail[Sistem kirim email verifikasi (Jetstream)]
    VerifyEmail --> Login

    Login --> LoginProcess[Pelanggan memasukkan kredensial]
    LoginProcess --> LoginValid{Login valid?}
    LoginValid -->|Ya| NavMenu{FORK: Menu Navigasi Pelanggan}
    LoginValid -->|Tidak| LoginError[Sistem tampilkan error login]
    LoginError --> StopLogin([Stop])

    %% Guest can also browse without login
    HomeDisplay --> NavMenu

    %% ========== 1. BROWSE SERVICES ==========
    NavMenu --> BrowseServices[Pelanggan buka halaman Services (/services)]
    BrowseServices --> ServicesList[Sistem tampilkan daftar service<br/>is_hidden=false, paginate 10,<br/>sorted by PriceLowToHigh]
    ServicesList --> ServicesFilter[Pelanggan dapat:<br/>- Search by name/description<br/>- Filter by kategori<br/>- Sort: Most Popular / Best Rating /<br/>  Newest / Price Low-High / Price High-Low]
    ServicesFilter --> ServiceClick{Pelanggan klik service?}
    ServiceClick -->|Ya| ViewService[Sistem arahkan ke /services/{slug}]
    ServiceClick -->|Tidak| ServicesFilter

    %% ========== 2. VIEW SERVICE DETAIL + BOOKING ==========
    ViewService --> ServiceDetail[Sistem tampilkan info lengkap:<br/>- Gambar, nama, kategori, harga (IDR)<br/>- Deskripsi, benefits, cautions<br/>- Allergens, aftercare tips]
    ServiceDetail --> AnalyticsHit[Sistem catat analytic hit (view)<br/>via AnalyticsJob (async)]

    ServiceDetail --> HiddenCheck{Service is_hidden=true<br/>& user Guest/Customer?}
    HiddenCheck -->|Ya| NotFound[Sistem tampilkan 404]
    NotFound --> StopNotFound([Stop])

    HiddenCheck -->|Tidak| BookingForm[Sistem tampilkan form booking<br/>(Livewire: adding-service-to-cart)]

    BookingForm --> SelectLocation[Pelanggan pilih lokasi/Seat<br/>(hanya lokasi aktif / status=true)]
    SelectLocation --> SelectDate[Pelanggan pilih tanggal<br/>(min: hari ini, max: +30 hari)]
    SelectDate --> UpdateSlots[Sistem update slot tersedia:<br/>- Slot dibooking orang lain → disabled<br/>- Slot di cart sendiri → disabled<br/>- Slot sudah lewat (hari ini) → disabled]
    UpdateSlots --> SelectTimeSlot[Pelanggan pilih time slot]

    SelectTimeSlot --> AddToCart[Pelanggan klik "Add to cart"]

    AddToCart --> LoginCheck2{User sudah login?}
    LoginCheck2 -->|Tidak| RedirectLogin[Redirect ke halaman login]
    RedirectLogin --> StopLogin2([Stop])

    LoginCheck2 -->|Ya| CartConflict1{Cart sudah ada item<br/>dengan time slot sama?}
    CartConflict1 -->|Ya| FlashCartError[Flash error:<br/>"You already have a service<br/>in your cart with the same time"]
    FlashCartError --> RedirectCart1[Redirect ke cart]

    CartConflict1 -->|Tidak| ApptConflict{Sudah ada appointment<br/>dengan time slot & lokasi sama?}
    ApptConflict -->|Ya| FlashApptError[Flash error:<br/>"There is an appointment<br/>with the same time"]
    FlashApptError --> RedirectCart2[Redirect ke cart]

    ApptConflict -->|Tidak| AddToCartProcess[Sistem tambahkan service ke cart<br/>(pivot: time_slot_id, date,<br/>start_time, end_time, location_id, price)]
    AddToCartProcess --> UpdateTotal[Sistem update total cart]
    UpdateTotal --> RedirectCart3[Redirect ke Cart]

    %% ========== 3. DEALS ==========
    NavMenu --> Deals[Pelanggan buka halaman Deals (/deals)]
    Deals --> DealsList[Sistem tampilkan semua deals<br/>is_hidden = false]
    DealsList --> DealsDisplay{Ada deals aktif?}
    DealsDisplay -->|Ya| DealsCards[Tampilkan kartu deals<br/>(nama, deskripsi,<br/>tombol "View Offer")]
    DealsDisplay -->|Tidak| NoDeals[Tampilkan "No Deals Found"]

    %% ========== 4. CART & CHECKOUT ==========
    NavMenu --> Cart[Pelanggan buka Cart (/dashboard/cart)]
    Cart --> CartLoad[Sistem ambil cart user (is_paid=false)]

    CartLoad --> CartEmpty{Cart kosong?}
    CartEmpty -->|Ya| CartEmptyDisplay[Tampilkan "No items in cart"]
    CartEmptyDisplay --> StopCart([Stop])

    CartEmpty -->|Tidak| CartDisplay[Sistem tampilkan tabel item:<br/>- Gambar, nama service, harga<br/>- Tanggal booking, time slot<br/>- Seat (lokasi), tombol Remove<br/><br/>Sidebar Summary: Subtotal & Total]

    CartDisplay --> RemoveAction{Pelanggan klik Remove?}
    RemoveAction -->|Ya| RemoveItem[Sistem hapus item dari pivot table<br/>Sistem hapus session unavailable_time_slots<br/>Sistem recalculate total]
    RemoveItem --> RedirectBack[Redirect back]

    RemoveAction -->|Tidak| CheckoutClick[Pelanggan klik "Checkout"]
    CheckoutClick --> CheckoutModal[Muncul modal konfirmasi checkout]

    CheckoutModal --> CheckoutConfirm{Pelanggan konfirmasi?}
    CheckoutConfirm -->|Tidak| CancelCheckout[Batal checkout]

    CheckoutConfirm -->|Ya| ValidateSlots[Sistem validasi ketersediaan time slot:<br/>Cek appointment dg date, time_slot,<br/>location yang sama]

    ValidateSlots --> SlotUnavailable{Ada slot tidak tersedia?}
    SlotUnavailable -->|Ya| SlotError[Redirect back dengan error merah<br/>unavailable_time_slots<br/>Pelanggan harus hapus item bermasalah]
    SlotError --> StopSlotError([Stop])

    SlotUnavailable -->|Tidak| PaymentModal[Redirect ke cart dengan session<br/>show_payment=true → modal pembayaran]

    %% ========== 5. PAYMENT ==========
    PaymentModal --> PaymentOptions[Modal payment tampilkan 2 opsi:<br/>QR Code & Transfer]

    PaymentOptions --> PaymentChoice{Pilih metode?}

    PaymentChoice -->|QR Code| QRPayment[Sistem tampilkan placeholder QR]
    QRPayment --> QRUpload[Pelanggan upload bukti (opsional)<br/>jpg/jpeg/png/pdf max 10MB]
    QRUpload --> QRSubmit[Pelanggan klik "Submit via QR"]

    PaymentChoice -->|Transfer| TransferInfo[Sistem tampilkan info rekening:<br/>Bank BCA, No Rek 1234567890,<br/>a.n. Salon Bliss]
    TransferInfo --> TransferRef[Pelanggan isi nomor referensi (wajib)]
    TransferRef --> TransferUpload[Pelanggan upload bukti (opsional)]
    TransferUpload --> TransferSubmit[Pelanggan klik "Submit via Transfer"]

    QRSubmit --> FinalValidate[Sistem validasi ulang time slot]
    TransferSubmit --> FinalValidate

    FinalValidate --> SlotFinalUnavailable{Slot tidak tersedia?}
    SlotFinalUnavailable -->|Ya| SlotFinalError[Redirect back dengan error]
    SlotFinalUnavailable -->|Tidak| CreateAppts[Sistem buat appointment<br/>untuk setiap service di cart<br/>(status = 1 / Pending)]

    CreateAppts --> CartPaid[Cart di-set is_paid = true]
    CartPaid --> SendEmail[Sistem kirim email notifikasi<br/>ke customer via queue<br/>(SendAppointmentConfirmationMailJob)]

    SendEmail --> DashboardSuccess[Redirect ke Dashboard<br/>dengan flash success]

    %% ========== 6. CUSTOMER DASHBOARD ==========
    NavMenu --> CustomerDashboard[Pelanggan buka Dashboard (/dashboard)]
    CustomerDashboard --> DashboardView[Sistem arahkan ke view dashboard.customer]

    DashboardView --> ManageAppts[Sistem panggil Livewire manage-appointments<br/>filter default: 'upcoming'<br/>(hanya appointment milik user login)]

    ManageAppts --> ApptsTable[Sistem tampilkan tabel appointment:<br/>Code, Service, Date, Time Slot,<br/>Seat (Lokasi), Address, Actions]

    ApptsTable --> ApptsFilter[Pelanggan filter status:<br/>- Upcoming (date>=today, status=1)<br/>- Previous (date<today, status=1)<br/>- Confirmed (status=2)<br/>- Cancelled (status=0)]

    ApptsTable --> ApptsSearch[Pelanggan search:<br/>date, appointment_code,<br/>start_time, end_time,<br/>status, service, location]

    ApptsTable --> CancelAction{Pelanggan klik Cancel<br/>pada appointment upcoming?}
    CancelAction -->|Ya| CancelModal[Muncul modal konfirmasi]
    CancelAction -->|Tidak| ApptsTable

    CancelModal --> CancelConfirm{Pelanggan konfirmasi?}
    CancelConfirm -->|Ya| CancelAppt[Sistem ubah status jadi Cancelled (0)]
    CancelConfirm -->|Tidak| CloseModal[Tutup modal]

    %% ========== JOIN ==========
    CancelAppt --> JoinNav
    CloseModal --> JoinNav
    ApptsFilter --> JoinNav
    ApptsSearch --> JoinNav
    DashboardSuccess --> JoinNav
    DealsCards --> JoinNav
    NoDeals --> JoinNav
    RedirectCart1 --> JoinNav
    RedirectCart2 --> JoinNav
    RedirectCart3 --> JoinNav
    RedirectBack --> JoinNav
    CancelCheckout --> JoinNav
    StopCart --> JoinNav

    JoinNav{JOIN} --> LogoutDecision{Pelanggan ingin logout?}
    LogoutDecision -->|Ya| FinalStop([Stop])
    LogoutDecision -->|Tidak| BackToHome[Sistem kembali ke navigasi]
    BackToHome --> NavMenu

    %% ========== LEGEND ==========
    subgraph Legend
        direction LR
        L1([Initial / Final Node])
        L2{Decision / Fork / Join}
        L3[Action / Process]
    end

    %% Styles
    classDef startEnd fill:#2ecc71,stroke:#27ae60,color:white,stroke-width:2px,rx:20px
    classDef action fill:#3498db,stroke:#2980b9,color:white,stroke-width:2px
    classDef decision fill:#f39c12,stroke:#e67e22,color:white,stroke-width:2px
    classDef forkJoin fill:#9b59b6,stroke:#8e44ad,color:white,stroke-width:2px

    class Start,StopLogin,StopLogin2,StopNotFound,StopCart,StopSlotError,FinalStop,LoginError,NotFound startEnd
    class Homepage,HomeDisplay,Login,Register,CreateUser,VerifyEmail,LoginProcess,LoginError,BrowseServices,ServicesList,ServicesFilter,ViewService,ServiceDetail,AnalyticsHit,BookingForm,SelectLocation,SelectDate,UpdateSlots,SelectTimeSlot,AddToCart,RedirectLogin,FlashCartError,FlashApptError,RedirectCart1,RedirectCart2,AddToCartProcess,UpdateTotal,RedirectCart3,Deals,DealsList,DealsCards,NoDeals,Cart,CartLoad,CartEmptyDisplay,CartDisplay,RemoveItem,RedirectBack,CheckoutClick,CheckoutModal,CancelCheckout,ValidateSlots,SlotError,PaymentModal,QRPayment,QRUpload,QRSubmit,TransferInfo,TransferRef,TransferUpload,TransferSubmit,FinalValidate,SlotFinalError,CreateAppts,CartPaid,SendEmail,DashboardSuccess,CustomerDashboard,DashboardView,ManageAppts,ApptsTable,ApptsFilter,ApptsSearch,CancelModal,CancelAppt,CloseModal,BackToHome action
    class AuthCheck,LoginValid,HiddenCheck,LoginCheck2,CartConflict1,ApptConflict,CartEmpty,RemoveAction,CheckoutConfirm,SlotUnavailable,PaymentChoice,SlotFinalUnavailable,DealsDisplay,CancelAction,CancelConfirm,LogoutDecision decision
    class NavMenu,JoinNav forkJoin
```

## Deskripsi Alur

Diagram ini menggambarkan **Activity Diagram untuk role Pelanggan (Customer)** pada CRM Salon "Twins Salon". Pelanggan memiliki peran dengan `role_id = 3`.

### Alur Utama:

| # | Alur | Halaman/Rute | Aktor |
|---|------|-------------|-------|
| 1 | **Homepage** | `/` | Guest, Customer |
| 2 | **Register/Login** | `/register`, `/login` | Guest |
| 3 | **Browse Services** | `/services` | Guest, Customer |
| 4 | **View Service Detail + Booking** | `/services/{slug}` | Guest, Customer |
| 5 | **Deals** | `/deals` | Guest, Customer |
| 6 | **Cart & Checkout** | `/dashboard/cart` | Customer (login) |
| 7 | **Payment (QR / Transfer)** | `/dashboard/cart` | Customer (login) |
| 8 | **Customer Dashboard** | `/dashboard` | Customer (login) |

### Komponen Livewire yang Digunakan:
- **`customer-services-view`** — Browse & filter services
- **`adding-service-to-cart`** — Form booking (pilih lokasi, tanggal, time slot)
- **`manage-appointments`** — Daftar appointment & cancel (filter: Customer)

### Skenario Penting:

#### Booking (Add to Cart):
1. Pilih **Lokasi** (Seat) → hanya lokasi aktif
2. Pilih **Tanggal** → min: hari ini, max: +30 hari
3. Pilih **Time Slot** → slot yang sudah dibooking/ di cart/ sudah lewat akan _disabled_
4. Klik **"Add to cart"**
5. Validasi login, duplikasi slot, appointment conflict
6. Jika lolos → redirect ke Cart

#### Checkout & Payment:
1. Lihat cart → klik **Checkout**
2. Konfirmasi checkout
3. Validasi ketersediaan time slot
4. Pilih metode pembayaran: **QR Code** atau **Transfer**
5. Upload bukti (opsional), isi referensi (wajib untuk Transfer)
6. Submit → appointment dibuat (status Pending), email notifikasi dikirim via queue

#### Dashboard Customer:
- Melihat appointment milik sendiri (dipaksa sistem)
- Filter: Upcoming, Previous, Confirmed, Cancelled
- Search berdasarkan date, appointment_code, dll
- Cancel appointment sendiri (hanya status upcoming)

