<?php

namespace Requests;

class CancelSubmissionRequest
{
    /** @var int[]|null */
    public $targetIds = null;
    /** @var int[]|null */
    public $documentIds = null;

    /**
     * Construct with either targetIds or documentIds.
     * @param int[]|null $targetIds
     * @param int[]|null $documentIds
     */
    public function __construct(?array $targetIds = null, ?array $documentIds = null)
    {
        $this->targetIds = $targetIds;
        $this->documentIds = $documentIds;
    }

    public function toArray(): array
    {
        if ($this->targetIds !== null) {
            return ['targetIds' => $this->targetIds];
        }
        if ($this->documentIds !== null) {
            return ['documentIds' => $this->documentIds];
        }
        return [];
    }
}