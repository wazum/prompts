<?php

namespace Laravel\Prompts\Themes\Default;

use Laravel\Prompts\Box;

class BoxRenderer extends Renderer
{
    use Concerns\DrawsBoxes;

    /**
     * Render the box.
     */
    public function __invoke(Box $box): string
    {
        $this->box(
            title: $box->title,
            body: $box->message,
            footer: $box->footer,
            color: $box->color,
            info: $box->info,
        );

        return $this;
    }
}
