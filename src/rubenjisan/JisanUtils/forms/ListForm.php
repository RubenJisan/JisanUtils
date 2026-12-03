<?php
declare(strict_types=1);

namespace rubenjisan\JisanUtils\forms;

use dktapps\pmforms\FormIcon;
use dktapps\pmforms\MenuForm;
use dktapps\pmforms\MenuOption;
use pocketmine\player\Player;
use rubenjisan\JisanLanguages\Lang;
use rubenjisan\JisanUtils\JisanUtils;

class ListForm extends MenuForm
{
    /**
     * @param string[]      $items
     * @param callable|null $onSelect fn(Player $player, string $item): void
     * @param callable|null $onSearch
     * @param callable|null $onBack
     * @param callable|null $onClose
     */
    public function __construct(
        Player $player,
        array $items,
        string $title,
        ?string $content = null,
        ?callable $onSelect = null,
        ?callable $onSearch = null,
        ?callable $onBack = null,
        ?callable $onClose = null
    ) {
        $items = array_values($items);
        $options = [];
        if ($onSearch) {
            $options[] = new MenuOption(
                Lang::Message(
                    $player,
                    Lang::Code("forms.menu.search"),
                    "§lBuscar"
                ),
                new FormIcon(JisanUtils::getIconPath("search"), FormIcon::IMAGE_TYPE_PATH)
            );
        }
        foreach ($items as $item) {
            $options[] = new MenuOption((string) $item);
        }
        if ($onBack) {
            $options[] = new MenuOption(
                Lang::Message(
                    $player,
                    Lang::Code("forms.menu.back"),
                    "§l§cRegresar"
                ),
                new FormIcon(JisanUtils::getIconPath("back"), FormIcon::IMAGE_TYPE_PATH)
            );
        }
        if ($items === []) {
            $content = Lang::Message(
                $player,
                Lang::Code("forms.menu.empty"),
                "No hay elementos para mostrar."
            );
        }
        $offset = $onSearch ? 1 : 0;
        $backIndex = $offset + count($items);
        parent::__construct(
            $title, $content ?? "",
            $options,
            function (Player $player, int $selected) use ($items, $offset, $backIndex, $onSearch, $onSelect, $onBack): void {
                if ($onSearch && $selected === 0) {
                    $onSearch($player);
                    return;
                }
                if ($onBack && $selected === $backIndex) {
                    $onBack($player);
                    return;
                }
                $index = $selected - $offset;
                if ($onSelect && isset($items[$index])) {
                    $onSelect($player, $items[$index]);
                }
            },
            $onClose
        );
    }
}