<?php
declare(strict_types=1);

namespace rubenjisan\JisanUtils\forms;

use dktapps\pmforms\CustomForm;
use dktapps\pmforms\CustomFormResponse;
use dktapps\pmforms\element\Input;
use dktapps\pmforms\element\Label;
use pocketmine\player\Player;
use rubenjisan\JisanLanguages\Lang;

class SearchInputForm extends CustomForm
{
    /**
     * @param callable      $onSubmit    fn(Player $player, string $query): void.
     * @param string|null   $placeholder
     * @param callable|null $onClose
     */
    public function __construct(
        Player $player,
        string $title,
        string $label,
        callable $onSubmit,
        ?string $placeholder = null,
        ?callable $onClose = null
    ) {
        if (!$placeholder) $placeholder = Lang::Message(
            $player,
            Lang::Code("forms.search.placeholder"),
            "Ingrese su busqueda aqui"
        );
        parent::__construct(
            $title,
            [
                new Label("label", $label),
                new Input("query", $placeholder),
            ],
            function (Player $player, CustomFormResponse $data) use ($onSubmit): void {
                $onSubmit($player, trim($data->getString("query")));
            },
            $onClose
        );
    }
}