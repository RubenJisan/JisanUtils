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
     * @param (string|MenuOption)[] $items
     * @param callable|null         $onSelect fn(Player $player, string $item): void
     * @param callable|null         $onSearch
     * @param callable|null         $onBack
     * @param callable|null         $onClose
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
        $labels = [];
        foreach ($items as $item) {
            $option = $item instanceof MenuOption ? $item : new MenuOption((string) $item);
            $options[] = $option;
            $labels[] = $option->getText();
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
        if ($labels === []) {
            $content = Lang::Message(
                $player,
                Lang::Code("forms.menu.empty"),
                "No hay elementos para mostrar."
            );
        }
        $offset = $onSearch ? 1 : 0;
        $backIndex = $offset + count($labels);
        parent::__construct(
            $title, $content ?? "",
            $options,
            function (Player $player, int $selected) use ($labels, $offset, $backIndex, $onSearch, $onSelect, $onBack): void {
                if ($onSearch && $selected === 0) {
                    $onSearch($player);
                    return;
                }
                if ($onBack && $selected === $backIndex) {
                    $onBack($player);
                    return;
                }
                $index = $selected - $offset;
                if ($onSelect && isset($labels[$index])) {
                    $onSelect($player, $labels[$index]);
                }
            },
            $onClose
        );
    }
}
