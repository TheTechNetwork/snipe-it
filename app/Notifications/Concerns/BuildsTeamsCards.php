<?php

namespace App\Notifications\Concerns;

use NotificationChannels\MicrosoftTeams\ContentBlocks\Fact;
use NotificationChannels\MicrosoftTeams\ContentBlocks\FactSet;
use NotificationChannels\MicrosoftTeams\ContentBlocks\TextBlock;
use NotificationChannels\MicrosoftTeams\MicrosoftTeamsAdaptiveCard;

trait BuildsTeamsCards
{
    /**
     * @param  array<string, string>  $facts
     */
    protected static function teamsCard(string $endpoint, string $title, array $facts, ?string $subject = null): MicrosoftTeamsAdaptiveCard
    {
        $content = [];

        if ($subject) {
            $content[] = TextBlock::create()->setText($subject)->setWeight('Bolder')->setWrap(true);
        }

        $content[] = FactSet::create()->setFacts(array_map(
            fn (string $name, string $value) => Fact::create()->setTitle($name)->setValue($value),
            array_keys($facts),
            $facts,
        ));

        return MicrosoftTeamsAdaptiveCard::create()
            ->to($endpoint)
            ->title($title)
            ->fullWidth()
            ->content($content);
    }
}
