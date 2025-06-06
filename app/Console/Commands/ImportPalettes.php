<?php

namespace App\Console\Commands;

use App\Models\Image;
use App\Models\Palette;
use App\Models\Color;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Spatie\Color\Hex;

class ImportPalettes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-palettes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import palettes from previous project';

    private ?User $user = null;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $basePath = env('PREV_PROJECT_MEDIA_PATH');

        if (!$basePath || !File::exists($basePath)) {
            $this->error('Invalid PREV_PROJECT_MEDIA_PATH in .env file');
            return 1;
        }

        // Получаем единственного пользователя
        $this->user = User::first();

        if (!$this->user) {
            $this->error('No users found in database');
            return 1;
        }

        // Получаем список папок и сортируем их по дате создания
        $directories = collect(File::directories($basePath))
            ->map(function ($dir) {
                return [
                    'path' => $dir,
                    'created_at' => File::lastModified($dir)
                ];
            })
            ->sortBy('created_at')
            ->pluck('path');

        $bar = $this->output->createProgressBar(count($directories));
        $bar->start();

        foreach ($directories as $directory) {
            $this->processDirectory($directory, $basePath);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Import completed successfully');
    }

    /**
     * Обработка отдельной директории с палитрой
     */
    private function processDirectory(string $directory, string $basePath): void
    {
        $dataFile = $directory . '/data.json';

        if (!File::exists($dataFile)) {
            $this->warn("data.json not found in {$directory}");
            return;
        }

        $jsonContent = File::get($dataFile);

        if (!$jsonContent) {
            $this->warn("File {$dataFile} is empty");
            return;
        }

        // Сначала пробуем декодировать как JSON
        $data = json_decode($jsonContent, true);

        // Если не получилось декодировать как JSON, пробуем десериализовать
        if ($data === null) {
            // Получаем сырые данные из сериализованной строки
            $unserializedData = unserialize($jsonContent);

            if ($unserializedData === false) {
                $this->warn("Failed to unserialize data in {$dataFile}");
                return;
            }

            // Преобразуем объект в массив
            $data = json_decode(json_encode($unserializedData), true);
        }

        if (!is_array($data)) {
            $this->warn("Invalid data format in {$dataFile}");
            return;
        }

        // Получаем и обрабатываем пути к изображениям
        $originalImage = $this->makeAbsolutePath($data['paths']['originalImage'] ?? '', $basePath);
        $cleanedImage = $this->makeAbsolutePath($data['paths']['cleanedImage'] ?? '', $basePath);

        // Получаем пути к файлам палитр
        $paletteImages = [
            'V1' => $this->makeAbsolutePath($data['paths']['paletteImage']['v1'] ?? '', $basePath),
            'V2' => $this->makeAbsolutePath($data['paths']['paletteImage']['v2'] ?? '', $basePath),
            'V3' => $this->makeAbsolutePath($data['paths']['paletteImage']['v3'] ?? '', $basePath),
        ];

        $palette = $data['palette'] ?? [];

        // Проверяем существование файлов
        if (!File::exists($originalImage)) {
            $this->warn("Original image not found: {$originalImage}");
            return;
        }

        if (!File::exists($cleanedImage)) {
            $this->warn("Cleaned image not found: {$cleanedImage}");
            return;
        }

        // Проверяем существование файлов палитр
        foreach ($paletteImages as $variant => $path) {
            if (!File::exists($path)) {
                $this->warn("Palette {$variant} image not found: {$path}");
                return;
            }
        }

        $this->savePaletteData($directory, $originalImage, $cleanedImage, $paletteImages, $palette);
    }

    /**
     * Сохранение данных палитры в базу
     */
    private function savePaletteData(
        string $directory,
        string $originalImage,
        string $cleanedImage,
        array $paletteImages,
        array $colors
    ): void {
        try {
            DB::beginTransaction();

            // Создаем основную модель изображения
            $timestamp = Carbon::createFromTimestamp(File::lastModified($directory));

            if (Image::where('uuid', basename($directory))->exists()) {
                $image = Image::where('uuid', basename($directory))->first();
            } else {
                $image = new Image();
                $image->uuid = basename($directory); // Используем UUID из имени директории
                $image->created_at = $timestamp;
                $image->updated_at = $timestamp;
                $image->user()->associate($this->user);
                $image->save();
            }

            // Добавляем изображения
            $image
                ->copyMedia($originalImage)
                ->setFileName(get_trans_name_file($originalImage))
                ->toMediaCollection('default');

            $image
                ->copyMedia($cleanedImage)
                ->setFileName(get_trans_name_file($cleanedImage))
                ->toMediaCollection('cleaned');

            // Создаем варианты палитр
            foreach ($paletteImages as $version => $imagePath) {
                $palette = new Palette([
                    'algorithm_name' => $version,
                ]);
                $palette->image()->associate($image);
                $palette->save();

                // Добавляем изображение палитры
                $palette
                    ->copyMedia($imagePath)
                    ->setFileName(get_trans_name_file($imagePath))
                    ->toMediaCollection('default');

                // Создаем и связываем цвета
                $db_colors = collect($colors[mb_strtolower($version)] ?? [])
                    ->map(function ($hex) {
                        $hex = ltrim($hex, '#');
                        $hexColor = Hex::fromString('#' . $hex);
                        $hslColor = $hexColor->toHsl();

                        return Color::firstOrCreate(
                            ['hex' => $hex],
                            ['hue' => (int) $hslColor->hue()]
                        );
                    });

                $palette->colors()->attach($db_colors->pluck('id'));
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Error processing directory {$directory}: " . $e->getMessage());
        }
    }

    /**
     * Преобразование относительного пути в абсолютный
     */
    private function makeAbsolutePath(string $relativePath, string $basePath): string
    {
        // Убираем начальный слеш
        $relativePath = ltrim($relativePath, '/');

        // Убираем 'media/' из начала относительного пути, так как она уже есть в базовом пути
        $relativePath = preg_replace('#^media/#', '', $relativePath);

        // Объединяем пути
        return rtrim($basePath, '/') . '/' . $relativePath;
    }
}
