<?php

namespace Requests;

class UploadReferenceFileRequest
{
    /**
     * @var resource|string File resource or file path
     */
    public $file;
    /**
     * @var bool|null
     */
    public $submissionLevel;
    /**
     * @var string|null
     */
    public $targetLanguageLevel;
    /**
     * @var bool|null
     */
    public $extractArchive;

    /**
     * @param resource|string $file
     * @param bool|null $submissionLevel
     * @param string|null $targetLanguageLevel
     * @param bool|null $extractArchive
     */
    public function __construct(
        $file,
        ?bool $submissionLevel = null,
        ?string $targetLanguageLevel = null,
        ?bool $extractArchive = null
    ) {
        if ($submissionLevel && $targetLanguageLevel) {
            throw new \InvalidArgumentException("Only one of submissionLevel and targetLanguageLevel can be specified.");
        }
        $this->file = $file;
        $this->submissionLevel = $submissionLevel;
        $this->targetLanguageLevel = $targetLanguageLevel;
        $this->extractArchive = $extractArchive;
    }

    /**
     * Format for multipart upload
     * @return array
     */
    public function toMultipart(): array
    {
        $multipart = [];
        // File part
        if (is_string($this->file)) {
            $multipart[] = [
                'name' => 'file',
                'contents' => fopen($this->file, 'r'),
                'filename' => basename($this->file)
            ];
        } else {
            $multipart[] = [
                'name' => 'file',
                'contents' => $this->file,
                'filename' => 'reference-file'
            ];
        }
        if ($this->submissionLevel !== null) {
            $multipart[] = [
                'name' => 'submissionLevel',
                'contents' => $this->submissionLevel ? 'true' : 'false'
            ];
        }
        if ($this->targetLanguageLevel !== null) {
            $multipart[] = [
                'name' => 'targetLanguageLevel',
                'contents' => $this->targetLanguageLevel
            ];
        }
        if ($this->extractArchive !== null) {
            $multipart[] = [
                'name' => 'extractArchive',
                'contents' => $this->extractArchive ? 'true' : 'false'
            ];
        }
        return $multipart;
    }
}