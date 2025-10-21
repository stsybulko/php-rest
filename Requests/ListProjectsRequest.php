<?php

namespace Requests;

class ListProjectsRequest
{
     /** @var string|null */
    public $projectName;

    /** @var string|null */
    public $shortCode;

    /** @var string|null */
    public $organizationName;

    /** @var int|null */
    public $pageSize;

    /** @var int|null */
    public $pageNumber;

    /**
     * @param string|null $projectName
     * @param string|null $shortCode
     * @param string|null $organizationName
     * @param int|null $pageSize  Minimum is 10, maximum is 200
     * @param int|null $pageNumber
     */
    public function __construct(
        ?string $projectName = null,
        ?string $shortCode = null,
        ?string $organizationName = null,
        ?int $pageSize = null,
        ?int $pageNumber = null
    ) {
        $this->projectName = $projectName;
        $this->shortCode = $shortCode;
        $this->organizationName = $organizationName;
        $this->pageSize = $pageSize;
        $this->pageNumber = $pageNumber;
    }

    /**
     * Convert properties to query parameters array.
     * @return array
     */
    public function toQueryParams(): array
    {
        $params = [];
        if ($this->projectName !== null) $params['projectName'] = $this->projectName;
        if ($this->shortCode !== null) $params['shortCode'] = $this->shortCode;
        if ($this->organizationName !== null) $params['organizationName'] = $this->organizationName;
        if ($this->pageSize !== null) $params['pageSize'] = max(10, min(200, $this->pageSize));
        if ($this->pageNumber !== null) $params['pageNumber'] = $this->pageNumber;
        return $params;
    }
}

?>