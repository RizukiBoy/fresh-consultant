# Fresh Consultant Wordpress Theme
Custom Wordpress theme untuk situs fresh consultant. Meliputi landing page, halaman pelatihan sertifikasi, dan halaman pendaftaran pelatihan.

# Requirement
- Wordpress 6.x
- PHP 7.4+

- # Instalasi
- Copy folder theme ke **wp-content/themes/**
- atau via git : cd wp-content/themes/, lalu **git clone**
- buka wp-admin, klik **Appearance -> Themes** lalu aktifkan theme inii
- lalu, import content pada folder **content/sertifikasi-export.xml** ke **Tools-> import -> Wordpress**
- Copy manual folder **wp-content/uploads** untuk media.
- Buka **Settings -> Permalinks**, lalu pilih **Post name** dan klik **Save Changes** untuk mengaktifkan menu **Sertifikasi** di halaman wp-admin
- Konten pada sertifikasi dapat dikelola melalui menu **Sertifikasi** pada wp-admin (Tambah/edit judul, deskripsi, foto, dan buka meta box dropdown untuk field yang lain)

# Landing page
1. Navbar
Menggunakan logo custom, navigation bar, tombol search bawaan wordpress dan button hubungi kami.
a. Logo di buat menggunakan figma
b. Navigation bar terdapat pelatihan dengan sub-menu yang saya samakan dengan yang ada di desain 1.2 dengan konsep dropdown menu
(Overview, Kurikulum, Persyaratan, Fasilitas, training method, jadwal)
c. Button “Hubungi kami” saya asumsikan mengarah ke page kontak
d. AI membantu saya dalam melakukan konfigurasi langsung dari file themenya, dengan beberapa prompt untuk mengatur tata letak, dan posisi
button “hubungi kami” yang harus ada didalam hamburger menu (menu yang tampil ketika website dalam mode tablet/mobile).
2. Hero section Menggunakan background image, dan navbar harus collapse dengan posisi absolute diatas background image.
a. Menggunakan h6 dan h3 untuk typography
b. Button Daftar sekarang saya arahkan ke section dibawahnya, di trigger menggunakan id dari section tersebut
3. Search bar component
Menggunakan custom design dari awal untuk section ini. Menambahkan filtering disesuaikan dengan referensi desain namun belum berfungsi (dari sisi UI/UX
sudah bisa digunakan). Saya menggunakan AI untuk melakukan proses kustomisasi component ini dari awal. Saya tambahkan margin ber value minus(-40px) agar komponen ini dapat naik dan sedikit collapse di antara hero section
4. Sertifikasi section
Section ini saya buat dengan grid 3 colums dan telah terkonfigurasi agar dapat ditambahkan dari wp-admin. Saya menggunakan AI untuk generate dan melakukan konfigurasi agar content dapat diedit dari wp-admin
a. Data pada sertifikasi dapat di tambah/ di edit langsung melalui wp-admin,
terdapat menu sertifikasi dan dapat mengisi datanya disana
5. Pagination
Saya set pagination dengan limit=6 agar pagination terlihat dan berfungsi tanpa banyak data yang harus diinput. Total ada 7 data, 6 data di page 1 dan 1 data berada pada page-2
a. Desain yang saya gunakan adalah numeric-pagination untuk paginasi berdasarkan nomor. Saya generate ini mengunakan prompt AI untuk
menyesuaikan desainnya
6. Footer
Saya mengkonfigurasi footer berbentuk 3 column untuk memisahkan komponennya. Saya menggunakan bantuan AI untuk mengatur komponen dan tata letaknya. Saya sesuikan isinya dengan referensi desain

# Halaman sertifikasi pelatihan
1. Hero section
Saya menggunakan hero section dengan 2 column untuk memisahkan typography dan section image. Saya menggunakan AI untuk mengelola tata
letaknya.
a. Button daftar pelatihan saya arahkan ke form pendaftaran di page ini.
2. Sub-navigation component
Saya berasumsi bahwa komponen ini adalah representasi dari sub-menu yang
ada di pelatihan. Komponen ini dapat berfungsi dan ketika di klik akan mengarah ke section yang sesuai. Saya menggunakan AI untuk mengatur tata letaknya
3. Menggunakan dropdown untuk mengatur agar komponen dapat di perlihatkan atau di tutup. Default nya berada di overview dan ketika di klik akan mengarah sesuai dengan sectionnya
4. Saya menambahkan form pendaftaran disamping section ini, yang terhubung ke wp-admin agar user yang mendaftar dapat dikelola. AI digunakan untuk mengkonfigurasi agar data dipastikan sudah tervalidasidan aman disimpan di database
5. Saya menambahkan komponen sertifikasi agar sesuai dengan referensi desain

# Halaman pendaftaran pelatihan
Saya asumsikan bahwa halaman ini adalah halaman untuk pendaftaran pelatihan yang
diajukan perusahaan dalam skala yang lebih besar. Karena saya berpatokan pada
pengisian daftar serfitikasi di page pelatihan sebelumnya. Saya menggunakan AI untuk
generate komponen ini, assets saya dapatkan dari google dan saya edit menggunakan
figma
1. Saya tidak melakukan pembuatan database pada halaman ini, karena kurangnya
data yang harus diinputkan pada step 2 dan 3, (desain hanya melakukan step 1).
2. saya hanya melakukan pembuatan desainnya saja. Namun, tombol sudah
berfungsi sebagaimana mestinya. Dapat berpindah ke step 2 dan 3 jika sudah terisi
3. Judul pelatihan juga saya dapat dari data yang ada di sertifikasi. User juga dapat memilih opsi “lainnya” jika pelatihan yang diminta belum ada
