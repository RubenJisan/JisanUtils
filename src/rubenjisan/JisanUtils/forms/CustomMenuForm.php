<?php
declare(strict_types=1);

namespace rubenjisan\JisanUtils\forms;

use Closure;
use dktapps\pmforms\MenuForm;
use dktapps\pmforms\MenuOption;
use pocketmine\player\Player;

class CustomMenuForm extends MenuForm
{
    /** @var list<array{option: MenuOption, action: Closure(Player): void}> */
    private array $entries;

    /**
     * @param string $title
     * @param string $text
     * @param list<array{option: MenuOption, action: Closure(Player): void}> $entries
     * @param (Closure(Player): void)|null $onClose
     */
    public function __construct(
        string $title,
        string $text,
        array $entries,
        ?Closure $onClose = null
    ) {
        $this->entries = $entries;
        parent::__construct(
            $title,
            $text,
            array_map(fn(array $entry) => $entry['option'], $entries),
            $this->onSubmit(...),
            $onClose
        );
    }

    /**
     * Creates an entry without icon
     *
     * @param Closure(Player): void $action
     * @return array{option: MenuOption, action: Closure(Player): void}
     */
    protected function entry(string $label, Closure $action): array
    {
        return [
            'option' => new MenuOption($label),
            'action' => $action,
        ];
    }

    /**
     * Creates a entry
     *
     * @param Closure(Player): void $action
     * @return array{option: MenuOption, action: Closure(Player): void}
     */
    protected function entryWithOption(MenuOption $option, Closure $action): array
    {
        return [
            'option' => $option,
            'action' => $action,
        ];
    }

    private function onSubmit(Player $player, int $selectedOption): void
    {
        $entry = $this->entries[$selectedOption] ?? null;
        if ($entry && $player->isOnline()) {
            ($entry['action'])($player);
        }
    }
}