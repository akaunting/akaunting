<?php

return [

    'auth'                  => 'Autentikasi',
    'profile'               => 'Profil',
    'logout'                => 'Keluar',
    'login'                 => 'Masuk',
    'forgot'                => 'Lupa',
    'login_to'              => 'Masuk untuk memulai sesi Anda',
    'remember_me'           => 'Ingat Saya',
    'forgot_password'       => 'Lupa kata sandi',
    'reset_password'        => 'Atur Ulang Kata Sandi',
    'change_password'       => 'Ubah Kata Sandi',
    'enter_email'           => 'Masukkan Alamat Email Anda',
    'current_email'         => 'Email saat ini',
    'reset'                 => 'Atur Ulang',
    'never'                 => 'jangan pernah',
    'landing_page'          => 'Halaman Muka',
    'personal_information'  => 'Informasi pribadi',
    'register_user'         => 'Pendaftaran Pengguna',
    'register'              => 'Daftar',

    'form_description' => [
        'personal'          => 'Link undangan akan dikirimkan ke pengguna baru, pastikan email tertera benar. Mereka akan segera bisa memasukkan password.',
        'assign'            => 'Pengguna tersebut akan memiliki akses ke perusahaan yang dipilih. Anda dapat mengatur hak akses melalui halaman <a href=":url" class="border-b border-black">roles</a>.',
        'preferences'       => 'Pilih bahasa default untuk pengguna. Anda juga bisa tentukan untuk halaman muka setelah pengguna berhasil masuk',
    ],

    'password' => [
        'pass'              => 'Kata Sandi',
        'pass_confirm'      => 'Konfirmasi Kata Sandi',
        'current'           => 'Kata Sandi Saat Ini',
        'current_confirm'   => 'Konfirmasi Kata Sandi Saat Ini',
        'new'               => 'Kata Sandi Baru',
        'new_confirm'       => 'Konfirmasi Kata Sandi Baru',
    ],

    'error' => [
        'self_delete'       => 'Kesalahan: Tidak dapat menghapus akun sendiri!',
        'self_disable'      => 'Kesalahan: Tidak dapat menonaktifkan akun sendiri!',
        'unassigned'        => 'Kesalahan: Tidak dapat membatalkan penetapan perusahaan! Perusahaan :company harus ditugaskan kepada minimal satu pengguna.',
        'no_company'        => 'Kesalahan: Tidak ada perusahaan yang ditunjuk ke akun Anda. Silakan hubungi administrator sistem.',
    ],

    'companies' => [
        'title'               => 'Perusahaan mana yang ingin Anda lanjutkan?',
        'continue_title'      => 'Lanjutkan dari terakhir kali',
        'last_opened'         => 'Terakhir dibuka: :time',
        'continue'            => 'Lanjutkan',
        'others'              => 'Perusahaan Anda yang lain',
        'search'              => 'Nama perusahaan atau nomor pajak',
        'current'             => 'Saat ini',
        'wizard'              => 'Penyiapan belum selesai',
        'wizard_unfinished'   => 'Penyiapan :company belum selesai. Silakan minta administrator Anda untuk menyelesaikannya.',
        'no_contact'          => 'Anda belum menjadi pelanggan :company. Silakan hubungi perusahaan tersebut.',
        'back'                => 'Kembali ke :company',
        'switch'              => 'Pilih perusahaan lain',
        'default'             => 'Bawaan',
        'make_default'        => 'Jadikan bawaan',
        'default_label'       => 'Buka :company langsung saat saya masuk',
        'default_company'     => 'Perusahaan Bawaan',
        'ask'                 => 'Tanya setiap kali',
        'default_description' => 'Perusahaan bawaan langsung terbuka saat Anda masuk, tanpa halaman ini.',
        'default_updated'     => ':company akan langsung terbuka saat Anda masuk berikutnya.',
        'default_removed'     => 'Saat Anda masuk berikutnya, Anda akan ditanya perusahaan mana yang ingin dibuka.',
        'default_lost'        => 'Perusahaan bawaan Anda tidak lagi tersedia. Silakan pilih yang lain.',
    ],

    'login_redirect'        => 'Verifikasi selesai! Anda sedang diarahkan...',
    'failed'                => 'Identitas ini tidak cocok dengan data kami.',
    'throttle'              => 'Terlalu banyak upaya masuk. Silakan coba lagi dalam :seconds detik.',
    'disabled'              => 'Akun ini dinonaktifkan. Silakan, hubungi administrator sistem.',

    'notification' => [
        'message_1'         => 'Anda menerima email ini karena kami menerima permintaan pengaturan ulang kata sandi untuk akun Anda.',
        'message_2'         => 'Jika Anda tidak melakukan permintaan pengaturan ulang kata sandi, tindakan lebih lanjut tidak diperlukan.',
        'button'            => 'Atur Ulang Kata Sandi',
    ],

    'email_changed' => [
        'subject'           => 'Alamat email akun Anda telah diubah',
        'message_1'         => 'Alamat email akun Anda telah diubah, sehingga Anda tidak dapat lagi masuk dengan alamat ini.',
        'message_2'         => 'Jika Anda tidak melakukan perubahan ini, segera hubungi administrator Anda.',
    ],

    'invitation' => [
        'message_1'         => 'Anda menerima email ini karena Anda diundang untuk bergabung ke Akaunting.',
        'message_2'         => 'Jika Anda tidak ingin bergabung, tidak diperlukan tindakan lebih lanjut.',
        'button'            => 'Mulai',
    ],

    'information' => [
        'invoice'           => 'Buat faktur instan',
        'reports'           => 'Dapatkan detail laporan',
        'expense'           => 'Lacak semua pengeluaran',
        'customize'         => 'Sesuaikan Akaunting Anda',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Admin',
            'description'   => 'Mereka memiliki akses penuh ke Akaunting termasuk pelanggan, faktur, laporan, pengaturan, dan aplikasi.',
        ],
        'manager' => [
            'name'          => 'Manajer',
            'description'   => 'Mereka mendapat akses penuh ke Akaunting, tapi tidak bisa mengelola pengguna dan aplikasi.',
        ],
        'customer' => [
            'name'          => 'Pelanggan',
            'description'   => 'Mereka bisa mengakses Portal Klien dan membayar faktur mereka secara online melalui metode pembayaran yang sudah Anda tentukan.',
        ],
        'accountant' => [
            'name'          => 'Akuntan',
            'description'   => 'Mereka bisa mengakses faktur, transaksi, laporan, dan membuat entri jurnal.',
        ],
        'employee' => [
            'name'          => 'Karyawan',
            'description'   => 'Mereka dapat membuat klaim pengeluaran dan melacak waktu untuk proyek yang ditugaskan, tetapi hanya dapat melihat informasi mereka sendiri.',
        ],
    ],

];
