# Activity Diagram Admin — CRM "Twins Salon"

```mermaid
flowchart TD
    %% ========== INITIAL NODE ==========
    Start([Start]) --> Login[Admin membuka halaman login]
    Login --> Input[Admin memasukkan email & password]
    Input --> ValidasiLogin{Login valid?}
    
    %% ========== DECISION: Login ==========
    ValidasiLogin -->|Ya| Dashboard[Sistem mengarahkan ke Dashboard Admin]
    ValidasiLogin -->|Tidak| ErrorLogin[Sistem menampilkan error login]
    ErrorLogin --> StopLogin([Stop])
    
    %% ========== DASHBOARD ==========
    Dashboard --> Stats[Sistem menampilkan statistik dashboard:<br/>- Booking Revenue<br/>- Total Customer/Employee<br/>- Total Services<br/>- Upcoming/Ongoing Deals<br/>- Upcoming Appointments]
    Stats --> Schedule[Sistem menampilkan jadwal hari ini & besok per lokasi]
    
    %% ========== FORK (Parallel menu options) ==========
    Schedule --> ForkMenu{FORK: Menu Manajemen}
    
    %% ---------- 1. MANAGE USERS ----------
    ForkMenu --> ManageUsers[Admin pilih Manage Users]
    ManageUsers --> UsersList[Sistem tampilkan daftar user<br/>search & paginate]
    UsersList --> UsersAction{Pilih aksi?}
    
    UsersAction -->|Create| CreateUserForm[Sistem tampilkan form<br/>name, email, password, role]
    CreateUserForm --> CreateUserSubmit[Admin submit form]
    CreateUserSubmit --> CreateUserValid{Validasi lolos?}
    CreateUserValid -->|Ya| CreateUserSuccess[Sistem buat user baru<br/>redirect dengan flash success]
    CreateUserValid -->|Tidak| CreateUserError[Sistem redirect balik dengan error]
    
    UsersAction -->|View Detail| UserDetail[Sistem tampilkan detail user<br/>& appointments user]
    UsersAction -->|Suspend| UserSuspend[Sistem suspend user<br/>User tidak bisa login]
    UsersAction -->|Activate| UserActivate[Sistem activate user kembali]
    
    %% ---------- 2. MANAGE LOCATIONS ----------
    ForkMenu --> ManageLokasi[Admin pilih Manage Locations]
    ManageLokasi --> LokasiList[Sistem tampilkan daftar lokasi<br/>Livewire, paginate, search]
    LokasiList --> LokasiAction{Pilih aksi?}
    
    LokasiAction -->|Add| LokasiAdd[Sistem tampilkan modal form<br/>name, address, status]
    LokasiAdd --> LokasiAddSubmit[Admin submit<br/>Sistem validasi & simpan]
    
    LokasiAction -->|Edit| LokasiEdit[Sistem tampilkan modal<br/>dengan data terisi]
    LokasiEdit --> LokasiEditSubmit[Admin ubah & submit<br/>Sistem update lokasi]
    
    LokasiAction -->|Delete| LokasiDelete[Sistem tampilkan modal konfirmasi]
    LokasiDelete --> LokasiDeleteConfirm[Admin konfirmasi<br/>Sistem hapus lokasi]
    
    %% ---------- 3. MANAGE PAYMENTS ----------
    ForkMenu --> ManagePayments[Admin pilih Manage Payments]
    ManagePayments --> PaymentsList[Sistem tampilkan daftar payment<br/>paginate, descending]
    PaymentsList --> PaymentsFilter[Admin filter method & status<br/>search by name/email/reference]
    PaymentsFilter --> PaymentsProof{Bukti pembayaran?}
    PaymentsProof -->|Ada| ViewProof[Sistem buka file bukti di tab baru]
    PaymentsProof -->|Tidak| NoProof[Sistem tampilkan 'No proof']
    
    %% ---------- 4. MANAGE SERVICES ----------
    ForkMenu --> ManageServices[Admin pilih Manage Services]
    ManageServices --> ServicesList[Sistem tampilkan daftar service<br/>Livewire, paginate, search]
    ServicesList --> ServicesAction{Pilih aksi?}
    
    ServicesAction -->|Create| ServiceCreate[Sistem tampilkan modal form<br/>name, desc, price, category, image,<br/>allergens, cautions, benefits, tips]
    ServiceCreate --> ServiceCreateSubmit[Admin submit<br/>Sistem generate slug & simpan]
    ServiceCreateSubmit --> ServiceNotHidden{is_hidden = false?}
    ServiceNotHidden -->|Ya| ServiceEmail[Sistem dispatch email promo<br/>ke semua customer via queue]
    ServiceNotHidden -->|Tidak| ServiceHiddenDone
    
    ServicesAction -->|Edit| ServiceEdit[Sistem tampilkan modal<br/>dengan data terisi]
    ServiceEdit --> ServiceEditSubmit[Admin ubah & submit<br/>Sistem update slug jika nama berubah]
    
    ServicesAction -->|Delete| ServiceDelete[Sistem tampilkan modal konfirmasi]
    ServiceDelete --> ServiceDeleteConfirm[Admin konfirmasi<br/>Sistem hapus service]
    
    %% ---------- 5. MANAGE DEALS ----------
    ForkMenu --> ManageDeals[Admin pilih Manage Deals]
    ManageDeals --> DealsList[Sistem tampilkan daftar deals<br/>paginate, descending start_date]
    DealsList --> DealsAction{Pilih aksi?}
    
    DealsAction -->|Create| DealCreate[Sistem tampilkan modal form<br/>name, desc, discount,<br/>start_date, end_date, is_hidden]
    DealCreate --> DealCreateSubmit[Admin submit<br/>Sistem validasi & simpan]
    
    DealsAction -->|Edit| DealEdit[Sistem tampilkan modal<br/>dengan data terisi]
    DealEdit --> DealEditSubmit[Admin ubah & submit<br/>Sistem update deal]
    
    DealsAction -->|Delete| DealDelete[Sistem tampilkan modal konfirmasi]
    DealDelete --> DealDeleteConfirm[Admin konfirmasi<br/>Sistem hapus deal]
    
    %% ---------- 6. MANAGE CATEGORIES ----------
    ForkMenu --> ManageCategories[Admin pilih Manage Categories]
    ManageCategories --> CategoriesList[Sistem tampilkan daftar kategori<br/>paginate, search]
    CategoriesList --> CategoriesAction{Pilih aksi?}
    
    CategoriesAction -->|Add| CategoryAdd[Sistem tampilkan modal form name]
    CategoryAdd --> CategoryAddSubmit[Admin submit<br/>Sistem simpan kategori]
    
    CategoriesAction -->|Edit| CategoryEdit[Sistem tampilkan modal<br/>dengan data terisi]
    CategoryEdit --> CategoryEditSubmit[Admin ubah & submit<br/>Sistem update kategori]
    
    CategoriesAction -->|Delete| CategoryDelete[Sistem tampilkan modal konfirmasi]
    CategoryDelete --> CategoryDeleteConfirm[Admin konfirmasi<br/>Sistem hapus kategori]
    
    %% ---------- 7. MANAGE APPOINTMENTS ----------
    ForkMenu --> ManageAppointments[Admin pilih Manage Appointments]
    ManageAppointments --> AppointmentsList[Sistem tampilkan daftar appointment<br/>paginate, filter default: upcoming]
    AppointmentsList --> AppointmentsFilter[Admin filter status<br/>Upcoming / Previous / Cancelled / Confirmed]
    AppointmentsFilter --> AppointmentsAction{Pilih aksi?}
    
    AppointmentsAction -->|Confirm Single| ApptConfirm[Sistem tampilkan modal konfirmasi]
    ApptConfirm --> ApptConfirmDone[Admin konfirmasi<br/>Sistem update status jadi Confirmed (2)<br/>Sistem kirim email notifikasi via queue]
    
    AppointmentsAction -->|Bulk Confirm| ApptBulk[Admin centang beberapa appointment pending]
    ApptBulk --> ApptBulkConfirm[Admin klik 'Confirm Selected (N)']
    ApptBulkConfirm --> ApptBulkModal[Sistem tampilkan modal konfirmasi]
    ApptBulkModal --> ApptBulkDone[Admin klik Confirm All<br/>Sistem update semua status jadi Confirmed<br/>Group per user & kirim 1 email per customer]
    
    AppointmentsAction -->|Cancel| ApptCancel[Sistem tampilkan modal konfirmasi]
    ApptCancel --> ApptCancelDone[Admin konfirmasi<br/>Sistem ubah status jadi Cancelled (0)]
    
    %% ========== JOIN ==========
    CreateUserSuccess --> JoinMenu
    CreateUserError --> JoinMenu
    UserDetail --> JoinMenu
    UserSuspend --> JoinMenu
    UserActivate --> JoinMenu
    
    LokasiAddSubmit --> JoinMenu
    LokasiEditSubmit --> JoinMenu
    LokasiDeleteConfirm --> JoinMenu
    
    ViewProof --> JoinMenu
    NoProof --> JoinMenu
    
    ServiceHiddenDone --> JoinMenu
    ServiceEmail --> JoinMenu
    ServiceEditSubmit --> JoinMenu
    ServiceDeleteConfirm --> JoinMenu
    
    DealCreateSubmit --> JoinMenu
    DealEditSubmit --> JoinMenu
    DealDeleteConfirm --> JoinMenu
    
    CategoryAddSubmit --> JoinMenu
    CategoryEditSubmit --> JoinMenu
    CategoryDeleteConfirm --> JoinMenu
    
    ApptConfirmDone --> JoinMenu
    ApptBulkDone --> JoinMenu
    ApptCancelDone --> JoinMenu
    
    %% ========== FINAL NODE ==========
    JoinMenu{JOIN} --> LogoutDecision{Admin ingin logout?}
    LogoutDecision -->|Ya| FinalStop([Stop])
    LogoutDecision -->|Tidak| BackToDashboard[Sistem kembali ke Dashboard]
    BackToDashboard --> ForkMenu
    
    %% ========== LEGEND ==========
    subgraph Legend
        direction LR
        L1([Initial / Final Node])
        L2{Decision / Fork / Join}
        L3[Action]
    end
    
    %% Styles
    classDef startEnd fill:#2ecc71,stroke:#27ae60,color:white,stroke-width:2px,rx:20px
    classDef action fill:#3498db,stroke:#2980b9,color:white,stroke-width:2px
    classDef decision fill:#f39c12,stroke:#e67e22,color:white,stroke-width:2px
    classDef forkJoin fill:#9b59b6,stroke:#8e44ad,color:white,stroke-width:2px
    
    class Start,StopLogin,FinalStop,ErrorLogin startEnd
    class Login,Input,Dashboard,Stats,Schedule,ManageUsers,UsersList,CreateUserForm,CreateUserSuccess,CreateUserError,UserDetail,UserSuspend,UserActivate,ManageLokasi,LokasiList,LokasiAdd,LokasiAddSubmit,LokasiEdit,LokasiEditSubmit,LokasiDelete,LokasiDeleteConfirm,ManagePayments,PaymentsList,PaymentsFilter,ViewProof,NoProof,ManageServices,ServicesList,ServiceCreate,ServiceCreateSubmit,ServiceEmail,ServiceHiddenDone,ServiceEdit,ServiceEditSubmit,ServiceDelete,ServiceDeleteConfirm,ManageDeals,DealsList,DealCreate,DealCreateSubmit,DealEdit,DealEditSubmit,DealDelete,DealDeleteConfirm,ManageCategories,CategoriesList,CategoryAdd,CategoryAddSubmit,CategoryEdit,CategoryEditSubmit,CategoryDelete,CategoryDeleteConfirm,ManageAppointments,AppointmentsList,AppointmentsFilter,ApptConfirm,ApptConfirmDone,ApptBulk,ApptBulkConfirm,ApptBulkModal,ApptBulkDone,ApptCancel,ApptCancelDone,BackToDashboard action
    class ValidasiLogin,UsersAction,LokasiAction,PaymentsProof,ServicesAction,ServiceNotHidden,DealsAction,CategoriesAction,AppointmentsAction,LogoutDecision decision
    class ForkMenu,JoinMenu,CreateUserValid forkJoin
```

