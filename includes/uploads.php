<?php
/**
 * Image and video uploads from the admin panel.
 * Images are saved twice: the original under products/ or installations/, and a web-optimised
 * copy (max 1200px) under assets/opt/, which is what the website actually loads.
 */
require_once __DIR__ . '/bootstrap.php';

const IMAGE_MAX_SIDE = 1200;
const IMAGE_MAX_BYTES = 25 * 1024 * 1024;
const VIDEO_MAX_BYTES = 500 * 1024 * 1024;

function upload_error_message(int $code): string
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'The file is larger than the server allows (' . ini_get('upload_max_filesize') . ').';
        case UPLOAD_ERR_PARTIAL:
            return 'The upload was interrupted. Please try again.';
        case UPLOAD_ERR_NO_FILE:
            return 'No file was chosen.';
        default:
            return 'The server could not save the upload (error ' . $code . ').';
    }
}

function upload_was_sent(?array $file): bool
{
    return is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

function safe_file_stem(string $originalName): string
{
    $stem = strtolower(pathinfo($originalName, PATHINFO_FILENAME));
    $stem = trim(preg_replace('/[^a-z0-9]+/', '-', $stem), '-');
    return substr($stem !== '' ? $stem : 'file', 0, 60) . '-' . bin2hex(random_bytes(3));
}

function ensure_dir(string $dir): void
{
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Could not create folder ' . $dir);
    }
}

/** Save an uploaded image into $folder ("products" or "installations"). Returns the stored path. */
function save_uploaded_image(array $file, string $folder): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message((int) $file['error']));
    }
    if ($file['size'] > IMAGE_MAX_BYTES) {
        throw new RuntimeException('Image is too large (max 25 MB).');
    }
    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) {
        throw new RuntimeException('Please upload a JPG, PNG or WEBP image.');
    }
    // WEBP is converted to JPG because the site only optimises jpg/png.
    $ext = $types[$info[2]] === 'png' ? 'png' : 'jpg';
    $rel = $folder . '/' . safe_file_stem($file['name']) . '.' . $ext;

    ensure_dir(APP_ROOT . '/' . $folder);
    ensure_dir(APP_ROOT . '/assets/opt/' . $folder);
    $original = APP_ROOT . '/' . $rel;
    $optimised = APP_ROOT . '/assets/opt/' . $rel;

    if (!function_exists('imagecreatetruecolor')) {
        // No GD on this server: store the file as-is in both places.
        if (!move_uploaded_file($file['tmp_name'], $original)) {
            throw new RuntimeException('Could not save the image.');
        }
        copy($original, $optimised);
        return $rel;
    }

    $src = load_gd_image($file['tmp_name'], $info[2]);
    $src = fix_jpeg_orientation($src, $file['tmp_name'], $info[2]);
    write_gd_image($src, $original, $ext, 0);
    write_gd_image($src, $optimised, $ext, IMAGE_MAX_SIDE);
    imagedestroy($src);
    return $rel;
}

function load_gd_image(string $path, int $type)
{
    switch ($type) {
        case IMAGETYPE_JPEG:
            $img = @imagecreatefromjpeg($path);
            break;
        case IMAGETYPE_PNG:
            $img = @imagecreatefrompng($path);
            break;
        default:
            $img = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
    }
    if (!$img) {
        throw new RuntimeException('The image file could not be read.');
    }
    return $img;
}

function fix_jpeg_orientation($img, string $path, int $type)
{
    if ($type !== IMAGETYPE_JPEG || !function_exists('exif_read_data')) {
        return $img;
    }
    $exif = @exif_read_data($path);
    $angle = [3 => 180, 6 => -90, 8 => 90][(int) ($exif['Orientation'] ?? 1)] ?? 0;
    if ($angle !== 0) {
        $rotated = imagerotate($img, $angle, 0);
        if ($rotated) {
            imagedestroy($img);
            return $rotated;
        }
    }
    return $img;
}

function write_gd_image($src, string $dest, string $ext, int $maxSide): void
{
    $w = imagesx($src);
    $h = imagesy($src);
    $scale = ($maxSide > 0 && max($w, $h) > $maxSide) ? $maxSide / max($w, $h) : 1;
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));
    $out = imagecreatetruecolor($nw, $nh);
    if ($ext === 'png') {
        imagealphablending($out, false);
        imagesavealpha($out, true);
    } else {
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
    }
    imagecopyresampled($out, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $ok = $ext === 'png' ? imagepng($out, $dest, 6) : imagejpeg($out, $dest, $maxSide > 0 ? 80 : 90);
    imagedestroy($out);
    if (!$ok) {
        throw new RuntimeException('Could not write the image file.');
    }
}

/** Save an uploaded MP4. Returns the stored path (served from assets/opt/videos/...). */
function save_uploaded_video(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message((int) $file['error']));
    }
    if ($file['size'] > VIDEO_MAX_BYTES) {
        throw new RuntimeException('Video is too large (max 500 MB).');
    }
    $isMp4 = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) === 'mp4';
    if ($isMp4 && function_exists('finfo_open')) {
        $mime = (string) finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']);
        $isMp4 = in_array($mime, ['video/mp4', 'application/mp4', 'video/quicktime', 'application/octet-stream'], true);
    }
    if (!$isMp4) {
        throw new RuntimeException('Please upload an MP4 video.');
    }
    $rel = 'videos/uploads/' . safe_file_stem($file['name']) . '.mp4';
    ensure_dir(APP_ROOT . '/assets/opt/videos/uploads');
    if (!move_uploaded_file($file['tmp_name'], APP_ROOT . '/assets/opt/' . $rel)) {
        throw new RuntimeException('Could not save the video.');
    }
    return $rel;
}
