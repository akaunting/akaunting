<?php

return [

    'edit_columns'              => 'Sunting Lajur',
    'empty_items'               => 'Anda belum menambah sebarang item.',
    'grand_total'               => 'Jumlah Keseluruhan',
    'accept_payment_online'     => 'Terima Bayaran Dalam Talian',
    'transaction'               => 'Bayaran untuk :amount telah dibuat menggunakan :account.',
    'portal_transaction'        => 'Bayaran untuk :amount telah dibuat menggunakan :payment_method.',
    'billing'                   => 'Pengebilan',
    'advanced'                  => 'Lanjutan',

    'item_price_hidden'         => 'Kolom ini disembunyikan untuk tipe :type.',

    'actions' => [
        'cancel'                => 'Batal',
    ],

    'invoice_detail' => [
        'marked'                => '<b>Anda</b> menanda invois ini sebagai',
        'services'              => 'Layanan',
        'another_item'          => 'Item Lain',
        'another_description'   => 'dan deskripsi lainnya',
        'more_item'             => '+:count item lagi',
    ],

    'statuses' => [
        'draft'                 => 'Konsep',
        'sent'                  => 'Terkirim',
        'expired'               => 'Kadaluarsa',
        'viewed'                => 'Dilihat',
        'approved'              => 'Disetujui',
        'received'              => 'Diterima',
        'refused'               => 'Ditolak',
        'restored'              => 'Dipulihkan',
        'reversed'              => 'Terbalik',
        'partial'               => 'Sebagian',
        'paid'                  => 'Dibayar',
        'pending'               => 'Tertunda',
        'invoiced'              => 'Tertagih',
        'overdue'               => 'Jatuh Tempo',
        'unpaid'                => 'Belum Dibayar',
        'cancelled'             => 'Dibatalkan',
        'voided'                => 'Dibatalkan',
        'completed'             => 'Selesai',
        'shipped'               => 'Dikirim',
        'refunded'              => 'Dikembalikan',
        'failed'                => 'Gagal',
        'denied'                => 'Ditolak',
        'processed'             => 'Diproses',
        'open'                  => 'Terbuka',
        'closed'                => 'Ditutup ',
        'billed'                => 'Ditagih',
        'delivered'             => 'Terkirim',
        'returned'              => 'Dikembalikan',
        'drawn'                 => 'Ditarik',
        'not_billed'            => 'Belum Ditagih',
        'issued'                => 'Diterbitkan',
        'not_invoiced'          => 'Belum Ditagih',
        'confirmed'             => 'Dikonfirmasi',
        'not_confirmed'         => 'Belum Dikonfirmasi',
        'active'                => 'Aktif',
        'ended'                 => 'Selesai',
    ],

    'form_description' => [
        'companies'             => 'Tukar alamat, logo, dan maklumat lain untuk syarikat anda.',
        'billing'               => 'Butiran pengebilan muncul dalam dokumen anda.',
        'advanced'              => 'Pilih kategori, tambah atau sunting pengaki, dan tambah lampiran kepada :type anda.',
        'attachment'            => 'Muat turun fail yang dilampirkan kepada :type ini',
    ],

    'slider' => [
        'create'            => ':user membuat :type ini pada :date',
        'create_recurring'  => ':user membuat templat berulang ini pada :date',
        'send'              => ':user mengirim :type ini pada :date',
        'schedule'          => 'Ulangi setiap :interval :frequency sejak :date',
        'children'          => ':count :type dibuat secara otomatis',
        'cancel'            => ':user membatalkan :type ini pada :date',
    ],

    'messages' => [
        'email_sent'            => 'E-mel :type telah dihantar!',
        'restored'              => ':type telah dipulihkan!',
        'marked_as'             => ':type ditanda sebagai :status!',
        'marked_sent'           => ':type ditanda sebagai dihantar!',
        'marked_paid'           => ':type ditanda sebagai dibayar!',
        'marked_viewed'         => ':type ditanda sebagai dilihat!',
        'marked_cancelled'      => ':type ditanda sebagai dibatalkan!',
        'marked_received'       => ':type ditanda sebagai diterima!',
        'paid_by_payments'      => 'Dokumen hanya dibayar dengan menambah pembayaran padanya.',
    ],

    'recurring' => [
        'auto_generated'        => 'Dihasilkan secara otomatis',

        'tooltip' => [
            'document_date'     => 'Tanggal :type akan ditetapkan secara otomatis berdasarkan jadwal dan frekuensi :type.',
            'document_number'   => 'Nomor :type akan ditetapkan secara otomatis ketika setiap :type berulang dihasilkan.',
        ],
    ],

    'empty_attachments'         => 'Tiada fail dilampirkan kepada :type ini.',
];
