<?php

namespace Requests;

class UploadSourceFileRequest
{
    /** @var string */
    public $file; // path or file resource

    /** @var string */
    public $fileContents; // file contents
    /** @var string */
    public $fileName; // file name when using file contents

    /** @var string */
    public $batchName; // REQUIRED

    /** @var bool|null */
    public $extractArchive; // OPTIONAL

    /** @var string|null */
    public $fileFormatName; // OPTIONAL, required for parsable files only

    /** @var string[]|null */
    public $targetLanguages; // OPTIONAL

    /** @var array|null */
    public $metadata; // OPTIONAL, [key=>value]

    /** @var bool|null */
    public $overwrite; // OPTIONAL

    /** @var string|null */
    public $clientIdentifier; // OPTIONAL

    /** @var bool|null */
    public $removeFolders; // OPTIONAL

    /** @var bool|null */
    public $returnTargets; // OPTIONAL

    /** @var bool|null */
    public $useDefaultWorkflow; // OPTIONAL

    /**
     * Returns array for multipart/form-data.
     */
    public function toMultipart(): array
    {
        $data = [
            [
                'name' => 'batchName',
                'contents' => $this->batchName,
            ],
        ];
        if (isset($this->file)) {
            $data[] = [
                'name' => 'file',
                'contents' => fopen($this->file, 'r'),
                'filename' => basename($this->file),
            ];
        } elseif (isset($this->fileContents) && isset($this->fileName)) {
            $data[] = [
                'name' => 'file',
                'contents' => $this->fileContents,
                'filename' => $this->fileName,
            ];
        } else {
            throw new \InvalidArgumentException("Provide either filePath or fileContents (with filename)");
        }

        if ($this->extractArchive !== null) {
            $data[] = [
                'name' => 'extractArchive',
                'contents' => $this->extractArchive ? 'true' : 'false',
            ];
        }
        if ($this->fileFormatName !== null) {
            $data[] = [
                'name' => 'fileFormatName',
                'contents' => $this->fileFormatName,
            ];
        }
        if ($this->targetLanguages !== null) {
            $data[] = [
                'name' => 'targetLanguages',
                'contents' => implode(',', $this->targetLanguages),
            ];
        }
        if ($this->metadata !== null && is_array($this->metadata)) {
            foreach ($this->metadata as $key => $value) {
                $data[] = [
                    'name' => "metadata[$key]",
                    'contents' => $value,
                ];
            }
        }
        if ($this->overwrite !== null) {
            $data[] = [
                'name' => 'overwrite',
                'contents' => $this->overwrite ? 'true' : 'false',
            ];
        }
        if ($this->clientIdentifier !== null) {
            $data[] = [
                'name' => 'clientIdentifier',
                'contents' => $this->clientIdentifier,
            ];
        }
        if ($this->removeFolders !== null) {
            $data[] = [
                'name' => 'removeFolders',
                'contents' => $this->removeFolders ? 'true' : 'false',
            ];
        }
        if ($this->returnTargets !== null) {
            $data[] = [
                'name' => 'returnTargets',
                'contents' => $this->returnTargets ? 'true' : 'false',
            ];
        }
        if ($this->useDefaultWorkflow !== null) {
            $data[] = [
                'name' => 'useDefaultWorkflow',
                'contents' => $this->useDefaultWorkflow ? 'true' : 'false',
            ];
        }
        return $data;
    }
}