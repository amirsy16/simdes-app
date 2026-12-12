<?php

namespace Digisurat\PhpStan;

/**
 * Membaca kode PHP dan mengumpulkan nama lengkap setiap kelas yang disebut di
 * dalamnya. Nama pendek tanpa impor tidak dihitung, karena hanya bisa merujuk
 * kelas di ruang nama sendiri.
 */
final class KelasDirujuk
{
    /** Token yang memuat sebuah nama. */
    private const NAMA = [T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED];

    /** Token yang dilewati saat mencari token sebelum atau sesudahnya. */
    private const SPASI = [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT];

    /**
     * @param  list<array{int, string, int}|string>  $token  Hasil token_get_all()
     */
    private function __construct(private readonly array $token) {}

    /**
     * @return list<array{nama: string, baris: int}>
     */
    public static function dariKode(string $kode): array
    {
        return (new self(token_get_all($kode)))->baca();
    }

    /**
     * @return list<array{nama: string, baris: int}>
     */
    private function baca(): array
    {
        $impor = [];
        $awalan = [];
        $awalanTunda = '';
        $dalamImpor = false;
        $lewatiImpor = false;
        $hasil = [];

        for ($i = 0, $jumlah = count($this->token); $i < $jumlah; $i++) {
            $t = $this->token[$i];
            $jenis = self::jenis($t);

            if ($jenis === ';') {
                $dalamImpor = false;
                $lewatiImpor = false;
                $awalan = [];
                $awalanTunda = '';

                continue;
            }

            if (! is_array($t)) {
                if ($dalamImpor && $t === '}') {
                    array_pop($awalan);
                } elseif ($dalamImpor && $t === '{') {
                    $awalan[] = $awalanTunda;
                }

                continue;
            }

            if ($t[0] === T_USE) {
                $sesudah = self::jenis($this->token[$this->sesudah($i)] ?? null);

                if ($sesudah === '(') {
                    continue;
                }

                if ($sesudah === T_FUNCTION || $sesudah === T_CONST) {
                    $dalamImpor = false;
                    $lewatiImpor = true;

                    continue;
                }

                $dalamImpor = true;

                continue;
            }

            if ($lewatiImpor || ! in_array($t[0], self::NAMA, true)) {
                continue;
            }

            $sebelum = self::jenis($this->token[$this->sebelum($i)]);

            if (in_array($sebelum, [T_NAMESPACE, T_AS, T_DOUBLE_COLON], true)) {
                continue;
            }

            if ($t[0] === T_STRING && ! $dalamImpor) {
                continue;
            }

            $nama = ltrim($t[1], '\\');
            $sesudah = $this->sesudah($i);
            $berikut = $this->token[$sesudah] ?? null;

            if ($berikut === '{' || (is_array($berikut) && $berikut[0] === T_NS_SEPARATOR && ($this->token[$this->sesudah($sesudah)] ?? null) === '{')) {
                $awalanTunda = ($awalan === [] ? '' : (string) end($awalan)).$nama.'\\';

                continue;
            }

            if ($dalamImpor) {
                if ($awalan !== []) {
                    $nama = (string) end($awalan).$nama;
                }

                $sesudah = $this->sesudah($i);
                $setelahNama = $this->token[$sesudah] ?? null;

                if (is_array($setelahNama) && $setelahNama[0] === T_AS) {
                    $setelahAlias = $this->token[$this->sesudah($sesudah)] ?? null;
                    $sebutan = is_array($setelahAlias) ? $setelahAlias[1] : null;
                } else {
                    $sebutan = substr($nama, (int) strrpos('\\'.$nama, '\\'));
                }

                if (is_string($sebutan)) {
                    $impor[$sebutan] = $nama;
                }
            } elseif (! str_starts_with($t[1], '\\')) {
                $ruas = explode('\\', $nama);
                $pertama = array_shift($ruas);

                if (isset($impor[$pertama])) {
                    $nama = $impor[$pertama].($ruas === [] ? '' : '\\'.implode('\\', $ruas));
                }
            }

            $hasil[] = ['nama' => $nama, 'baris' => $t[2]];
        }

        return $hasil;
    }

    private function sesudah(int $i): int
    {
        for ($i++; isset($this->token[$i]) && is_array($this->token[$i]) && in_array($this->token[$i][0], self::SPASI, true); $i++) {
            // Lewati spasi dan komentar.
        }

        return $i;
    }

    private function sebelum(int $i): int
    {
        for ($i--; $i >= 0 && is_array($this->token[$i]) && in_array($this->token[$i][0], self::SPASI, true); $i--) {
            // Lewati spasi dan komentar.
        }

        return max($i, 0);
    }

    /**
     * Jenis token: bilangan untuk token berbentuk larik, atau karakternya sendiri.
     *
     * @return int|string|null
     */
    private static function jenis(mixed $t)
    {
        return is_array($t) ? $t[0] : $t;
    }
}
