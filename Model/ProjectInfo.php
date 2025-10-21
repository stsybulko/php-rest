<?php

namespace Model;

class ProjectInfo
{
    /** @var string */
    public $name;
    /** @var bool */
    public $enabled;
    /** @var bool */
    public $autoStartSubmission;
    /** @var bool */
    public $quoteEnabled;
    /** @var FileFormatProfile[] */
    public $fileFormatProfiles = [];
    /** @var string|null */
    public $quoteScope;
    /** @var bool */
    public $autoQuote;
    /** @var int */
    public $projectId;
    /** @var WorkflowDefinition[] */
    public $workflowDefinitions = [];
    /** @var ProjectLanguageDirection[] */
    public $projectLanguageDirections = [];
    /** @var int */
    public $organizationId;
    /** @var int */
    public $costScopeId;
    /** @var int */
    public $defaultWorkflowDefinitionId;
    /** @var string */
    public $shortCode;

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);

        $obj = new self();
        $obj->name = $data['name'] ?? '';
        $obj->enabled = $data['enabled'] ?? false;
        $obj->autoStartSubmission = $data['autoStartSubmission'] ?? false;
        $obj->quoteEnabled = $data['quoteEnabled'] ?? false;

        $obj->fileFormatProfiles = [];
        if (!empty($data['fileFormatProfiles']) && is_array($data['fileFormatProfiles'])) {
            foreach ($data['fileFormatProfiles'] as $ffp) {
                $obj->fileFormatProfiles[] = FileFormatProfile::fromArray($ffp);
            }
        }

        $obj->quoteScope = $data['quoteScope'] ?? null;
        $obj->autoQuote = $data['autoQuote'] ?? false;
        $obj->projectId = $data['projectId'] ?? 0;

        $obj->workflowDefinitions = [];
        if (!empty($data['workflowDefinitions']) && is_array($data['workflowDefinitions'])) {
            foreach ($data['workflowDefinitions'] as $wd) {
                $obj->workflowDefinitions[] = WorkflowDefinition::fromArray($wd);
            }
        }

        $obj->projectLanguageDirections = [];
        if (!empty($data['projectLanguageDirections']) && is_array($data['projectLanguageDirections'])) {
            foreach ($data['projectLanguageDirections'] as $ld) {
                $obj->projectLanguageDirections[] = ProjectLanguageDirection::fromArray($ld);
            }
        }

        $obj->organizationId = $data['organizationId'] ?? 0;
        $obj->costScopeId = $data['costScopeId'] ?? 0;
        $obj->defaultWorkflowDefinitionId = $data['defaultWorkflowDefinitionId'] ?? 0;
        $obj->shortCode = $data['shortCode'] ?? '';

        return $obj;
    }
}