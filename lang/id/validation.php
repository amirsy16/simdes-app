<?php

/*
|--------------------------------------------------------------------------
| Pesan Validasi
|--------------------------------------------------------------------------
|
| Terjemahan pesan validasi bawaan Laravel. Kunci dan penandanya (:attribute,
| :min, :date, dst.) mengikuti berkas Inggris di vendor/laravel/framework.
| Kunci yang belum ada di sini jatuh ke bahasa Inggris (config/app.php).
|
*/

return [

    'accepted' => 'Kolom :attribute harus disetujui.',
    'accepted_if' => 'Kolom :attribute harus disetujui bila :other berisi :value.',
    'active_url' => 'Kolom :attribute harus berupa URL yang aktif.',
    'after' => 'Kolom :attribute harus berisi tanggal setelah :date.',
    'after_or_equal' => 'Kolom :attribute harus berisi tanggal setelah atau sama dengan :date.',
    'alpha' => 'Kolom :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Kolom :attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num' => 'Kolom :attribute hanya boleh berisi huruf dan angka.',
    'any_of' => 'Kolom :attribute tidak sah.',
    'array' => 'Kolom :attribute harus berupa larik.',
    'array_keys' => 'Kolom :attribute hanya boleh berisi kunci berikut: :values.',
    'ascii' => 'Kolom :attribute hanya boleh berisi karakter alfanumerik dan simbol satu bita.',
    'base64' => 'Kolom :attribute harus berupa teks Base64 yang sah.',
    'before' => 'Kolom :attribute harus berisi tanggal sebelum :date.',
    'before_or_equal' => 'Kolom :attribute harus berisi tanggal sebelum atau sama dengan :date.',
    'between' => [
        'array' => 'Kolom :attribute harus berisi antara :min sampai :max butir.',
        'file' => 'Ukuran kolom :attribute harus antara :min sampai :max kilobita.',
        'numeric' => 'Kolom :attribute harus bernilai antara :min sampai :max.',
        'string' => 'Kolom :attribute harus berisi antara :min sampai :max karakter.',
    ],
    'boolean' => 'Kolom :attribute harus bernilai benar atau salah.',
    'can' => 'Kolom :attribute berisi nilai yang tidak diizinkan.',
    'confirmed' => 'Konfirmasi kolom :attribute tidak cocok.',
    'contains' => 'Kolom :attribute tidak memuat nilai yang diwajibkan.',
    'current_password' => 'Kata sandi salah.',
    'date' => 'Kolom :attribute harus berisi tanggal yang sah.',
    'date_equals' => 'Kolom :attribute harus berisi tanggal yang sama dengan :date.',
    'date_format' => 'Kolom :attribute harus mengikuti format :format.',
    'decimal' => 'Kolom :attribute harus memiliki :decimal angka desimal.',
    'declined' => 'Kolom :attribute harus ditolak.',
    'declined_if' => 'Kolom :attribute harus ditolak bila :other berisi :value.',
    'different' => 'Kolom :attribute dan :other harus berbeda.',
    'digits' => 'Kolom :attribute harus berisi :digits angka.',
    'digits_between' => 'Kolom :attribute harus berisi antara :min sampai :max angka.',
    'dimensions' => 'Dimensi gambar pada kolom :attribute tidak sah.',
    'distinct' => 'Kolom :attribute memiliki nilai yang berulang.',
    'doesnt_contain' => 'Kolom :attribute tidak boleh memuat salah satu dari berikut: :values.',
    'doesnt_end_with' => 'Kolom :attribute tidak boleh diakhiri salah satu dari berikut: :values.',
    'doesnt_start_with' => 'Kolom :attribute tidak boleh diawali salah satu dari berikut: :values.',
    'email' => 'Kolom :attribute harus berupa alamat email yang sah.',
    'encoding' => 'Kolom :attribute harus menggunakan pengodean :encoding.',
    'ends_with' => 'Kolom :attribute harus diakhiri salah satu dari berikut: :values.',
    'enum' => 'Pilihan :attribute tidak sah.',
    'exists' => 'Pilihan :attribute tidak sah.',
    'extensions' => 'Kolom :attribute harus berekstensi salah satu dari berikut: :values.',
    'file' => 'Kolom :attribute harus berupa berkas.',
    'filled' => 'Kolom :attribute harus diisi.',
    'gt' => [
        'array' => 'Kolom :attribute harus berisi lebih dari :value butir.',
        'file' => 'Ukuran kolom :attribute harus lebih dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus lebih dari :value.',
        'string' => 'Kolom :attribute harus lebih dari :value karakter.',
    ],
    'gte' => [
        'array' => 'Kolom :attribute harus berisi minimal :value butir.',
        'file' => 'Ukuran kolom :attribute harus minimal :value kilobita.',
        'numeric' => 'Kolom :attribute harus minimal :value.',
        'string' => 'Kolom :attribute harus minimal :value karakter.',
    ],
    'hex_color' => 'Kolom :attribute harus berupa warna heksadesimal yang sah.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'in' => 'Pilihan :attribute tidak sah.',
    'in_array' => 'Kolom :attribute harus ada di :other.',
    'in_array_keys' => 'Kolom :attribute harus memuat minimal satu kunci berikut: :values.',
    'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
    'ip' => 'Kolom :attribute harus berupa alamat IP yang sah.',
    'ipv4' => 'Kolom :attribute harus berupa alamat IPv4 yang sah.',
    'ipv6' => 'Kolom :attribute harus berupa alamat IPv6 yang sah.',
    'json' => 'Kolom :attribute harus berisi teks JSON yang sah.',
    'list' => 'Kolom :attribute harus berupa daftar berurutan.',
    'lowercase' => 'Kolom :attribute harus berisi huruf kecil.',
    'lt' => [
        'array' => 'Kolom :attribute harus berisi kurang dari :value butir.',
        'file' => 'Ukuran kolom :attribute harus kurang dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus kurang dari :value.',
        'string' => 'Kolom :attribute harus kurang dari :value karakter.',
    ],
    'lte' => [
        'array' => 'Kolom :attribute tidak boleh berisi lebih dari :value butir.',
        'file' => 'Ukuran kolom :attribute tidak boleh lebih dari :value kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :value.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :value karakter.',
    ],
    'mac_address' => 'Kolom :attribute harus berupa alamat MAC yang sah.',
    'max' => [
        'array' => 'Kolom :attribute tidak boleh berisi lebih dari :max butir.',
        'file' => 'Ukuran kolom :attribute tidak boleh lebih dari :max kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :max.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
    ],
    'max_digits' => 'Kolom :attribute tidak boleh lebih dari :max angka.',
    'mimes' => 'Kolom :attribute harus berupa berkas bertipe: :values.',
    'mimetypes' => 'Kolom :attribute harus berupa berkas bertipe: :values.',
    'min' => [
        'array' => 'Kolom :attribute harus berisi minimal :min butir.',
        'file' => 'Ukuran kolom :attribute harus minimal :min kilobita.',
        'numeric' => 'Kolom :attribute harus minimal :min.',
        'string' => 'Kolom :attribute harus minimal :min karakter.',
    ],
    'min_digits' => 'Kolom :attribute harus minimal :min angka.',
    'missing' => 'Kolom :attribute tidak boleh diisi.',
    'missing_if' => 'Kolom :attribute tidak boleh diisi bila :other berisi :value.',
    'missing_unless' => 'Kolom :attribute tidak boleh diisi kecuali :other berisi :value.',
    'missing_with' => 'Kolom :attribute tidak boleh diisi bila :values diisi.',
    'missing_with_all' => 'Kolom :attribute tidak boleh diisi bila :values diisi.',
    'multiple_of' => 'Kolom :attribute harus kelipatan dari :value.',
    'not_in' => 'Pilihan :attribute tidak sah.',
    'not_regex' => 'Format kolom :attribute tidak sah.',
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'password' => [
        'letters' => 'Kolom :attribute harus memuat minimal satu huruf.',
        'mixed' => 'Kolom :attribute harus memuat minimal satu huruf besar dan satu huruf kecil.',
        'numbers' => 'Kolom :attribute harus memuat minimal satu angka.',
        'symbols' => 'Kolom :attribute harus memuat minimal satu simbol.',
        'uncompromised' => ':Attribute yang diberikan pernah muncul dalam kebocoran data. Silakan pilih :attribute yang lain.',
    ],
    'present' => 'Kolom :attribute harus ada.',
    'present_if' => 'Kolom :attribute harus ada bila :other berisi :value.',
    'present_unless' => 'Kolom :attribute harus ada kecuali :other berisi :value.',
    'present_with' => 'Kolom :attribute harus ada bila :values diisi.',
    'present_with_all' => 'Kolom :attribute harus ada bila :values diisi.',
    'prohibited' => 'Kolom :attribute tidak diizinkan.',
    'prohibited_if' => 'Kolom :attribute tidak diizinkan bila :other berisi :value.',
    'prohibited_if_accepted' => 'Kolom :attribute tidak diizinkan bila :other disetujui.',
    'prohibited_if_declined' => 'Kolom :attribute tidak diizinkan bila :other ditolak.',
    'prohibited_unless' => 'Kolom :attribute tidak diizinkan kecuali :other berisi salah satu dari: :values.',
    'prohibits' => 'Kolom :attribute tidak boleh diisi bersama :other.',
    'regex' => 'Format kolom :attribute tidak sah.',
    'required' => ':Attribute wajib diisi.',
    'required_array_keys' => 'Kolom :attribute harus memuat butir untuk: :values.',
    'required_if' => 'Kolom :attribute wajib diisi bila :other berisi :value.',
    'required_if_accepted' => 'Kolom :attribute wajib diisi bila :other disetujui.',
    'required_if_declined' => 'Kolom :attribute wajib diisi bila :other ditolak.',
    'required_unless' => 'Kolom :attribute wajib diisi kecuali :other berisi salah satu dari: :values.',
    'required_with' => 'Kolom :attribute wajib diisi bila :values diisi.',
    'required_with_all' => 'Kolom :attribute wajib diisi bila :values diisi.',
    'required_without' => 'Kolom :attribute wajib diisi bila :values tidak diisi.',
    'required_without_all' => 'Kolom :attribute wajib diisi bila tidak ada :values yang diisi.',
    'same' => 'Kolom :attribute harus sama dengan :other.',
    'size' => [
        'array' => 'Kolom :attribute harus berisi :size butir.',
        'file' => 'Ukuran kolom :attribute harus :size kilobita.',
        'numeric' => 'Kolom :attribute harus bernilai :size.',
        'string' => 'Kolom :attribute harus berisi :size karakter.',
    ],
    'starts_with' => 'Kolom :attribute harus diawali salah satu dari berikut: :values.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'timezone' => 'Kolom :attribute harus berupa zona waktu yang sah.',
    'unique' => ':Attribute sudah pernah dipakai.',
    'uploaded' => ':Attribute gagal diunggah.',
    'uppercase' => 'Kolom :attribute harus berisi huruf besar.',
    'url' => 'Kolom :attribute harus berupa URL yang sah.',
    'ulid' => 'Kolom :attribute harus berupa ULID yang sah.',
    'uuid' => 'Kolom :attribute harus berupa UUID yang sah.',

    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi Khusus
    |--------------------------------------------------------------------------
    |
    | Pesan untuk aturan pada atribut tertentu, memakai bentuk
    | "atribut.aturan" sebagai nama kuncinya.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'pesan-khusus',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Nama Atribut
    |--------------------------------------------------------------------------
    |
    | Nama yang ramah dibaca untuk menggantikan nama atribut pada pesan,
    | misalnya "Alamat Email" alih-alih "email".
    |
    */

    'attributes' => [],

];
