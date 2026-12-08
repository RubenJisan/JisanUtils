<?php

namespace rubenjisan\JisanUtils\forms\modal;

use dktapps\pmforms\ModalForm;
use pocketmine\player\Player;
use rubenjisan\JisanLanguages\Lang;

class MessageForm extends ModalForm
{
    /**
     * @param callable      $onSubmit   fn(Player $player): void
     * @param callable|null $onCancel   fn(Player $player): void
     */
    public function __construct(
        Player $player,
        string $title, string $text,
        ?callable $onSubmit = null,
        ?string $yesButtonText = null, ?string $noButtonText = null,
        ?callable $onCancel = null
    ) {
        if(!$yesButtonText) $yesButtonText = Lang::Message(
            $player,
            Lang::Code("forms.modal.confirmation.yes"),
            "§l§aAceptar"
        );
        if(!$noButtonText) $noButtonText = Lang::Message(
            $player,
            Lang::Code("forms.modal.cancel"),
            "§l§cCancelar"
        );
        $onClose = 
            $onCancel
                ? function(Player $player) use ($onCancel) : void {
                    $onCancel($player);
                }
                : null;
        parent::__construct(
            $title, $text,
            function(Player $player, bool $choice) use ($onSubmit, $onCancel) : void {
                $choice
                    ? ($onSubmit ? $onSubmit($player) : null)
                    : ($onCancel ? $onCancel($player) : null);
            },
            $yesButtonText, $noButtonText,
            $onClose
        );
    }
}
