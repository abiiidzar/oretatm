// ============================================
// DATA STATIS UNTUK WEBSITE ORETA
// ============================================

const ORETA_DATA = {
    // ===== STRUKTUR ORGANISASI =====
    struktur: [
        {
            id: 1,
            nama: 'Hendri Afrinaldi',
            jabatan: 'Penasehat',
            foto: 'images/avatar-default.png',
            deskripsi: 'Penasehat ORETA'
        },
        {
            id: 2,
            nama: 'Ibnu Rahman',
            jabatan: 'Ketua Umum',
            foto: 'images/avatar-default.png',
            deskripsi: 'Memimpin organisasi'
        },
        {
            id: 3,
            nama: 'Febrian Azizi',
            jabatan: 'Wakil Ketua',
            foto: 'images/avatar-default.png',
            deskripsi: 'Membantu ketua umum'
        },
        {
            id: 4,
            nama: 'Velia Hakimi',
            jabatan: 'Sekretaris',
            foto: 'images/avatar-default.png',
            deskripsi: 'Mengurus administrasi'
        },
        {
            id: 5,
            nama: 'Ayu Astuti',
            jabatan: 'Bendahara',
            foto: 'images/avatar-default.png',
            deskripsi: 'Mengurus keuangan'
        },
        {
            id: 6,
            nama: 'M. Fadli',
            jabatan: 'Bidang Kerohanian',
            foto: 'images/avatar-default.png',
            deskripsi: 'Mengurus kegiatan keagamaan'
        },
        {
            id: 7,
            nama: 'Rina Sari',
            jabatan: 'Bidang Kemasyarakatan',
            foto: 'images/avatar-default.png',
            deskripsi: 'Mengurus kegiatan sosial'
        },
        {
            id: 8,
            nama: 'Dedi Kurniawan',
            jabatan: 'Bidang Humas & Dokumentasi',
            foto: 'images/avatar-default.png',
            deskripsi: 'Mengurus publikasi dan dokumentasi'
        }
    ],
    
    // ===== PROGRAM KERJA =====
    programs: [
        {
            id: 1,
            nama: 'Kajian Rutin',
            slug: 'kajian-rutin',
            deskripsi: 'Kegiatan kajian Islami yang diadakan setiap pekan untuk meningkatkan keimanan dan pemahaman agama remaja. Kajian ini membahas berbagai tema aktual yang relevan dengan kehidupan pemuda masa kini, seperti akhlak, ibadah, muamalah, dan isu-isu sosial keagamaan. Dilaksanakan setiap hari Ahad pagi di Masjid Jorong Tanah Nyaring dengan menghadirkan ustadz-ustadz dari berbagai daerah. Kegiatan ini terbuka untuk seluruh remaja dan masyarakat umum.',
            icon: 'fa-mosque',
            gambar: 'images/program-kajian.jpg',
            tanggal_mulai: '2024-01-15',
            tanggal_selesai: '2024-12-15',
            status: 'berlangsung'
        },
        {
            id: 2,
            nama: 'Tabligh Akbar',
            slug: 'tabligh-akbar',
            deskripsi: 'Acara tabligh akbar dengan menghadirkan penceramah ternama untuk masyarakat Jorong Tanah Nyaring dan sekitarnya. Acara ini merupakan kegiatan tahunan yang diadakan dalam rangka memperingati hari besar Islam. Dihadiri oleh ratusan jamaah dari berbagai daerah, acara ini menjadi momen penting untuk meningkatkan keimanan dan mempererat ukhuwah islamiyah. Dilengkapi dengan bazar makanan dan perlengkapan ibadah.',
            icon: 'fa-microphone-alt',
            gambar: 'images/program-tabligh.jpg',
            tanggal_mulai: '2024-03-20',
            tanggal_selesai: '2024-03-20',
            status: 'akan_datang'
        },
        {
            id: 3,
            nama: 'Khatam Al-Qur\'an',
            slug: 'khatam-al-quran',
            deskripsi: 'Program khatam Al-Qur\'an bersama yang diadakan setiap bulan untuk meningkatkan kecintaan terhadap Al-Qur\'an. Peserta membaca Al-Qur\'an secara bersama-sama dengan target khatam minimal 1 kali dalam sebulan. Program ini juga diisi dengan tadabbur ayat-ayat Al-Qur\'an dan kajian tafsir. Dilaksanakan setiap akhir pekan di Musholla Al-Ikhlas, dengan peserta dari berbagai kalangan usia.',
            icon: 'fa-book-quran',
            gambar: 'images/program-khatam.jpg',
            tanggal_mulai: '2024-02-01',
            tanggal_selesai: '2024-12-31',
            status: 'berlangsung'
        },
        {
            id: 4,
            nama: 'Kegiatan Kebersamaan',
            slug: 'kegiatan-kebersamaan',
            deskripsi: 'Kegiatan gotong royong membersihkan lingkungan jorong dan kegiatan sosial kemasyarakatan lainnya. Dilaksanakan setiap bulan sekali dengan melibatkan seluruh anggota dan masyarakat. Selain bersih-bersih, kegiatan ini juga diisi dengan bakti sosial seperti pembagian sembako, pemeriksaan kesehatan gratis, dan kegiatan sosial lainnya. Tujuan utama adalah mempererat tali silaturahmi dan kepedulian sosial.',
            icon: 'fa-hand-holding-heart',
            gambar: 'images/program-kebersamaan.jpg',
            tanggal_mulai: '2024-01-20',
            tanggal_selesai: '2024-12-20',
            status: 'berlangsung'
        },
        {
            id: 5,
            nama: 'HUT RI Tingkat Jorong',
            slug: 'hut-ri-jorong',
            deskripsi: 'Perayaan Hari Kemerdekaan RI di tingkat jorong dengan berbagai lomba dan kegiatan meriah. Lomba yang diadakan meliputi lomba panjat pinang, lomba makan kerupuk, lomba tarik tambang, lomba balap karung, dan berbagai lomba tradisional lainnya. Acara ini juga diisi dengan pentas seni dan pengumuman pemenang lomba. Seluruh masyarakat jorong turut berpartisipasi dalam meramaikan acara ini.',
            icon: 'fa-flag',
            gambar: 'images/program-hutri.jpg',
            tanggal_mulai: '2024-08-17',
            tanggal_selesai: '2024-08-17',
            status: 'akan_datang'
        }
    ],
    
    // ===== ARTIKEL / BERITA =====
    articles: [
        {
            id: 1,
            judul: 'ORETA Mengadakan Kajian Rutin Perdana 2024',
            slug: 'oreta-kajian-rutin-perdana-2024',
            konten: '<p>ORETA memulai tahun 2024 dengan mengadakan kajian rutin perdana yang diikuti oleh puluhan remaja Tanah Nyaring. Kegiatan ini berlangsung meriah dan penuh antusiasme dari para peserta.</p><p>Kajian kali ini membahas tema "Pemuda Berakhlak Mulia" yang disampaikan oleh Ustadz Ahmad Fauzi. Para peserta sangat antusias mengikuti kajian hingga selesai. Rangkaian kegiatan dilanjutkan dengan sesi tanya jawab dan diskusi interaktif.</p><p>Kegiatan kajian rutin ini akan dilaksanakan setiap pekan dengan tema yang berbeda-beda. ORETA berkomitmen untuk terus memberikan pembinaan keimanan bagi para pemuda di Tanah Nyaring.</p>',
            gambar: 'images/artikel-kajian.jpg',
            kategori: 'Kegiatan',
            views: 127,
            tanggal: '2024-01-10',
            penulis: 'Admin ORETA'
        },
        {
            id: 2,
            judul: 'Pendaftaran Anggota Baru ORETA Dibuka',
            slug: 'pendaftaran-anggota-baru-oreta-dibuka',
            konten: '<p>ORETA membuka pendaftaran untuk anggota baru periode 2024. Kami mengundang seluruh pemuda-pemudi Tanah Nyaring untuk bergabung dan berkontribusi.</p><p>Pendaftaran dapat dilakukan secara online melalui website resmi ORETA. Jadilah bagian dari perubahan untuk Tanah Nyaring yang lebih baik! Syarat pendaftaran: usia minimal 13 tahun, berdomisili di Jorong Tanah Nyaring, dan memiliki komitmen untuk aktif berkegiatan.</p><p>Bagi yang berminat, silakan mengisi formulir pendaftaran yang tersedia di website atau menghubungi kontak yang tertera. Pendaftaran ditutup pada tanggal 31 Januari 2024.</p>',
            gambar: 'images/artikel-pendaftaran.jpg',
            kategori: 'Pengumuman',
            views: 234,
            tanggal: '2024-01-05',
            penulis: 'Admin ORETA'
        },
        {
            id: 3,
            judul: 'Sukses! Tabligh Akbar ORETA 2023',
            slug: 'sukses-tabligh-akbar-oreta-2023',
            konten: '<p>Alhamdulillah, Tabligh Akbar ORETA 2023 berjalan dengan sukses dan lancar. Acara yang diadakan di Masjid Jorong Tanah Nyaring ini dihadiri oleh lebih dari 500 jamaah.</p><p>Acara menghadirkan Ustadz KH. Muhammad Zainuddin yang memberikan tausiyah dengan tema "Pemuda Masa Depan Umat". Jamaah sangat antusias mengikuti tausiyah hingga akhir acara. Doa bersama untuk kebaikan Tanah Nyaring juga dipanjatkan.</p><p>Terima kasih kepada seluruh panitia, donatur, dan jamaah yang telah berpartisipasi. Semoga acara ini menjadi berkah bagi kita semua.</p>',
            gambar: 'images/artikel-tabligh.jpg',
            kategori: 'Kegiatan',
            views: 89,
            tanggal: '2023-12-20',
            penulis: 'Admin ORETA'
        }
    ],
    
    // ===== GALERI =====
    galleries: [
        {
            id: 1,
            judul: 'Kegiatan Kajian Rutin',
            deskripsi: 'Suasana kajian rutin ORETA yang diadakan setiap pekan di Musholla Al-Ikhlas, diikuti oleh puluhan remaja dengan penuh antusiasme.',
            gambar: 'images/gallery-kajian.jpg',
            kategori: 'Kegiatan'
        },
        {
            id: 2,
            judul: 'Tabligh Akbar 2023',
            deskripsi: 'Acara tabligh akbar yang dihadiri oleh ratusan jamaah dengan penceramah ustadz terkemuka.',
            gambar: 'images/gallery-tabligh.jpg',
            kategori: 'Acara'
        },
        {
            id: 3,
            judul: 'Khatam Al-Qur\'an',
            deskripsi: 'Suasana khataman Al-Qur\'an yang diadakan setiap bulan dengan peserta dari berbagai kalangan usia.',
            gambar: 'images/gallery-khatam.jpg',
            kategori: 'Kegiatan'
        },
        {
            id: 4,
            judul: 'Gotong Royong Bersama',
            deskripsi: 'Kegiatan gotong royong membersihkan lingkungan jorong yang diikuti oleh pemuda dan masyarakat.',
            gambar: 'images/gallery-gotong.jpg',
            kategori: 'Dokumentasi'
        },
        {
            id: 5,
            judul: 'HUT RI 2023',
            deskripsi: 'Perayaan HUT RI tingkat jorong dengan berbagai lomba dan hiburan yang meriah.',
            gambar: 'images/gallery-hutri.jpg',
            kategori: 'Acara'
        },
        {
            id: 6,
            judul: 'Pengajian Akbar',
            deskripsi: 'Pengajian akbar bersama masyarakat Tanah Nyaring yang diadakan di lapangan jorong.',
            gambar: 'images/gallery-pengajian.jpg',
            kategori: 'Dokumentasi'
        }
    ],
    
    // ===== EVENT =====
    events: [
        {
            id: 1,
            nama: 'Tabligh Akbar ORETA 2024',
            slug: 'tabligh-akbar-oreta-2024',
            deskripsi: 'Acara tabligh akbar dengan tema "Pemuda Islami: Masa Depan Umat" menghadirkan penceramah nasional Ustadz Dr. H. Abdullah Gymnastiar, M.A. Acara ini bertujuan untuk memberikan motivasi dan bimbingan kepada pemuda dalam menjalani kehidupan yang islami. Dilengkapi dengan bazar makanan dan perlengkapan ibadah. Terbuka untuk umum.',
            gambar: 'images/event-tabligh.jpg',
            tanggal_mulai: '2024-03-20T08:00:00',
            tanggal_selesai: '2024-03-20T17:00:00',
            lokasi: 'Masjid Jorong Tanah Nyaring',
            penyelenggara: 'ORETA'
        },
        {
            id: 2,
            nama: 'Lomba 17 Agustus 2024',
            slug: 'lomba-17-agustus',
            deskripsi: 'Perayaan HUT RI ke-79 dengan berbagai lomba dan hiburan untuk pemuda dan masyarakat. Lomba yang diadakan: panjat pinang, lari karung, tarik tambang, balap bakiak, dan lomba mewarnai untuk anak-anak. Pemenang akan mendapatkan hadiah menarik. Acara ditutup dengan pentas seni dan pembagian doorprize.',
            gambar: 'images/event-hutri.jpg',
            tanggal_mulai: '2024-08-17T07:00:00',
            tanggal_selesai: '2024-08-17T18:00:00',
            lokasi: 'Lapangan Jorong Tanah Nyaring',
            penyelenggara: 'ORETA & Pemuda Jorong'
        }
    ],
    
    // ===== KEUANGAN =====
    finances: {
        total_saldo: 12500000,
        total_pemasukan: 18750000,
        total_pengeluaran: 6250000,
        pemasukan: [
            { tanggal: '2024-01-05', kategori: 'Iuran Anggota', deskripsi: 'Iuran bulan Januari dari 50 anggota', jumlah: 2500000 },
            { tanggal: '2024-01-10', kategori: 'Donasi', deskripsi: 'Donasi dari donatur untuk kegiatan', jumlah: 1500000 },
            { tanggal: '2024-01-20', kategori: 'Sponsorship', deskripsi: 'Sponsor kegiatan tabligh akbar', jumlah: 2000000 },
            { tanggal: '2024-01-25', kategori: 'Iuran Anggota', deskripsi: 'Tambahan iuran anggota baru', jumlah: 500000 }
        ],
        pengeluaran: [
            { tanggal: '2024-01-07', kategori: 'Konsumsi', deskripsi: 'Snack dan minuman kajian rutin', jumlah: 500000 },
            { tanggal: '2024-01-15', kategori: 'Perlengkapan', deskripsi: 'Pembelian sound system portable', jumlah: 750000 },
            { tanggal: '2024-01-25', kategori: 'Kegiatan', deskripsi: 'Biaya penyelenggaraan tabligh', jumlah: 1000000 },
            { tanggal: '2024-01-28', kategori: 'Transportasi', deskripsi: 'Transportasi ustadz dan panitia', jumlah: 300000 }
        ]
    },
    
    // ===== STATISTIK =====
    stats: {
        total_anggota: 75,
        total_kegiatan: 48,
        program_aktif: 4,
        tahun_berdiri: 2020
    },
    
    // ===== VISI MISI =====
    visi: 'Mewujudkan pemuda-pemudi Tanah Nyaring yang beriman, berakhlak mulia, kreatif, peduli sosial, dan aktif dalam pembangunan jorong',
    
    misi: [
        'Pembinaan Keimanan dan Ketaqwaan melalui kegiatan keagamaan rutin',
        'Pengembangan Bakat dan Kreativitas pemuda melalui berbagai pelatihan dan workshop',
        'Kepedulian Sosial dan Kemasyarakatan melalui kegiatan bakti sosial',
        'Pelestarian Budaya Lokal melalui kegiatan seni dan budaya tradisional',
        'Partisipasi Aktif dalam Pembangunan jorong melalui program kerja'
    ],
    
    // ===== TAHUN BERDIRI =====
    tahun_berdiri: 2020
};