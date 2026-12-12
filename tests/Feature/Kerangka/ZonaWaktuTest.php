it('memakai jam Asia/Jakarta sebagai jam aplikasi', function () {
    // Diperiksa lewat jam aplikasi, bukan nilai config, karena jam inilah yang
    // memengaruhi cap waktu surat dan jadwal pengurasan antrean. Jakarta tidak
    // mengenal waktu musim panas, jadi penerapannya selalu +07:00.
    expect(now()->getTimezone()->getName())->toBe('Asia/Jakarta')
        ->and(now()->getOffsetString())->toBe('+07:00');
});
