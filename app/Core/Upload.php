<?php
declare(strict_types=1);
namespace App\Core;

final class Upload {
    /** Сохраняет изображение (jpg/png/webp). Возвращает имя файла или null, если файл не выбран. */
    static function image(string $field): ?string {
        $f = $_FILES[$field] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > config('app.max_upload')) throw new \RuntimeException('Файл не загружен или больше 2 МБ.');
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][(new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])] ?? null;
        if (!$ext || !@getimagesize($f['tmp_name'])) throw new \RuntimeException('Допустимы изображения JPG, PNG и WebP.');
        $dir = config('app.upload_dir'); if (!is_dir($dir)) mkdir($dir, 0755, true);
        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new \RuntimeException('Не удалось сохранить файл.');
        return $name;
    }
}
