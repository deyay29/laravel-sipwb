<?php

namespace App\Services;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kuliner;
use App\Models\Sejarah;
use App\Models\Wisata;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PublicSearchService
{
    private const BATAS_KATA = 6;

    /**
     * Modul yang ikut dicari beserta metadata untuk tampilan.
     *
     * @return array<string, array{label: string, icon: string, tone: string}>
     */
    public static function moduls(): array
    {
        return [
            'wisata' => ['label' => 'Wisata', 'icon' => 'fa-mountain-sun', 'tone' => 'emerald'],
            'kuliner' => ['label' => 'Kuliner', 'icon' => 'fa-utensils', 'tone' => 'amber'],
            'berita' => ['label' => 'Berita', 'icon' => 'fa-newspaper', 'tone' => 'brand'],
            'sejarah' => ['label' => 'Sejarah', 'icon' => 'fa-landmark', 'tone' => 'violet'],
            'galeri' => ['label' => 'Galeri', 'icon' => 'fa-images', 'tone' => 'slate'],
        ];
    }

    /**
     * Cari kata kunci di seluruh modul publik.
     *
     * @return array{query: string, modul: string, hasil: array<string, Collection>, counts: array<string, int>, total: int}
     */
    public function search(string $query, string $modul = 'all', int $limit = 6): array
    {
        $query = trim($query);
        $tokens = $this->tokens($query);

        if ($tokens === []) {
            $semua = $this->kumpulanKosong();
        } else {
            $semua = [];

            foreach (array_keys(self::moduls()) as $kunci) {
                $semua[$kunci] = $this->queryModul($kunci, $tokens, $limit);
            }
        }

        $counts = array_map(fn (Collection $items): int => $items->count(), $semua);

        return [
            'query' => $query,
            'modul' => $modul,
            'hasil' => $modul === 'all' ? $semua : [$modul => $semua[$modul] ?? collect()],
            'counts' => $counts,
            'total' => array_sum($counts),
        ];
    }

    /**
     * Saran ringkas untuk dropdown searchbar.
     *
     * @return array<int, array{modul: string, label: string, judul: string, meta: string, url: string}>
     */
    public function suggestions(string $query, int $perModul = 2, int $maksimal = 8): array
    {
        $tokens = $this->tokens($query);

        if ($tokens === []) {
            return [];
        }

        $items = [];

        foreach (self::moduls() as $kunci => $meta) {
            foreach ($this->queryModul($kunci, $tokens, $perModul) as $model) {
                $items[] = [
                    'modul' => $kunci,
                    'label' => $meta['label'],
                    'judul' => $this->judulItem($kunci, $model),
                    'meta' => $this->metaItem($kunci, $model),
                    'url' => $this->urlItem($kunci, $model),
                ];
            }
        }

        return array_slice($items, 0, $maksimal);
    }

    /**
     * @return array<string, Collection>
     */
    private function kumpulanKosong(): array
    {
        $kosong = [];

        foreach (array_keys(self::moduls()) as $kunci) {
            $kosong[$kunci] = collect();
        }

        return $kosong;
    }

    /**
     * @return array<int, string>
     */
    private function tokens(string $query): array
    {
        $kata = preg_split('/\s+/u', trim($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_map(
            fn (string $kataKunci): string => $this->escapeLike($kataKunci),
            array_slice($kata, 0, self::BATAS_KATA)
        );
    }

    private function escapeLike(string $nilai): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $nilai);
    }

    /**
     * Setiap token harus cocok di minimal salah satu kolom (AND antar token).
     *
     * @param  array<int, string>  $kolom
     * @param  array<int, string>  $tokens
     */
    private function tokenGroup(array $kolom, array $tokens): Closure
    {
        return function (Builder $query) use ($kolom, $tokens): void {
            foreach ($tokens as $token) {
                $query->where(function (Builder $sub) use ($kolom, $token): void {
                    foreach ($kolom as $kolomItem) {
                        $sub->orWhere($kolomItem, 'like', '%'.$token.'%');
                    }
                });
            }
        };
    }

    /**
     * Prioritaskan hasil yang kata kuncinya ada di judul/nama.
     *
     * @param  array<int, string>  $tokens
     */
    private function urutkanJudul(Builder $query, string $kolom, array $tokens): void
    {
        if ($tokens === []) {
            return;
        }

        $bindings = array_map(fn (string $token): string => '%'.mb_strtolower($token).'%', $tokens);
        $syarat = array_fill(0, count($bindings), 'LOWER('.$kolom.') LIKE ?');

        $query->orderByRaw(
            'CASE WHEN '.implode(' AND ', $syarat).' THEN 0 ELSE 1 END',
            $bindings
        );
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function queryModul(string $modul, array $tokens, int $limit): Collection
    {
        return match ($modul) {
            'wisata' => $this->wisata($tokens, $limit),
            'kuliner' => $this->kuliner($tokens, $limit),
            'berita' => $this->berita($tokens, $limit),
            'sejarah' => $this->sejarah($tokens, $limit),
            'galeri' => $this->galeri($tokens, $limit),
            default => collect(),
        };
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function wisata(array $tokens, int $limit): Collection
    {
        $query = Wisata::query();

        if ($tokens !== []) {
            $query->where($this->tokenGroup(
                ['nama_wisata', 'kategori', 'lokasi', 'deskripsi', 'jam_operasional'],
                $tokens
            ));
            $this->urutkanJudul($query, 'nama_wisata', $tokens);
        }

        return $query->latest()->take($limit)->get();
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function kuliner(array $tokens, int $limit): Collection
    {
        $query = Kuliner::aktif();

        if ($tokens !== []) {
            $query->where($this->tokenGroup(
                ['nama_kuliner', 'kategori_suhu', 'deskripsi', 'alamat_lengkap', 'jam_operasional'],
                $tokens
            ));
            $this->urutkanJudul($query, 'nama_kuliner', $tokens);
        }

        return $query->latest()->take($limit)->get();
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function berita(array $tokens, int $limit): Collection
    {
        $query = Berita::query();

        if ($tokens !== []) {
            $query->where($this->tokenGroup(['judul', 'kategori', 'isi'], $tokens));
            $this->urutkanJudul($query, 'judul', $tokens);
        }

        return $query->latest('tanggal')->take($limit)->get();
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function sejarah(array $tokens, int $limit): Collection
    {
        $query = Sejarah::withCount('babs');

        if ($tokens !== []) {
            $query->where(function (Builder $outer) use ($tokens): void {
                $outer->where($this->tokenGroup(['judul_topik', 'ringkasan'], $tokens));
                $outer->orWhereHas('babs', $this->tokenGroup(['judul_bab', 'isi_bab'], $tokens));
            });
            $this->urutkanJudul($query, 'judul_topik', $tokens);
        }

        return $query->latest()->take($limit)->get();
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function galeri(array $tokens, int $limit): Collection
    {
        $query = Galeri::query();

        if ($tokens !== []) {
            $query->where($this->tokenGroup(['judul', 'kategori_objek', 'keterangan'], $tokens));
            $this->urutkanJudul($query, 'judul', $tokens);
        }

        return $query->latest()->take($limit)->get();
    }

    private function judulItem(string $modul, mixed $model): string
    {
        return match ($modul) {
            'wisata' => (string) $model->nama_wisata,
            'kuliner' => (string) $model->nama_kuliner,
            'berita' => (string) $model->judul,
            'sejarah' => (string) $model->judul_topik,
            'galeri' => (string) $model->judul,
            default => '',
        };
    }

    private function metaItem(string $modul, mixed $model): string
    {
        return match ($modul) {
            'wisata' => (string) ($model->lokasi ?: 'Bandung'),
            'kuliner' => (string) ($model->kategori_suhu ?: 'Kuliner'),
            'berita' => $model->tanggal ? $model->tanggal->format('d M Y') : 'Berita',
            'sejarah' => ($model->babs_count ?? 0).' bab',
            'galeri' => (string) ($model->kategori_objek ?: 'Galeri'),
            default => '',
        };
    }

    private function urlItem(string $modul, mixed $model): string
    {
        return match ($modul) {
            'wisata' => route('public.wisata.show', $model),
            'kuliner' => route('public.kuliner.show', $model),
            'berita' => route('public.berita.show', $model),
            'sejarah' => route('public.sejarah.show', $model),
            'galeri' => route('public.galeri.show', $model),
            default => route('home'),
        };
    }
}
