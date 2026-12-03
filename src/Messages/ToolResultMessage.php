<?php

namespace Laravel\Ai\Messages;

use Illuminate\Support\Collection;
use Laravel\Ai\Responses\Data\ToolResult;

class ToolResultMessage extends Message
{
    /** @var Collection<int, ToolResult> */
    public Collection $toolResults;

    /**
     * Raw provider content blocks sent verbatim instead of the mapped tool results.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $replayBlocks = [];

    /**
     * Create a new text conversation message instance.
     *
     * @param  Collection<int, ToolResult>  $toolResults
     * @param  array<int, array<string, mixed>>  $replayBlocks
     */
    public function __construct(Collection $toolResults, array $replayBlocks = [])
    {
        parent::__construct('tool_result', content: null);

        $this->toolResults = $toolResults;
        $this->replayBlocks = $replayBlocks;
    }
}
