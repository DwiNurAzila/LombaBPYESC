<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspiration extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'theme',
        'category_label',
        'origin_label',
        'palette_name',
        'color_palette',
        'curator_name',
        'estimated_budget',
        'info_highlights',
        'ritual_steps',
        'equipment_items',
        'content',
        'status',
    ];

    protected $casts = [
        'color_palette' => 'array',
        'info_highlights' => 'array',
        'ritual_steps' => 'array',
        'equipment_items' => 'array',
    ];

    /**
     * Curated mood palette presets used across Admin CRUD and Customer filters.
     *
     * @return array<string, array<int, string>>
     */
    public static function palettePresets(): array
    {
        return [
            'Earthy Warm Brown & Terracotta' => ['#6F533D', '#A76D52', '#E5CBB8'],
            'Champagne & Ivory White' => ['#F5ECE0', '#DFC9AE', '#B89F84'],
            'Sage Green & Botanical' => ['#7F9481', '#B5C4B2', '#EFEAE2'],
            'Sunset Ochre & Deep Gold' => ['#D39A46', '#9D7333', '#F3DFC1'],
            'Dusty Rose & Soft Mocha' => ['#B8868A', '#7D5C58', '#F2DFDD'],
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(InspirationImage::class)->orderByDesc('is_cover')->orderBy('sort_order')->orderBy('id');
    }

    public function coverUrl(): ?string
    {
        $img = $this->images->firstWhere('is_cover', true) ?? $this->images->first();

        return $img ? \Illuminate\Support\Facades\Storage::url($img->image_path) : null;
    }

    /**
     * @return array<int, string>
     */
    public function paletteColors(): array
    {
        $colors = array_values(array_filter(
            is_array($this->color_palette) ? $this->color_palette : [],
            fn ($hex) => is_string($hex) && preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)
        ));

        if (!empty($colors)) {
            return $colors;
        }

        if ($this->palette_name && isset(self::palettePresets()[$this->palette_name])) {
            return self::palettePresets()[$this->palette_name];
        }

        return ['#6F533D', '#C98A68', '#F3DFD1'];
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function highlightsList(): array
    {
        $raw = is_array($this->info_highlights) ? $this->info_highlights : [];
        $items = array_values(array_filter($raw, fn ($row) => is_array($row) && trim((string) ($row['label'] ?? '')) !== '' && trim((string) ($row['value'] ?? '')) !== ''));

        if (!empty($items)) {
            return $items;
        }

        return [
            ['label' => 'TEMA KONSEP', 'value' => $this->theme],
            ['label' => 'PALET WARNA', 'value' => $this->palette_name ?? 'Terkurasi'],
            ['label' => 'KURATOR / VENDOR', 'value' => $this->curator_name ?: 'Kurator Sakura'],
            ['label' => 'ESTIMASI BIAYA', 'value' => $this->estimated_budget ?: 'Sesuai Kebutuhan'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function ritualStepsList(): array
    {
        $raw = is_array($this->ritual_steps) ? $this->ritual_steps : [];
        $items = array_values(array_filter($raw, fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== ''));

        if (!empty($items)) {
            return $items;
        }

        if ($this->ritual_steps === null) {
            return [
                [
                    'phase_label' => 'TAHAP AWAL • PERSIAPAN',
                    'title' => 'Penataan Area & Moodboard ' . $this->theme,
                    'description' => 'Penyelarasan tata ruang, pencahayaan, dan palet warna ' . ($this->palette_name ?? 'utama') . ' sebelum tamu undangan hadir.',
                    'meaning' => 'Menciptakan kesan pertama yang hangat, rapi, dan selaras dengan karakter acara.',
                    'is_highlighted' => false,
                ],
                [
                    'phase_label' => 'INTI ACARA • PROSESI UTAMA',
                    'title' => 'Rangkaian Momen Sakral & Jamuan',
                    'description' => 'Pelaksanaan inti acara yang dipandu tim koordinator profesional agar alur prosesi dan kenyamanan tamu terjaga.',
                    'meaning' => 'Menghadirkan momen khidmat sekaligus berkesan bagi kedua mempelai dan keluarga.',
                    'is_highlighted' => true,
                ],
                [
                    'phase_label' => 'TAHAP AKHIR • DOKUMENTASI',
                    'title' => 'Sesi Foto Keluarga & Ramah Tamah',
                    'description' => 'Pengarahan sesi foto bersama keluarga besar serta kerabat dengan latar dekorasi utama.',
                    'meaning' => 'Mengabadikan kehangatan silaturahmi sebagai kenangan abadi.',
                    'is_highlighted' => false,
                ],
            ];
        }

        return [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function equipmentItemsList(): array
    {
        $raw = is_array($this->equipment_items) ? $this->equipment_items : [];
        $items = array_values(array_filter($raw, fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== ''));

        if (!empty($items)) {
            return $items;
        }

        if ($this->equipment_items === null) {
            return [
                [
                    'title' => 'Dekorasi Utama & Floral Styling',
                    'description' => 'Rangkaian bunga segar dan struktur backdrop sesuai tema ' . $this->theme . '.',
                    'status_label' => 'TERSEDIA PAKET',
                ],
                [
                    'title' => 'Tata Cahaya & Ambience',
                    'description' => 'Pencahayaan hangat yang menonjolkan palet warna ' . ($this->palette_name ?? 'pilihan') . '.',
                    'status_label' => 'SIAP INSTALASI',
                ],
                [
                    'title' => 'Koordinator & Perlengkapan Teknis',
                    'description' => 'Tim lapangan dan perlengkapan pendukung rundown agar acara berjalan tepat waktu.',
                    'status_label' => 'TERMASUK KRU',
                ],
            ];
        }

        return [];
    }
}
