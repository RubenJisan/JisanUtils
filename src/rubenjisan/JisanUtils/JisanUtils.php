<?php

declare(strict_types=1);

namespace rubenjisan\JisanUtils;

use pocketmine\player\Player;


final class JisanUtils {

    /**
     * Replaces placeholders in a command string with the player's information.
     * Placeholders: {player}, {x}, {y}, {z}, {world}
     * @param Player $player
     * @param string $command
     * @return string
     */
    public static function getRunnableCommand(Player $player, string $command): string {
        $name = $player->getName();
        $safeName = preg_match('/\s/', $name) === 1 ? '"' . $name . '"' : $name;
        return ltrim(
            str_replace(
                ["{player}", "{x}", "{y}", "{z}", "{world}"],
                [
                    $safeName,
                    $player->getPosition()->getX(),
                    $player->getPosition()->getY(),
                    $player->getPosition()->getZ(),
                    $player->getWorld()->getDisplayName()
                ],
                $command
            )
        );
    }

    /**
     * Returns the path to the icon texture based on the provided icon texture name.
     * @param string $iconTextureName
     * @return string
     */
    public static function getIconPath(string $iconTextureName): string {
        return "textures/icons/" . $iconTextureName.".png";
    }

    /**
     * Checks if the icon texture exists based on the provided icon texture name.
     * @param string $iconTextureName
     * @return bool
     */
    public static function iconExists(string $iconTextureName): bool {
        return file_exists(self::getIconPath($iconTextureName));
    }
}
