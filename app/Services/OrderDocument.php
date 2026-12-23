<?php

namespace App\Services;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use ZipArchive;

class OrderDocument implements ValidationRule
{
    private const TYPES = ['pdf', 'docx', 'txt'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $extension = strtolower($value->getClientOriginalExtension());
        $mime = $value->getMimeType();
        $valid = match ($extension) {
            'pdf' => $mime === 'application/pdf'
                && file_get_contents($value->getPathname(), false, null, 0, 5) === '%PDF-',
            'txt' => $mime === 'text/plain',
            'docx' => in_array($mime, ['application/zip', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], true)
                && $this->isWordDocument($value),
            default => false,
        };
        if (!$valid) {
            $fail('Choose a valid PDF, Word (.docx) or plain text (.txt) file.');
        }
    }

    private function isWordDocument(UploadedFile $file): bool
    {
        if (!class_exists(ZipArchive::class)) return false;
        $archive = new ZipArchive();
        if ($archive->open($file->getPathname(), ZipArchive::RDONLY) !== true) return false;
        try {
            return $archive->locateName('[Content_Types].xml') !== false
                && $archive->locateName('word/document.xml') !== false
                && $archive->locateName('word/vbaProject.bin', ZipArchive::FL_NOCASE) === false;
        } finally {
            $archive->close();
        }
    }

    private static function path(string $submission, string $extension): string
    {
        return storage_path('app/order-documents/'.hash('sha256', $submission).'.'.$extension);
    }

    public static function save(UploadedFile $file, string $submission): string
    {
        $path = self::path($submission, strtolower($file->getClientOriginalExtension()));
        File::ensureDirectoryExists(dirname($path), 0700);
        $file->move(dirname($path), basename($path));
        return $path;
    }

    public static function find(string $submission): ?string
    {
        foreach (self::TYPES as $extension) {
            $path = self::path($submission, $extension);
            if (is_file($path)) return $path;
        }
        return null;
    }
}