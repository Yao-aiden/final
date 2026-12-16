<?php

class ProductImage {
    private const DIRECTORY = __DIR__ . '/../images/';

    public static function upload($file) {
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Image upload failed. Check the file size and try again.');
        }

        $types = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp'
        ];
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset($types[$info[2]]) || mime_content_type($file['tmp_name']) !== $info['mime']) {
            throw new RuntimeException('Please upload a valid JPG, PNG, GIF or WebP image.');
        }

        $path = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $types[$info[2]];
        if (!@move_uploaded_file($file['tmp_name'], self::DIRECTORY . $path)) {
            throw new RuntimeException('Could not save the image. Please try again.');
        }
        return $path;
    }

    public static function remove($path) {
        // Only remove files created by this uploader, never the original catalogue.
        if (preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|gif|webp)$~D', $path ?? '')) {
            $file = self::DIRECTORY . $path;
            if (is_file($file) && !@unlink($file)) {
                error_log('Could not remove unused product image.');
            }
        }
    }
}
