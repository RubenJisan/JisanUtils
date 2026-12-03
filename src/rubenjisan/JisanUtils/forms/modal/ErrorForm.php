<?php

namespace rubenjisan\JisanUtils\forms\modal;

use pocketmine\player\Player;
use rubenjisan\JisanLanguages\Lang;

class ErrorForm extends MessageForm
{
    /**
     * @param callable      $onSubmit   fn(Player $player): void
     * @param callable|null $onCancel   fn(Player $player): void
     */
    public function __construct(Player $player, string $text, callable $onSubmit, ?callable $onCancel = null) {
        $title = Lang::Message(
            $player,
            Lang::Code("forms.modal.error.title"),
            "§lError"
        );
        $yesButtonText = Lang::Message(
            $player,
            Lang::Code("forms.modal.error.retry"),
            "§l§aReintentar"
        );
        parent::__construct(
            $player,
            $title, $text, 
            $onSubmit, 
            $yesButtonText, null, 
            $onCancel
        );
    }
}
