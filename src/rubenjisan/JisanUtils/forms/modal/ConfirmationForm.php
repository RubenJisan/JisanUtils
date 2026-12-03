<?php
declare(strict_types= 1);

namespace rubenjisan\JisanUtils\forms\modal;

use pocketmine\player\Player;
use rubenjisan\JisanLanguages\Lang;

class ConfirmationForm extends MessageForm
{
    /**
     * @param callable      $onSubmit   fn(Player $player): void
     * @param callable|null $onCancel   fn(Player $player): void
     */
    public function __construct(Player $player, string $text, callable $onSubmit, ?callable $onCancel = null) {
        $title = Lang::Message(
            $player,
            Lang::Code("forms.modal.confirmation.title"),
            "§lConfirmacion"
        );
        parent::__construct(
            $player,
            $title, $text, 
            $onSubmit,
            null, null,
            $onCancel
        );
    }
}
