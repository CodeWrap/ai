<?php

namespace Laravel\Ai\Messages;

use Illuminate\Support\Collection;

class UserMessage extends Message
{
    /**
     * The message's attachments.
     */
    public Collection $attachments;

    /**
     * Raw provider content blocks sent verbatim instead of the content and attachments.
     *
     * @var array<int, array<string, mixed>>
     */
    public array $replayBlocks = [];

    /**
     * Create a new text conversation message instance.
     *
     * @param  array<int, array<string, mixed>>  $replayBlocks
     */
    public function __construct(string $content, Collection|array $attachments = [], array $replayBlocks = [])
    {
        parent::__construct('user', $content);

        $this->attachments = Collection::wrap($attachments);
        $this->replayBlocks = $replayBlocks;
    }
}
