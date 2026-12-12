<?php

namespace Digisurat\PhpStan;

use App\Modules\AntarmukaPublik;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Modul hanya boleh memakai kelas miliknya sendiri, atau kelas modul lain
 * yang bertanda #[AntarmukaPublik]. Lihat
 * docs/adr/0001-antarmuka-publik-antar-modul.md.
 *
 * @implements Rule<InClassNode>
 */
final class AntarModulRule implements Rule
{
    /** @var array<string, true> */
    private array $sudahDiperiksa = [];

    public function __construct(private readonly ReflectionProvider $reflectionProvider) {}

    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode($node, $scope): array
    {
        $kelas = $node->getClassReflection();
        $modul = self::modulDari($kelas->getName());

        if ($modul === null || $kelas->getFileName() === null) {
            return [];
        }

        $berkas = $kelas->getFileName();

        // Satu berkas bisa memuat lebih dari satu kelas, misalnya kelas anonim.
        if (isset($this->sudahDiperiksa[$berkas])) {
            return [];
        }

        $this->sudahDiperiksa[$berkas] = true;

        $kesalahan = [];

        foreach (KelasDirujuk::dariKode((string) file_get_contents($berkas)) as $rujukan) {
            $modulLain = self::modulDari($rujukan['nama']);

            if ($modulLain === null || $modulLain === $modul || ! $this->reflectionProvider->hasClass($rujukan['nama'])) {
                continue;
            }

            $atributPublik = $this->reflectionProvider->getClass($rujukan['nama'])->getNativeReflection()->getAttributes(AntarmukaPublik::class);

            if ($atributPublik !== []) {
                continue;
            }

            $kesalahan[] = RuleErrorBuilder::message("Modul {$modul} tidak boleh memakai {$rujukan['nama']}: kelas itu internal bagi modul {$modulLain}. Pakailah kelasnya yang bertanda #[AntarmukaPublik].")
                ->identifier('digisurat.antarModul')
                ->line($rujukan['baris'])
                ->file($berkas)
                ->build();
        }

        return $kesalahan;
    }

    private static function modulDari(string $kelas): ?string
    {
        return preg_match('~^App\\\\Modules\\\\(\w+)\\\\~', $kelas, $cocok) === 1 ? $cocok[1] : null;
    }
}
