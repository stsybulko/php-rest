<?php

namespace Model;

class Project
{
    /** @var string */
    public $name;

    /** @var bool */
    public $enabled;

    /** @var string */
    public $quoteScope;

    /** @var bool */
    public $autoQuote;

    /** @var int */
    public $projectId;

    /** @var int */
    public $organizationId;

    /** @var string */
    public $shortCode;

    /** @var bool */
    public $quoteEnabled;

    /** @var int */
    public $costScopeId;

    /** @var bool */
    public $autoStartSubmission;

    /** @var int */
    public $defaultWorkflowDefinitionId;

    /** @var bool */
    public $displayMslaLevel;

    public static function fromJson($data): self
    {
        $instance = new self();
        $instance->name = $data['name'] ?? '';
        $instance->enabled = $data['enabled'] ?? false;
        $instance->quoteScope = $data['quoteScope'] ?? '';
        $instance->autoQuote = $data['autoQuote'] ?? false;
        $instance->projectId = $data['projectId'] ?? 0;
        $instance->organizationId = $data['organizationId'] ?? 0;
        $instance->shortCode = $data['shortCode'] ?? '';
        $instance->quoteEnabled = $data['quoteEnabled'] ?? false;
        $instance->costScopeId = $data['costScopeId'] ?? 0;
        $instance->autoStartSubmission = $data['autoStartSubmission'] ?? false;
        $instance->defaultWorkflowDefinitionId = $data['defaultWorkflowDefinitionId'] ?? 0;
        $instance->displayMslaLevel = $data['displayMslaLevel'] ?? false;
        return $instance;
    }
}

?>